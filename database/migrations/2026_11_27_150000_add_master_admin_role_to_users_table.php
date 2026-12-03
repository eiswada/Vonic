<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'pgsql') {
            DB::statement('ALTER TABLE "users" DROP CONSTRAINT IF EXISTS "users_role_check"');
            DB::statement('ALTER TABLE "users" ADD CONSTRAINT "users_role_check" CHECK ("role" IN (\'master_admin\', \'admin\', \'user\'))');
        } elseif (in_array($driver, ['mysql', 'mariadb'], true)) {
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('master_admin', 'admin', 'user') NOT NULL DEFAULT 'user'");
        } elseif ($driver !== 'sqlite') {
            throw new RuntimeException("Unsupported database driver for role migration: {$driver}");
        }
    }

    public function down(): void
    {
        DB::table('users')->where('role', 'master_admin')->update(['role' => 'admin']);

        $driver = DB::getDriverName();

        if ($driver === 'pgsql') {
            DB::statement('ALTER TABLE "users" DROP CONSTRAINT IF EXISTS "users_role_check"');
            DB::statement('ALTER TABLE "users" ADD CONSTRAINT "users_role_check" CHECK ("role" IN (\'admin\', \'user\'))');
        } elseif (in_array($driver, ['mysql', 'mariadb'], true)) {
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'user') NOT NULL DEFAULT 'user'");
        } elseif ($driver !== 'sqlite') {
            throw new RuntimeException("Unsupported database driver for role migration: {$driver}");
        }
    }
};
