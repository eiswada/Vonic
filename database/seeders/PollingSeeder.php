<?php

namespace Database\Seeders;

use App\Models\AdminActivityLog;
use App\Models\DesainKaos;
use App\Models\Notifikasi;
use App\Models\PaketWisata;
use App\Models\Partisipasi;
use App\Models\PeriodePolling;
use App\Models\UkuranKaos;
use App\Models\User;
use App\Services\AdminActivityLogger;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class PollingSeeder extends Seeder
{
    /**
     * Seed data master ukuran kaos, periode polling, paket wisata, desain kaos,
     * partisipasi voting, notifikasi, dan log aktivitas admin.
     */
    public function run(): void
    {
        // 1. Ukuran Kaos standar
        $sizes = ['XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL'];
        $ukuranMap = [];
        foreach ($sizes as $kode) {
            $ukuranMap[$kode] = UkuranKaos::firstOrCreate(['kode_ukuran' => $kode]);
        }

        $defaultChart = [
            'XS'   => ['chest' => '46', 'length' => '65'],
            'S'    => ['chest' => '48', 'length' => '68'],
            'M'    => ['chest' => '50', 'length' => '70'],
            'L'    => ['chest' => '52', 'length' => '72'],
            'XL'   => ['chest' => '55', 'length' => '75'],
            'XXL'  => ['chest' => '58', 'length' => '77'],
            'XXXL' => ['chest' => '61', 'length' => '80'],
        ];

        $admin = User::whereIn('role', ['master_admin', 'admin'])
            ->orderBy('id_user')
            ->first();

        $sivitasAktif = User::where('role', 'user')
            ->when(Schema::hasColumn('users', 'status'), fn ($q) => $q->where('status', 'aktif'))
            ->orderBy('id_user')
            ->get();

        $now = Carbon::now('Asia/Jakarta');

        // 2. Periode Polling 1: Selesai (Arsip)
        $periodeSelesai = $this->seedPeriode(
            nama: 'Family Gathering DTEDI 2025',
            tanggalMulai: $now->copy()->subMonths(6)->toDateString(),
            tanggalSelesai: $now->copy()->subMonths(6)->addDays(10)->toDateString(),
            status: 'selesai',
            modeKelompok: 'dipisah',
            createdBy: $admin?->id_user,
            config: [
                'description' => 'Polling pemilihan destinasi wisata dan desain kaos Family Gathering DTEDI SV UGM tahun 2025.',
                'start_time'  => '08:00',
                'end_time'    => '23:59',
                'announced_at' => $now->copy()->subMonths(6)->addDays(11)->toIso8601String(),
                'peserta'     => [
                    'question'    => 'Apakah Anda berencana mengikuti kegiatan Family Gathering DTEDI 2025?',
                    'description' => 'Pilih kelompok kepesertaan Anda.',
                    'options'     => [
                        ['uid' => 1, 'label' => 'Sendiri'],
                        ['uid' => 2, 'label' => 'Dengan Keluarga'],
                    ],
                ],
                'wisata'      => [
                    'question'    => 'Pilih destinasi wisata favorit Anda:',
                    'description' => 'Destinasi dengan suara terbanyak akan menjadi tujuan utama.',
                ],
                'kaos'        => [
                    'question'               => 'Pilih desain & ukuran kaos kegiatan:',
                    'description'            => 'Anda dapat memilih lebih dari satu ukuran jika membawa keluarga.',
                    'chart_mode'             => 'manual',
                    'chart_image'            => null,
                    'allow_custom_user_size' => false,
                    'sizes'                  => $sizes,
                    'chart'                  => $defaultChart,
                ],
            ],
            wisataList: [
                [
                    'nama_destinasi'    => 'Dieng Plateau & Kawah Sikidang',
                    'kategori'          => 'Pegunungan',
                    'lokasi'            => 'Wonosobo & Banjarnegara',
                    'provinsi'          => 'Jawa Tengah',
                    'jarak'             => '135 Km',
                    'durasi_perjalanan' => '2 Hari',
                    'benefit'           => 'Bus Pariwisata AC, Penginapan Homestay, Makan 4x, Tiket Wisata, Dokumentasi',
                    'harga'             => 850000,
                    'foto'              => '/images/polling/wisata/wisata-1.jpg',
                ],
                [
                    'nama_destinasi'    => 'Bromo Sunrise & Malang',
                    'kategori'          => 'Alam & Adventure',
                    'lokasi'            => 'Probolinggo & Malang',
                    'provinsi'          => 'Jawa Timur',
                    'jarak'             => '360 Km',
                    'durasi_perjalanan' => '3 Hari',
                    'benefit'           => 'Bus Eksekutif, Jeep Bromo, Hotel Bintang 3, Makan 6x, Tour Guide',
                    'harga'             => 1450000,
                    'foto'              => '/images/polling/wisata/wisata-2.jpg',
                ],
                [
                    'nama_destinasi'    => 'Pantai Indrayanti & HeHa Sky View',
                    'kategori'          => 'Pantai & Kuliner',
                    'lokasi'            => 'Gunungkidul',
                    'provinsi'          => 'DI Yogyakarta',
                    'jarak'             => '68 Km',
                    'durasi_perjalanan' => '1 Hari',
                    'benefit'           => 'Bus Pariwisata, Makan Siang Seafood, Snack, Tiket Masuk, Banner Kegiatan',
                    'harga'             => 350000,
                    'foto'              => '/images/polling/wisata/wisata-3.jpg',
                ],
            ],
            kaosList: [
                ['nama_desain' => 'DTEDI Heritage Navy', 'foto' => '/images/polling/kaos/kaos-1.jpg'],
                ['nama_desain' => 'SV UGM Minimalist Cream', 'foto' => '/images/polling/kaos/kaos-2.jpg'],
            ]
        );

        // 3. Periode Polling 2: Aktif
        $periodeAktif = $this->seedPeriode(
            nama: 'Outing & Family Gathering DTEDI 2026',
            tanggalMulai: $now->copy()->subDays(2)->toDateString(),
            tanggalSelesai: $now->copy()->addDays(7)->toDateString(),
            status: 'aktif',
            modeKelompok: 'dipisah',
            createdBy: $admin?->id_user,
            config: [
                'description' => 'Pemungutan suara resmi untuk menentukan destinasi outing dan seragam kaos DTEDI SV UGM 2026.',
                'start_time'  => '08:00',
                'end_time'    => '23:59',
                'peserta'     => [
                    'question'    => 'Konfirmasi keikutsertaan Anda dalam Outing DTEDI 2026:',
                    'description' => 'Silakan pilih kategori keikutsertaan.',
                    'options'     => [
                        ['uid' => 1, 'label' => 'Sendiri'],
                        ['uid' => 2, 'label' => 'Dengan Keluarga'],
                    ],
                ],
                'wisata'      => [
                    'question'    => 'Destinasi wisata manakah yang Anda pilih?',
                    'description' => 'Pilih satu paket wisata terbaik menurut Anda.',
                ],
                'kaos'        => [
                    'question'               => 'Pilih desain dan ukuran kaos Anda:',
                    'description'            => 'Pastikan ukuran sesuai dengan size chart yang tersedia.',
                    'chart_mode'             => 'manual',
                    'chart_image'            => null,
                    'allow_custom_user_size' => true,
                    'sizes'                  => $sizes,
                    'chart'                  => $defaultChart,
                ],
            ],
            wisataList: [
                [
                    'nama_destinasi'    => 'Tawangmangu & Kebun Teh Kemuning',
                    'kategori'          => 'Pegunungan & Edukasi',
                    'lokasi'            => 'Karanganyar',
                    'provinsi'          => 'Jawa Tengah',
                    'jarak'             => '105 Km',
                    'durasi_perjalanan' => '2 Hari',
                    'benefit'           => 'Bus Pariwisata, Resort Villa, Outbound Team Building, Makan 4x, Dokumentasi',
                    'harga'             => 750000,
                    'foto'              => '/images/polling/wisata/wisata-4.jpg',
                ],
                [
                    'nama_destinasi'    => 'Kota Batu & Museum Angkut',
                    'kategori'          => 'Rekreasi Keluarga',
                    'lokasi'            => 'Batu, Malang',
                    'provinsi'          => 'Jawa Timur',
                    'jarak'             => '330 Km',
                    'durasi_perjalanan' => '3 Hari',
                    'benefit'           => 'Bus Eksekutif, Hotel Bintang 4, Tiket Jatim Park & Museum Angkut, Makan 6x',
                    'harga'             => 1350000,
                    'foto'              => '/images/polling/wisata/wisata-5.jpg',
                ],
                [
                    'nama_destinasi'    => 'Karimunjawa Island Hopping',
                    'kategori'          => 'Bahari',
                    'lokasi'            => 'Jepara',
                    'provinsi'          => 'Jawa Tengah',
                    'jarak'             => '195 Km',
                    'durasi_perjalanan' => '3 Hari',
                    'benefit'           => 'Kapal Cepat Express Bahari, Penginapan Pantai, Snorkeling & BBQ, Makan 6x',
                    'harga'             => 1600000,
                    'foto'              => '/images/polling/wisata/wisata-6.jpg',
                ],
            ],
            kaosList: [
                ['nama_desain' => 'Vonic Tech Blue', 'foto' => '/images/polling/kaos/kaos-3.jpg'],
                ['nama_desain' => 'DTEDI Adventure Olive', 'foto' => '/images/polling/kaos/kaos-4.jpg'],
                ['nama_desain' => 'UGM Classic Maroon', 'foto' => '/images/polling/kaos/kaos-5.jpg'],
            ]
        );

        // 4. Periode Polling 3: Draft
        $this->seedPeriode(
            nama: 'Raker & Gathering Awal Tahun 2027',
            tanggalMulai: $now->copy()->addMonth()->toDateString(),
            tanggalSelesai: $now->copy()->addMonth()->addDays(7)->toDateString(),
            status: 'draft',
            modeKelompok: 'digabung',
            createdBy: $admin?->id_user,
            config: [
                'description' => 'Rancangan polling untuk Rapat Kerja dan Gathering Awal Tahun 2027.',
                'start_time'  => '08:00',
                'end_time'    => '17:00',
                'peserta'     => [
                    'question'    => 'Konfirmasi kehadiran Raker:',
                    'description' => 'Khusus sivitas internal DTEDI SV UGM.',
                    'options'     => [
                        ['uid' => 1, 'label' => 'Hadir'],
                    ],
                ],
                'wisata'      => [
                    'question'    => 'Pilih lokasi Raker & Gathering:',
                    'description' => 'Lokasi dilengkapi ruang rapat dan area outbound.',
                ],
                'kaos'        => [
                    'question'               => 'Pilih desain seragam Raker:',
                    'description'            => 'Ukuran mengacu pada standar polo shirt.',
                    'chart_mode'             => 'manual',
                    'chart_image'            => null,
                    'allow_custom_user_size' => false,
                    'sizes'                  => ['S', 'M', 'L', 'XL', 'XXL'],
                    'chart'                  => array_intersect_key($defaultChart, array_flip(['S', 'M', 'L', 'XL', 'XXL'])),
                ],
            ],
            wisataList: [
                [
                    'nama_destinasi'    => 'Kaliurang Resort & Outbound',
                    'kategori'          => 'Resort & Meeting',
                    'lokasi'            => 'Sleman',
                    'provinsi'          => 'DI Yogyakarta',
                    'jarak'             => '28 Km',
                    'durasi_perjalanan' => '2 Hari',
                    'benefit'           => 'Ruang Rapat, Penginapan, Coffee Break, Makan 4x, Fasilitator Outbound',
                    'harga'             => 600000,
                    'foto'              => '/images/polling/wisata/wisata-7.jpg',
                ],
                [
                    'nama_destinasi'    => 'Kopeng Treetop & Merbabu View',
                    'kategori'          => 'Alam & Meeting',
                    'lokasi'            => 'Salatiga, Kab. Semarang',
                    'provinsi'          => 'Jawa Tengah',
                    'jarak'             => '75 Km',
                    'durasi_perjalanan' => '2 Hari',
                    'benefit'           => 'Transportasi Bus, Aula Rapat, Treetop Adventure, Makan 4x',
                    'harga'             => 720000,
                    'foto'              => '/images/polling/wisata/wisata-8.jpg',
                ],
            ],
            kaosList: [
                ['nama_desain' => 'Polo DTEDI Charcoal', 'foto' => '/images/polling/kaos/kaos-6.jpg'],
                ['nama_desain' => 'Polo SV UGM White', 'foto' => '/images/polling/kaos/kaos-7.jpg'],
            ]
        );

        // 5. Seed Partisipasi & DetailUkuranVote untuk Periode Selesai (semua sivitas aktif)
        $paketSelesai = $periodeSelesai->paketWisata()->get()->values();
        $kaosSelesai  = $periodeSelesai->desainKaos()->get()->values();

        foreach ($sivitasAktif as $idx => $user) {
            if ($paketSelesai->isEmpty() || $kaosSelesai->isEmpty()) {
                break;
            }

            $paket = $paketSelesai[$idx % $paketSelesai->count()];
            $kaos  = $kaosSelesai[$idx % $kaosSelesai->count()];
            $kel   = ($idx % 2 === 0) ? 'Sendiri' : 'Dengan Keluarga';

            $vote = Partisipasi::firstOrCreate(
                [
                    'id_user'    => $user->id_user,
                    'id_periode' => $periodeSelesai->id_periode,
                ],
                [
                    'id_paket'         => $paket->id_paket,
                    'id_kaos'          => $kaos->id_kaos,
                    'pilihan_kelompok' => $kel,
                    'waktu_submit'     => $now->copy()->subMonths(6)->addDays(2 + ($idx % 5)),
                ]
            );

            if ($vote->detailUkuran()->count() === 0) {
                $primarySize = $sizes[($idx + 1) % 5]; // S..XXL
                $vote->detailUkuran()->create([
                    'id_ukuran' => $ukuranMap[$primarySize]->id_ukuran,
                    'jumlah'    => 1,
                ]);
                if ($kel === 'Dengan Keluarga') {
                    $extraSize = $sizes[($idx + 2) % 4];
                    if ($extraSize === $primarySize) {
                        $extraSize = 'M';
                    }
                    if ($extraSize !== $primarySize) {
                        $vote->detailUkuran()->create([
                            'id_ukuran' => $ukuranMap[$extraSize]->id_ukuran,
                            'jumlah'    => 1,
                        ]);
                    }
                }
            }
        }

        // 6. Seed Partisipasi untuk Periode Aktif (sebagian sivitas sudah vote, sebagian belum)
        $paketAktif = $periodeAktif->paketWisata()->get()->values();
        $kaosAktif  = $periodeAktif->desainKaos()->get()->values();
        $votersAktif = $sivitasAktif->take(4);

        foreach ($votersAktif as $idx => $user) {
            if ($paketAktif->isEmpty() || $kaosAktif->isEmpty()) {
                break;
            }

            $paket = $paketAktif[$idx % $paketAktif->count()];
            $kaos  = $kaosAktif[$idx % $kaosAktif->count()];
            $kel   = ($idx % 2 === 0) ? 'Dengan Keluarga' : 'Sendiri';

            $vote = Partisipasi::firstOrCreate(
                [
                    'id_user'    => $user->id_user,
                    'id_periode' => $periodeAktif->id_periode,
                ],
                [
                    'id_paket'         => $paket->id_paket,
                    'id_kaos'          => $kaos->id_kaos,
                    'pilihan_kelompok' => $kel,
                    'waktu_submit'     => $now->copy()->subHours(12 - ($idx * 2)),
                ]
            );

            if ($vote->detailUkuran()->count() === 0) {
                $sizeKode = $sizes[($idx + 2) % 5];
                $vote->detailUkuran()->create([
                    'id_ukuran' => $ukuranMap[$sizeKode]->id_ukuran,
                    'jumlah'    => $kel === 'Dengan Keluarga' ? 2 : 1,
                ]);
            }
        }

        // 7. Seed Notifikasi awal (idempotent)
        if (Schema::hasTable('notifikasi') && Notifikasi::count() === 0) {
            foreach ($sivitasAktif as $user) {
                Notifikasi::kirim(
                    $user->id_user,
                    'Polling Baru Dibuka',
                    'Polling "' . $periodeAktif->nama_periode . '" telah dibuka. Segera berikan suara Anda sebelum periode berakhir.',
                    '/home'
                );
            }
            if ($admin) {
                Notifikasi::kirim(
                    $admin->id_user,
                    'Suara Baru Diterima',
                    $votersAktif->count() . ' sivitas telah mengirimkan suara pada "' . $periodeAktif->nama_periode . '".',
                    '/admin/polling/aktif'
                );
            }
        }

        // 8. Seed Admin Activity Log awal (idempotent)
        if ($admin && Schema::hasTable('admin_activity_logs') && AdminActivityLog::count() === 0) {
            AdminActivityLogger::log(
                'Post Polling',
                'Mempublikasikan polling aktif "' . $periodeAktif->nama_periode . '".',
                'Tersimpan',
                $admin
            );
            AdminActivityLogger::log(
                'Akhiri Polling',
                'Menyelesaikan dan mengarsipkan polling "' . $periodeSelesai->nama_periode . '".',
                'Tersimpan',
                $admin
            );
        }

        $this->command?->info('PollingSeeder: UkuranKaos, 3 PeriodePolling (Selesai, Aktif, Draft), PaketWisata, DesainKaos, Partisipasi, Notifikasi, dan ActivityLog berhasil disiapkan.');
    }

    private function seedPeriode(
        string $nama,
        string $tanggalMulai,
        string $tanggalSelesai,
        string $status,
        string $modeKelompok,
        ?int $createdBy,
        array $config,
        array $wisataList,
        array $kaosList
    ): PeriodePolling {
        $periode = PeriodePolling::firstOrCreate(
            ['nama_periode' => $nama],
            [
                'tanggal_mulai'   => $tanggalMulai,
                'tanggal_selesai' => $tanggalSelesai,
                'status'          => $status,
                'mode_kelompok'   => $modeKelompok,
                'config'          => $config,
                'created_by'      => $createdBy,
            ]
        );

        $hasProvinsi = Schema::hasColumn('paket_wisata', 'provinsi');
        $hasKategori = Schema::hasColumn('paket_wisata', 'kategori');
        $hasHidden   = Schema::hasColumn('paket_wisata', 'hidden_from_library');

        $paketIds = [];
        foreach ($wisataList as $w) {
            $payload = [
                'lokasi'            => $w['lokasi'],
                'jarak'             => $w['jarak'],
                'durasi_perjalanan' => $w['durasi_perjalanan'],
                'benefit'           => $w['benefit'],
                'harga'             => $w['harga'],
                'foto'              => $w['foto'] ?? null,
            ];
            if ($hasKategori) {
                $payload['kategori'] = $w['kategori'] ?? null;
            }
            if ($hasProvinsi) {
                $payload['provinsi'] = $w['provinsi'] ?? null;
            }
            if ($hasHidden) {
                $payload['hidden_from_library'] = false;
            }

            $paket = PaketWisata::updateOrCreate(
                ['nama_destinasi' => $w['nama_destinasi']],
                $payload
            );
            $paketIds[] = $paket->id_paket;
        }
        $periode->paketWisata()->syncWithoutDetaching($paketIds);

        $kaosIds = [];
        foreach ($kaosList as $k) {
            $kaos = DesainKaos::updateOrCreate(
                ['nama_desain' => $k['nama_desain']],
                ['foto' => $k['foto'] ?? null]
            );
            $kaosIds[] = $kaos->id_kaos;
        }
        $periode->desainKaos()->syncWithoutDetaching($kaosIds);

        return $periode;
    }
}
