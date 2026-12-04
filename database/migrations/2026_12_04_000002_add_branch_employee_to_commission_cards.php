<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Add branch_employee_id to commission_cards (CC-to-branch cards).
 *
 * Context: when the Call Center sends a card to a branch, the branch
 * manager wants to assign it to a specific employee from HIS branch to
 * make the actual call. The field is optional (نظامي but not إلزامي per
 * Salah) — some branches handle calls on rotation and don't pre-assign.
 *
 * Sits right after cc_agent_id so the "who-is-handling-this" columns
 * stay grouped in the schema. Nullable + nullOnDelete so a removed
 * employee doesn't break old cards.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('commission_cards', 'branch_employee_id')) {
            Schema::table('commission_cards', function (Blueprint $table) {
                $table->foreignId('branch_employee_id')
                      ->nullable()->after('cc_agent_id')
                      ->constrained('employees')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('commission_cards', 'branch_employee_id')) {
            Schema::table('commission_cards', function (Blueprint $table) {
                // dropForeign expects the implicit FK name
                // commission_cards_branch_employee_id_foreign
                try { $table->dropForeign(['branch_employee_id']); } catch (\Throwable $e) {}
                $table->dropColumn('branch_employee_id');
            });
        }
    }
};
