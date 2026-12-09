<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class UserSeeder extends Seeder
{
    /**
     * Seed akun Admin dan Sivitas (Dosen & Tendik) DTEDI SV UGM.
     */
    public function run(): void
    {
        $hasPassword = Schema::hasColumn('users', 'password');
        $hasStatus   = Schema::hasColumn('users', 'status');

        $admins = [
            [
                'nama'       => 'Raka Pratama',
                'nip'        => 'ADM-DTEDI-001',
                'email'      => 'raka.pratama@mail.ugm.ac.id',
                'pekerjaan'  => 'Administrator',
                'unit_kerja' => 'DTEDI SV UGM',
                'no_telp'    => '081234560001',
                'kategori'   => null,
                'role'       => 'admin',
                'status'     => 'aktif',
            ],
            [
                'nama'       => 'Sinta Dewi',
                'nip'        => 'ADM-DTEDI-002',
                'email'      => 'sinta.dewi@mail.ugm.ac.id',
                'pekerjaan'  => 'Administrator',
                'unit_kerja' => 'DTEDI SV UGM',
                'no_telp'    => '081234560002',
                'kategori'   => null,
                'role'       => 'admin',
                'status'     => 'aktif',
            ],
        ];

        $sivitas = [
            // Dosen
            [
                'nama'       => 'Dr. Budi Santoso, M.Kom.',
                'nip'        => '198003152005011001',
                'email'      => 'budi.santoso@mail.ugm.ac.id',
                'pekerjaan'  => 'Dosen',
                'unit_kerja' => 'Teknologi Rekayasa Perangkat Lunak',
                'no_telp'    => '081234561001',
                'kategori'   => 'dosen',
                'role'       => 'user',
                'status'     => 'aktif',
            ],
            [
                'nama'       => 'Ir. Ratna Sari, M.T.',
                'nip'        => '198307222008012002',
                'email'      => 'ratna.sari@mail.ugm.ac.id',
                'pekerjaan'  => 'Dosen',
                'unit_kerja' => 'Teknologi Rekayasa Internet',
                'no_telp'    => '081234561002',
                'kategori'   => 'dosen',
                'role'       => 'user',
                'status'     => 'aktif',
            ],
            [
                'nama'       => 'Dr. Hendra Wijaya, S.T., M.Eng.',
                'nip'        => '198511092010121003',
                'email'      => 'hendra.wijaya@mail.ugm.ac.id',
                'pekerjaan'  => 'Dosen',
                'unit_kerja' => 'Teknologi Rekayasa Instrumentasi dan Kontrol',
                'no_telp'    => '081234561003',
                'kategori'   => 'dosen',
                'role'       => 'user',
                'status'     => 'aktif',
            ],
            [
                'nama'       => 'Ani Kusumawardhani, S.T., M.Sc.',
                'nip'        => '198804182012122004',
                'email'      => 'ani.kusuma@mail.ugm.ac.id',
                'pekerjaan'  => 'Dosen',
                'unit_kerja' => 'Teknologi Rekayasa Elektro',
                'no_telp'    => '081234561004',
                'kategori'   => 'dosen',
                'role'       => 'user',
                'status'     => 'aktif',
            ],
            [
                'nama'       => 'Prof. Dr. Bambang Setiawan',
                'nip'        => '197501101999031005',
                'email'      => 'bambang.setiawan@mail.ugm.ac.id',
                'pekerjaan'  => 'Dosen',
                'unit_kerja' => 'Teknologi Rekayasa Perangkat Lunak',
                'no_telp'    => '081234561005',
                'kategori'   => 'dosen',
                'role'       => 'user',
                'status'     => 'nonaktif',
            ],
            // Tendik
            [
                'nama'       => 'Agus Prasetyo',
                'nip'        => '199002142015041001',
                'email'      => 'agus.prasetyo@mail.ugm.ac.id',
                'pekerjaan'  => 'Tenaga Kependidikan',
                'unit_kerja' => 'Akademik',
                'no_telp'    => '081234562001',
                'kategori'   => 'tendik',
                'role'       => 'user',
                'status'     => 'aktif',
            ],
            [
                'nama'       => 'Dewi Lestari',
                'nip'        => '199208252018012002',
                'email'      => 'dewi.lestari@mail.ugm.ac.id',
                'pekerjaan'  => 'Tenaga Kependidikan',
                'unit_kerja' => 'Kemahasiswaan',
                'no_telp'    => '081234562002',
                'kategori'   => 'tendik',
                'role'       => 'user',
                'status'     => 'aktif',
            ],
            [
                'nama'       => 'Fajar Nugroho',
                'nip'        => '199405302019031003',
                'email'      => 'fajar.nugroho@mail.ugm.ac.id',
                'pekerjaan'  => 'Tenaga Kependidikan',
                'unit_kerja' => 'Sarana dan Prasarana',
                'no_telp'    => '081234562003',
                'kategori'   => 'tendik',
                'role'       => 'user',
                'status'     => 'aktif',
            ],
        ];

        $defaultPassword = Hash::make('AdminVonic123!');

        foreach (array_merge($admins, $sivitas) as $row) {
            $data = [
                'nama'       => $row['nama'],
                'nip'        => $row['nip'],
                'pekerjaan'  => $row['pekerjaan'],
                'unit_kerja' => $row['unit_kerja'],
                'no_telp'    => $row['no_telp'],
                'foto'       => null,
                'kategori'   => $row['kategori'],
                'role'       => $row['role'],
            ];

            if ($hasPassword) {
                $data['password'] = $defaultPassword;
            }
            if ($hasStatus) {
                $data['status'] = $row['status'];
            }

            User::updateOrCreate(
                ['email' => $row['email']],
                $data
            );
        }

        $this->command?->info('UserSeeder: 2 Admin dan 8 Sivitas (Dosen & Tendik) berhasil disiapkan.');
    }
}
