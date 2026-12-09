# Software Requirements Specification
**for**
**VONIC — Sistem Informasi Pemilihan Destinasi Wisata Piknik (Voting Picnic)**

**Version 1.0 (Revised & Verified against Codebase)**
**Prepared by Kelompok 21**
- Anjalina Rizky Salsabila – 25/564490/SV/26833
- Putrie Araya Iswada – 25/557089/SV/26097
- Ruhana Faiz Restiyanti – 25/557718/SV/26223
- Kanaka Raina Ardany – 25/561058/SV/26507

**Universitas Gadjah Mada**
**Desember 2026**

---

## DAFTAR ISI

1. **Pendahuluan**
   - 1.1 Identitas Dokumen
   - 1.2 Pengesahan Dokumen
   - 1.3 Daftar Istilah
   - 1.4 Logo
   - 1.5 Latar Belakang
   - 1.6 Dokumen Scope
   - 1.7 System Overview
   - 1.8 Environment Overview
2. **Analisis Fitur**
   - 2.1 Analisis User
   - 2.2 Analisis Fitur
3. **Unified Modeling Language (UML)**
   - 3.1 Business Requirement
   - 3.2 Use Case Diagram
   - 3.3 Activity Diagram
4. **Functional Requirements**
   - 4.1 Modul User (Sivitas DTEDI)
   - 4.2 Modul Admin & Master Admin
5. **Rancangan Database**
   - 5.1 Entity Relationship Diagram (ERD)
   - 5.2 Penjelasan Entitas Utama & Tabel Pendukung
   - 5.3 Ringkasan Penjelasan Relasi
6. **Antarmuka Pengguna (User Interface & Acceptance Criteria)**
   - 6.1 Halaman Akses User
   - 6.2 Halaman Akses Admin & Master Admin
7. **Reference**

---

## 1. Pendahuluan

### 1.1 Identitas Dokumen

| Atribut | Keterangan |
| :--- | :--- |
| **Nama File** | SRS Modul VONIC |
| **No. Dokumen** | 1.0 |

### 1.2 Pengesahan Dokumen

Isi dokumen SRS (*Software Requirements Specification*) ini telah disusun, diterima, dipelajari, dan disahkan oleh nama-nama yang tercantum di bawah ini.

**Disusun Oleh:**

| Nama | Peran | Tanggal | Tanda Tangan | Catatan |
| :--- | :--- | :---: | :---: | :---: |
| Anjalina Rizky Salsabila | Project Manager | 00 Des 2026 | | |
| Kanaka Raina Ardany | Front-End Developer | 00 Des 2026 | | |
| Ruhana Faiz Restiyanti | Back-End Developer | 00 Des 2026 | | |
| Putrie Araya Iswada | UI/UX Designer | 00 Des 2026 | | |

**Diperiksa & Disetujui Oleh:**

| Nama | Peran | Tanggal | Tanda Tangan | Catatan |
| :--- | :--- | :---: | :---: | :---: |
| xxxxxx | Product Owner | 00 Des 2026 | | |
| Dzakiya Hakima Adila | Asisten Praktikum | 00 Des 2026 | | |

### 1.3 Daftar Istilah

Daftar istilah yang terdapat pada pengembangan sistem **VONIC** adalah sebagai berikut:

| Istilah | Definisi |
| :--- | :--- |
| **VONIC** | *Voting Picnic*, platform berbasis web untuk pemungutan suara destinasi wisata piknik, kelompok peserta, desain kaos, dan ukuran kaos bagi sivitas DTEDI SV UGM. |
| **DTEDI** | Departemen Teknik Elektro dan Informatika, Sekolah Vokasi, Universitas Gadjah Mada. |
| **Sivitas** | Pemilih resmi yang terdiri atas Dosen dan Tenaga Kependidikan (Tendik) DTEDI SV UGM. |
| **ERD** | *Entity-Relationship Diagram*, diagram visual untuk memodelkan struktur entitas dan relasi antar tabel pada basis data. |
| **Business Requirement** | Uraian proses bisnis yang berjalan pada aplikasi beserta peran (*role*) pengguna yang terlibat. |
| **Use Case Diagram** | Representasi visual fungsionalitas sistem yang menunjukkan interaksi antara aktor dengan fitur sistem. |
| **Activity Diagram** | Diagram visual yang menggambarkan alur aktivitas, percabangan keputusan, dan aliran kontrol dalam sistem. |
| **Functional Requirement** | Spesifikasi fungsi dan perilaku sistem yang harus dipenuhi untuk memenuhi kebutuhan pengguna dan bisnis. |
| **UI** | *User Interface*, antarmuka visual tempat pengguna berinteraksi langsung dengan sistem (tombol, formulir, kartu, tabel, navigasi). |
| **PK / FK** | *Primary Key* (pengidentifikasi unik baris tabel) dan *Foreign Key* (atribut penghubung ke Primary Key tabel lain). |
| **SSO / OAuth** | Mekanisme autentikasi tunggal menggunakan Google OAuth untuk memverifikasi akun email institusi `@mail.ugm.ac.id`. |
| **Sanctum** | Paket autentikasi API berbasis token pada Laravel yang digunakan untuk mengamankan endpoint API VONIC. |

### 1.4 Logo

`[Gambar 1.1 Logo VONIC]`

*Gambar 1.1 Logo VONIC*

### 1.5 Latar Belakang

Dalam pelaksanaan kegiatan piknik bersama dosen dan tenaga kependidikan (tendik) di lingkungan Departemen Teknik Elektro dan Informatika (DTEDI) Sekolah Vokasi UGM, diperlukan suatu mekanisme pengambilan keputusan kolektif yang praktis, transparan, dan terorganisir. Proses pemungutan suara secara manual sering kali menyulitkan rekapitulasi pilihan destinasi wisata, pengaturan kelompok peserta (dosen dan tendik), serta pendataan desain dan ukuran kaos peserta.

Oleh karena itu, dikembangkan **VONIC (Voting Picnic)** sebagai solusi digital berbasis web. Melalui VONIC, sivitas DTEDI dapat masuk menggunakan akun Google institusi UGM (`@mail.ugm.ac.id`), melihat informasi periode polling yang sedang berlangsung, serta memberikan suara satu kali secara aman untuk pilihan kelompok peserta, paket wisata, desain kaos, dan rincian ukuran kaos. Di sisi lain, Admin dan Master Admin memiliki panel terpisah untuk mengelola akun pemilih, membuat serta menjadwalkan periode polling, memantau perolehan suara secara langsung (*real-time*), mengekspor rekapitulasi ukuran kaos ke Excel, serta mengumumkan dan mengarsipkan hasil voting secara transparan.

### 1.6 Dokumen Scope

Dokumen ini menjelaskan spesifikasi teknis dan fungsional dari sistem **VONIC (Voting Picnic)** berbasis web. Ruang lingkup sistem mencakup autentikasi berbasis Google OAuth untuk User serta login email institusi dan kata sandi untuk Admin/Master Admin, alur voting 4 tahap dengan aturan satu kali suara per periode, manajemen periode polling (Draft, Terjadwal, Aktif, Selesai), manajemen akun sivitas (termasuk import CSV), manajemen akun admin oleh Master Admin, notifikasi, dan arsip hasil voting.

#### 1.6.1 Tim Pengembang (Developer)
Tim pengembang bertanggung jawab mengimplementasikan spesifikasi teknis ke dalam kode program pada sisi Front-End (Laravel Blade, Tailwind CSS, JavaScript, Vite) dan Back-End (Laravel, Sanctum, Socialite, MySQL). Fokus utama mencakup validasi domain `@mail.ugm.ac.id`, jaminan satu suara per pengguna per periode (`unique(id_user, id_periode)`), perhitungan status periode otomatis berbasis zona waktu `Asia/Jakarta` (WIB), pengelolaan galeri wisata/kaos, rekapitulasi & ekspor Excel, serta pencatatan log aktivitas admin.

#### 1.6.2 Tim UI/UX Designer
UI/UX Designer merancang alur interaksi dan desain *wireframe* hingga *high-fidelity* untuk seluruh halaman User (Login, Beranda, Voting 4 Tahap, Riwayat, Profil, Notifikasi) dan halaman Admin/Master Admin (Login, Dashboard, Tambah/Edit Polling, Polling Aktif, Polling Arsip, Akun Pengguna, Kelola Admin, Profil & Log Aktivitas, Notifikasi) agar navigasi mudah dipahami dan konsisten.

#### 1.6.3 Manajer Proyek (Project Manager)
Project Manager memastikan pengembangan berjalan sesuai jadwal, prioritas fitur, dan ruang lingkup dokumen ini, serta mengoordinasikan pembagian tugas antara UI/UX Designer, Front-End Developer, Back-End Developer, dan QA Tester.

#### 1.6.4 Pemangku Kepentingan (Stakeholder)
Stakeholder dari pihak DTEDI SV UGM menggunakan dokumen ini untuk memastikan bahwa sistem VONIC memenuhi kebutuhan pelaksanaan pemilihan destinasi wisata dan kaos piknik departemen, khususnya terkait keabsahan pemilih, keterpisahan/penggabungan suara dosen dan tendik, serta keakuratan rekapitulasi.

#### 1.6.5 Penguji (Quality Assurance / QA Testers)
Tim QA menyusun skenario dan kasus uji berdasarkan spesifikasi fungsional pada dokumen ini, mencakup pengujian autentikasi User & Admin, otorisasi Master Admin, validasi voting satu kali per periode, penutupan status periode sesuai jadwal WIB, pengelolaan akun pengguna, serta ekspor/impor data.

### 1.7 System Overview

Sistem VONIC dirancang sebagai aplikasi web terintegrasi dengan arsitektur *monolith* Laravel yang memisahkan rute antarmuka web (`routes/web.php`) dan rute REST API (`routes/api.php`) yang diamankan menggunakan Laravel Sanctum.

#### 1.7.1 Front-End Development
Antarmuka web VONIC dibangun menggunakan **Laravel Blade** sebagai *templating engine* yang dipadukan dengan:
- **HTML5 & Tailwind CSS (`^4.0.0`)**: Menyusun struktur halaman dan tata letak responsif untuk perangkat desktop maupun seluler.
- **JavaScript (ES Modules), `@hotwired/turbo` (`^8.0.23`), & Axios (`^1.11.0`)**: Mengelola interaktivitas formulir dinamis, alur voting 4 tahap, pemanggilan REST API dengan token Sanctum, dan navigasi cepat.
- **Flatpickr (`^4.6.13`)**: Komponen pemilih tanggal dan waktu pada konfigurasi jadwal polling admin.
- **Vite (`^8.4.0`) & Blade Icons (`blade-solar-icons`, `blade-fontawesome`)**: Pengemasan aset front-end dan ikon antarmuka.

#### 1.7.2 Back-End Development
Sisi server dikembangkan menggunakan **PHP (`^8.2`)** dan **Laravel Framework (`^13.17`)** dengan dukungan:
- **Autentikasi & Otorisasi**:
  - **User**: Login melalui Google OAuth (`Laravel Socialite ^5.33`), wajib menggunakan email `@mail.ugm.ac.id`, terdaftar pada tabel `users` dengan `role = 'user'`, serta berstatus `aktif`. Setelah berhasil, sistem menerbitkan token **Laravel Sanctum (`^4.0`)**.
  - **Admin & Master Admin**: Login melalui halaman khusus `/admin/login` menggunakan email institusi (`@mail.ugm.ac.id`) dan kata sandi, dilindungi oleh `AdminMiddleware` dan `MasterAdminMiddleware`.
- **Manajemen Periode Polling & Status Otomatis**:
  - Periode polling memiliki status basis data `draft`, `aktif`, dan `selesai`, serta status tampilan dinamis (`Draft`, `Terjadwal`, `Aktif`, `Selesai`) yang dievaluasi langsung berdasarkan waktu WIB (`Asia/Jakarta`) tanpa bergantung pada *cron job*.
  - Admin dapat mengatur `mode_kelompok` (`digabung` atau `dipisah` antara Dosen dan Tendik), daftar paket wisata beserta galeri foto, daftar desain kaos beserta galeri foto, size chart, dan ukuran kaos.
- **Pemungutan Suara & Rekapitulasi**:
  - Sistem menjamin setiap pengguna hanya dapat memilih satu kali pada satu periode polling (`unique(id_user, id_periode)`).
  - Rincian ukuran kaos dan jumlah per ukuran disimpan pada tabel `detail_ukuran_vote`.
  - Mendukung ekspor rekapitulasi kaos ke Excel dan impor akun pengguna via CSV menggunakan **`maatwebsite/excel` (`3.1.70`)**.

#### 1.7.3 Integrasi API
VONIC menyediakan endpoint REST API pada `routes/api.php`:
- **Endpoint Publik**: `GET /api/polling`, `GET /api/polling/{id}`, `GET /api/polling/{id}/pilihan`, `GET /api/polling/{id}/hasil`.
- **Endpoint Terautentikasi (`auth:sanctum`)**: `POST /api/logout`, `POST /api/polling/{id}/vote`, `GET /api/riwayat-voting`, `GET /api/profile`, `POST /api/profile`, serta manajemen notifikasi (`GET /api/notifikasi`, `POST /api/notifikasi/read-all`, `POST /api/notifikasi/bulk-delete`, `POST /api/notifikasi/{id}/read`, `DELETE /api/notifikasi/{id}`).

#### 1.7.4 Arsitektur Sistem
`[Gambar 1.2 Arsitektur Sistem VONIC]`

*Gambar 1.2 Arsitektur Sistem VONIC*

### 1.8 Environment Overview

#### 1.8.1 Development Environment

##### 1.8.1.1 Front-End
- **IDE**: Visual Studio Code
- **Templating & Styling**: Laravel Blade, Tailwind CSS `^4.0.0`, `@tailwindcss/vite`
- **Bundler & Library JS**: Vite `^8.4.0`, `@hotwired/turbo` `^8.0.23`, Axios `^1.11.0`, Flatpickr `^4.6.13`
- **Desain UI/UX**: Figma

##### 1.8.1.2 Back-End & Pengujian
- **Bahasa & Framework**: PHP `^8.2`, Laravel Framework `^13.17`
- **Basis Data**: MySQL / MariaDB (skema `vonicpad`) melalui Laragon
- **Autentikasi & Utilitas**: Laravel Sanctum `^4.0`, Laravel Socialite `^5.33`, Google API Client `^2.20`, Maatwebsite Excel `3.1.70`
- **Pengujian**: PHPUnit `^12.5.12` (`php artisan test`)
- **Version Control**: Git & GitHub

---

## 2. Analisis Fitur

### 2.1 Analisis User

Sistem VONIC memiliki tiga tingkat peran (*role*) pengguna:

#### 2.1.1 User (Sivitas DTEDI: Dosen & Tendik)
Pengguna akhir dengan `role = 'user'` dan kategori `dosen` atau `tendik` yang merupakan sivitas resmi DTEDI SV UGM. User dapat login menggunakan Google OAuth (`@mail.ugm.ac.id`), melihat beranda dan status polling, mengikuti voting satu kali pada periode aktif, melihat riwayat dan hasil pemilihan yang dipublikasikan, mengelola profil pribadi, serta membaca/menghapus notifikasi.

#### 2.1.2 Admin
Pengelola operasional dengan `role = 'admin'` yang login melalui `/admin/login`. Admin berwenang memantau dashboard, membuat/mengedit/menjadwalkan periode polling, memantau polling aktif, mengekspor rekap kaos ke Excel, mengakhiri & mengumumkan pemenang polling, mengelola arsip & publikasi hasil polling, mengelola akun pengguna (tambah, ubah, aktif/nonaktifkan, hapus, import CSV), mengelola profil admin & melihat log aktivitas, serta mengelola notifikasi admin.

#### 2.1.3 Master Admin
Pengguna dengan hak akses tertinggi (`role = 'master_admin'`). Selain memiliki seluruh kewenangan Admin, Master Admin memiliki akses eksklusif untuk **Kelola Akun Admin** (`/admin/kelola-admin`: menambah, mengubah, dan menghapus akun Admin) serta menghapus catatan log aktivitas admin (`/admin/profil/log/{id}`).

### 2.2 Analisis Fitur

#### 2.2.1 Fitur untuk User (Sivitas DTEDI)
1. **Autentikasi Google OAuth (`@mail.ugm.ac.id`)**: User masuk melalui tombol *Login dengan Google*. Sistem memvalidasi domain `@mail.ugm.ac.id`, memastikan email terdaftar dengan `role = 'user'` dan `status = 'aktif'`, lalu menerbitkan token Sanctum.
2. **Beranda (Home)**: Menampilkan kartu status Polling Aktif (hitung mundur batas waktu, status belum/sudah memilih, atau pengumuman hasil), daftar FAQ panduan sistem voting, serta ringkasan riwayat pemilihan.
3. **Voting 4 Tahap**:
   - **Tahap 1**: Memilih kelompok peserta (sesuai konfigurasi `mode_kelompok` dari polling aktif).
   - **Tahap 2**: Memilih paket wisata (menampilkan nama destinasi, lokasi, jarak, durasi perjalanan, biaya, benefit, dan galeri foto).
   - **Tahap 3**: Memilih desain kaos (beserta galeri foto & *size chart*) serta mengisi rincian ukuran kaos dan jumlah per ukuran.
   - **Tahap 4**: Meninjau rangkuman pilihan dan mengirim suara. Suara bersifat final (satu kali per periode polling).
4. **Riwayat & Hasil Voting**: Melihat daftar periode polling yang pernah diikuti beserta detail pilihan pribadi dan hasil pemenang periode yang telah selesai/dipublikasikan.
5. **Profil User**: Melihat dan memperbarui data profil akun sivitas.
6. **Notifikasi**: Melihat daftar notifikasi, menandai dibaca (satuan/semua), dan menghapus notifikasi (satuan/terpilih/semua).

#### 2.2.2 Fitur untuk Admin
1. **Login & Lupa Kata Sandi Admin**: Masuk di `/admin/login` menggunakan email `@mail.ugm.ac.id` dan kata sandi, serta fitur pemulihan kata sandi.
2. **Dashboard Admin**: Menampilkan ringkasan partisipasi suara (persentase, suara masuk, belum memilih), *countdown* sisa waktu & deadline WIB, aktivitas voting terbaru, dan hasil sementara per kategori.
3. **Tambah & Edit Polling**: Membuat polling baru atau mengedit draft/jadwal (nama periode, tanggal & jam mulai/selesai WIB, mode kelompok, paket wisata lengkap dengan hingga 3 foto galeri, desain kaos dengan galeri foto, serta daftar ukuran & *size chart*).
4. **Polling Aktif & Penutupan Otomatis**:
   - Memantau perolehan suara secara *real-time* (keseluruhan maupun terpisah per Dosen/Tendik sesuai `mode_kelompok`).
   - Melihat rekapitulasi ukuran kaos dan mengekspornya ke file Excel (`.xlsx`).
   - Penutupan waktu berjalan otomatis berdasarkan jadwal selesai WIB; Admin juga dapat mengakhiri polling lebih awal atau mengumumkan pemenang.
5. **Polling Arsip**: Melihat seluruh daftar periode polling (`Draft`, `Terjadwal`, `Aktif`, `Selesai`), membatalkan jadwal polling `Terjadwal`, mempublikasikan polling `Draft`, mengatur visibilitas hasil (`is_public`), dan menghapus polling berstatus `Draft` atau `Selesai`.
6. **Pengelolaan Akun Pengguna**: Menambah akun sivitas secara manual maupun via **Import CSV**, mengubah data dan status (`aktif`/`nonaktif`), memfilter berdasarkan kategori (Semua/Dosen/Tendik), unit kerja, atau status, serta menghapus akun.
7. **Profil Admin & Log Aktivitas**: Memperbarui nama, foto profil, dan kata sandi, serta memantau riwayat aktivitas admin (`admin_activity_logs`).
8. **Notifikasi Admin**: Menerima notifikasi suara baru masuk serta menandai/menghapus notifikasi.

#### 2.2.3 Fitur Khusus Master Admin
1. **Kelola Akun Admin**: Melihat daftar Admin dan Master Admin, mencari akun admin, menambah akun Admin baru (`@mail.ugm.ac.id`, kata sandi minimal 8 karakter), mengedit data/kata sandi Admin, dan menghapus akun Admin.
2. **Hapus Log Aktivitas**: Menghapus catatan log aktivitas admin tertentu dari sistem.

---

## 3. Unified Modeling Language (UML)

### 3.1 Business Requirement

#### 3.1.1 Aktor yang Terlibat
1. **User (Sivitas DTEDI — Dosen & Tendik)**: Aktor pemilih yang mengakses aplikasi web VONIC untuk memberikan suara pada periode polling aktif, melihat riwayat/hasil, mengelola profil, dan membaca notifikasi.
2. **Admin**: Aktor pengelola yang bertanggung jawab atas manajemen akun sivitas, pembuatan dan penjadwalan polling, pemantauan polling aktif, ekspor data kaos, pengumuman pemenang, serta pengarsipan hasil.
3. **Master Admin**: Aktor super-administrator yang mengelola hak akses/akun Admin dan pemeliharaan log aktivitas selain menjalankan fungsi Admin.

#### 3.1.2 Deskripsi Alur User

##### 3.1.2.1 Alur User (Sivitas DTEDI)
1. **Login dan Validasi Akses**: User membuka web VONIC, menekan tombol *Login dengan Google*, dan memilih akun `@mail.ugm.ac.id`. Sistem memvalidasi domain, keberadaan akun pada tabel `users` (`role = 'user'`), dan status `aktif`. Jika valid, sistem menerbitkan token Sanctum dan mengarahkan ke Beranda (`/home`).
2. **Melihat Beranda dan Status Polling**: User melihat informasi polling aktif (jika ada), hitung mundur waktu, status partisipasi (sudah/belum memilih), FAQ, dan ringkasan riwayat.
3. **Melakukan Voting (4 Tahap)**: Jika polling sedang `Aktif` dan User belum memilih, User membuka halaman `/voting`, menyelesaikan 4 tahap (kelompok peserta -> paket wisata -> desain & ukuran kaos -> konfirmasi akhir), lalu mengirimkan suara. Sistem menyimpan ke `partisipasi` dan `detail_ukuran_vote`, lalu mengirim notifikasi ke User dan Admin.
4. **Melihat Riwayat, Profil, dan Notifikasi**: User dapat membuka `/riwayat` untuk melihat suara yang pernah dikirim dan hasil polling yang telah dipublikasikan, `/profile` untuk memperbarui profil, serta `/notifikasi` untuk mengelola notifikasi.

##### 3.1.2.2 Alur Admin
1. **Login Admin**: Admin membuka `/admin/login` dan memasukkan email `@mail.ugm.ac.id` beserta kata sandi. Sistem memvalidasi kredensial dan peran (`admin` / `master_admin`) lalu mengarahkan ke `/admin/dashboard`.
2. **Mengelola Akun Pengguna**: Admin membuka `/admin/akun` untuk mendaftarkan sivitas DTEDI (manual atau import CSV), memperbarui unit kerja/kategori/status `aktif`/`nonaktif`, atau menghapus akun agar hanya sivitas terdaftar dan aktif yang dapat login via Google OAuth.
3. **Membuat dan Mengelola Polling**: Admin membuka `/admin/polling/create` untuk menyusun periode polling (jadwal WIB, mode kelompok, paket wisata, desain kaos, ukuran). Polling dapat disimpan sebagai `Draft` atau langsung dijadwalkan/diaktifkan (`Terjadwal`/`Aktif`).
4. **Memantau Polling Aktif & Mengumumkan Hasil**: Admin membuka `/admin/polling/aktif` untuk memantau partisipasi *real-time*, mengekspor rekap ukuran kaos ke Excel, serta mengakhiri/mengumumkan pemenang. Saat batas waktu WIB terlewati, status tampilan otomatis menjadi `Selesai` dan sistem API menolak pengisian suara baru.
5. **Mengelola Arsip & Publikasi**: Pada `/admin/polling/arsip`, Admin meninjau riwayat polling, mengatur publikasi hasil ke halaman publik/user (`is_public`), dan mengelola jadwal/penghapusan.

##### 3.1.2.3 Alur Master Admin
1. **Kelola Akun Admin**: Master Admin login melalui `/admin/login`, membuka menu `/admin/kelola-admin`, lalu dapat menambah akun Admin baru, mengedit data/kata sandi Admin, atau menghapus akun Admin.

#### 3.1.3 Data yang Terlibat
- Data Identitas & Akun (`users`, `admin_activity_logs`)
- Data Periode & Konfigurasi Polling (`periode_polling`, `periode_paket_wisata`, `periode_kaos`)
- Data Katalog Pilihan (`paket_wisata`, `galeri_paket_wisata`, `desain_kaos`, `galeri_desain_kaos`, `ukuran_kaos`)
- Data Partisipasi & Suara (`partisipasi`, `detail_ukuran_vote`)
- Data Notifikasi (`notifikasi`)

### 3.2 Use Case Diagram
`[Gambar 3.1 Use Case Diagram VONIC]`

*Gambar 3.1 Use Case Diagram VONIC*

### 3.3 Activity Diagram
- `[Gambar 3.2 Activity Diagram Login & Voting User]`
- `[Gambar 3.3 Activity Diagram Riwayat, Profil & Notifikasi User]`
- `[Gambar 3.4 Activity Diagram Login & Dashboard Admin]`
- `[Gambar 3.5 Activity Diagram Manajemen Polling (Tambah, Aktif, Arsip) Admin]`
- `[Gambar 3.6 Activity Diagram Manajemen Akun Pengguna & Kelola Admin]`

---

## 4. Functional Requirements

### 4.1 Modul User (Sivitas DTEDI)

| No | Menu / Fitur | User Story | Type | Test Case | Pre-Condition | Step Test Criteria | Expected Result |
| :---: | :--- | :--- | :---: | :--- | :--- | :--- | :--- |
| 1 | **Login User (Google OAuth)** | Sebagai sivitas DTEDI, saya ingin login menggunakan akun Google `@mail.ugm.ac.id` agar dapat mengakses sistem voting secara aman. | Positive | Login berhasil dengan akun DTEDI terdaftar | User berada di halaman login utama (`/`) | 1. Klik tombol *Login dengan Google*.<br>2. Pilih akun `@mail.ugm.ac.id` yang terdaftar (`role = 'user'`, `status = 'aktif'`). | Sistem menerbitkan token Sanctum dan mengarahkan User ke `/home`. |
| | | | Negative | Login ditolak (bukan domain UGM / belum terdaftar / nonaktif) | User berada di halaman login utama (`/`) | 1. Klik *Login dengan Google*.<br>2. Pilih akun non-`@mail.ugm.ac.id` atau akun belum terdaftar/berstatus `nonaktif`. | Sistem menolak akses, menampilkan pesan error sesuai kondisi, dan tetap di halaman login. |
| 2 | **Beranda (Home)** | Sebagai sivitas DTEDI, saya ingin melihat status polling aktif, FAQ, dan ringkasan riwayat pada Beranda. | Positive | Menampilkan kartu polling aktif & FAQ | User sudah login dan berada di `/home` | 1. Buka halaman `/home`. | Sistem menampilkan status polling aktif (*countdown*, status memilih), FAQ, dan ringkasan riwayat. |
| 3 | **Melakukan Voting** | Sebagai sivitas DTEDI, saya ingin memilih kelompok peserta, paket wisata, desain kaos, dan ukuran kaos pada periode aktif. | Positive | Pengiriman suara berhasil (1 kali per periode) | User login, terdapat polling berstatus `Aktif`, dan User belum memilih | 1. Buka `/voting`.<br>2. Pilih kelompok peserta, paket wisata, desain kaos, dan rincian ukuran kaos.<br>3. Konfirmasi pada tahap rangkuman dan klik *Kirim Suara*. | Sistem menyimpan data ke `partisipasi` & `detail_ukuran_vote`, mengirim notifikasi ke User & Admin, dan menampilkan status berhasil. |
| | | | Negative | Gagal mengirim suara ulang / periode sudah berakhir | User sudah pernah memilih pada periode tersebut atau waktu polling berakhir | 1. Coba kirim suara melalui `/api/polling/{id}/vote`. | Sistem menolak permintaan (`409` jika sudah memilih, `422` jika tidak aktif/berakhir) dan suara tidak berubah. |
| 4 | **Riwayat Voting** | Sebagai sivitas DTEDI, saya ingin melihat riwayat voting dan hasil polling yang telah dipublikasikan. | Positive | Menampilkan daftar riwayat & hasil | User sudah login | 1. Buka menu `/riwayat`. | Sistem menampilkan daftar partisipasi User dan hasil polling selesai yang dipublikasikan. |
| 5 | **Profil User** | Sebagai sivitas DTEDI, saya ingin melihat dan memperbarui data profil saya. | Positive | Pembaruan profil berhasil | User berada di `/profile` | 1. Ubah data profil yang tersedia.<br>2. Simpan perubahan. | Data profil berhasil diperbarui di basis data. |
| 6 | **Notifikasi User** | Sebagai sivitas DTEDI, saya ingin membaca dan mengelola notifikasi voting. | Positive | Tandai dibaca & hapus notifikasi | User berada di `/notifikasi` | 1. Klik tandai dibaca (satuan/semua) atau hapus notifikasi. | Status `is_read` diperbarui atau data notifikasi terhapus. |

### 4.2 Modul Admin & Master Admin

| No | Menu / Fitur | User Story | Type | Test Case | Pre-Condition | Step Test Criteria | Expected Result |
| :---: | :--- | :--- | :---: | :--- | :--- | :--- | :--- |
| 7 | **Login Admin** | Sebagai Admin/Master Admin, saya ingin login melalui URL khusus agar dapat mengakses panel manajemen. | Positive | Login Admin berhasil | Admin berada di `/admin/login` | 1. Masukkan email `@mail.ugm.ac.id` dan kata sandi yang valid.<br>2. Klik *Masuk*. | Sistem memvalidasi kredensial dan mengarahkan ke `/admin/dashboard`. |
| | | | Negative | Login Admin gagal | Admin berada di `/admin/login` | 1. Masukkan email/kata sandi salah atau bukan role admin. | Sistem menampilkan pesan kesalahan dan tetap di halaman login. |
| 8 | **Dashboard Admin** | Sebagai Admin, saya ingin melihat ringkasan partisipasi, sisa waktu, dan hasil sementara. | Positive | Menampilkan ringkasan dashboard | Admin sudah login | 1. Akses `/admin/dashboard`. | Sistem menampilkan panel partisipasi, *countdown* WIB, aktivitas terbaru, dan hasil sementara. |
| 9 | **Tambah / Edit Polling** | Sebagai Admin, saya ingin membuat atau mengubah periode polling beserta opsi wisata, desain kaos, dan ukuran. | Positive | Simpan/publikasikan polling berhasil | Admin berada di `/admin/polling/create` | 1. Isi nama periode, jadwal WIB, mode kelompok, paket wisata (foto, detail, benefit), desain kaos, dan ukuran.<br>2. Simpan sebagai Draft atau Aktif/Terjadwal. | Data tersimpan di `periode_polling`, `paket_wisata`, `desain_kaos`, tabel pivot, dan galeri. |
| | | | Negative | Validasi input gagal | Admin berada di `/admin/polling/create` | 1. Kirim formulir dengan data wajib kosong atau format tanggal/file tidak valid. | Sistem menolak penyimpanan dan menampilkan pesan validasi. |
| 10 | **Polling Aktif & Export Kaos** | Sebagai Admin, saya ingin memantau suara masuk, mengekspor rekap ukuran kaos, dan mengumumkan pemenang. | Positive | Rekap & export Excel berhasil | Terdapat polling aktif di `/admin/polling/aktif` | 1. Buka `/admin/polling/aktif`.<br>2. Klik *Export Kaos* atau *Umumkan Pemenang*. | Sistem mengunduh file Excel rekap ukuran kaos atau mempublikasikan pengumuman pemenang. |
| 11 | **Polling Arsip** | Sebagai Admin, saya ingin mengelola riwayat polling, membatalkan jadwal, dan mengatur publikasi hasil. | Positive | Kelola arsip & ubah visibilitas hasil | Admin berada di `/admin/polling/arsip` | 1. Pilih aksi publikasi/ubah akses hasil (`is_public`), batalkan jadwal (`Terjadwal`), atau hapus (`Draft`/`Selesai`). | Status polling atau `is_public` diperbarui sesuai aturan siklus hidup polling. |
| 12 | **Pengelolaan Akun Pengguna** | Sebagai Admin, saya ingin mengelola data sivitas (tambah manual, import CSV, ubah, aktif/nonaktif, hapus). | Positive | Tambah / import CSV / ubah akun berhasil | Admin berada di `/admin/akun` | 1. Tambah pengguna atau unggah CSV pada modal import.<br>2. Ubah status aktif/nonaktif atau hapus akun. | Data `users` (`role = 'user'`) tersimpan atau diperbarui sesuai aksi. |
| 13 | **Kelola Akun Admin (Master Admin)** | Sebagai Master Admin, saya ingin menambah, mengubah, dan menghapus akun Admin. | Positive | CRUD akun Admin berhasil | Login sebagai `master_admin`, berada di `/admin/kelola-admin` | 1. Tambah admin baru (`@mail.ugm.ac.id`, password min 8 karakter), edit, atau hapus admin. | Akun dengan `role = 'admin'` tersimpan/diperbarui/terhapus. |
| | | | Negative | Akses ditolak untuk Admin biasa | Login sebagai `admin` biasa | 1. Akses `/admin/kelola-admin`. | `MasterAdminMiddleware` menolak akses. |
| 14 | **Profil Admin & Log Aktivitas** | Sebagai Admin, saya ingin memperbarui profil/kata sandi dan melihat riwayat aktivitas admin. | Positive | Pembaruan profil & log aktivitas tampil | Admin berada di `/admin/profil` | 1. Ubah nama, foto, atau kata sandi dan simpan.<br>2. Tinjau daftar log aktivitas. | Profil diperbarui dan daftar `admin_activity_logs` ditampilkan (Master Admin dapat menghapus log). |

---

## 5. Rancangan Database

### 5.1 Entity Relationship Diagram (ERD)

`[Gambar 5.1 Entity Relationship Diagram (ERD) VONIC]`

*Gambar 5.1 Entity Relationship Diagram (ERD) VONIC*

Perancangan basis data VONIC (`vonicpad`) memodelkan entitas pengguna (`users`), periode polling (`periode_polling`), katalog paket wisata beserta galerinya (`paket_wisata`, `galeri_paket_wisata`), katalog desain kaos beserta galerinya (`desain_kaos`, `galeri_desain_kaos`), master ukuran kaos (`ukuran_kaos`), tabel penghubung periode (`periode_paket_wisata`, `periode_kaos`), pencatatan suara (`partisipasi`, `detail_ukuran_vote`), serta notifikasi dan log aktivitas (`notifikasi`, `admin_activity_logs`).

### 5.2 Penjelasan Entitas Utama & Tabel Pendukung

#### 5.2.1 `users`
| Nama Field | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id_user` | `bigint unsigned` | Primary Key |
| `nama` | `varchar(150)` | Nama lengkap pengguna |
| `nip` | `varchar(50)` (nullable, unique) | Nomor Induk Pegawai |
| `email` | `varchar(150)` (unique) | Email institusi (`@mail.ugm.ac.id`) |
| `password` | `varchar` (nullable) | Kata sandi terenkripsi (untuk Admin/Master Admin) |
| `pekerjaan` | `varchar(100)` (nullable) | Pekerjaan/jabatan pengguna |
| `unit_kerja` | `varchar(100)` (nullable) | Unit kerja / prodi di DTEDI |
| `no_telp` | `varchar(20)` (nullable) | Nomor telepon pengguna |
| `foto` | `varchar(255)` (nullable) | Path foto profil |
| `kategori` | `enum('dosen','tendik')` (nullable) | Kategori sivitas pemilih |
| `role` | `enum('master_admin','admin','user')` | Peran hak akses pengguna |
| `status` | `enum('aktif','nonaktif')` | Status keaktifan akun (default `aktif`) |
| `created_at` | `timestamp` | Waktu pembuatan akun |

#### 5.2.2 `periode_polling`
| Nama Field | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id_periode` | `bigint unsigned` | Primary Key |
| `nama_periode` | `varchar(100)` | Nama/judul periode polling |
| `tanggal_mulai` | `date` | Tanggal mulai polling |
| `tanggal_selesai` | `date` | Tanggal berakhir polling |
| `status` | `enum('draft','aktif','selesai')` | Status dasar periode polling |
| `is_public` | `boolean` | Status visibilitas hasil untuk publik/user |
| `mode_kelompok` | `varchar(255)` | Mode kelompok peserta (misal `digabung`, `dipisah`, atau label kustom) |
| `config` | `longText` / JSON (nullable) | Konfigurasi jam mulai/selesai, opsi kelompok, size chart, & hasil pengumuman |
| `created_by` | `bigint unsigned` | Foreign Key ke `users.id_user` |

#### 5.2.3 `paket_wisata`
| Nama Field | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id_paket` | `bigint unsigned` | Primary Key |
| `nama_destinasi` | `varchar(150)` | Nama destinasi wisata |
| `lokasi` | `varchar(150)` | Lokasi destinasi |
| `jarak` | `varchar(50)` (nullable) | Jarak perjalanan |
| `durasi_perjalanan` | `varchar(50)` (nullable) | Estimasi durasi perjalanan |
| `benefit` | `text` (nullable) | Daftar fasilitas / benefit paket wisata |
| `harga` | `integer` (nullable) | Estimasi biaya per paket |
| `foto` | `varchar(255)` (nullable) | Path foto utama destinasi |
| `hidden_from_library` | `boolean` | Penanda apakah disembunyikan dari pustaka pilihan |

#### 5.2.4 `galeri_paket_wisata`
| Nama Field | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id_galeri` | `bigint unsigned` | Primary Key |
| `id_paket` | `bigint unsigned` | Foreign Key ke `paket_wisata.id_paket` (cascade delete) |
| `foto` | `varchar(255)` | Path foto galeri destinasi |
| `created_at`, `updated_at` | `timestamp` | Waktu pencatatan |

#### 5.2.5 `desain_kaos`
| Nama Field | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id_kaos` | `bigint unsigned` | Primary Key |
| `nama_desain` | `varchar(100)` | Nama desain kaos |
| `foto` | `varchar(255)` (nullable) | Path foto utama desain kaos |

#### 5.2.6 `galeri_desain_kaos`
| Nama Field | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id_galeri` | `bigint unsigned` | Primary Key |
| `id_kaos` | `bigint unsigned` | Foreign Key ke `desain_kaos.id_kaos` (cascade delete) |
| `foto` | `varchar(255)` | Path foto galeri desain kaos |
| `created_at`, `updated_at` | `timestamp` | Waktu pencatatan |

#### 5.2.7 `ukuran_kaos`
| Nama Field | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id_ukuran` | `bigint unsigned` | Primary Key |
| `kode_ukuran` | `varchar(10)` (unique) | Kode ukuran kaos (misal S, M, L, XL, XXL) |

#### 5.2.8 `periode_paket_wisata` (Tabel Pivot)
| Nama Field | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id_periode` | `bigint unsigned` | Composite PK & FK ke `periode_polling.id_periode` |
| `id_paket` | `bigint unsigned` | Composite PK & FK ke `paket_wisata.id_paket` |

#### 5.2.9 `periode_kaos` (Tabel Pivot)
| Nama Field | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id_periode` | `bigint unsigned` | Composite PK & FK ke `periode_polling.id_periode` |
| `id_kaos` | `bigint unsigned` | Composite PK & FK ke `desain_kaos.id_kaos` |

#### 5.2.10 `partisipasi`
| Nama Field | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id_vote` | `bigint unsigned` | Primary Key |
| `id_user` | `bigint unsigned` | Foreign Key ke `users.id_user` (unique bersama `id_periode`) |
| `id_periode` | `bigint unsigned` | Foreign Key ke `periode_polling.id_periode` |
| `id_paket` | `bigint unsigned` | Foreign Key ke `paket_wisata.id_paket` |
| `id_kaos` | `bigint unsigned` | Foreign Key ke `desain_kaos.id_kaos` |
| `pilihan_kelompok` | `varchar(255)` (nullable) | Pilihan kelompok peserta yang dipilih user |
| `waktu_submit` | `timestamp` | Waktu pengiriman suara |

#### 5.2.11 `detail_ukuran_vote`
| Nama Field | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id_detail` | `bigint unsigned` | Primary Key |
| `id_vote` | `bigint unsigned` | Foreign Key ke `partisipasi.id_vote` (cascade delete) |
| `id_ukuran` | `bigint unsigned` | Foreign Key ke `ukuran_kaos.id_ukuran` |
| `jumlah` | `integer unsigned` | Jumlah kaos untuk ukuran terkait (default 1) |

#### 5.2.12 `notifikasi`
| Nama Field | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id_notifikasi` | `bigint unsigned` | Primary Key |
| `id_user` | `bigint unsigned` | Foreign Key ke `users.id_user` (cascade delete) |
| `judul` | `varchar(255)` | Judul notifikasi |
| `pesan` | `text` | Isi pesan notifikasi |
| `link` | `varchar(255)` (nullable) | Tautan tujuan saat notifikasi diklik |
| `is_read` | `boolean` | Status baca notifikasi (default `false`) |
| `created_at`, `updated_at` | `timestamp` | Waktu pencatatan |

#### 5.2.13 `admin_activity_logs`
| Nama Field | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id_log` | `bigint unsigned` | Primary Key |
| `id_user` | `bigint unsigned` (nullable) | ID Admin pelaku aktivitas |
| `admin_code`, `log_code` | `varchar` (nullable) | Kode identitas admin dan log |
| `admin_name`, `admin_email` | `varchar` | Nama dan email admin saat aktivitas terjadi |
| `action` | `varchar(100)` | Jenis aksi yang dilakukan |
| `description` | `text` | Deskripsi detail aktivitas |
| `status` | `varchar(30)` | Status aksi (default `Berhasil`) |
| `created_at` | `timestamp` | Waktu pencatatan log |

*(Tabel teknis bawaan Laravel juga tersedia: `personal_access_tokens` untuk Sanctum, `email_login_otps`, `password_reset_tokens`, `sessions`, `cache`, dan `jobs`.)*

### 5.3 Ringkasan Penjelasan Relasi

1. **Users ke Periode Polling (One-to-Many)**: Satu Admin/Master Admin dapat membuat banyak periode polling melalui atribut `created_by`.
2. **Periode Polling ke Paket Wisata (Many-to-Many)**: Dihubungkan melalui tabel pivot `periode_paket_wisata`.
3. **Periode Polling ke Desain Kaos (Many-to-Many)**: Dihubungkan melalui tabel pivot `periode_kaos`.
4. **Paket Wisata ke Galeri Paket Wisata (One-to-Many)** & **Desain Kaos ke Galeri Desain Kaos (One-to-Many)**: Setiap paket wisata atau desain kaos dapat memiliki lebih dari satu foto galeri.
5. **Users ke Partisipasi (One-to-Many)** & **Periode Polling ke Partisipasi (One-to-Many)**: Satu user hanya dapat memiliki maksimal satu baris `partisipasi` per `periode_polling` (dijamin oleh indeks unik `['id_user', 'id_periode']`).
6. **Paket Wisata & Desain Kaos ke Partisipasi (One-to-Many)**: Setiap baris partisipasi merujuk pada satu paket wisata (`id_paket`) dan satu desain kaos (`id_kaos`).
7. **Partisipasi ke Detail Ukuran Vote (One-to-Many)** & **Ukuran Kaos ke Detail Ukuran Vote (One-to-Many)**: Setiap partisipasi dapat memilih satu atau lebih ukuran kaos beserta jumlahnya melalui `detail_ukuran_vote` (unik per `['id_vote', 'id_ukuran']`).
8. **Users ke Notifikasi (One-to-Many)** & **Users ke Admin Activity Logs (One-to-Many)**: Setiap pengguna menerima notifikasi pribadi dan setiap aktivitas admin dicatat ke log aktivitas.

---

## 6. Antarmuka Pengguna (User Interface & Acceptance Criteria)

### 6.1 Halaman Akses User

#### 6.1.1 U-01 Login User (Landing Page)
**User Story: Masuk ke sistem menggunakan akun UGM**
Sebagai sivitas DTEDI, saya ingin melakukan login menggunakan akun Google institusi UGM agar saya dapat mengakses layanan voting piknik secara aman sesuai hak akses pengguna.

**Acceptance Criteria:**
1. User dapat mengakses halaman login pada halaman utama sistem (`/`).
2. Sistem menyediakan tombol login menggunakan Google SSO (*Login dengan Google*).
3. Sistem memvalidasi email wajib domain `@mail.ugm.ac.id`, terdaftar pada daftar Akun Pengguna (`role = 'user'`), dan berstatus `aktif`.
4. Sistem menampilkan pesan kesalahan apabila domain tidak valid, akun belum terdaftar, atau akun dinonaktifkan oleh Admin.
5. User yang berhasil login diarahkan ke halaman Beranda (`/home`).

**User Interface Login User:**
`[Gambar 6.1 Halaman Login User]`

*Gambar 6.1 Halaman Login User*

#### 6.1.2 U-02 Beranda (Home)
**User Story: Mengakses halaman beranda**
Sebagai sivitas DTEDI, saya ingin melihat informasi status polling terbaru, panduan FAQ, dan ringkasan riwayat pemilihan pada Beranda agar saya dapat mengetahui agenda voting yang sedang berlangsung maupun hasil sebelumnya.

**Acceptance Criteria:**
1. User dapat melihat kartu status Polling Aktif (hitung mundur waktu, status belum/sudah memilih, atau pengumuman hasil voting).
2. User dapat menekan tombol untuk mengikuti voting saat polling sedang `Aktif` dan belum memilih.
3. User dapat melihat daftar FAQ panduan penggunaan sistem voting.
4. User dapat melihat ringkasan riwayat pemilihan terbaru.

**User Interface Beranda:**
`[Gambar 6.2 Halaman Beranda User]`

*Gambar 6.2 Halaman Beranda User*

#### 6.1.3 U-03 Voting (Pilih Kelompok Peserta, Paket Wisata, Kaos, dan Konfirmasi)
**User Story: Mengikuti proses voting**
Sebagai sivitas DTEDI, saya ingin memilih opsi kelompok peserta, paket wisata, serta desain dan ukuran kaos pada halaman voting agar suara saya tercatat dalam pemilihan kegiatan piknik.

**Acceptance Criteria:**
1. User dapat mengakses halaman Voting (`/voting`) melalui menu navigasi atau tombol pada kartu Polling Aktif di Beranda.
2. Sistem menampilkan alur voting 4 tahap secara dinamis sesuai data polling aktif yang dibuat oleh Admin:
   - Tahap 1: Pemilihan kelompok peserta piknik.
   - Tahap 2: Pemilihan paket wisata beserta detail informasi dan galeri foto.
   - Tahap 3: Pemilihan desain kaos, *size chart*, dan rincian ukuran kaos beserta jumlahnya.
   - Tahap 4: Tampilan rangkuman pilihan untuk dikonfirmasi sebelum suara dikirim.
3. User hanya dapat mengirimkan suara satu kali pada setiap periode polling aktif (suara tidak dapat diubah setelah dikirim).

**User Interface Halaman Voting:**
- `[Gambar 6.3 Halaman Voting - Tahap 1 Pemilihan Kelompok]`
- `[Gambar 6.4 Halaman Voting - Tahap 2 Pemilihan Paket Wisata]`
- `[Gambar 6.5 Halaman Voting - Tahap 3 Pemilihan Desain & Ukuran Kaos]`
- `[Gambar 6.6 Halaman Voting - Tahap 4 Rangkuman & Konfirmasi]`

#### 6.1.4 U-04 Riwayat Voting
**User Story: Melihat riwayat pemilihan**
Sebagai sivitas DTEDI, saya ingin mengakses halaman riwayat pemilihan agar saya dapat melihat daftar periode voting yang telah selesai beserta hasil pemenangnya dan catatan pilihan saya.

**Acceptance Criteria:**
1. User dapat mengakses halaman Riwayat (`/riwayat`) melalui menu navigasi pada header.
2. Sistem menampilkan daftar periode polling yang telah selesai dan dipublikasikan oleh Admin.
3. User dapat melihat detail hasil voting dari setiap periode riwayat (pemenang paket wisata, desain kaos, dan rincian perolehan suara) serta riwayat pilihan pribadi.

**User Interface Riwayat Voting:**
`[Gambar 6.7 Halaman Riwayat Voting]`

*Gambar 6.7 Halaman Riwayat Voting*

#### 6.1.5 U-05 Profil User
**User Story: Mengelola profil pengguna**
Sebagai sivitas DTEDI, saya ingin mengakses halaman profil akun agar saya dapat melihat dan memperbarui informasi profil saya.

**Acceptance Criteria:**
1. User dapat mengakses halaman Profil (`/profile`) melalui menu profil pada header.
2. Sistem menampilkan informasi akun sivitas DTEDI yang sedang login.
3. User dapat memperbarui data profil yang tersedia dan menyimpannya ke sistem.

**User Interface Profil User:**
`[Gambar 6.8 Halaman Profil User]`

*Gambar 6.8 Halaman Profil User*

#### 6.1.6 U-06 Notifikasi User
**User Story: Mengakses halaman notifikasi**
Sebagai sivitas DTEDI, saya ingin melihat daftar notifikasi terkait konfirmasi suara maupun informasi voting pada halaman Notifikasi agar saya tidak melewatkan informasi penting.

**Acceptance Criteria:**
1. User dapat mengakses halaman Notifikasi (`/notifikasi`) melalui ikon/menu notifikasi.
2. Sistem menampilkan daftar notifikasi yang masuk beserta status baca (belum dibaca / sudah dibaca).
3. User dapat menandai notifikasi sebagai sudah dibaca (satuan maupun semua) serta menghapus notifikasi (satuan, terpilih, atau semua).

**User Interface Notifikasi User:**
`[Gambar 6.9 Halaman Notifikasi User]`

*Gambar 6.9 Halaman Notifikasi User*

---

### 6.2 Halaman Akses Admin & Master Admin

#### 6.2.1 A-01 Login Admin
**User Story: Masuk ke panel admin**
Sebagai Admin/Master Admin VONIC, saya ingin melakukan login menggunakan akun admin agar saya dapat mengakses dashboard manajemen secara aman.

**Acceptance Criteria:**
1. Admin dapat mengakses halaman login khusus melalui `/admin/login`.
2. Sistem menyediakan formulir input Email Institusi (`@mail.ugm.ac.id`) dan Kata Sandi.
3. Sistem memvalidasi kredensial dan hak akses (`admin` atau `master_admin`) sebelum mengarahkan ke Dashboard Admin.
4. Sistem menyediakan fitur *Lupa Kata Sandi* untuk pemulihan akses akun admin.

**User Interface Login Admin:**
`[Gambar 6.10 Halaman Login Admin]`

*Gambar 6.10 Halaman Login Admin*

#### 6.2.2 A-02 Dashboard Admin
**User Story: Memantau ringkasan sistem di dashboard**
Sebagai Admin VONIC, saya ingin mengakses halaman dashboard utama agar saya dapat melihat ringkasan pemungutan suara, sisa waktu polling, dan hasil sementara secara cepat.

**Acceptance Criteria:**
1. Sistem otomatis menampilkan halaman `/admin/dashboard` setelah Admin berhasil login.
2. Dashboard menyajikan panel **Ringkasan Pemungutan Suara** (persentase partisipasi, jumlah suara masuk, dan jumlah yang belum memilih).
3. Dashboard menyajikan panel **Waktu Tersisa** (*countdown* hari, jam, menit beserta jadwal deadline WIB).
4. Dashboard menyajikan panel **Aktivitas Terbaru** dan **Hasil Sementara** pilihan teratas di setiap kategori.

**User Interface Dashboard Admin:**
`[Gambar 6.11 Halaman Dashboard Admin]`

*Gambar 6.11 Halaman Dashboard Admin*

#### 6.2.3 A-03 Manajemen Polling (Tambah, Aktif, dan Arsip)
**User Story: Mengelola periode polling dan riwayat voting**
Sebagai Admin VONIC, saya ingin membuat, memantau, mengekspor rekap kaos, dan mengarsipkan periode polling agar proses pemilihan kegiatan piknik berjalan terstruktur.

**Acceptance Criteria:**
1. Admin dapat mengakses halaman **Tambah Polling** (`/admin/polling/create`) untuk menentukan nama periode, jadwal mulai & selesai (WIB), mode kelompok peserta, daftar paket wisata (foto galeri, detail, fasilitas), desain kaos (foto galeri), dan ukuran kaos beserta *size chart*.
2. Admin dapat mengakses halaman **Polling Aktif** (`/admin/polling/aktif`) untuk melihat jumlah partisipan, rekap suara per kategori (Dosen/Tendik atau digabung), rekap ukuran kaos, mengekspor rekap kaos ke Excel, serta mengumumkan pemenang.
3. Admin dapat mengakses halaman **Polling Arsip** (`/admin/polling/arsip`) untuk melihat riwayat seluruh polling, membatalkan jadwal (`Terjadwal`), mempublikasikan (`Draft`), mengatur akses visibilitas hasil (`is_public`), dan menghapus polling (`Draft`/`Selesai`).

**User Interface Manajemen Polling:**
- `[Gambar 6.12 Halaman Tambah/Edit Polling]`
- `[Gambar 6.13 Halaman Polling Aktif & Rekapitulasi]`
- `[Gambar 6.14 Halaman Polling Arsip]`

#### 6.2.4 A-04 Pengelolaan Akun Pengguna
**User Story: Mengelola data akun sivitas DTEDI**
Sebagai Admin VONIC, saya ingin mengelola data akun sivitas DTEDI agar hanya pengguna yang terdaftar dan aktif yang dapat mengikuti voting.

**Acceptance Criteria:**
1. Admin dapat mengakses halaman **Akun Pengguna** (`/admin/akun`) melalui sidebar admin.
2. Admin dapat memfilter daftar akun berdasarkan kategori (Semua/Dosen/Tendik), unit kerja, status (`Aktif`/`Nonaktif`), maupun pencarian nama/email/telepon.
3. Admin dapat menambahkan akun pengguna baru secara manual maupun melalui fitur **Import CSV**.
4. Admin dapat mengubah data akun (termasuk status `Aktif`/`Nonaktif`) dan menghapus akun pengguna.

**User Interface Pengelolaan Akun Pengguna:**
`[Gambar 6.15 Halaman Pengelolaan Akun Pengguna]`

*Gambar 6.15 Halaman Pengelolaan Akun Pengguna*

#### 6.2.5 A-05 Profil Admin & Log Aktivitas
**User Story: Mengelola profil dan memantau log aktivitas admin**
Sebagai Admin VONIC, saya ingin mengakses halaman profil akun agar saya dapat memperbarui data diri, foto profil, dan kata sandi, serta memantau riwayat aktivitas akun.

**Acceptance Criteria:**
1. Admin dapat mengakses halaman **Profil Admin** (`/admin/profil`) melalui menu profil pada header.
2. Admin dapat memperbarui nama, foto profil, dan kata sandi akun.
3. Admin dapat melihat riwayat log aktivitas pada halaman profil (Master Admin memiliki hak hapus log aktivitas).

**User Interface Profil Admin:**
`[Gambar 6.16 Halaman Profil Admin]`

*Gambar 6.16 Halaman Profil Admin*

#### 6.2.6 A-06 Kelola Akun Admin (Khusus Master Admin)
**User Story: Mengelola akun Admin sistem**
Sebagai Master Admin VONIC, saya ingin mengelola daftar akun Admin agar hak akses pengelolaan polling hanya dimiliki oleh pihak yang berwenang.

**Acceptance Criteria:**
1. Master Admin dapat mengakses halaman **Kelola Akun Admin** (`/admin/kelola-admin`).
2. Sistem menampilkan daftar seluruh akun `master_admin` dan `admin` serta fitur pencarian.
3. Master Admin dapat menambahkan akun Admin baru (`@mail.ugm.ac.id`, kata sandi minimal 8 karakter), mengubah data/kata sandi Admin, dan menghapus akun Admin.
4. Akses ke menu ini ditolak untuk Admin biasa (`role = 'admin'`).

**User Interface Kelola Akun Admin:**
`[Gambar 6.17 Halaman Kelola Akun Admin (Master Admin)]`

*Gambar 6.17 Halaman Kelola Akun Admin (Master Admin)*

---

## 7. Reference

| Document | Version | Link |
| :--- | :---: | :--- |
| Figma UI/UX | 1.0 | [UI](https://www.figma.com/design/g9cQKH86tyM6CceKV6wyMx/UI-Kelompok-21?node-id=0-1&t=Ea6VXrRnbsxm2isJ-1) dan [UX](https://www.figma.com/board/LYr1eAgmRfM5z8jTkOaa4J/UX-Kelompok-21?node-id=35-2033&t=d3jVCkMG4JzSzEAp-1) |
| Dokumen MVP | 1.0 | [MVP](https://docs.google.com/document/d/1KSj3Vn56_ImJcRt070e_sa7RxtkYlwhT/edit?usp=drive_link&ouid=114311645978978553931&rtpof=true&sd=true) |
| Project Timeline | 1.0 | [Google Sheets](https://docs.google.com/spreadsheets/d/17zvcr0UdEeLlNrFEEpaWh0Wxz7fIXR-44VO9xkbeA2U/edit?usp=drive_link) |
| Repository GitHub FE | 1.0 | [GitHub FE](https://github.com/RanaA08) |
| Repository GitHub BE | 1.0 | [GitHub BE](https://github.com/Ruhana08/pad_vonic.git) |
| Weekly Report | 1.0 | [Google Drive](https://drive.google.com/drive/folders/1py26xBSG76afpV40zZrbVKME0wgKsYuV?usp=drive_link) |
