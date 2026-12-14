<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('periode_polling', 'is_public')) {
            Schema::table('periode_polling', function (Blueprint $table) {
                $table->boolean('is_public')->default(true);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('periode_polling', 'is_public')) {
            Schema::table('periode_polling', function (Blueprint $table) {
                $table->dropColumn('is_public');
            });
        }
    }
};
