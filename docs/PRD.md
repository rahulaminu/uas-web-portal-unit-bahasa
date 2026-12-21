# Product Requirements Document (PRD)
## Portal Resmi Unit Bahasa Perguruan Tinggi & Sistem Informasi Jadwal Tes Bahasa

**Versi Dokumen:** 1.0  
**Tanggal:** 21 Desember 2026  
**Mata Kuliah:** Praktik Web (Semester III — Teknik Informatika)  
**Referensi Soal:** `Soal-UAS-WEB-3C-TI.md` (Project No. 1: Unit Bahasa)

---

## 1. Ringkasan Eksekutif

Proyek ini membangun portal web resmi untuk **Unit Bahasa** (Unit Pelaksana Teknis Bahasa) di lingkungan perguruan tinggi. Portal ini berfungsi sebagai pusat informasi layanan kebahasaan bagi mahasiswa, dosen, dan masyarakat umum, sekaligus menyediakan **modul khusus Jadwal Tes Bahasa dan Info Tarif** yang dikelola secara dinamis oleh pengelola unit melalui panel admin.

Aplikasi dibangun menggunakan **Laravel 13**, **Blade**, **Tailwind CSS**, dan **Alpine.js**, dikembangkan secara lokal menggunakan **MySQL**, lalu dimigrasikan ke **PostgreSQL (Supabase)** dengan **Supabase Storage** untuk aset unggahan gambar serta dideploy ke **Vercel**.

---

## 2. Tujuan & Ruang Lingkup

### 2.1 Tujuan
1. Menyediakan portal informasi Unit Bahasa yang informatif, terstruktur, dan responsif (rapi pada lebar layar **360 px** dan **1366 px**).
2. Menyajikan informasi jadwal tes bahasa (seperti TOEFL Prediction, TOEFL ITP, TOEIC, IELTS Preparation, UKBI) beserta rincian tarif secara transparan dan mudah dicari oleh pengunjung publik.
3. Menyediakan panel admin berbasis peran (*Role-Based Access Control*) dengan dua role (`admin` dan `editor`) untuk mengelola konten portal dan data jadwal tes serta tarif.
4. Memenuhi seluruh persyaratan teknis dan alur praktikum 1–12 hingga aplikasi berjalan online di Vercel dan terhubung ke PostgreSQL Supabase.

### 2.2 Stack Teknologi Wajib
- **Backend & Template:** Laravel 13, Blade
- **Frontend Styling & Interaktivitas:** Tailwind CSS, Alpine.js
- **Database Lokal:** MySQL
- **Database & Storage Produksi:** PostgreSQL (Supabase, dengan **Data API dinonaktifkan**) & Supabase Storage (untuk unggahan gambar)
- **Hosting / Deployment:** Vercel
- **Alat Bantu Pengembangan:** Google Stitch (desain UI & MCP), Antigravity IDE, OpenCode

---

## 3. Pengguna & Matriks Hak Akses

Aplikasi memiliki 3 jenis aktor (1 publik tanpa login, 2 terautentikasi dengan role `admin` dan `editor`):

| Role / Aktor | Deskripsi |
| --- | --- |
| **Publik (Guest)** | Mahasiswa, calon peserta tes, dosen, dan masyarakat umum yang mengakses portal tanpa login. |
| **Editor** | Staf konten/operasional Unit Bahasa yang bertugas mempublikasikan berita, pengumuman, program, fasilitas, serta memperbarui jadwal tes bahasa dan info tarif. |
| **Admin** | Administrator utama Unit Bahasa yang memiliki akses penuh ke seluruh modul termasuk pengaturan profil institusi dan manajemen akun pengguna. |

### 3.1 Matriks Hak Akses

| Fitur / Modul | Publik (Guest) | Editor | Admin |
| --- | :---: | :---: | :---: |
| Melihat Beranda, Profil/Visi-Misi, Program, Fasilitas | Ya | Ya | Ya |
| Melihat & Mencari Jadwal Tes Bahasa & Tarif | Ya | Ya | Ya |
| Membaca Berita & Pengumuman | Ya | Ya | Ya |
| Login & Logout Panel Admin | - | Ya | Ya |
| Melihat Dashboard Admin | - | Ya | Ya |
| CRUD Berita & Pengumuman (`posts`) | - | Ya | Ya |
| CRUD Jadwal Tes Bahasa & Info Tarif (`language_tests`) | - | Ya | Ya |
| CRUD Program Layanan / Program Studi Bahasa (`programs`) | - | Ya | Ya |
| CRUD Fasilitas Unit Bahasa (`facilities`) | - | Ya | Ya |
| Edit Profil Portal (Hero, Sambutan, Visi-Misi, Footer) (`site_settings`) | - | **Tidak (403)** | Ya |
| CRUD Manajemen Pengguna (`users`) | - | **Tidak (403)** | Ya |

> **Aturan Keamanan Akses:** Setiap percobaan akses oleh role `editor` ke rute manajemen pengguna (`/admin/users*`) dan pengaturan profil inti (`/admin/settings*`) wajib ditolak di sisi server dengan status HTTP **`403 Forbidden`** (dibuktikan melalui middleware role dan automated feature test).

---

## 4. Kebutuhan Fungsional — Halaman Publik

Seluruh halaman publik dapat diakses tanpa login, mendukung navigasi mobile (*hamburger menu* dengan Alpine.js pada 360 px) dan desktop (1366 px), serta menggunakan URL berbasis `slug` yang unik untuk halaman detail.

### 4.1 Beranda (`/`)
Memuat seluruh komponen dasar portal:
1. **Navbar & Header:** Logo/nama Unit Bahasa, tautan navigasi utama (Beranda, Profil, Program, Fasilitas, Jadwal Tes & Tarif, Berita & Pengumuman), serta tombol masuk panel admin (atau tautan cepat ke Jadwal Tes).
2. **Hero Section:** Judul utama, subjudul singkat layanan Unit Bahasa, gambar/ilustrasi banner, dan tombol *Call-to-Action* (CTA) menuju halaman **Jadwal Tes & Tarif** dan **Program Bahasa**.
3. **Sambutan Kepala Unit Bahasa:** Foto kepala unit, nama & jabatan, serta kutipan/teks sambutan singkat.
4. **Ringkasan Modul Khusus (Jadwal Tes & Tarif Terdekat):** Cuplikan 3–4 jadwal tes bahasa terbaru yang berstatus terbuka (`open`), menampilkan jenis tes, tanggal, kuota, dan tarif mahasiswa/umum beserta tombol "Lihat Semua Jadwal".
5. **Visi, Misi & Profil Singkat:** Ringkasan visi dan misi Unit Bahasa (dengan tautan ke halaman profil lengkap).
6. **Program Layanan & Dukungan Program Studi:** Kartu program pelatihan/sertifikasi bahasa yang terhubung dengan kebutuhan mahasiswa lintas program studi dan umum.
7. **Berita & Pengumuman Terbaru:** Daftar ringkas berita dan pengumuman terbaru yang sudah dipublikasikan (`is_published = true`).
8. **Fasilitas Unit Bahasa:** Showcase singkat fasilitas unggulan (Lab Bahasa, Ruang Tes CBT, Self-Access Center, dll.).
9. **Footer:** Informasi identitas Unit Bahasa, alamat kampus, jam layanan, kontak resmi (email/telepon), tautan cepat, dan hak cipta.

### 4.2 Halaman Profil & Visi-Misi (`/profil`)
- Menampilkan sejarah/deskripsi Unit Bahasa, sambutan lengkap Kepala Unit, Visi, Misi, dan informasi layanan pendukung untuk berbagai program studi di perguruan tinggi.

### 4.3 Halaman Berita & Pengumuman (`/informasi` dan `/informasi/{slug}`)
- Menampilkan daftar berita dan pengumuman yang telah terbit dengan fitur:
  - Filter berdasarkan tipe (`Semua`, `Berita`, `Pengumuman`).
  - Pencarian kata kunci berdasarkan judul/ringkasan.
  - Paginasi server-side (misal 9 item per halaman).
- Halaman detail (`/informasi/{slug}`) menampilkan judul, kategori, tanggal terbit, penulis, gambar utama, dan isi lengkap.

### 4.4 Halaman Program (`/program` dan `/program/{slug}`)
- Menampilkan daftar program layanan bahasa dan dukungan program studi (misal: Kursus Persiapan TOEFL/IELTS, Bahasa Indonesia bagi Penutur Asing, Pelatihan Bahasa Inggris Akademik Program Studi, Layanan Penerjemahan).
- Dilengkapi paginasi dan halaman detail berbasis `slug` unik.

### 4.5 Halaman Fasilitas (`/fasilitas`)
- Menampilkan daftar fasilitas Unit Bahasa beserta foto, lokasi, kapasitas, dan deskripsi kegunaannya.

### 4.6 Modul Khusus Publik: Jadwal Tes Bahasa & Info Tarif (`/jadwal-tes` dan `/jadwal-tes/{slug}`)
Menjadi fitur pembeda utama portal Unit Bahasa:
- **Daftar & Pencarian (`/jadwal-tes`):**
  - Filter berdasarkan **jenis tes** (mis. `TOEFL Prediction`, `TOEFL ITP`, `TOEIC`, `IELTS Prediction`, `UKBI`) dan **status pendaftaran** (`Buka`, `Penuh`, `Ditutup`).
  - Pencarian nama jadwal/lokasi.
  - Tampilan responsif: tabel terstruktur di desktop (1366 px) dan kartu ringkas yang mudah dibaca di mobile (360 px).
  - Menampilkan informasi utama per jadwal: Nama & Jenis Tes, Tanggal & Waktu, Mode (`Offline`/`Online`/`Hybrid`), Lokasi, Kuota Peserta, **Tarif Internal (Mahasiswa/Dosen)**, **Tarif Eksternal (Umum)**, dan Status.
  - Paginasi server-side.
- **Detail Jadwal & Info Tarif (`/jadwal-tes/{slug}`):**
  - Menampilkan informasi lengkap jadwal tes, rincian tarif (internal vs umum dalam format Rupiah), syarat peserta, keterangan dokumen yang dibawa, mekanisme pembayaran/pendaftaran, serta tombol/tautan pendaftaran jika berstatus `open`.

---

## 5. Kebutuhan Fungsional — Panel Admin (`/admin`)

### 5.1 Autentikasi (`/login`, `/logout`)
- Halaman login menggunakan email dan password.
- Redirect ke `/admin/dashboard` setelah login berhasil.
- Proteksi semua rute `/admin/*` dengan middleware `auth`.

### 5.2 Dashboard Admin (`/admin/dashboard`)
- Menampilkan ringkasan statistik: total jadwal tes aktif, total berita & pengumuman terbit, total program, total fasilitas, dan (khusus admin) jumlah pengguna.
- Tautan cepat menuju modul CRUD yang diizinkan sesuai role.

### 5.3 CRUD Modul Khusus: Jadwal Tes Bahasa & Info Tarif (`/admin/jadwal-tes`)
- **Akses:** `admin` dan `editor`.
- **Daftar:** Pencarian, filter jenis tes & status, paginasi, indikator status (`open`, `full`, `closed`), serta tombol Tambah, Edit, dan Hapus.
- **Form Tambah/Edit:**
  - `title` (wajib, string, maks 150 karakter)
  - `slug` (otomatis dari judul jika kosong, unik di tabel `language_tests`)
  - `test_type` (wajib, mis. TOEFL Prediction, TOEFL ITP, TOEIC, IELTS, UKBI)
  - `schedule_date` (wajib, tanggal valid)
  - `start_time` & `end_time` (wajib, format jam valid, `end_time` setelah `start_time`)
  - `mode` (wajib: `offline`, `online`, `hybrid`)
  - `location` (wajib, string, maks 150 karakter)
  - `quota` (wajib, integer >= 1)
  - `fee_internal` (wajib, integer >= 0 — tarif mahasiswa/sivitas)
  - `fee_external` (wajib, integer >= 0 — tarif peserta umum)
  - `requirements` (opsional, teks syarat peserta)
  - `description` (wajib, deskripsi tes & informasi pembayaran)
  - `registration_link` (opsional, URL valid)
  - `thumbnail` (opsional, gambar `jpg/jpeg/png/webp`, maks 2 MB)
  - `status` (wajib: `open`, `full`, `closed`)
  - `is_published` (boolean: tampil di publik atau draft)
- **Validasi Server & Pesan Error:** Seluruh input divalidasi di backend menggunakan Laravel Form Request atau `$request->validate()`, menampilkan pesan kesalahan yang jelas pada form.

### 5.4 CRUD Berita & Pengumuman (`/admin/informasi`)
- **Akses:** `admin` dan `editor`.
- Field: `title`, `slug` (unik), `type` (`news` atau `announcement`), `excerpt`, `content`, `thumbnail` (opsional, upload gambar), `is_published`, `published_at`.
- Mendukung paginasi, filter tipe, dan pencarian di halaman daftar admin.

### 5.5 CRUD Program Layanan / Program Studi (`/admin/program`)
- **Akses:** `admin` dan `editor`.
- Field: `name`, `slug` (unik), `category`, `target_audience`, `summary`, `description`, `thumbnail`, `is_active`.
- Mendukung paginasi dan pencarian.

### 5.6 CRUD Fasilitas (`/admin/fasilitas`)
- **Akses:** `admin` dan `editor`.
- Field: `name`, `slug` (unik), `location`, `capacity`, `description`, `image`, `is_active`.
- Mendukung paginasi.

### 5.7 Manajemen Pengaturan & Profil Portal (`/admin/pengaturan`)
- **Akses:** Hanya `admin` (`editor` mendapat `403`).
- Mengelola data dinamis halaman beranda & profil: judul/subjudul Hero, gambar Hero, nama & sambutan Kepala Unit, foto Kepala Unit, Visi, Misi, alamat, telepon, email, dan jam layanan pada Footer.

### 5.8 Manajemen Pengguna (`/admin/pengguna`)
- **Akses:** Hanya `admin` (`editor` mendapat `403`).
- Daftar pengguna dengan paginasi.
- Tambah pengguna baru (nama, email unik, password minimal 8 karakter, role `admin`/`editor`).
- Edit nama, email, role, serta opsional ubah password.
- Hapus pengguna (dengan pengaman agar admin tidak menghapus akunnya sendiri yang sedang login).

---

## 6. Arsitektur Data & Skema Database

Untuk memenuhi syarat minimal 4 tabel utama selain `users` serta memastikan kelancaran migrasi dari **MySQL (lokal)** ke **PostgreSQL (Supabase)**, tipe kolom menggunakan tipe portabel Laravel (menghindari `ENUM` native MySQL yang sulit dimodifikasi lintas DBMS; gunakan `string` dengan validasi di aplikasi).

### 6.1 Daftar Tabel Utama (5 Tabel Utama selain `users`)

1. **`users`** (Tabel Autentikasi & Role)
   - `id` (PK)
   - `name` (`string`)
   - `email` (`string`, unique)
   - `password` (`string`)
   - `role` (`string`, default `'editor'`, nilai: `'admin'` | `'editor'`)
   - `remember_token`, `created_at`, `updated_at`

2. **`language_tests`** *(Tabel Modul Khusus — Jadwal Tes Bahasa & Info Tarif)*
   - `id` (PK)
   - `title` (`string`)
   - `slug` (`string`, unique)
   - `test_type` (`string`)
   - `schedule_date` (`date`)
   - `start_time` (`time`)
   - `end_time` (`time`)
   - `mode` (`string`, `'offline'` | `'online'` | `'hybrid'`)
   - `location` (`string`)
   - `quota` (`integer`)
   - `fee_internal` (`integer`, satuan Rupiah)
   - `fee_external` (`integer`, satuan Rupiah)
   - `requirements` (`text`, nullable)
   - `description` (`text`)
   - `registration_link` (`string`, nullable)
   - `thumbnail` (`string`, nullable — path/URL gambar di storage)
   - `status` (`string`, default `'open'`, nilai: `'open'` | `'full'` | `'closed'`)
   - `is_published` (`boolean`, default `true`)
   - `user_id` (FK -> `users.id`, nullable, `nullOnDelete`)
   - `created_at`, `updated_at`

3. **`posts`** *(Berita & Pengumuman)*
   - `id` (PK)
   - `title` (`string`)
   - `slug` (`string`, unique)
   - `type` (`string`, `'news'` | `'announcement'`)
   - `excerpt` (`text`, nullable)
   - `content` (`text`)
   - `thumbnail` (`string`, nullable)
   - `is_published` (`boolean`, default `true`)
   - `published_at` (`timestamp`, nullable)
   - `user_id` (FK -> `users.id`, nullable, `nullOnDelete`)
   - `created_at`, `updated_at`

4. **`programs`** *(Program Layanan Bahasa & Program Studi)*
   - `id` (PK)
   - `name` (`string`)
   - `slug` (`string`, unique)
   - `category` (`string`)
   - `target_audience` (`string`, nullable)
   - `summary` (`text`, nullable)
   - `description` (`text`)
   - `thumbnail` (`string`, nullable)
   - `is_active` (`boolean`, default `true`)
   - `created_at`, `updated_at`

5. **`facilities`** *(Fasilitas Unit Bahasa)*
   - `id` (PK)
   - `name` (`string`)
   - `slug` (`string`, unique)
   - `location` (`string`, nullable)
   - `capacity` (`integer`, nullable)
   - `description` (`text`)
   - `image` (`string`, nullable)
   - `is_active` (`boolean`, default `true`)
   - `created_at`, `updated_at`

6. **`site_settings`** *(Konfigurasi Hero, Sambutan, Visi-Misi, & Footer)*
   - `id` (PK)
   - `key` (`string`, unique)
   - `value` (`text`, nullable)
   - `created_at`, `updated_at`

### 6.2 Strategi Penyimpanan Gambar & Migrasi Cloud
- Seluruh unggahan gambar (thumbnail jadwal tes, berita, program, foto fasilitas, foto sambutan/hero) disimpan menggunakan Laravel Filesystem abstraction (`Storage::disk(...)`), sehingga di lokal menggunakan disk `public` (`storage/app/public`) dan saat online di Vercel menggunakan disk S3-compatible yang mengarah ke **Supabase Storage**.
- Pada proyek Supabase, **Data API (PostgREST)** wajib **dinonaktifkan** sesuai ketentuan soal; aplikasi Laravel terhubung langsung ke PostgreSQL menggunakan koneksi database (`DB_CONNECTION=pgsql`).

---

## 7. Kebutuhan Non-Fungsional & Pengujian

### 7.1 UI/UX & Responsivitas
- Desain visual bersih, profesional, dan konsisten dengan identitas akademik perguruan tinggi.
- Layout wajib rapi dan bebas *horizontal overflow* pada viewport **360 px** (mobile) dan **1366 px** (desktop).
- Interaksi UI ringan (menu mobile, filter tab, modal konfirmasi hapus, preview gambar) ditangani dengan **Alpine.js** tanpa ketergantungan framework JS berat.

### 7.2 Keamanan & Kualitas Kode
- Proteksi CSRF aktif pada seluruh form `POST`/`PUT`/`PATCH`/`DELETE`.
- Output konten teks di Blade menggunakan escaping `{{ ... }}` untuk mencegah XSS.
- Validasi server-side menyeluruh termasuk tipe mime & ukuran unggahan gambar (`image|mimes:jpg,jpeg,png,webp|max:2048`).
- Tidak mengunggah file `.env`, API key, atau kredensial sensitif ke repositori GitHub.

### 7.3 Rencana Automated Feature Testing (`php artisan test`)
Minimal **5 feature test** harus lulus sebelum deployment:
1. **Halaman Publik Dapat Diakses & Menampilkan Modul Khusus:** Memastikan halaman `/` dan `/jadwal-tes` mengembalikan HTTP `200` serta menampilkan data `language_tests` yang berstatus `is_published = true` (termasuk halaman detail `/jadwal-tes/{slug}`).
2. **Otorisasi Role — Editor Ditolak (403) pada Manajemen Pengguna:** Memastikan user dengan role `editor` mendapat respons HTTP **`403 Forbidden`** saat mengakses indeks, form tambah, simpan, edit, maupun hapus di `/admin/pengguna` (serta `/admin/pengaturan`), sedangkan `admin` mendapat `200`.
3. **CRUD Modul Khusus (`language_tests`) & Slug Unik:** Memastikan user terautentikasi (`admin`/`editor`) dapat membuat, memperbarui, dan menghapus jadwal tes bahasa beserta tarifnya, serta menghasilkan slug unik otomatis apabila judul sama.
4. **Validasi Server-Side pada Input Jadwal Tes & Konten:** Memastikan request dengan data tidak valid (mis. field wajib kosong, tarif negatif, jam selesai sebelum jam mulai, atau duplikasi slug manual) ditolak dengan error validasi sesi.
5. **CRUD Konten Publik (Berita/Pengumuman) & Paginasi:** Memastikan admin/editor dapat mengelola `posts`, konten berstatus draft tidak muncul di halaman publik, dan daftar publik/admin menerapkan paginasi dengan benar.

---

## 8. Kriteria Selesai (Definition of Done)

Proyek dinyatakan selesai apabila seluruh poin berikut terpenuhi dan terdokumentasi:

- [ ] **Tugas 1:** Dokumen `docs/PRD.md` tersusun lengkap (fitur publik, admin, hak akses, data, kriteria selesai).
- [ ] **Tugas 2:** `AGENTS.md` dan `docs/prompt-desain.md` dibuat berdasarkan PRD ini.
- [ ] **Tugas 3–6:** Desain UI dibuat di Google Stitch (minimal 2 kali revisi), API key disiapkan, MCP Stitch terhubung ke Antigravity IDE, dan hasil desain diekspor ke folder `design/`.
- [ ] **Tugas 7:** OpenCode terpasang dan proyek Laravel 13 + Tailwind CSS + Alpine.js diinisialisasi dalam repositori Git.
- [ ] **Tugas 8:** Prompt frontend dibuat dan seluruh halaman publik (termasuk modul khusus Jadwal Tes & Tarif) dibangun rapi pada 360 px dan 1366 px.
- [ ] **Tugas 9:** Prompt backend dibuat, migration & seeder untuk 5 tabel utama selain `users` berjalan, autentikasi + 2 role (`admin`, `editor`) aktif, CRUD lengkap berfungsi, validasi server & paginasi berjalan, dan minimal 5 feature test (`php artisan test`) lulus 100%.
- [ ] **Tugas 10–11:** Proyek Supabase dibuat dengan **Data API nonaktif**, database dimigrasikan ke PostgreSQL (`php artisan migrate --seed`), dan unggahan gambar terhubung ke **Supabase Storage**.
- [ ] **Tugas 12:** Aplikasi dideploy ke **Vercel**, dapat diakses publik tanpa login, fitur publik & admin berjalan normal di internet, serta seluruh berkas pengumpulan (tautan online, repositori GitHub tanpa `.env`, folder `docs/`, laporan PDF, dan video simulasi 5–8 menit) siap dikumpulkan sebelum batas waktu **29 Desember 2026**.
