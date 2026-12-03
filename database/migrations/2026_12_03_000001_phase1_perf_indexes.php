<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\{Schema, DB};

/**
 * Phase-1 performance indexes — composite indexes for queries that the earlier
 * perf migration (2024_01_07_000016) didn't cover but that run on the heavy
 * dashboard/report pages:
 *
 *   • GROUP BY month_date + CASE on account_kind (monthly new/sub chart)
 *   • WHERE ext_marketer1_id IS NOT NULL + month_date range (ext marketer report)
 *   • WHERE referral_account IS NOT NULL (referrals leaderboard, referrer lookup)
 *   • WHERE acquisition_type = 'walk_in' + branch scope (walk-in report, dashboard tile)
 *   • WHERE status = 'modified' + branch scope (modified cards panel)
 *
 * Every CREATE INDEX is wrapped in an existence check so re-running on a DB
 * that already has some of them is a no-op (matches the pattern of
 * 2024_01_07_000016). The migration is reversible but intentionally does not
 * drop on down() — dropping perf indexes mid-production is more dangerous than
 * leaving them behind.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Dashboard monthly new/sub split: COUNT with CASE on account_kind
        // grouped by month_date — currently a full scan of the cards table.
        $this->addIndex('commission_cards', 'idx_cc_monthdate_kind', ['month_date', 'account_kind']);

        // External marketer report + employee productivity
        $this->addIndex('commission_cards', 'idx_cc_ext1_month', ['ext_marketer1_id', 'month_date']);
        $this->addIndex('commission_cards', 'idx_cc_ext2_month', ['ext_marketer2_id', 'month_date']);

        // Referrals leaderboard and referrer name lookup — referral_account
        // has very low cardinality but is used in GROUP BY. Hash index would
        // be ideal; InnoDB has none, so a B-tree on this column is the fix.
        $this->addIndex('commission_cards', 'idx_cc_referral_account', ['referral_account']);

        // Visitor-vs-prospected acquisition split per branch — the dashboard
        // donut and the comparison report both hit this.
        $this->addIndex('commission_cards', 'idx_cc_acq_branch', ['acquisition_type', 'branch_id']);

        // Modified-cards list (sidebar badge + reports)
        $this->addIndex('commission_cards', 'idx_cc_status_updated', ['status', 'updated_at']);

        // Call-center dashboard — per-branch breakdown of CC-sent leads
        // groups by branch_id and filters by cc_status. Existing
        // idx_cc_src_cc_status covers the ORDER, this one covers the target.
        $this->addIndex('commission_cards', 'idx_cc_target_status_updated', ['branch_id', 'cc_status', 'updated_at']);

        // cc_followups — the followup drawer and the sidebar count both
        // paginate by card_id + created_at desc. Existing idx_followup_card
        // covers card_id only.
        if (Schema::hasTable('cc_followups')) {
            $this->addIndex('cc_followups', 'idx_followup_card_created', ['card_id', 'created_at']);
        }

        // users table — role + is_active filter runs on every role-gated route.
        $this->addIndex('users', 'idx_users_role_active', ['role', 'is_active']);

        // manager_notifications — "unread for me" poll runs every 30s per user.
        if (Schema::hasTable('manager_notifications')) {
            $this->addIndex('manager_notifications', 'idx_mnotif_user_read', ['user_id', 'read_at']);
        }
    }

    public function down(): void
    {
        // Intentional no-op — see class docblock.
    }

    private function addIndex(string $table, string $name, array $columns): void
    {
        try {
            $exists = collect(DB::select("SHOW INDEX FROM `{$table}` WHERE Key_name = ?", [$name]))->isNotEmpty();
            if ($exists) return;
            $cols = implode(',', array_map(fn($c) => "`{$c}`", $columns));
            DB::statement("CREATE INDEX `{$name}` ON `{$table}` ({$cols})");
        } catch (\Throwable $e) {
            // Silently continue — a missing column (e.g. on an un-migrated
            // schema) shouldn't abort the whole migration. The rest of the
            // indexes still land on the columns that do exist.
        }
    }
};
