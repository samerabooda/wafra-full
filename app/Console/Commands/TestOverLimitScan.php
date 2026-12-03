<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * test:over-limit-scan — find every commission card whose ANY individual
 * commission field exceeds Salah's stated cap of $7/lot. The 22003 Out-of-range
 * error at 2026-12-02 15:40:41 was an INSERT with a per-field value ≥ $999,999.99;
 * MySQL rejected the insert so the bad value is NOT in the DB — but this scan
 * also surfaces ANY card above $7/lot on the live set, which is the real list
 * Salah wants to correct manually.
 *
 * Output: a readable table + a short summary. No writes, no mutations —
 * strictly read-only diagnostic. Salah reviews the output and corrects the
 * offending cards himself via the normal edit UI.
 */
class TestOverLimitScan extends Command
{
    protected $signature   = 'test:over-limit-scan {--max=7 : Threshold per field (defaults to the $7/lot cap)}';
    protected $description = 'Scan commission cards for per-field commission > $7/lot (data-correctness audit).';

    public function handle(): int
    {
        $max = (float) $this->option('max');

        $this->line('');
        $this->info("🔍 Scanning commission_cards for ANY commission field > \${$max}/lot …");
        $this->line('');

        // Columns to check — every per-lot commission field on the cards table.
        // forex_commission / futures_commission are per-lot FIRM rates (not per-person
        // commissions) and are intentionally excluded — $8/lot is a normal firm rate.
        $cols = [
            'broker_commission'     => 'Broker',
            'marketer_commission'   => 'Marketer 1',
            'ext_commission2'       => 'Marketer 2',
            'ext_commission1'       => 'External Marketer',
            'referral_commission'   => 'Referral',
            'cc_agent_commission'   => 'CC Agent',
            'cc_manager_commission' => 'CC Manager',
        ];

        // Build the WHERE: any column above $max.
        $where = [];
        $bindings = [];
        foreach (array_keys($cols) as $c) {
            $where[] = "`{$c}` > ?";
            $bindings[] = $max;
        }
        $whereSql = '(' . implode(' OR ', $where) . ')';

        $rows = DB::table('commission_cards as c')
            ->leftJoin('branches as b', 'c.branch_id', '=', 'b.id')
            ->whereNull('c.deleted_at')
            ->whereRaw($whereSql, $bindings)
            ->orderByDesc('c.updated_at')
            ->get([
                'c.id', 'c.account_number', 'c.month', 'c.cc_status',
                'c.updated_at', 'c.created_at', 'b.name_ar as branch',
                'c.broker_commission', 'c.marketer_commission',
                'c.ext_commission1', 'c.ext_commission2',
                'c.referral_commission', 'c.cc_agent_commission',
                'c.cc_manager_commission',
            ]);

        if ($rows->isEmpty()) {
            $this->line("✅ No cards found above \${$max}/lot on any single commission field.");
            $this->line("   The 22003 overflow on 2026-12-02 was a REJECTED insert — MySQL");
            $this->line("   stopped it at the door, so no bad value was persisted. Any future");
            $this->line("   attempt is blocked by the server-side max:7 validation + the UI");
            $this->line("   max=\"7\" attribute (once those commits land).");
            return self::SUCCESS;
        }

        $this->warn("⚠️  Found {$rows->count()} card(s) with at least one commission field > \${$max}/lot:");
        $this->line('');

        // Table rows — only show columns that actually exceed $max per row.
        $table = [];
        foreach ($rows as $r) {
            $hits = [];
            foreach ($cols as $col => $label) {
                $v = (float) ($r->{$col} ?? 0);
                if ($v > $max) $hits[] = "{$label}=\${$v}";
            }
            $table[] = [
                'ID'       => $r->id,
                'Account'  => $r->account_number ?: '—',
                'Month'    => $r->month ?: '—',
                'Branch'   => $r->branch ?: '—',
                'CC Status'=> $r->cc_status ?: '—',
                'Updated'  => $r->updated_at,
                'Over-cap fields' => implode('; ', $hits),
            ];
        }
        $this->table(array_keys($table[0]), $table);

        // Summary: group by column so Salah can tell which field was abused most.
        $counts = [];
        foreach ($rows as $r) {
            foreach ($cols as $col => $label) {
                if ((float) ($r->{$col} ?? 0) > $max) $counts[$label] = ($counts[$label] ?? 0) + 1;
            }
        }
        $this->line('');
        $this->info('📊 Summary by field:');
        foreach ($counts as $label => $n) {
            $this->line("   • {$label}: {$n} card(s)");
        }
        $this->line('');
        $this->line("Next step: open each card in /cards/<id>/edit and correct the value,");
        $this->line("or ask the branch manager who owns the card to do it. The /api/cards/over-limit");
        $this->line("endpoint ALSO shows cards whose SUM of commissions exceeds \${$max} — that view");
        $this->line("is in the Dashboard's over-limit panel.");

        return self::SUCCESS;
    }
}
