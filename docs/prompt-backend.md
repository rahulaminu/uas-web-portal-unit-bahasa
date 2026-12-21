# Prompt Backend — Autentikasi, RBAC, Migration, dan CRUD Panel Admin

Dokumen ini adalah prompt terstruktur untuk agen pengembang guna membangun **seluruh backend Portal Resmi Unit Bahasa Perguruan Tinggi** sesuai [PRD.md](PRD.md) dan aturan di [AGENTS.md](../AGENTS.md). Prompt ini adalah kelanjutan Tugas 8 (halaman publik selesai) dan menjadi acuan Tugas 9.

---

## 1. Peran & Tujuan

Kamu adalah backend engineer untuk proyek **Laravel 13 + Blade + Tailwind CSS v4 + Alpine.js**. Bangun lapisan data, autentikasi, otorisasi berbasis role, dan seluruh modul CRUD panel admin, termasuk modul khusus **Jadwal Tes Bahasa & Info Tarif**. Seluruh input wajib divalidasi di server dan seluruh daftar wajib berpaginasi server-side.

Jangan menambah framework JS berat atau paket baru yang tidak perlu. Gunakan fitur bawaan Laravel (Eloquent, validasi, middleware, `Storage`, `Hash`) semaksimal mungkin.

---

## 2. Stack & Batasan Wajib

- **Framework:** Laravel 13, Blade, Tailwind CSS v4, Alpine.js.
- **Database lokal:** SQLite/MySQL; produksi PostgreSQL Supabase. Semua migration harus portabel: **tanpa kolom `ENUM` native**, gunakan `string` + validasi `Rule::in([...])` di aplikasi.
- **Media:** gunakan abstraksi `Storage::disk(config('filesystems.media_disk', 'public'))`. Lokal memakai disk `public`, produksi memakai disk S3-compatible Supabase Storage. Jangan pernah menghapus aset statis bawaan (`images/...`).
- **Keamanan:** seluruh form `POST/PUT/PATCH/DELETE` memakai `@csrf` dan `@method(...)`; output Blade memakai `{{ }}`; password di-hash melalui cast `hashed`; `.env` dan kredensial tidak boleh di-commit.
- **Baseline publik:** jangan merusak 9 rute publik dan 7 feature test publik yang sudah lulus (`tests/Feature/PublicPagesTest.php`).

---

## 3. Skema Database & Seeder

Migration yang sudah tersedia: `language_tests`, `posts`, `programs`, `facilities`, `site_settings`. Lengkapi:

1. **Kolom `role` pada `users`** melalui migration baru `add_role_to_users_table`: `string('role')->default('editor')`. Nilai valid `admin` | `editor`.
2. **`users`:** `name`, `email` (unique), `password`, `role` (default `editor`), `remember_token`, timestamps.
3. **`language_tests`:** `title`, `slug` (unique), `test_type`, `schedule_date` (date), `start_time`/`end_time` (time), `mode` (`offline`/`online`/`hybrid`), `location`, `quota`, `registered_count`, `fee_internal`, `fee_external`, `requirements` (nullable), `description`, `registration_link` (nullable), `thumbnail` (nullable), `status` (`open`/`full`/`closed`), `is_published`, `user_id` (FK nullable `nullOnDelete`).
4. **`posts`:** `title`, `slug` (unique), `type` (`news`/`announcement`), `excerpt`, `content`, `thumbnail`, `is_published`, `published_at`, `user_id`.
5. **`programs`:** `name`, `slug` (unique), `category`, `target_audience`, `summary`, `description`, `thumbnail`, `is_active`.
6. **`facilities`:** `name`, `slug` (unique), `location`, `capacity`, `description`, `image`, `is_active`.
7. **`site_settings`:** `key` (unique), `value` (text nullable).

**Seeder:** `DatabaseSeeder` membuat akun minimal satu `admin` dan satu `editor` secara idempoten (`updateOrCreate`) dengan password ter-hash, lalu memanggil `PortalContentSeeder`. `UserFactory` memiliki default role dan state `admin()` / `editor()`.

---

## 4. Autentikasi & Otorisasi (RBAC)

### 4.1 Autentikasi
- `GET /login` menampilkan form login (email, password, remember opsional).
- `POST /login` memvalidasi email/password, `Auth::attempt`, regenerasi session, redirect ke `/admin/dashboard` (menghormati `intended`).
- `POST /logout` (wajib auth + CSRF) logout, invalidasi session, regenerasi token, redirect ke `/login`.
- Semua rute `/admin/*` dilindungi middleware `auth`. Guest diarahkan ke `/login`.

### 4.2 Role & Middleware
- Middleware `EnsureUserHasRole` (alias `role`) memeriksa `$request->user()->role`; jika tidak diizinkan → **HTTP `403 Forbidden`**.
- Grup `/admin/*` untuk `admin` dan `editor`: dashboard, jadwal-tes, informasi, program, fasilitas.
- Grup khusus `role:admin`: `/admin/pengaturan*` dan `/admin/pengguna*`.
- `editor` wajib mendapat `403` untuk semua method (GET/POST/PUT/PATCH/DELETE) pada kedua modul admin-only tersebut, bukan redirect.
- Admin tidak boleh menghapus akunnya sendiri yang sedang login; tolak dengan pesan error dan data tetap ada.

---

## 5. Rute Admin & Perilaku Controller

Prefix `/admin`, nama rute `admin.*`:

| Method & URI | Nama | Controller | Akses | Perilaku |
| --- | --- | --- | --- | --- |
| `GET /admin` | - | redirect | auth | Redirect ke `/admin/dashboard` |
| `GET /admin/dashboard` | `admin.dashboard` | `Admin\DashboardController` | admin+editor | Statistik ringkas: jadwal tes terbit, sesi buka, berita terbit, program aktif, fasilitas aktif; jumlah pengguna hanya untuk admin |
| Resource `/admin/jadwal-tes` | `admin.schedules.*` | `Admin\ScheduleController` | admin+editor | CRUD `language_tests`; index: `q`, filter `type` & `status`, paginasi `withQueryString()` |
| Resource `/admin/informasi` | `admin.posts.*` | `Admin\PostController` | admin+editor | CRUD `posts`; index: `q`, filter `type`, paginasi |
| Resource `/admin/program` | `admin.programs.*` | `Admin\ProgramController` | admin+editor | CRUD `programs`; index: `q`, paginasi |
| Resource `/admin/fasilitas` | `admin.facilities.*` | `Admin\FacilityController` | admin+editor | CRUD `facilities`; index: `q`, paginasi |
| `GET/PUT /admin/pengaturan` | `admin.settings.edit/update` | `Admin\SettingController` | admin saja | Form & update seluruh key `site_settings`; unggah `hero_image` & `head_photo` |
| Resource `/admin/pengguna` | `admin.users.*` | `Admin\UserController` | admin saja | CRUD `users`; index: `q`, filter `role`, paginasi; larang hapus diri sendiri |

Nama parameter route model binding: `languageTest`, `post`, `program`, `facility`, `user`.

---

## 6. Aturan Validasi Server-Side

Semua validasi menggunakan Form Request atau `$request->validate()`; error dikembalikan sebagai session validation error dan ditampilkan di form.

### 6.1 Jadwal Tes (`language_tests`)
- `title`: required, string, max 150.
- `slug`: opsional, string, max 160, format huruf kecil/angka/tanda hubung. Jika kosong → dibuat otomatis dari `title` dan dijamin unik dengan sufiks (`-2`, `-3`, ...) bila judul sama. Jika diisi manual dan sudah dipakai record lain → error validasi unik.
- `test_type`: required, string, max 100 (mis. TOEFL Prediction, TOEFL ITP, TOEIC, IELTS, UKBI).
- `schedule_date`: required, date valid.
- `start_time`: required, `date_format:H:i`.
- `end_time`: required, `date_format:H:i`, **harus setelah `start_time`**.
- `mode`: required, `in:offline,online,hybrid`.
- `location`: required, string, max 150.
- `quota`: required, integer, min 1.
- `registered_count`: opsional, integer, min 0 (default 0).
- `fee_internal`, `fee_external`: required, integer, min 0 (tolak negatif).
- `requirements`: opsional, string.
- `description`: required, string.
- `registration_link`: opsional, URL valid, max 255.
- `thumbnail`: opsional, `image|mimes:jpg,jpeg,png,webp|max:2048`.
- `status`: required, `in:open,full,closed`.
- `is_published`: required, boolean.

### 6.2 Berita & Pengumuman (`posts`)
- `title` required max 200; `slug` opsional unik (auto bila kosong); `type` required `in:news,announcement`; `excerpt` opsional; `content` required; `thumbnail` opsional `image|mimes:jpg,jpeg,png,webp|max:2048`; `is_published` required boolean; `published_at` opsional date. Saat diterbitkan dan `published_at` kosong → isi `now()`. Saat create set `user_id` = user login.

### 6.3 Program (`programs`)
- `name` required max 150; `slug` opsional unik (auto); `category` required max 100; `target_audience` opsional max 150; `summary` opsional; `description` required; `thumbnail` opsional gambar; `is_active` required boolean.

### 6.4 Fasilitas (`facilities`)
- `name` required max 150; `slug` opsional unik (auto); `location` opsional max 150; `capacity` opsional integer min 0; `description` required; `image` opsional gambar; `is_active` required boolean.

### 6.5 Pengguna (`users`)
- `name` required max 150; `email` required email max 255 unik (abaikan record sendiri saat update); `role` required `in:admin,editor`; `password` required min 8 saat create, opsional min 8 saat update (kosong = tidak diubah).

### 6.6 Pengaturan (`site_settings`)
- Hanya key yang dikenal: `site_name`, `site_tagline`, `site_institution`, `site_description`, `hero_badge`, `hero_title`, `hero_subtitle`, `hero_image`, `head_name`, `head_title`, `head_photo`, `head_greeting`, `head_greeting_full`, `vision`, `mission`, `about`, `service_support`, `address`, `footer_description`, `office_hours`, `phone`, `email`, `payment_terms`, `internal_fee_note`, `external_fee_note`.
- `email` opsional email; `hero_image` & `head_photo` opsional `image|mimes:jpg,jpeg,png,webp|max:2048`; teks lainnya opsional string.
- Setelah update panggil `Portal::flushSettings()`.

---

## 7. Penyimpanan Media

Helper `App\Support\Media`:
- `store(?UploadedFile $file, ?string $oldPath, string $directory): ?string` — simpan ke disk `config('filesystems.media_disk', 'public')`; bila ada file baru, hapus path lama yang bukan aset statis (`images/...`) atau URL absolut.
- `delete(?string $path): void` — hapus dari media disk dengan penjagaan yang sama.
- Direktori: `language-tests`, `posts`, `programs`, `facilities`, `settings`.

Helper `App\Support\Slug::unique(string $modelClass, string $source, ?int $ignoreId = null): string` menghasilkan slug unik dari teks sumber.

---

## 8. Tampilan Panel Admin

- Layout `resources/views/layouts/admin.blade.php`: sidebar navy `primary` di desktop (`lg:flex`), topbar dengan judul halaman, nama + badge role, dan tombol Logout (`POST /logout`). Di mobile/360 px: topbar navy dengan tombol hamburger Alpine.js dan drawer menu yang bisa dibuka/tutup.
- Menu sidebar: Dashboard, Jadwal Tes & Tarif, Berita & Pengumuman, Program, Fasilitas; khusus admin: Pengaturan Situs, Manajemen Pengguna. Tautan "Lihat Portal Publik". Item aktif disorot.
- Flash message sukses (`session('status')`) dan error (`session('error')`) ditampilkan rapi.
- Halaman login `resources/views/auth/login.blade.php` mengikuti token desain publik (font Plus Jakarta Sans + Inter, warna `primary`, dsb.).
- CRUD index: tabel di desktop dan daftar kartu / scroll aman di 360 px; form create/edit konsisten dengan desain panel admin; preview/hapus memakai Alpine.js; tidak ada horizontal overflow halaman pada 360 px dan 1366 px.
- Halaman daftar memakai partial paginasi yang sudah ada (`partials.pagination`) dengan `withQueryString()`.

---

## 9. Rencana Pengujian (`php artisan test`)

Tambahkan feature test backend yang mencakup minimal:
1. Guest diarahkan ke `/login` saat mengakses `/admin/dashboard`; login berhasil/failed dan logout bekerja.
2. `editor` mendapat **403** pada seluruh aksi `/admin/pengguna*` dan `/admin/pengaturan*`, tetapi boleh mengakses dashboard dan CRUD konten/jadwal.
3. `admin` dapat mengakses manajemen pengguna dan pengaturan; tidak dapat menghapus akunnya sendiri.
4. CRUD `language_tests`: create, update, delete, upload gambar via `Storage::fake`, slug otomatis unik saat judul sama, `user_id` terisi.
5. Validasi server menolak input tidak valid: field wajib kosong, tarif negatif, `end_time <= start_time`, kuota < 1, mode/status tidak valid, slug manual duplikat, file gambar tidak valid.
6. CRUD `posts`, `programs`, `facilities` dan paginasi/filter/pencarian; draft/nonaktif tetap tersembunyi di publik.
7. Update `site_settings` mengubah konten beranda/profil publik.
8. Seluruh test publik lama tetap lulus.

Checklist akhir:
- `php artisan migrate:fresh --seed` sukses.
- `npm run build` sukses.
- `php artisan test` seluruhnya lulus.
- Verifikasi tampilan admin pada viewport 360 px dan 1366 px tanpa horizontal scroll.
