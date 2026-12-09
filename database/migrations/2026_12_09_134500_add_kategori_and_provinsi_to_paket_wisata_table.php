<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('paket_wisata', function (Blueprint $table) {
            if (!Schema::hasColumn('paket_wisata', 'kategori')) {
                $table->string('kategori', 100)->nullable()->after('lokasi');
            }
            if (!Schema::hasColumn('paket_wisata', 'provinsi')) {
                $table->string('provinsi', 100)->nullable()->after('lokasi');
            }
        });
    }

    public function down(): void
    {
        Schema::table('paket_wisata', function (Blueprint $table) {
            $drops = [];
            if (Schema::hasColumn('paket_wisata', 'kategori')) {
                $drops[] = 'kategori';
            }
            if (Schema::hasColumn('paket_wisata', 'provinsi')) {
                $drops[] = 'provinsi';
            }
            if (!empty($drops)) {
                $table->dropColumn($drops);
            }
        });
    }
};
