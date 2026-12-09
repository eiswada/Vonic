<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class KelolaAdminIndexTest extends TestCase
{
    public function test_master_admin_can_open_admin_management_page(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id('id_user');
            $table->string('nama');
            $table->string('email');
            $table->string('role');
            $table->timestamp('created_at')->nullable();
        });

        DB::table('users')->insert([
            [
                'nama' => 'Admin User',
                'email' => 'admin@mail.ugm.ac.id',
                'role' => 'admin',
            ],
            [
                'nama' => 'Master Admin User',
                'email' => 'master@mail.ugm.ac.id',
                'role' => 'master_admin',
            ],
        ]);

        $masterAdmin = new User();
        $masterAdmin->id_user = 2;
        $masterAdmin->role = 'master_admin';

        $response = $this->actingAs($masterAdmin)
            ->withoutVite()
            ->get(route('admin.kelola-admin.index'));

        $response->assertOk();
        $response->assertSee('Master Admin User');
        $response->assertSee('Admin User');
    }
}
