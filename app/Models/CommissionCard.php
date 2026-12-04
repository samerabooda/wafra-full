<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany, HasOne};
use Illuminate\Support\Facades\Schema;

class CommissionCard extends Model
{
    use SoftDeletes;

    /**
     * Runtime check: does the DB actually have the acquisition_type column?
     * Lets every call site stay safe before/after the schema migration runs.
     * The result is cached in-process for the lifetime of the request.
     */
    public static function hasAcquisitionCol(): bool
    {
        static $has = null;
        if ($has !== null) return $has;
        try   { $has = Schema::hasColumn('commission_cards', 'acquisition_type'); }
        catch (\Throwable $e) { $has = false; }
        return $has;
    }

    protected $fillable = [
        'account_number', 'month', 'month_date',
        'modified_month', 'modified_month_date',
        'branch_id', 'account_type_id', 'account_status_id',
        'trading_type_id', 'account_kind', 'parent_account',
        'acquisition_type',   // prospected (default) | walk_in — classification tag only

        'broker_id',         'broker_commission',
        'marketer_id',       'marketer_commission',
        'ext_marketer1_id',  'ext_commission1',
        'ext_marketer2_id',  'ext_commission2',
        'referral_account',  'referral_commission',
        'forex_commission',  'futures_commission',
        'initial_deposit',   'monthly_deposit',
        'status', 'notes', 'import_batch_id', 'created_by',
        'client_phone', 'client_country_code', 'client_name', 'client_source',
        // ── Call Center fields ─────────────────────────────────
        'cc_branch_id', 'cc_agent_id', 'cc_agent_commission', 'branch_employee_id',
        'cc_manager_commission',
        'cc_status', 'cc_rejection_reason',
    ];

    protected $casts = [
        'month_date'            => 'date',
        'broker_commission'     => 'decimal:2',
        'marketer_commission'   => 'decimal:2',
        'ext_commission1'       => 'decimal:2',
        'ext_commission2'       => 'decimal:2',
        'referral_commission'   => 'decimal:2',
        'forex_commission'      => 'decimal:2',
        'futures_commission'    => 'decimal:2',
        'initial_deposit'       => 'decimal:2',
        'monthly_deposit'       => 'decimal:2',
        'cc_agent_commission'   => 'decimal:2',
        'cc_manager_commission' => 'decimal:2',
    ];

    // ── Relationships ──────────────────────────────────────────
    public function branch(): BelongsTo        { return $this->belongsTo(Branch::class); }
    public function accountType(): BelongsTo   { return $this->belongsTo(AccountType::class); }
    public function accountStatus(): BelongsTo { return $this->belongsTo(AccountStatus::class); }
    public function tradingType(): BelongsTo   { return $this->belongsTo(TradingType::class); }
    public function broker(): BelongsTo        { return $this->belongsTo(Employee::class, 'broker_id'); }
    public function marketer(): BelongsTo      { return $this->belongsTo(Employee::class, 'marketer_id'); }
    public function extMarketer1(): BelongsTo  { return $this->belongsTo(Employee::class, 'ext_marketer1_id'); }
    public function extMarketer2(): BelongsTo  { return $this->belongsTo(Employee::class, 'ext_marketer2_id'); }
    public function importBatch(): BelongsTo   { return $this->belongsTo(ImportBatch::class); }
    public function createdBy(): BelongsTo     { return $this->belongsTo(User::class, 'created_by'); }

    // ── Call Center relations ──────────────────────────────────
    public function ccBranch(): BelongsTo { return $this->belongsTo(Branch::class, 'cc_branch_id'); }
    public function ccAgent(): BelongsTo  { return $this->belongsTo(Employee::class, 'cc_agent_id'); }
    public function branchEmployee(): BelongsTo { return $this->belongsTo(Employee::class, 'branch_employee_id'); }
    public function ccNotifications(): HasMany { return $this->hasMany(CcNotification::class, 'card_id'); }
    public function ccFollowups(): HasMany { return $this->hasMany(CcFollowup::class, 'card_id')->latest(); }

    /**
     * Latest follow-up for this card — picked via Eloquent's latestOfMany()
     * so a `with('latestFollowup.user')` eager load is ONE extra query that
     * groups by card_id + MAX(created_at), instead of pulling every
     * followup row for every card. The /cc/leads screen only renders the
     * latest followup in its row cell (outcome chip + 💬 note tooltip +
     * timestamp); the full history is fetched separately via
     * /api/cc/cards/{id}/followups when the user opens the log drawer.
     */
    public function latestFollowup(): HasOne
    {
        // created_at is a timestamp (second precision). Two follow-ups logged in
        // the same second for the same card would otherwise pick arbitrarily;
        // adding id as the tiebreaker makes the choice deterministic (latest
        // row by created_at, then by id). Zero-cost against the existing
        // (card_id, created_at) index — latestOfMany emits a correlated
        // subquery that still uses it, with id as a secondary ORDER BY.
        return $this->hasOne(CcFollowup::class, 'card_id')->latestOfMany(['created_at', 'id']);
    }

    /** Full client phone for display / identity: "+965 12345678". */
    public function getClientPhoneFullAttribute(): ?string
    {
        $p = trim((string) $this->client_phone);
        if ($p === '') return null;
        $cc = trim((string) $this->client_country_code);
        return $cc !== '' ? "{$cc} {$p}" : $p;
    }

    public function modifications(): HasMany
    {
        return $this->hasMany(CardModification::class, 'card_id')->latest('modified_at');
    }

    // ── Accessors ──────────────────────────────────────────────
    public function getTotalCommissionAttribute(): float
    {
        return (float)$this->broker_commission
             + (float)$this->marketer_commission
             + (float)$this->ext_commission1
             + (float)$this->ext_commission2
             + (float)$this->referral_commission;
    }

    /** Is this card from the Call Center? */
    public function getIsCcCardAttribute(): bool
    {
        return $this->cc_branch_id !== null;
    }

    // ── Scopes ─────────────────────────────────────────────────
    public function scopeModified($q)            { return $q->where('status', 'modified'); }
    public function scopeNewAdded($q)            { return $q->where('status', 'new_added'); }
    public function scopeForBranch($q, int $id)  { return $q->where('branch_id', $id); }
    public function scopeForMonth($q, string $m) { return $q->where('month', $m); }
    public function scopeForBroker($q, int $id)  { return $q->where('broker_id', $id); }
    public function scopeCcCards($q)             { return $q->whereNotNull('cc_branch_id'); }

    public function scopeSearch($q, string $term)
    {
        return $q->where(function ($query) use ($term) {
            $query->where('account_number', 'like', "%{$term}%")
                  ->orWhere('month', 'like', "%{$term}%")
                  ->orWhereHas('broker',   fn($b) => $b->where('name', 'like', "%{$term}%"))
                  ->orWhereHas('marketer', fn($m) => $m->where('name', 'like', "%{$term}%"));
        });
    }
}
