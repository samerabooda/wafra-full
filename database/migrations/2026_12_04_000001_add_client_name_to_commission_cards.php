<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Add client_name column to commission_cards.
 *
 * Context: CC staff open leads by phone first (per the v2 migration), but
 * branch managers receiving these cards asked for the client's NAME to be on
 * the card too, right after the phone — so they know who they are calling
 * before dialing. Nullable so existing rows (and manual card entry outside
 * the CC flow) aren't disrupted.
 *
 * Length 120 matches client_source (same kind of free-text field) and is
 * generous enough for full names in any script.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('commission_cards', 'client_name')) {
            Schema::table('commission_cards', function (Blueprint $table) {
                // Positioned right after client_country_code so the "client
                // identity" columns stay grouped in the schema.
                $table->string('client_name', 120)->nullable()->after('client_country_code');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('commission_cards', 'client_name')) {
            Schema::table('commission_cards', function (Blueprint $table) {
                $table->dropColumn('client_name');
            });
        }
    }
};
