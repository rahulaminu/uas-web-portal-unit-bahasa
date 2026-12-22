# AGENTS.md — Panduan Agen Pengembang Portal Unit Bahasa

Dokumen ini menjadi panduan utama bagi agen AI (Antigravity IDE, OpenCode, dan asisten pengkodean lainnya) dalam membangun **Portal Resmi Unit Bahasa Perguruan Tinggi** beserta modul khusus **Jadwal Tes Bahasa dan Info Tarif**.

Selalu rujuk [docs/PRD.md](docs/PRD.md) sebagai sumber kebenaran spesifikasi fitur, hak akses, dan struktur data.

---

## 1. Ringkasan Proyek & Stack Wajib

- **Institusi:** Unit Bahasa Perguruan Tinggi (UPT Bahasa)
- **Modul Khusus:** Jadwal Tes Bahasa dan Info Tarif (tabel utama: `language_tests`)
- **Framework & Template:** Laravel 13, Blade
- **Styling & Interaktivitas:** Tailwind CSS, Alpine.js (tanpa React/Vue/SPA bundler terpisah)
- **Database Lokal:** PostgreSQL 17 via Docker (`compose.yaml`, port 5433; lihat [docs/migrasi-postgresql.md](docs/migrasi-postgresql.md))
- **Database & Storage Produksi:** PostgreSQL (Supabase — **Data API dinonaktifkan**) & Supabase Storage (untuk seluruh unggahan gambar)
- **Deployment Target:** Vercel
- **Referensi Desain UI:** Folder `design/` (hasil ekspor dari Google Stitch melalui MCP)

---

## 2. Arsitektur & Konvensi Kode

### 2.1 Struktur Rute & Penamaan
- **Rute Publik (tanpa login):**
  - `/` — Beranda (Hero, Sambutan, Ringkasan Jadwal Tes & Tarif, Visi-Misi, Program, Berita & Pengumuman, Fasilitas, Footer)
  - `/profil` — Profil lengkap, Sambutan Kepala Unit, Visi & Misi
  - `/jadwal-tes` — Daftar Jadwal Tes Bahasa & Info Tarif (filter jenis tes, status, pencarian, paginasi)
  - `/jadwal-tes/{languageTest:slug}` — Detail jadwal tes, syarat, & rincian tarif
  - `/informasi` — Daftar Berita & Pengumuman (filter tipe, pencarian, paginasi)
  - `/informasi/{post:slug}` — Detail berita/pengumuman
  - `/program` & `/program/{program:slug}` — Daftar & detail program layanan bahasa
  - `/fasilitas` — Daftar fasilitas Unit Bahasa
- **Rute Autentikasi & Admin:**
  - `/login`, `/logout`
  - Prefix `/admin/*` dilindungi middleware `auth`.
  - Modul konten (`admin` & `editor`): `/admin/dashboard`, `/admin/jadwal-tes`, `/admin/informasi`, `/admin/program`, `/admin/fasilitas`.
  - Modul khusus `admin` saja (`editor` wajib menerima HTTP **`403`**): `/admin/pengaturan*` dan `/admin/pengguna*`.

### 2.2 Aturan Database & Portabilitas MySQL → PostgreSQL
1. **Jangan gunakan kolom `ENUM` native SQL** di migration karena berisiko saat migrasi antara MySQL dan PostgreSQL. Gunakan `$table->string('status')->default('open')` atau `$table->string('role')->default('editor')`, lalu validasi nilai yang diizinkan di sisi Laravel (`Rule::in([...])`).
2. Gunakan tipe standar Laravel (`id()`, `string()`, `text()`, `integer()`, `boolean()`, `date()`, `time()`, `timestamp()`, `foreignId()->constrained()->nullOnDelete()`).
3. Pastikan setiap konten publik yang memiliki halaman detail (`language_tests`, `posts`, `programs`, dan `facilities`) memiliki kolom `slug` bertipe `string()->unique()`.
4. Seluruh daftar di halaman publik dan tabel admin wajib menggunakan **paginasi server-side** (`->paginate(...)` dengan `->withQueryString()`).

### 2.3 Penyimpanan Gambar (Local Storage → Supabase Storage)
- Gunakan abstraksi `Storage::disk(config('filesystems.media_disk', 'public'))` (atau disk default yang dikonfigurasi lewat `.env`) saat menyimpan, memperbarui, dan menghapus gambar, serta buat helper konsisten untuk URL gambar agar bekerja mulus baik di disk `public` lokal maupun disk `s3` (Supabase Storage) di produksi.
- Validasi setiap unggahan gambar di server: `image|mimes:jpg,jpeg,png,webp|max:2048`.

### 2.4 Keamanan & Frontend
- Semua input user wajib divalidasi di server menggunakan Laravel Form Request atau `$request->validate()`.
- Semua form wajib menyertakan `@csrf` dan `@method(...)` sesuai HTTP verb.
- Di template Blade, selalu tampilkan teks dengan `{{ $var }}` (escaped) untuk mencegah XSS.
- Gunakan **Alpine.js** untuk interaksi ringan (toggle menu mobile, filter UI, preview gambar sebelum upload, modal konfirmasi hapus).
- Desain responsif wajib rapi dan bebas horizontal scroll pada lebar layar **360 px** (mobile) dan **1366 px** (desktop).

---

## 3. Aturan Hak Akses (RBAC)

- Simpan kolom `role` pada tabel `users` dengan nilai valid: `'admin'` atau `'editor'`.
- Implementasikan middleware peran (misal `EnsureUserHasRole` / alias `role:admin`) dan/atau Policy.
- **Role `editor`** diizinkan mengelola `language_tests`, `posts`, `programs`, dan `facilities`, tetapi **wajib ditolak dengan HTTP `403 Forbidden`** saat mengakses rute `/admin/pengguna*` atau `/admin/pengaturan*` (termasuk request langsung via URL maupun method `POST`/`PUT`/`DELETE`).
- **Role `admin`** diizinkan mengakses semua modul, tetapi dicegah menghapus akunnya sendiri yang sedang login.

---

## 4. Batasan Keamanan Repositori

- **DILARANG keras** mengunggah atau melakukan commit file `.env`, API key Stitch/Supabase, password database, atau kredensial rahasia apa pun ke GitHub.
- Pastikan `.gitignore` mengecualikan `.env`, `/vendor`, `/node_modules`, `/public/storage`, dan file sementara.
- Cantumkan seluruh variabel environment yang dibutuhkan di `.env.example` dengan nilai placeholder kosong/aman.

---

## 5. Checklist Verifikasi Wajib Sebelum Selesai

Setiap kali agen menyelesaikan perubahan kode, lakukan verifikasi berikut:
1. Jalankan `php artisan test` dan pastikan seluruh test lulus tanpa ada yang dilewati.
2. Pastikan tersedia minimal **5 feature test**, termasuk:
   - Akses halaman publik (`/`, `/jadwal-tes`, `/jadwal-tes/{slug}`) mengembalikan `200` dan menampilkan data yang dipublikasikan.
   - User dengan role `editor` ditolak dengan status **`403`** pada rute manajemen pengguna (`/admin/pengguna*`).
   - CRUD modul khusus `language_tests` berjalan normal dengan pembuatan/penjagaan `slug` unik.
   - Validasi server-side menolak input tidak valid (mis. tarif negatif, kolom wajib kosong, jam selesai <= jam mulai).
   - Konten draft tidak bocor ke publik dan paginasi bekerja dengan benar.
3. Pastikan PostgreSQL lokal aktif (`docker compose up -d`), lalu jalankan `php artisan migrate:fresh --seed` (atau verifikasi seeder idempoten) untuk memastikan migrasi bersih.
4. Periksa tampilan di viewport **360 px** dan **1366 px** agar sesuai desain di `design/` dan tidak ada overflow horizontal.
