<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'status')) {
            return;
        }

        $driver = DB::getDriverName();

        if ($driver === 'pgsql') {
            DB::statement('ALTER TABLE "users" DROP CONSTRAINT IF EXISTS "users_status_check"');
            DB::statement('ALTER TABLE "users" ADD CONSTRAINT "users_status_check" CHECK ("status" IN (\'aktif\', \'nonaktif\', \'blokir\'))');
        } elseif (in_array($driver, ['mysql', 'mariadb'], true)) {
            DB::statement("ALTER TABLE users MODIFY COLUMN status ENUM('aktif','nonaktif','blokir') NOT NULL DEFAULT 'aktif'");
        } elseif ($driver !== 'sqlite') {
            throw new RuntimeException("Unsupported database driver for status migration: {$driver}");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasColumn('users', 'status')) {
            return;
        }

        DB::table('users')->where('status', 'blokir')->update(['status' => 'nonaktif']);

        $driver = DB::getDriverName();

        if ($driver === 'pgsql') {
            DB::statement('ALTER TABLE "users" DROP CONSTRAINT IF EXISTS "users_status_check"');
            DB::statement('ALTER TABLE "users" ADD CONSTRAINT "users_status_check" CHECK ("status" IN (\'aktif\', \'nonaktif\'))');
        } elseif (in_array($driver, ['mysql', 'mariadb'], true)) {
            DB::statement("ALTER TABLE users MODIFY COLUMN status ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif'");
        } elseif ($driver !== 'sqlite') {
            throw new RuntimeException("Unsupported database driver for status migration: {$driver}");
        }
    }
};
