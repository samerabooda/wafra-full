<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Phase-1 perf: database-backed sessions + cache.
 *
 * On cPanel shared hosting the default file-based session driver forces every
 * request to open/read/write a small file for the user's session, and the
 * file store does the same for every Cache::get. When the box is shared and
 * many users hit the app at once, the filesystem becomes a serialisation
 * point and page loads back up behind each other.
 *
 * Switching SESSION_DRIVER=database and CACHE_STORE=database (both of which
 * the live .env controls; this migration only prepares the schema) moves
 * those reads/writes into MySQL, where they are indexed by primary key and
 * served from the InnoDB buffer pool — trivially faster than a file read
 * on a crowded shared disk, and much more reliable under concurrency.
 *
 * Both tables are idempotent — if the live DB already has them from an
 * earlier Laravel install or a manual `php artisan session:table`, the
 * migration is a no-op and does not fail.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('sessions')) {
            Schema::create('sessions', function (Blueprint $table) {
                $table->string('id')->primary();
                $table->foreignId('user_id')->nullable()->index();
                $table->string('ip_address', 45)->nullable();
                $table->text('user_agent')->nullable();
                $table->longText('payload');
                $table->integer('last_activity')->index();
            });
        }

        if (!Schema::hasTable('cache')) {
            Schema::create('cache', function (Blueprint $table) {
                $table->string('key')->primary();
                $table->mediumText('value');
                $table->integer('expiration');
            });
        }
        if (!Schema::hasTable('cache_locks')) {
            Schema::create('cache_locks', function (Blueprint $table) {
                $table->string('key')->primary();
                $table->string('owner');
                $table->integer('expiration');
            });
        }
    }

    public function down(): void
    {
        // Intentional no-op — dropping the sessions table while it is the
        // live session store would log every user out mid-request.
    }
};
