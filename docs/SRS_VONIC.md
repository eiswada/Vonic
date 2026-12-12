# Software Requirements Specification (SRS)
## Sistem Informasi Pemilihan Wisata & Kaos Karyawan (VONIC Web)

| Atribut Dokumen | Keterangan |
| :--- | :--- |
| **Nama Perangkat Lunak** | VONIC (Voting & Pemilihan Paket Wisata serta Kaos Karyawan) |
| **Instansi / Pemilik Proyek** | Departemen Teknik Elektro dan Informatika (DTEDI), Sekolah Vokasi UGM |
| **Standar Acuan** | ISO/IEC/IEEE 29148:2018 (*Systems and software engineering — Life cycle processes — Requirements engineering*) |
| **ID Dokumen** | `SRS-VONIC-WEB-2026` |
| **Versi Dokumen** | 1.1 |
| **Tanggal Rilis** | 12 Desember 2026 |
| **Lingkungan Produksi** | `https://vonic-navy.vercel.app` (Vercel Container + Neon PostgreSQL) |
| **Status Dokumen** | Final — Siap Pengujian Kelengkapan & Kebenaran |

---

## Daftar Isi

1. [Pendahuluan](#1-pendahuluan)
2. [Deskripsi Umum](#2-deskripsi-umum)
3. [Kebutuhan Fungsional](#3-kebutuhan-fungsional)
4. [Kebutuhan Non-Fungsional](#4-kebutuhan-non-fungsional)
5. [Kebutuhan Antarmuka Eksternal](#5-kebutuhan-antarmuka-eksternal)
6. [Kebutuhan Lainnya](#6-kebutuhan-lainnya)
7. [Verifikasi dan Validasi](#7-verifikasi-dan-validasi)
8. [Lampiran](#8-lampiran)
9. [Indeks](#9-indeks)

---

## Daftar Gambar

Daftar ini memetakan seluruh diagram teknis dan tangkapan layar antarmuka (*Hi-Fi UI*) pada dokumen. Diagram teknis telah disediakan dalam format **Mermaid** di dalam dokumen dan dapat dirender menjadi gambar, sedangkan tangkapan layar Hi-Fi disediakan ruang kosong (*placeholder*) untuk disisipkan.

| Kode Gambar | Judul Gambar | Bagian | Jenis & Isi yang Harus Disisipkan |
| :--- | :--- | :--- | :--- |
| **Gambar 2.1** | Diagram Konteks (*Context Diagram*) Sistem VONIC Web | [2.1](#21-perspektif-sistem-atau-produk) | Diagram aliran data antara Sivitas, Admin, Master Admin, Sistem VONIC Web, Google OAuth, Neon PostgreSQL, dan Server SMTP *(kode Mermaid tersedia)*. |
| **Gambar 5.1** | Antarmuka Hi-Fi Portal Sivitas (Login & Beranda) | [5.1](#51-antarmuka-pengguna-user-interfaces) | Tangkapan layar Hi-Fi halaman `/user-login` dan `/home`. |
| **Gambar 5.2** | Antarmuka Hi-Fi Portal Sivitas (Voting, Riwayat, & Profil) | [5.1](#51-antarmuka-pengguna-user-interfaces) | Tangkapan layar Hi-Fi halaman `/voting`, `/riwayat`, dan `/profile`. |
| **Gambar 5.3** | Antarmuka Hi-Fi Panel Admin (Dashboard & Kelola Polling) | [5.1](#51-antarmuka-pengguna-user-interfaces) | Tangkapan layar Hi-Fi halaman `/admin/dashboard`, `/admin/polling/create`, `/admin/polling/aktif`, dan `/admin/polling/arsip`. |
| **Gambar 5.4** | Antarmuka Hi-Fi Panel Admin (Kelola Akun, Kelola Admin, & Profil) | [5.1](#51-antarmuka-pengguna-user-interfaces) | Tangkapan layar Hi-Fi halaman `/admin/akun` (filter & pill status `Blokir`), `/admin/kelola-admin`, dan `/admin/profil`. |
| **Gambar 8.1** | Diagram Arsitektur Deployment VONIC Web | [8.4](#84-lampiran-d-diagram-pendukung) | Diagram arsitektur container FrankenPHP di Vercel, koneksi SSL ke Neon PostgreSQL, Google OAuth, dan SMTP *(kode Mermaid tersedia)*. |
| **Gambar 8.2** | *Use Case Diagram* Sistem VONIC Web | [8.4](#84-lampiran-d-diagram-pendukung) | Diagram Use Case yang memetakan interaksi aktor Sivitas, Admin, Master Admin, dan Sistem Penjadwal *(kode Mermaid tersedia)*. |
| **Gambar 8.3** | *Entity Relationship Diagram* (ERD) Basis Data VONIC | [8.4](#84-lampiran-d-diagram-pendukung) | ERD 13 tabel inti basis data PostgreSQL beserta relasi kunci utama dan kunci tamu *(kode Mermaid tersedia)*. |
| **Gambar 8.4** | *Sequence Diagram* — Autentikasi Sivitas, Penegakan `EnsureUserAktif`, & Notifikasi Login | [8.4](#84-lampiran-d-diagram-pendukung) | Diagram sekuens alur Google OAuth, pengecekan status `aktif`/`nonaktif`/`blokir`, pencabutan token, email login, dan lonceng admin *(kode Mermaid tersedia)*. |
| **Gambar 8.5** | *Sequence Diagram* — Login Admin, `must_change_password`, & Pembaruan Profil | [8.4](#84-lampiran-d-diagram-pendukung) | Diagram sekuens alur login admin, pengalihan wajib ganti kata sandi oleh `AdminMiddleware`, dan validasi `current_password` *(kode Mermaid tersedia)*. |
| **Gambar 8.6** | *Sequence Diagram* — Pelaksanaan Voting & Pencatatan Suara Sivitas | [8.4](#84-lampiran-d-diagram-pendukung) | Diagram sekuens pemilihan paket wisata & ukuran kaos melalui `POST /api/polling/{id}/vote` hingga pengiriman notifikasi *(kode Mermaid tersedia)*. |
| **Gambar 8.7** | *Class Diagram* Model Inti & Layanan Sistem VONIC | [8.4](#84-lampiran-d-diagram-pendukung) | Diagram kelas model Eloquent (`User`, `PeriodePolling`, `Partisipasi`, `Notifikasi`, dll.) beserta atribut dan metode utama *(kode Mermaid tersedia)*. |
| **Gambar 8.8** | *State Diagram* Siklus Hidup Periode Polling | [8.4](#84-lampiran-d-diagram-pendukung) | Diagram transisi status `Draft` → `Terjadwal` → `Aktif` → `Selesai` berdasarkan waktu `Asia/Jakarta` *(kode Mermaid tersedia)*. |

---

## 1. Pendahuluan

### 1.1 Tujuan (*Purpose*)
Dokumen *Software Requirements Specification* (SRS) ini disusun sebagai kontrak spesifikasi resmi dan acuan tunggal (*single source of truth*) untuk perancangan, implementasi, pengujian, dan serah terima aplikasi web **VONIC** (*Voting & Pemilihan Paket Wisata serta Kaos Karyawan*) milik Departemen Teknik Elektro dan Informatika (DTEDI), Sekolah Vokasi UGM.

Dokumen ini mematuhi standar **ISO/IEC/IEEE 29148:2018**, membedakan tingkat kebutuhan pemangku kepentingan (*Stakeholder Requirements*, `STR-xxx`) dan kebutuhan perangkat lunak (`FR-xxx`, `NFR-xxx`), serta menggunakan aturan kata kunci presisi:
- **Harus (*Shall*)**: Menyatakan kebutuhan wajib yang mutlak dipenuhi dan diuji untuk penerimaan sistem.
- **Sebaiknya (*Should*)**: Menyatakan kebutuhan yang sangat dianjurkan, dengan deviasi hanya diizinkan atas persetujuan tertulis pemangku kepentingan.
- **Dapat (*May*)**: Menyatakan kapabilitas opsional yang diizinkan namun tidak wajib diuji sebagai syarat kelulusan rilis.

### 1.2 Ruang Lingkup (*Scope*)
**Dalam Ruang Lingkup (*In-Scope*):**
1. **Portal Sivitas Berbasis Web**: Halaman `/user-login`, `/home`, `/voting`, `/riwayat`, `/profile`, dan `/notifikasi` untuk pemilih resmi DTEDI SV UGM (`role = user`, kategori `dosen` atau `tendik`).
2. **REST API Internal (`/api/*`)**: Endpoint backend berbasis Laravel Sanctum yang dikonsumsi secara langsung oleh Portal Sivitas melalui `fetch` HTTP serta endpoint `/api/login` untuk klien terautentikasi.
3. **Panel Administrasi Berbasis Web (`/admin/*`)**: Dashboard statistik, pembuatan dan penjadwalan polling, pengelolaan paket wisata dan desain/ukuran kaos, pemantauan polling aktif, pengumuman pemenang, ekspor rekap kaos, arsip polling, pengelolaan akun sivitas (termasuk status `aktif`, `nonaktif`, dan `blokir`), pengelolaan akun admin khusus Master Admin, profil admin, dan pusat notifikasi.
4. **Otomasi & Keamanan**: Autentikasi Google OAuth UGM (`@mail.ugm.ac.id`), autentikasi email/kata sandi admin, penegakan `must_change_password`, kebijakan kata sandi seragam `User::passwordRules()`, reset kata sandi via SMTP port `587`, notifikasi email login (`LoginNotificationMail`), notifikasi lonceng in-app, serta perintah terjadwal `notif:polling-reminder`.

**Di Luar Ruang Lingkup (*Out-of-Scope*):**
1. Aplikasi mobile native (Android/iOS) dan distribusinya di Play Store / App Store.
2. Modul pembayaran, penganggaran, atau pemesanan pihak ketiga kepada vendor wisata dan konveksi kaos.
3. Integrasi langsung dengan sistem kepegawaian SIMASTER/SSO pusat UGM di luar layanan Google OAuth domain `@mail.ugm.ac.id`.

### 1.3 Audiens yang Dituju dan Penggunaan Dokumen (*Intended Audience and Document Use*)
| Peran | Cara Penggunaan Dokumen |
| :--- | :--- |
| **Project Manager / Klien (DTEDI SV UGM)** | Memvalidasi kesesuaian tujuan bisnis (`BG-xx`), menyetujui ruang lingkup (`1.2`), dan menandatangani kriteria penerimaan (`7.2`). |
| **Business Analyst** | Memastikan seluruh kebutuhan pemangku kepentingan (`STR-xx`) diterjemahkan menjadi kebutuhan fungsional (`FR-xxx`) tanpa ambiguitas. |
| **Developer** | Menggunakan rincian input, pemrosesan, output, batasan, dan skema data (`3`, `5`, `6.4`) sebagai spesifikasi teknis implementasi kode. |
| **QA / Tester** | Menggunakan metrik terukur pada `FR-xxx`, `NFR-xxx`, `7.1`, dan Matriks Keterlacakan (`8.3`) untuk menyusun dan mengeksekusi kasus uji (`TC-xx`). |

### 1.4 Referensi (*References*)
1. ISO/IEC/IEEE 29148:2018 — *Systems and software engineering — Life cycle processes — Requirements engineering*.
2. Dokumentasi Resmi Laravel 12 — *Authentication, Sanctum, Validation, Mail, Eloquent ORM* (`https://laravel.com/docs`).
3. Dokumentasi Laravel Socialite — *Google OAuth 2.0 Driver*.
4. Dokumentasi Neon Serverless PostgreSQL & Vercel Container (`FrankenPHP` + `Caddy`).
5. Repositori Resmi Aplikasi Web VONIC (`https://github.com/eiswada/Vonic.git`).

### 1.5 Definisi, Akronim, dan Singkatan (*Definitions, Acronyms, and Abbreviations*)
| Akronim / Istilah | Kepanjangan / Definisi |
| :--- | :--- |
| **VONIC** | Sistem Informasi Pemilihan Paket Wisata dan Kaos Karyawan DTEDI SV UGM. |
| **DTEDI** | Departemen Teknik Elektro dan Informatika, Sekolah Vokasi Universitas Gadjah Mada. |
| **BG / STR** | *Business Goal* (Tujuan Bisnis) / *Stakeholder Requirement* (Kebutuhan Pemangku Kepentingan). |
| **FR / NFR** | *Functional Requirement* (Kebutuhan Fungsional) / *Non-Functional Requirement* (Kebutuhan Non-Fungsional). |
| **SSO / OAuth 2.0** | *Single Sign-On* / protokol otorisasi terbuka menggunakan akun Google `@mail.ugm.ac.id`. |
| **Sanctum** | Sistem autentikasi token API pada Laravel (`Bearer Token`) untuk endpoint `/api/*`. |
| **SMTP** | *Simple Mail Transfer Protocol*, protokol pengiriman email keluar melalui port `587` (STARTTLS). |
| **RBAC** | *Role-Based Access Control*, pembatasan hak akses berdasarkan peran (`user`, `admin`, `master_admin`). |
| **WIB** | Waktu Indonesia Bagian Barat (`Asia/Jakarta`, UTC+7). |

### 1.6 Ikhtisar Dokumen (*Document Overview*)
Bagian 1 menetapkan konteks dan aturan bahasa spesifikasi. Bagian 2 memaparkan tujuan bisnis, kebutuhan pemangku kepentingan, gambaran produk, profil pengguna, batasan, dan lingkungan operasional. Bagian 3 menjabarkan kebutuhan fungsional terstruktur (`FR-001`–`FR-009`). Bagian 4 menetapkan kebutuhan non-fungsional terukur (`NFR-001`–`NFR-007`). Bagian 5 merinci antarmuka pengguna, perangkat keras, perangkat lunak, dan komunikasi. Bagian 6 mencakup aspek regulasi, deployment, lokalisasi, dan skema data. Bagian 7 menetapkan metode verifikasi dan kriteria penerimaan. Bagian 8 menyediakan glosarium, skenario use case, matriks keterlacakan, dan diagram pendukung. Bagian 9 menyajikan indeks istilah.

---

## 2. Deskripsi Umum

### 2.1 Perspektif Sistem atau Produk (*System or Product Perspective*)
VONIC Web adalah sistem perangkat lunak mandiri (*standalone*) yang menggantikan proses pemilihan manual menjadi sistem pemilihan daring terpusat di DTEDI SV UGM. Sistem ini mengintegrasikan antarmuka web Sivitas (yang berkomunikasi dengan REST API `/api/*` via token Sanctum) dan Panel Admin (berbasis sesi web Laravel) di atas satu basis data **Neon PostgreSQL**.

#### Tujuan Bisnis & Kebutuhan Pemangku Kepentingan (*Business Goals & Stakeholder Requirements*)
| ID Tujuan Bisnis | Deskripsi Tujuan Bisnis | ID Kebutuhan Pemangku Kepentingan | Deskripsi Kebutuhan Pemangku Kepentingan |
| :--- | :--- | :--- | :--- |
| **BG-01** | Menjamin hanya sivitas DTEDI UGM berstatus aktif yang dapat berpartisipasi dalam pemilihan. | **STR-01** | Sistem harus membatasi akses login pada domain `@mail.ugm.ac.id` yang terdaftar dan berstatus `aktif`, serta menolak akun `nonaktif` atau `blokir`. |
| **BG-02** | Menegakkan integritas satu pemilih satu suara (*one person, one vote*). | **STR-02** | Sistem harus memastikan setiap sivitas hanya dapat memberikan satu suara per periode polling aktif. |
| **BG-03** | Menyediakan pengelolaan polling, kandidat wisata, kaos, dan rekap hasil secara terpusat. | **STR-03** | Admin harus dapat membuat, menjadwalkan, memantau, mengumumkan pemenang, mengekspor rekap kaos, dan mengarsipkan polling. |
| **BG-04** | Memastikan keamanan tata kelola akun admin dan akuntabilitas perubahan data. | **STR-04** | Master Admin harus memiliki kontrol eksklusif atas akun Admin, penegakan kata sandi kuat, wajib ubah sandi awal, dan pencatatan log aktivitas. |
| **BG-05** | Menjaga partisipasi pemilih dan kesadaran keamanan login secara tepat waktu. | **STR-05** | Sistem harus mengirim pengingat H-1 ke pemilih aktif, menutup polling tepat waktu, serta mengirim notifikasi login (email & lonceng). |

```mermaid
flowchart LR
    Sivitas["Sivitas (Dosen / Tendik)"] -->|"HTTPS (Google SSO & Voting)"| Vonic["Sistem VONIC Web\n(Laravel 12 + REST API)"]
    Admin["Admin Operasional"] -->|"HTTPS (Sesi Web)"| Vonic
    Master["Master Admin"] -->|"HTTPS (Sesi Web + Kelola Admin)"| Vonic
    Vonic <-->|"OAuth 2.0 (@mail.ugm.ac.id)"| Google["Google OAuth Server"]
    Vonic <-->|"TCP/5432 SSL (PDO PgSQL)"| Neon[("Neon Serverless PostgreSQL")]
    Vonic -->|"TCP/587 STARTTLS (SMTP)"| SMTP["Server SMTP\n(Gmail / Mailtrap)"]
```

> **[RUANG KOSONG GAMBAR 2.1 — OPSIONAL JIKA MERMAID DIRENDER TERPISAH]**
> *Gambar 2.1 — Diagram Konteks (Context Diagram) Sistem VONIC Web.*

### 2.2 Fungsi Sistem atau Produk (*System or Product Functions*)
1. **Autentikasi & Otorisasi Berlapis**: Google OAuth `@mail.ugm.ac.id` untuk sivitas, autentikasi kredensial untuk admin, middleware `EnsureUserAktif`, `AdminMiddleware`, dan `MasterAdminMiddleware`.
2. **Manajemen Akun Sivitas & Status Blokir**: CRUD data sivitas, impor CSV, filter/edit status `Aktif`, `Nonaktif`, dan `Blokir`, serta pencabutan token Sanctum otomatis.
3. **Manajemen Admin & Kebijakan Kata Sandi**: Pengelolaan akun admin khusus Master Admin, aturan kata sandi seragam `User::passwordRules()`, kewajiban ganti kata sandi pertama (`must_change_password`), validasi `current_password` di profil, dan reset kata sandi via SMTP.
4. **Siklus Hidup Polling**: Pembuatan periode polling (`Draft`, `Terjadwal`, `Aktif`, `Selesai`), pengelolaan paket wisata & galeri, desain & ukuran kaos, pemantauan real-time, pengumuman hasil, ekspor data kaos, dan arsip publik/privat.
5. **Pelaksanaan Voting**: Pemilihan paket wisata dan rincian ukuran kaos oleh sivitas serta pencatatan riwayat partisipasi.
6. **Notifikasi Ganda & Penjadwal**: Notifikasi email login (`LoginNotificationMail`), notifikasi lonceng in-app, serta command `notif:polling-reminder` untuk pengingat H-1 dan penutupan polling berdasarkan jam selesai.

### 2.3 Karakteristik Pengguna (*User Characteristics*)
| Peran (`users.role`) | Deskripsi Pengguna | Kompetensi Teknis | Hak Akses Utama |
| :--- | :--- | :--- | :--- |
| **Sivitas (`user`)** | Dosen & Tenaga Kependidikan DTEDI SV UGM. | Dasar (pengoperasian peramban web dan akun Google UGM). | Mengakses `/home`, `/voting`, `/riwayat`, `/profile`, `/notifikasi`, serta `/api/*` terautentikasi. |
| **Admin (`admin`)** | Panitia/staf pengelola pemilihan DTEDI. | Menengah (pengelolaan tabel web dan unggah CSV). | Mengakses `/admin/dashboard`, polling, akun sivitas, profil sendiri, dan notifikasi admin. |
| **Master Admin (`master_admin`)** | Penanggung jawab utama sistem di DTEDI. | Menengah–Lanjut. | Seluruh hak akses Admin ditambah `/admin/kelola-admin/*` dan penghapusan log aktivitas (`DELETE /admin/profil/log/{id}`). |

### 2.4 Batasan, Asumsi, dan Ketergantungan (*Constraints, Assumptions, and Dependencies*)
**Batasan (*Constraints*):**
- **C-01**: Alamat email seluruh pengguna harus menggunakan domain `@mail.ugm.ac.id`.
- **C-02**: Basis data produksi menggunakan **Neon PostgreSQL**; seluruh kueri dan migrasi harus valid pada dialek PostgreSQL (menggunakan `CHECK` constraint dan `whereDate()`).
- **C-03**: Runtime produksi pada **Vercel** bersifat *stateless* pada disk lokal, sehingga `SESSION_DRIVER`, `CACHE_STORE`, dan `QUEUE_CONNECTION` menggunakan `database`.
- **C-04**: Pengiriman email notifikasi login dijalankan secara sinkron dengan mekanisme *fail-safe* (`try/catch`) karena tidak terdapat daemon `queue:work` aktif di Vercel.

**Asumsi (*Assumptions*):**
- **A-01**: Seluruh sivitas dan admin memiliki akun `@mail.ugm.ac.id` yang aktif dan terhubung ke internet dengan kecepatan minimal 1 Mbps.
- **A-02**: Zona waktu acuan seluruh jadwal polling dan pencatatan waktu adalah `Asia/Jakarta` (WIB).

**Ketergantungan (*Dependencies*):**
- **D-01**: Ketersediaan layanan **Google OAuth 2.0** untuk proses login sivitas.
- **D-02**: Ketersediaan layanan **Neon Serverless PostgreSQL** dan **Vercel Cloud**.
- **D-03**: Ketersediaan **Server SMTP** (Gmail SMTP / Mailtrap pada port `587`) untuk email reset kata sandi dan notifikasi login.

### 2.5 Lingkungan Operasional (*Operational Environment*)
- **Bahasa & Framework**: PHP 8.4 (`gd`, `intl`, `pdo_pgsql`, `zip`), Laravel 12.
- **Container & Web Server**: `dunglas/frankenphp:1-php8.4-bookworm` dengan Caddyfile di Vercel.
- **Frontend**: Laravel Blade, Tailwind CSS, Alpine.js, Vite (`node:22-alpine` saat build).
- **Basis Data**: PostgreSQL (Neon, `DB_PORT=5432`, `DB_SSLMODE=require`).
- **Klien Didukung**: Peramban modern versi terbaru (Chrome, Edge, Firefox, Safari) pada Windows, macOS, Linux, Android, dan iOS.

---

## 3. Kebutuhan Fungsional

### 3.1 Autentikasi Sivitas (Google SSO & API Login) (`FR-001`)
- **Deskripsi**: Sistem harus mengautentikasi sivitas melalui Google OAuth Web (`/auth/google/callback`) maupun API (`POST /api/login`), memvalidasi domain dan status keaktifan, serta menerbitkan token Sanctum.
- **Inputs**: Kode otorisasi OAuth Google atau payload JSON `{email, password}` pada API login.
- **Processing**:
  1. Sistem harus memverifikasi bahwa email berakhiran `@mail.ugm.ac.id`.
  2. Sistem harus mencari data pengguna di tabel `users` dengan `role = 'user'`.
  3. Sistem harus mengevaluasi `User::isAktif()`. Jika `status = 'blokir'` atau `'nonaktif'`, sistem harus menolak permintaan dengan status HTTP `403` (API) atau redirect ke `user.login` dengan pesan error spesifik (Web).
  4. Jika `aktif`, sistem harus membuat token Sanctum (`vonic-user` atau `vonic-api`), mengirim notifikasi lonceng `Sivitas Login` kepada seluruh admin melalui `Notifikasi::kirimKeSemuaAdmin()`, dan memanggil `LoginNotificationMail::sendSafely()`.
- **Outputs**: Token Sanctum dan pengalihan ke `/home` (Web) atau respons JSON `200 OK` (API), notifikasi lonceng admin, serta email notifikasi login ke sivitas.
- **Associated Use Cases**: `UC-01`.
- **Constraints**: Pengguna dengan email `@mail.ugm.ac.id` yang belum terdaftar pada tabel `users` harus ditolak.
- **Priority**: *Must Have*.
- **Traceability**: `BG-01`, `BG-05` → `STR-01`, `STR-05` → `FR-001` → `GoogleAuthController.php`, `Api\AuthController.php`, `LoginNotificationMail.php` → `TC-01`.

### 3.2 Penegakan Status Akun & Pencabutan Token (`FR-002`)
- **Deskripsi**: Sistem harus memblokir akses endpoint API terproteksi bagi sivitas yang berstatus `nonaktif` atau `blokir` dan mencabut token Sanctum miliknya.
- **Inputs**: Permintaan HTTP ke rute dalam grup middleware `['auth:sanctum', EnsureUserAktif::class]` dengan header `Authorization: Bearer <token>`, atau aksi admin mengubah status akun menjadi `nonaktif`/`blokir`.
- **Processing**:
  1. Middleware `EnsureUserAktif::handle()` harus memeriksa `! $user->isAktif()`.
  2. Apabila bernilai benar, sistem harus mengeksekusi `$user->tokens()->delete()` dan menghentikan eksekusi rute.
  3. Saat admin memperbarui status akun sivitas menjadi `nonaktif` atau `blokir` di `AkunController::update()`, sistem harus langsung mengeksekusi `$user->tokens()->delete()`.
- **Outputs**: Respons JSON HTTP `403 Forbidden` dengan payload `{"success": false, "message": "Akun Anda tidak aktif atau diblokir.", "data": null}` dan seluruh token pengguna terhapus dari tabel `personal_access_tokens`.
- **Associated Use Cases**: `UC-02`.
- **Constraints**: File middleware harus bernama `EnsureUserAktif.php` sesuai standar PSR-4.
- **Priority**: *Must Have*.
- **Traceability**: `BG-01` → `STR-01` → `FR-002` → `EnsureUserAktif.php`, `routes/api.php`, `AkunController.php` → `TC-02`.

### 3.3 Autentikasi Admin, Status Aktif, & Wajib Ganti Kata Sandi (`FR-003`)
- **Deskripsi**: Sistem harus mengautentikasi Admin dan Master Admin melalui `/admin/login`, menolak akun nonaktif/blokir, mengirim notifikasi login, dan mewajibkan penggantian kata sandi bagi admin dengan flag `must_change_password = true`.
- **Inputs**: Email (`@mail.ugm.ac.id`), kata sandi, dan opsi `remember` pada `POST /login`.
- **Processing**:
  1. Sistem harus memvalidasi email dan mencocokkan hash kata sandi (`Hash::check()`).
  2. Sistem harus menolak login apabila `! $user->isAktif()` dengan HTTP `403` (JSON/AJAX) atau pesan error pada form login.
  3. Setelah `Auth::login()`, sistem harus mengirim notifikasi lonceng `Login Admin Berhasil` ke admin bersangkutan, `Admin Login` ke admin lain, serta email via `LoginNotificationMail::sendSafely()`.
  4. Pada setiap akses rute `/admin/*`, `AdminMiddleware` harus memeriksa `! $user->isAktif()` (jika tidak aktif: logout, invalidate session, redirect ke `admin.login`).
  5. `AdminMiddleware` harus memeriksa `$user->must_change_password`: jika `true` dan rute bukan `admin.profil`, `admin.profil.update`, `admin.notifikasi.data`, atau `logout`, sistem harus mengalihkan ke `admin.profil` dengan pesan `warning`.
- **Outputs**: Sesi login admin, pengalihan ke `/admin/dashboard` atau `/admin/profil`, notifikasi lonceng, dan email notifikasi login.
- **Associated Use Cases**: `UC-03`.
- **Constraints**: Admin wajib tetap diizinkan mengakses rute `admin.profil`, `admin.profil.update`, `admin.notifikasi.data`, dan `logout` saat `must_change_password = true`.
- **Priority**: *Must Have*.
- **Traceability**: `BG-04`, `BG-05` → `STR-04`, `STR-05` → `FR-003` → `AuthController.php`, `AdminMiddleware.php` → `TC-03`.

### 3.4 Kebijakan Kata Sandi Seragam & Reset Kata Sandi via SMTP (`FR-004`)
- **Deskripsi**: Sistem harus menerapkan satu aturan validasi kata sandi seragam pada seluruh modul admin dan menyediakan alur lupa/reset kata sandi melalui SMTP.
- **Inputs**: Input `password` dan `password_confirmation` (serta `current_password` pada profil), atau permintaan reset pada `/forgot-password` dan `/reset-password`.
- **Processing**:
  1. Seluruh validasi kata sandi pada tambah admin, edit admin, ubah profil, dan reset password harus menggunakan `User::passwordRules()` (`min:8`, huruf besar, huruf kecil, angka, karakter spesial, `confirmed`) dan pesan `User::PASSWORD_MESSAGE`.
  2. Pada `ProfilController::updateProfile()`, jika `password` diisi, sistem harus memvalidasi `current_password` dengan aturan `['required', 'current_password']` sebelum menyimpan hash baru dan mengatur `must_change_password = false`.
  3. Pada `AuthController::sendResetLink()`, sistem harus mengirim tautan token reset via `Password::broker()->sendResetLink()` menggunakan SMTP port `587`.
  4. Pada `AuthController::resetPassword()`, setelah validasi sukses, sistem harus memperbarui kata sandi dan mengatur `must_change_password = false`.
- **Outputs**: Pembaruan kata sandi tersimpan, `must_change_password` diset `false`, atau pesan kesalahan validasi yang konsisten.
- **Associated Use Cases**: `UC-04`.
- **Constraints**: Input form `current_password` pada `profil.blade.php` harus memiliki atribut `name="current_password"`. Fitur reset password hanya berlaku untuk `admin` dan `master_admin`.
- **Priority**: *Must Have*.
- **Traceability**: `BG-04` → `STR-04` → `FR-004` → `User.php`, `AuthController.php`, `KelolaAdminController.php`, `ProfilController.php`, `profil.blade.php`, `rules.blade.php` → `TC-04`.

### 3.5 Pengelolaan Akun Sivitas & Status Blokir (`FR-005`)
- **Deskripsi**: Admin harus dapat mengelola akun sivitas termasuk menyaring dan menetapkan status `Aktif`, `Nonaktif`, atau `Blokir`.
- **Inputs**: Filter query (`role`, `unit`, `status`, `search`), payload form tambah/ubah akun, atau berkas CSV pada `POST /admin/akun/import-csv`.
- **Processing**:
  1. `AkunController::index()` harus memfilter kolom `status` untuk nilai `'aktif'`, `'nonaktif'`, dan `'blokir'`.
  2. `AkunController::update()` harus memvalidasi `status` dalam daftar `Aktif,Nonaktif,Blokir,aktif,nonaktif,blokir` dan menyimpan nilai huruf kecil ke `users.status`.
  3. Pembaruan nomor telepon harus menggunakan `Cache::lock('vonic_user_phone_sync_lock', 5)`.
  4. View `admin/akun/index.blade.php` harus menampilkan opsi `Blokir` pada dropdown filter, pill status merah untuk `Blokir` dan `Nonaktif` (hijau untuk `Aktif`), serta opsi `Blokir (Ditangguhkan)` pada modal edit.
- **Outputs**: Tabel sivitas terpaginasi, data `users` terbarui, token dicabut bila nonaktif/blokir, dan entri baru di `admin_activity_logs`.
- **Associated Use Cases**: `UC-05`.
- **Constraints**: Nomor telepon hanya menerima `^[0-9]{8,13}$` dan unik per akun.
- **Priority**: *Must Have*.
- **Traceability**: `BG-01`, `BG-04` → `STR-01`, `STR-04` → `FR-005` → `AkunController.php`, `admin/akun/index.blade.php`, migrasi `blokir` → `TC-05`.

### 3.6 Pengelolaan Akun Admin Khusus Master Admin (`FR-006`)
- **Deskripsi**: Sistem harus membatasi akses menu Kelola Admin dan penghapusan log aktivitas hanya untuk Master Admin, serta menandai admin baru agar wajib mengganti kata sandi.
- **Inputs**: Permintaan ke `/admin/kelola-admin/*` atau `DELETE /admin/profil/log/{id}`, serta data tambah/ubah/hapus akun admin.
- **Processing**:
  1. `MasterAdminMiddleware` harus memeriksa `! $user || ! $user->isMasterAdmin()`. Jika gagal, sistem harus mengarahkan ke `admin.dashboard` dengan session flash `warning` (`"Menu Kelola Admin hanya dapat diakses oleh Master Admin."`).
  2. Pada `KelolaAdminController::store()`, sistem harus membuat akun dengan `role = 'admin'` dan `must_change_password = true`.
  3. Pada `KelolaAdminController::update()`, jika `password` diisi, sistem harus menetapkan `must_change_password = ($admin->id_user !== Auth::id())`.
- **Outputs**: Pengelolaan akun admin berhasil atau pengalihan ke dashboard dengan notifikasi peringatan bagi admin non-master.
- **Associated Use Cases**: `UC-06`.
- **Constraints**: Master Admin tidak dapat menghapus dirinya sendiri pada pengelolaan admin.
- **Priority**: *Must Have*.
- **Traceability**: `BG-04` → `STR-04` → `FR-006` → `MasterAdminMiddleware.php`, `KelolaAdminController.php`, `ProfilController::destroyLog()` → `TC-06`.

### 3.7 Pengelolaan Periode Polling, Paket Wisata, Kaos, & Arsip (`FR-007`)
- **Deskripsi**: Admin harus dapat membuat, menjadwalkan, mempublikasikan, memantau, mengumumkan pemenang, mengekspor rekap kaos, dan mengarsipkan periode polling.
- **Inputs**: Nama periode, tanggal mulai/selesai, jam mulai/selesai (`start_time`, `end_time`), paket wisata + galeri, desain kaos + ukuran, serta aksi publikasi/pengumuman/arsip.
- **Processing**:
  1. `PeriodePolling` harus menghitung status tampilan (`Draft`, `Terjadwal`, `Aktif`, `Selesai`) berdasarkan zona waktu `Asia/Jakarta` (`isStarted()` dan `hasEnded()`).
  2. Saat publikasi, sistem harus mengirim notifikasi lonceng `Polling Baru Tersedia` atau `Jadwal Polling Baru` ke sivitas.
  3. Saat pengumuman pemenang (`PollingAktifController::announce`), sistem harus memperbarui `status = 'selesai'`, menyimpan pemenang di `config`, dan mengirim notifikasi `Hasil Polling Tersedia`.
  4. Admin dapat mengubah visibilitas arsip (`is_public`), membatalkan jadwal, mengekspor rekap kaos (`export-kaos`), dan menghapus polling arsip.
- **Outputs**: Data periode polling dan relasinya tersimpan, rekapitulasi suara/kaos tersedia, dan notifikasi terkirim.
- **Associated Use Cases**: `UC-07`.
- **Constraints**: Polling hanya dianggap berakhir apabila `now('Asia/Jakarta')->gte($this->getEndAt())`.
- **Priority**: *Must Have*.
- **Traceability**: `BG-03` → `STR-03` → `FR-007` → `PollingController.php`, `PollingAktifController.php`, `PollingArsipController.php`, `PeriodePolling.php` → `TC-07`.

### 3.8 Pelaksanaan Voting & Riwayat Partisipasi Sivitas (`FR-008`)
- **Deskripsi**: Sivitas harus dapat memilih satu paket wisata dan desain/ukuran kaos pada polling aktif serta meninjau riwayat partisipasi dan hasil polling publik.
- **Inputs**: Permintaan `GET /api/polling`, `GET /api/polling/{id}/pilihan`, `GET /api/riwayat-voting`, dan `POST /api/polling/{id}/vote`.
- **Processing**:
  1. Sistem harus memeriksa keaktifan polling dan memastikan sivitas belum memiliki entri pada tabel `partisipasi` untuk `id_periode` terkait.
  2. Sistem harus menyimpan data ke `partisipasi` dan `detail_ukuran_vote` dalam transaksi basis data.
  3. Sistem harus mengirim notifikasi lonceng `Suara Anda Berhasil Disimpan` kepada pemilih dan `Suara Baru Diterima` kepada seluruh admin.
- **Outputs**: Respons JSON `201 Created`, data suara tersimpan, dan pembaruan daftar riwayat voting.
- **Associated Use Cases**: `UC-08`.
- **Constraints**: Setiap `id_user` hanya dapat memiliki maksimal satu baris pada `partisipasi` per `id_periode`.
- **Priority**: *Must Have*.
- **Traceability**: `BG-02` → `STR-02` → `FR-008` → `Api\PollingController.php`, `voting.blade.php`, `Partisipasi.php`, `DetailUkuranVote.php` → `TC-08`.

### 3.9 Notifikasi In-App & Penjadwal Pengingat H-1 / Penutupan Polling (`FR-009`)
- **Deskripsi**: Sistem harus menyediakan pusat notifikasi in-app terisolasi per pengguna serta perintah terjadwal untuk mengirim pengingat H-1 dan menutup polling setelah jam selesai lewat.
- **Inputs**: Eksekusi `php artisan notif:polling-reminder` serta permintaan baca/hapus notifikasi di `/notifikasi`, `/admin/notifikasi`, dan `/api/notifikasi/*`.
- **Processing**:
  1. `KirimNotifikasiPollingReminder` harus menggunakan `now('Asia/Jakarta')` dan `->whereDate('tanggal_selesai', $besok)`.
  2. Pengingat H-1 hanya dikirim kepada pengguna dengan `role = 'user'` dan `status = 'aktif'`.
  3. Penutupan polling harus memfilter polling berstatus `aktif` menggunakan `->filter(fn ($p) => $p->hasEnded())`, mengubah statusnya menjadi `selesai`, serta mengirim notifikasi `Hasil Polling Tersedia` ke sivitas dan `Polling Berakhir` ke admin.
  4. Seluruh endpoint baca/hapus notifikasi harus memfilter `where('id_user', $currentUserId)`.
- **Outputs**: Entri tabel `notifikasi` terbuat/diperbarui dan polling yang melewati `end_time` berstatus `selesai`.
- **Associated Use Cases**: `UC-09`.
- **Constraints**: Kueri tanggal harus kompatibel dengan PostgreSQL (`whereDate`).
- **Priority**: *Must Have*.
- **Traceability**: `BG-05` → `STR-05` → `FR-009` → `KirimNotifikasiPollingReminder.php`, `Admin\NotifikasiController.php`, `Api\NotifikasiController.php` → `TC-09`.

---

## 4. Kebutuhan Non-Fungsional

### 4.1 Kebutuhan Kinerja (*Performance Requirements*) (`NFR-001`)
- Waktu muat halaman awal (*Time to First Byte* + render HTML) untuk rute web utama **sebaiknya** ≤ **2,5 detik** pada koneksi ≥ 5 Mbps.
- Endpoint `GET /api/polling` dan `POST /api/polling/{id}/vote` **harus** merespons dalam waktu ≤ **1,5 detik** untuk kapasitas operasional hingga **1.000 akun sivitas terdaftar** dengan **200 pengguna aktif bersamaan**.
- Daftar akun sivitas dan log aktivitas **harus** dipaginasi per 10, 25, 50, atau 100 baris per halaman.

### 4.2 Kebutuhan Keamanan (*Safety and Security Requirements*) (`NFR-002`)
- Kata sandi admin **harus** di-hash menggunakan `bcrypt` dengan *cost factor* **12** (`BCRYPT_ROUNDS=12`).
- Seluruh lalu lintas HTTP produksi **harus** dienkripsi dengan **HTTPS/TLS 1.2+** dan koneksi basis data **harus** menggunakan `DB_SSLMODE=require`.
- Seluruh input formulir web mutasi (`POST`, `PUT`, `DELETE`) **harus** divalidasi token CSRF-nya oleh Laravel.
- Akun sivitas yang diubah menjadi `nonaktif` atau `blokir` **harus** kehilangan akses API dalam waktu ≤ **1 permintaan** berikutnya melalui pencabutan token Sanctum.

### 4.3 Keandalan dan Ketersediaan (*Reliability and Availability*) (`NFR-003`)
- Aplikasi web **sebaiknya** tersedia minimal **99,5%** selama masa periode polling aktif.
- Kegagalan koneksi ke server SMTP (timeout/auth error) saat login **tidak boleh** membatalkan proses login; pengecualian **harus** ditangkap dan dicatat ke `stderr` melalui `Log::warning()`.
- Pembaruan nomor telepon secara bersamaan **harus** dilindungi *distributed lock* selama 5 detik (`Cache::lock`) untuk mencegah inkonsistensi data.

### 4.4 Kebergunaan dan Faktor Manusia (*Usability and Human Factors*) (`NFR-004`)
- Seluruh halaman web **harus** dapat diakses tanpa horizontal scroll pada lebar layar **360px** (mobile) hingga **1440px** (desktop).
- Rasio kontras warna teks utama terhadap latar belakang **sebaiknya** memenuhi standar **WCAG 2.1 Level AA (≥ 4,5:1)**.
- Formulir perubahan kata sandi admin **harus** menampilkan umpan balik pemenuhan 5 syarat kata sandi secara real-time melalui komponen `<x-rules>`.

### 4.5 Keterpeliharaan dan Dukungan (*Maintainability and Support*) (`NFR-005`)
- Struktur kelas PHP **harus** mematuhi standar autoloading **PSR-4** agar kompilasi *classmap* di container produksi berjalan tanpa galat.
- Aturan validasi kata sandi **harus** didefinisikan tunggal pada `App\Models\User` (`PASSWORD_REGEX`, `PASSWORD_MESSAGE`, `passwordRules()`).
- Seluruh migrasi basis data yang mengubah kolom bertipe enum **harus** menangani driver `pgsql` dan `mysql`/`mariadb` secara eksplisit.

### 4.6 Portabilitas dan Kompatibilitas (*Portability and Compatibility*) (`NFR-006`)
- Aplikasi **harus** dapat dijalankan melalui container Docker `dunglas/frankenphp:1-php8.4-bookworm` di Vercel maupun pada lingkungan pengembangan lokal PHP 8.2–8.4.
- Antarmuka web **harus** berfungsi penuh pada 2 versi mayor terakhir Google Chrome, Mozilla Firefox, Microsoft Edge, dan Safari.

### 4.7 Atribut Kualitas Lainnya (*Other Quality Attributes*) (`NFR-007`)
- **Auditabilitas**: 100% aksi mutasi administratif (akun, admin, polling, profil) **harus** menghasilkan 1 baris log pada `admin_activity_logs` berisi kode log, deskripsi, nama pelaku, dan waktu WIB.
- **Modifiabilitas**: Setiap kebutuhan memiliki pengidentifikasi unik (`FR-001`–`FR-009`, `NFR-001`–`NFR-007`) yang terhubung ke Matriks Keterlacakan (`8.3`).

---

## 5. Kebutuhan Antarmuka Eksternal

### 5.1 Antarmuka Pengguna (*User Interfaces*)
Antarmuka pengguna dibangun menggunakan Tailwind CSS dan Alpine.js, dibagi menjadi Portal Sivitas dan Panel Admin:
- **Portal Sivitas**: Menampilkan kartu polling aktif, galeri foto paket wisata dan desain kaos, pemilih ukuran kaos, riwayat partisipasi, profil, serta dropdown lonceng notifikasi.
- **Panel Admin**: Menampilkan sidebar navigasi, kartu ringkasan dashboard, tabel data dengan filter/pencarian/paginasi, pill status (`Aktif` hijau, `Nonaktif` & `Blokir` merah), modal form, serta komponen `<x-rules>`.

> **[RUANG KOSONG GAMBAR 5.1]**
> *Sisipkan tangkapan layar Hi-Fi Portal Sivitas: halaman Login Google (`/user-login`) dan Beranda (`/home`).*
>
> **Gambar 5.1** — Antarmuka Hi-Fi Portal Sivitas (Login & Beranda).

> **[RUANG KOSONG GAMBAR 5.2]**
> *Sisipkan tangkapan layar Hi-Fi Portal Sivitas: halaman Voting (`/voting`), Riwayat (`/riwayat`), dan Profil (`/profile`).*
>
> **Gambar 5.2** — Antarmuka Hi-Fi Portal Sivitas (Voting, Riwayat, & Profil).

> **[RUANG KOSONG GAMBAR 5.3]**
> *Sisipkan tangkapan layar Hi-Fi Panel Admin: Dashboard (`/admin/dashboard`), Buat/Jadwalkan Polling (`/admin/polling/create`), Polling Aktif (`/admin/polling/aktif`), dan Arsip (`/admin/polling/arsip`).*
>
> **Gambar 5.3** — Antarmuka Hi-Fi Panel Admin (Dashboard & Kelola Polling).

> **[RUANG KOSONG GAMBAR 5.4]**
> *Sisipkan tangkapan layar Hi-Fi Panel Admin: Kelola Akun dengan filter & pill status `Blokir` (`/admin/akun`), Kelola Admin (`/admin/kelola-admin`), dan Profil Admin (`/admin/profil`).*
>
> **Gambar 5.4** — Antarmuka Hi-Fi Panel Admin (Kelola Akun, Kelola Admin, & Profil).

### 5.2 Antarmuka Perangkat Keras (*Hardware Interfaces*)
Sistem tidak memerlukan antarmuka perangkat keras khusus. Sistem hanya berinteraksi dengan perangkat input/output standar komputer atau ponsel (layar, keyboard, pointer/layar sentuh) dan sistem berkas lokal peramban untuk unggah gambar/CSV.

### 5.3 Antarmuka Perangkat Lunak (*Software Interfaces*)
| Komponen Eksternal | Pustaka / Driver | Format Pertukaran Data | Fungsi |
| :--- | :--- | :--- | :--- |
| **Google OAuth 2.0** | `laravel/socialite` | HTTPS Redirect + JSON Token | Verifikasi identitas dan email `@mail.ugm.ac.id` sivitas. |
| **Neon PostgreSQL** | `pdo_pgsql` (PHP 8.4) | SQL Relasional | Penyimpanan data aplikasi, sesi, cache, dan antrean. |
| **Server SMTP** | Symfony Mailer | MIME / HTML Email | Pengiriman tautan reset kata sandi dan notifikasi login. |
| **REST API Internal** | `laravel/sanctum` | JSON (`application/json`) | Komunikasi asinkron frontend Portal Sivitas dengan backend. |

### 5.4 Antarmuka Komunikasi (*Communications Interfaces*)
- **HTTP/HTTPS**: Port `443` (TLS) pada domain produksi `vonic-navy.vercel.app`.
- **PostgreSQL**: Port `5432` dengan enkripsi SSL wajib (`DB_SSLMODE=require`).
- **SMTP**: Port `587` dengan enkripsi **STARTTLS** untuk koneksi ke `smtp.gmail.com` atau `sandbox.smtp.mailtrap.io`.

---

## 6. Kebutuhan Lainnya

### 6.1 Kebutuhan Hukum dan Regulasi (*Legal or Regulatory Requirements*)
- Data pribadi sivitas (nama, NIP, email, unit kerja, nomor telepon, foto) hanya diproses untuk keperluan pemilihan internal DTEDI SV UGM dan dilindungi hak akses berbasis peran (`RBAC`).
- Daftar suara individual bersifat rahasia terhadap sesama sivitas; sivitas hanya dapat melihat riwayat pilihannya sendiri dan rekapitulasi agregat hasil polling yang dipublikasikan (`is_public = true`).

### 6.2 Pengemasan, Instalasi, dan Deployment (*Packaging, Installation, and Deployment*)
- Aplikasi dikemas dalam `Dockerfile` multi-stage (`base` → `dependencies` → `assets` → `runtime` FrankenPHP) dengan `composer dump-autoload --no-dev --classmap-authoritative` dan `npm run build`.
- Deployment otomatis dipicu melalui `git push origin main` ke repositori GitHub `eiswada/Vonic.git` yang terhubung dengan Vercel.
- Migrasi skema basis data Neon PostgreSQL dijalankan melalui `php artisan migrate --force` atau eksekusi SQL manual yang disinkronkan ke tabel `migrations`.

### 6.3 Internasionalisasi dan Lokalisasi (*Internationalization and Localization*)
- Bahasa antarmuka, pesan validasi, notifikasi, dan email menggunakan **Bahasa Indonesia** (`APP_LOCALE=en` untuk fallback sistem Laravel dengan seluruh teks UI/pesan dalam Bahasa Indonesia).
- Zona waktu baku adalah **`Asia/Jakarta` (WIB / UTC+7)**; format tampilan tanggal menggunakan `dd/mm/yyyy` dan waktu `HH:ii WIB`.

### 6.4 Kebutuhan Data (*Data Requirements*)
Skema basis data PostgreSQL mencakup 13 tabel inti:
`users`, `periode_polling`, `paket_wisata`, `galeri_paket_wisata`, `periode_paket_wisata`, `desain_kaos`, `galeri_desain_kaos`, `periode_kaos`, `ukuran_kaos`, `partisipasi`, `detail_ukuran_vote`, `notifikasi`, dan `admin_activity_logs` (ditambah tabel infrastruktur Laravel: `sessions`, `cache`, `personal_access_tokens`, `password_reset_tokens`, `migrations`).

---

## 7. Verifikasi dan Validasi

### 7.1 Metode Verifikasi Kebutuhan (*Requirements Verification Methods*)
| ID Kebutuhan | Metode Verifikasi | Kriteria Uji Singkat |
| :--- | :--- | :--- |
| `FR-001` | *Test* & *Demonstration* | Login Google `@mail.ugm.ac.id` sukses; email non-UGM ditolak; status `nonaktif`/`blokir` ditolak; email & lonceng admin terkirim. |
| `FR-002` | *Test* | Token Sanctum lama milik akun yang diubah menjadi `blokir`/`nonaktif` menerima `403` dan terhapus dari DB. |
| `FR-003` | *Test* & *Demonstration* | Admin nonaktif ditolak login; admin dengan `must_change_password = true` dialihkan ke `/admin/profil`. |
| `FR-004` | *Test* & *Inspection* | Validasi `User::passwordRules()` dan `current_password` menolak input tidak valid; reset password via SMTP port `587` berhasil. |
| `FR-005` | *Demonstration* & *Test* | Filter `Blokir`, modal edit `Blokir`, dan pill merah `Blokir` tampil serta tersimpan ke Neon PostgreSQL. |
| `FR-006` | *Test* | Admin biasa mengakses `/admin/kelola-admin` dialihkan ke `/admin/dashboard` dengan flash `warning`. |
| `FR-007` | *Demonstration* & *Test* | Polling dapat dibuat, dijadwalkan, dipublikasikan, diumumkan pemenangnya, diekspor kaosnya, dan diarsipkan. |
| `FR-008` | *Test* | Voting pertama sukses (`201`); voting kedua pada periode sama oleh user sama ditolak; notifikasi terkirim. |
| `FR-009` | *Test* & *Analysis* | `php artisan notif:polling-reminder` hanya mengirim H-1 ke user `aktif` dan menutup polling setelah `hasEnded() === true`. |
| `NFR-001`–`NFR-007` | *Analysis* & *Inspection* | Pengukuran waktu respons, verifikasi `php -l`, inspeksi `BCRYPT_ROUNDS=12`, `DB_SSLMODE=require`, dan uji responsivitas layar. |

### 7.2 Kriteria Penerimaan (*Acceptance Criteria*)
1. Seluruh kebutuhan berprioritas *Must Have* (`FR-001` sampai `FR-009`) lulus pengujian fungsional di lingkungan produksi Vercel + Neon PostgreSQL.
2. Seluruh migrasi basis data berjalan tanpa galat pada Neon PostgreSQL.
3. Pengiriman email reset kata sandi dan email notifikasi login berfungsi melalui SMTP port `587`, serta notifikasi lonceng tercatat di tabel `notifikasi` sesuai peran.
4. Pengujian kontrol akses mengonfirmasi isolasi penuh antara `user`, `admin`, dan `master_admin`.

---

## 8. Lampiran

### 8.1 Lampiran A: Glosarium (*Glossary*)
- **Fail-Safe Email**: Penanganan pengiriman email di dalam `try/catch` agar gangguan SMTP tidak menghentikan alur login utama.
- **Pill Status**: Indikator kapsul berwarna pada tabel manajemen akun (`Aktif`, `Nonaktif`, `Blokir`).
- **One Person, One Vote**: Prinsip satu suara sah per pemilih pada setiap periode polling.

### 8.2 Lampiran B: Skenario Penggunaan (*Use Cases / Scenarios*)
- **UC-01 (Login Sivitas)**: Sivitas memilih login Google → verifikasi domain `@mail.ugm.ac.id` → cek `isAktif()` → terbitkan token Sanctum → kirim email login & lonceng admin → masuk `/home`.
- **UC-02 (Blokir Akun Sivitas)**: Admin memilih `Blokir` di `/admin/akun` → status tersimpan & token dicabut → permintaan API berikutnya ditolak `403` oleh `EnsureUserAktif`.
- **UC-03 (Login Admin Baru)**: Master Admin membuat admin (`must_change_password = true`) → admin login → `AdminMiddleware` alihkan ke `/admin/profil` → admin isi `current_password` + sandi baru sesuai `<x-rules>` → `must_change_password = false` → akses dashboard terbuka.
- **UC-08 (Voting Sivitas)**: Sivitas membuka `/voting` → memilih paket wisata, desain kaos, dan jumlah ukuran → kirim `POST /api/polling/{id}/vote` → data tersimpan ke `partisipasi` & `detail_ukuran_vote` → notifikasi terkirim.

### 8.3 Lampiran C: Matriks Keterlacakan (*Traceability Matrix*)
| Tujuan Bisnis | Stakeholder Req | Software Req | Berkas Implementasi Utama | ID Uji |
| :--- | :--- | :--- | :--- | :--- |
| `BG-01` | `STR-01` | `FR-001`, `FR-002`, `FR-005` | `GoogleAuthController.php`, `EnsureUserAktif.php`, `AkunController.php` | `TC-01`, `TC-02`, `TC-05` |
| `BG-02` | `STR-02` | `FR-008` | `Api\PollingController.php`, `Partisipasi.php`, `voting.blade.php` | `TC-08` |
| `BG-03` | `STR-03` | `FR-007` | `PollingController.php`, `PollingAktifController.php`, `PollingArsipController.php` | `TC-07` |
| `BG-04` | `STR-04` | `FR-003`, `FR-004`, `FR-006` | `AuthController.php`, `AdminMiddleware.php`, `MasterAdminMiddleware.php`, `KelolaAdminController.php`, `ProfilController.php` | `TC-03`, `TC-04`, `TC-06` |
| `BG-05` | `STR-05` | `FR-001`, `FR-003`, `FR-009` | `LoginNotificationMail.php`, `Notifikasi.php`, `KirimNotifikasiPollingReminder.php` | `TC-01`, `TC-03`, `TC-09` |

### 8.4 Lampiran D: Diagram Pendukung (*Supporting Diagrams*)

#### Gambar 8.1 — Diagram Arsitektur Deployment VONIC Web
```mermaid
flowchart TB
    Client["Peramban Pengguna (Desktop / Mobile)"] -->|"HTTPS :443"| Vercel["Vercel Container\n(FrankenPHP + Caddy + Laravel 12)"]
    Vercel -->|"OAuth 2.0 HTTPS"| Google["Google Identity (@mail.ugm.ac.id)"]
    Vercel -->|"PDO PgSQL :5432 (SSL)"| Neon[("Neon Serverless PostgreSQL\n(Data, Sessions, Cache)")]
    Vercel -->|"SMTP :587 STARTTLS"| Mail["Server SMTP\n(Gmail / Mailtrap)"]
```

#### Gambar 8.2 — *Use Case Diagram* Sistem VONIC Web
```mermaid
flowchart LR
    Sivitas(["Sivitas"])
    Admin(["Admin"])
    Master(["Master Admin"])
    Scheduler(["Scheduler CLI"])

    Sivitas --> UC1["Login Google SSO"]
    Sivitas --> UC2["Lihat Polling & Voting"]
    Sivitas --> UC3["Lihat Riwayat & Profil"]
    Sivitas --> UC4["Kelola Notifikasi Pribadi"]

    Admin --> UC5["Login Panel Admin"]
    Admin --> UC6["Kelola Polling & Paket/Kaos"]
    Admin --> UC7["Umumkan Hasil & Ekspor Kaos"]
    Admin --> UC8["Kelola Akun Sivitas (Aktif/Nonaktif/Blokir)"]
    Admin --> UC9["Ubah Profil & Kata Sandi"]

    Master --> UC5
    Master --> UC10["Kelola Akun Admin"]
    Master --> UC11["Hapus Log Aktivitas Admin"]

    Scheduler --> UC12["Kirim Reminder H-1 & Tutup Polling"]
```

#### Gambar 8.3 — *Entity Relationship Diagram* (ERD) Basis Data VONIC
```mermaid
erDiagram
    USERS ||--o{ PERIODE_POLLING : "membuat (created_by)"
    USERS ||--o{ PARTISIPASI : "mengisi (id_user)"
    USERS ||--o{ NOTIFIKASI : "menerima (id_user)"
    USERS ||--o{ ADMIN_ACTIVITY_LOGS : "mencatat (id_user)"
    PERIODE_POLLING ||--o{ PERIODE_PAKET_WISATA : "memiliki"
    PAKET_WISATA ||--o{ PERIODE_PAKET_WISATA : "dipilih_di"
    PAKET_WISATA ||--o{ GALERI_PAKET_WISATA : "memiliki"
    PERIODE_POLLING ||--o{ PERIODE_KAOS : "memiliki"
    DESAIN_KAOS ||--o{ PERIODE_KAOS : "dipilih_di"
    DESAIN_KAOS ||--o{ GALERI_DESAIN_KAOS : "memiliki"
    PERIODE_POLLING ||--o{ PARTISIPASI : "mencatat"
    PARTISIPASI ||--o{ DETAIL_UKURAN_VOTE : "merinci"
    UKURAN_KAOS ||--o{ DETAIL_UKURAN_VOTE : "berukuran"
```

#### Gambar 8.4 — *Sequence Diagram*: Autentikasi Sivitas, Penegakan `EnsureUserAktif`, & Notifikasi Login
```mermaid
sequenceDiagram
    actor S as Sivitas
    participant G as Google OAuth
    participant C as GoogleAuthController
    participant DB as Neon PostgreSQL
    participant M as LoginNotificationMail (SMTP)
    participant API as REST API + EnsureUserAktif

    S->>G: Klik "Login dengan Email UGM"
    G-->>C: Callback email (@mail.ugm.ac.id)
    C->>DB: Cari user (role='user')
    alt Status nonaktif atau blokir
        C-->>S: Redirect /user-login + pesan error
    else Status aktif
        C->>DB: Buat Sanctum token + Notifikasi "Sivitas Login" ke Admin
        C->>M: Kirim email notifikasi login (fail-safe)
        C-->>S: Simpan token di localStorage & redirect /home
    end
    S->>API: Request /api/polling (Bearer Token)
    API->>DB: Cek user->isAktif() via EnsureUserAktif
    alt Akun diubah menjadi blokir/nonaktif
        API->>DB: Hapus semua token Sanctum user
        API-->>S: 403 Forbidden
    else Akun aktif
        API-->>S: 200 OK (Data Polling)
    end
```

#### Gambar 8.5 — *Sequence Diagram*: Login Admin, `must_change_password`, & Pembaruan Profil
```mermaid
sequenceDiagram
    actor A as Admin
    participant AC as AuthController
    participant AM as AdminMiddleware
    participant PC as ProfilController
    participant DB as Neon PostgreSQL
    participant M as LoginNotificationMail (SMTP)

    A->>AC: POST /login (email, password)
    AC->>DB: Verifikasi kredensial & isAktif()
    alt Akun nonaktif / blokir
        AC-->>A: Tolak login (403 / error)
    else Akun aktif
        AC->>DB: Notifikasi lonceng admin
        AC->>M: Kirim email notifikasi login
        AC-->>A: Redirect ke /admin/dashboard
    end
    A->>AM: Akses /admin/dashboard
    alt must_change_password == true
        AM-->>A: Redirect ke /admin/profil + warning
        A->>PC: POST /admin/profil/update (current_password, password)
        PC->>DB: Validasi current_password & passwordRules(), set must_change_password = false
        PC-->>A: Redirect /admin/profil + sukses
    else must_change_password == false
        AM-->>A: Izinkan akses /admin/dashboard
    end
```

#### Gambar 8.6 — *Sequence Diagram*: Pelaksanaan Voting & Pencatatan Suara Sivitas
```mermaid
sequenceDiagram
    actor S as Sivitas
    participant V as Halaman /voting
    participant API as Api\PollingController
    participant DB as Neon PostgreSQL

    S->>V: Pilih Paket Wisata, Desain Kaos, & Ukuran
    V->>API: POST /api/polling/{id}/vote (Bearer Token)
    API->>DB: Cek EnsureUserAktif + status polling aktif + belum vote
    alt Sudah pernah vote atau polling tidak aktif
        API-->>V: 400/403 Error
    else Valid
        API->>DB: Simpan Partisipasi & DetailUkuranVote
        API->>DB: Notifikasi lonceng ke Sivitas & semua Admin
        API-->>V: 201 Created ("Voting berhasil disimpan")
    end
```

#### Gambar 8.7 — *Class Diagram* Model Inti Sistem VONIC
```mermaid
classDiagram
    class User {
        +int id_user
        +string nama
        +string email
        +string role
        +string status
        +bool must_change_password
        +isAdmin() bool
        +isMasterAdmin() bool
        +isAktif() bool
        +passwordRules(bool required) array
    }
    class PeriodePolling {
        +int id_periode
        +string nama_periode
        +date tanggal_mulai
        +date tanggal_selesai
        +string status
        +array config
        +isStarted() bool
        +hasEnded() bool
        +getStatusTampilAttribute() string
    }
    class Partisipasi {
        +int id_partisipasi
        +int id_user
        +int id_periode
        +int id_paket
        +int id_kaos
    }
    class Notifikasi {
        +int id_notifikasi
        +int id_user
        +string judul
        +string pesan
        +bool is_read
        +kirim(...) Notifikasi
        +kirimKeSemuaAdmin(...) void
    }
    User "1" --> "0..*" PeriodePolling : creates
    User "1" --> "0..*" Partisipasi : submits
    User "1" --> "0..*" Notifikasi : receives
    PeriodePolling "1" --> "0..*" Partisipasi : contains
```

#### Gambar 8.8 — *State Diagram* Siklus Hidup Periode Polling
```mermaid
stateDiagram-v2
    [*] --> Draft : Simpan sebagai Draft
    [*] --> Terjadwal : Publikasikan (now < start_at)
    [*] --> Aktif : Publikasikan (start_at <= now <= end_at)
    Draft --> Terjadwal : Publikasikan (now < start_at)
    Draft --> Aktif : Publikasikan (now >= start_at)
    Terjadwal --> Aktif : Waktu mencapai start_at
    Terjadwal --> Draft : Batalkan Jadwal
    Aktif --> Selesai : Waktu melewati end_at / Umumkan Pemenang
    Selesai --> [*] : Diarsipkan
```

---

## 9. Indeks

- **AdminMiddleware**: `FR-003`, `8.3`, `8.4`
- **AkunController**: `FR-002`, `FR-005`, `8.3`
- **Blokir**: `1.2`, `2.1`, `2.2`, `FR-001`, `FR-002`, `FR-005`, `6.4`
- **EnsureUserAktif**: `2.2`, `FR-002`, `4.2`, `4.5`, `8.3`, `8.4`
- **Google OAuth (`@mail.ugm.ac.id`)**: `1.2`, `2.1`, `2.4`, `FR-001`, `5.3`
- **KelolaAdminController**: `FR-004`, `FR-006`, `8.3`
- **KirimNotifikasiPollingReminder**: `1.2`, `FR-009`, `8.3`
- **LoginNotificationMail**: `2.2`, `2.4`, `FR-001`, `FR-003`, `4.3`, `8.3`, `8.4`
- **MasterAdminMiddleware**: `FR-006`, `8.3`
- **must_change_password**: `2.2`, `FR-003`, `FR-004`, `FR-006`, `6.4`, `8.4`
- **Neon PostgreSQL**: `2.1`, `2.4`, `4.2`, `5.3`, `6.2`, `6.4`
- **Sanctum**: `1.2`, `1.5`, `2.1`, `FR-001`, `FR-002`, `5.3`
- **SMTP (Port 587)**: `1.5`, `2.4`, `FR-004`, `5.3`, `5.4`
- **User::passwordRules()**: `FR-004`, `4.5`, `8.3`
- **Vercel**: `2.4`, `2.5`, `4.2`, `5.4`, `6.2`
