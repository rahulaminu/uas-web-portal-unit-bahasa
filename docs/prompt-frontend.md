# Prompt Frontend — Halaman Publik Portal Unit Bahasa

Dokumen ini adalah prompt terstruktur untuk agen pengembang (OpenCode / Antigravity) guna membangun **seluruh halaman publik** Portal Resmi Unit Bahasa Perguruan Tinggi sesuai [PRD.md](PRD.md) dan acuan visual di folder `design/`. Prompt ini adalah kelanjutan Tugas 7 (proyek Laravel 13) dan menjadi dasar Tugas 8.

---

## 1. Peran & Tujuan

Kamu adalah frontend engineer untuk proyek **Laravel 13 + Blade + Tailwind CSS v4 + Alpine.js**. Bangun seluruh halaman publik yang responsif (rapi pada **360 px** dan **1366 px**), mengikuti design system di `design/unit_bahasa_design_system.md`, dan terhubung ke data dinamis dari database (bukan hardcode di view).

Jangan menggunakan React/Vue/SPA bundler terpisah. Interaksi ringan hanya dengan Alpine.js.

---

## 2. Stack & Batasan Wajib

- **Template:** Blade (`resources/views`), layout publik tunggal + partial/komponen.
- **Styling:** Tailwind CSS v4 (Vite, konfigurasi token di `resources/css/app.css`). Salin token warna, font, radius, dan skala teks dari `design/unit_bahasa_design_system.md`.
- **Interaktivitas:** Alpine.js (menu mobile, panel detail, toggle). Tidak ada framework JS berat.
- **Ikon:** Material Symbols Outlined (Google Fonts) atau SVG inline.
- **Font:** Plus Jakarta Sans (heading) dan Inter (body/label), dengan `font-variant-numeric: tabular-nums` untuk semua nominal Rupiah, tanggal, jam, dan kuota.
- **Gambar:** gunakan helper `Portal::mediaUrl($path)` yang mendukung path aset publik (`images/...`) maupun file di Storage disk `media_disk` (`public` lokal / S3 Supabase di produksi).
- **Keamanan output:** semua teks dinamis ditampilkan dengan `{{ ... }}` (escaped), bukan `{!! ... !!}`.
- **Bahasa antarmuka:** Bahasa Indonesia formal-akademik.
- **Tanpa horizontal scroll** pada lebar 360 px; navigasi berubah menjadi menu hamburger dan tabel jadwal berubah menjadi kartu bertumpuk.

---

## 3. Token Desain (Tailwind v4 `@theme`)

- **Warna:** `primary #0F294A`, `on-primary #FFFFFF`, `primary-container #EBF1FF`, `on-primary-container #001B3B`, `primary-hover #183152`, `teal #0D9488`, `secondary-dark #006A61`, `teal-container #E6FAF7`, `on-teal-container #003732`, `amber #D97706`, `amber-container #FFEDE3`, `on-amber-container #4D2600`, `surface #F8FAFC`, `surface-card #FFFFFF`, `surface-subtle #F1F5F9`, `on-surface #0F172A`, `on-surface-muted #475569`, `outline #E2E8F0`, `outline-strong #CBD5E1`, `error #BA1A1A`, `error-container #FFDAD6`, `on-error-container #410002`.
- **Radius:** tombol/input `8px` (`rounded-lg`), kartu `12px` (`rounded-xl`), panel besar `16px`, badge kapsul `rounded-full`.
- **Layout:** kontainer `max-w-[1240px] mx-auto px-4 md:px-8`; seksi `py-10 md:py-16`; jarak grid `gap-6`; gutter besar `gap-8`.
- **Teks:** display 44/52 (mobile 28/36), headline-lg 32/40, headline-md 24/32, headline-sm 20/28, title-lg 18/26, title-md 16/24, body-lg 16/24, body-md 14/22, body-sm 13/20, label-lg 14/20, label-md 12/16, label-sm 12/14.
- **Elevasi:** kartu putih di atas `surface` dengan `border border-outline shadow-sm`; hover kartu `border-outline-strong`; transisi `150ms`.

---

## 4. Kontrak Data (Model & Tabel)

Gunakan model Eloquent berikut (migration & seeder disiapkan agar halaman publik berjalan dengan data nyata):

| Model | Tabel | Kolom utama | Aturan tampil publik |
| --- | --- | --- | --- |
| `LanguageTest` | `language_tests` | `title`, `slug`, `test_type`, `schedule_date`, `start_time`, `end_time`, `mode`, `location`, `quota`, `registered_count`, `fee_internal`, `fee_external`, `requirements`, `description`, `registration_link`, `thumbnail`, `status` (`open`/`full`/`closed`), `is_published` | Hanya `is_published = true`; sisa kuota = `max(0, quota - registered_count)`, dipaksa `0` saat `status = full` |
| `Post` | `posts` | `title`, `slug`, `type` (`news`/`announcement`), `excerpt`, `content`, `thumbnail`, `is_published`, `published_at` | Hanya `is_published = true` dan (`published_at` null atau `<= now()`) |
| `Program` | `programs` | `name`, `slug`, `category`, `target_audience`, `summary`, `description`, `thumbnail`, `is_active` | Hanya `is_active = true` |
| `Facility` | `facilities` | `name`, `slug`, `location`, `capacity`, `description`, `image`, `is_active` | Hanya `is_active = true` |
| `SiteSetting` | `site_settings` | `key`, `value` | Dibaca lewat `Portal::setting($key, $default)` untuk hero, sambutan, visi-misi, kontak, footer |

Helper `App\Support\Portal` menyediakan: `setting()`, `rupiah()` (format `Rp 75.000`), `dateLong()` (`Senin, 12 Januari 2027`), `dateShort()` (`12 Jan 2027`), `timeRange()` (`08.30 – 11.00 WIB`), `modeLabel()`, `statusLabel()`, `lines()`, `mediaUrl()`.

---

## 5. Rute & Perilaku Controller

| Rute | Nama | Controller | Perilaku |
| --- | --- | --- | --- |
| `GET /` | `home` | `HomeController` | Hero dari settings, 3 jadwal `open` terdekat, sambutan kepala unit, visi-misi, 3 program aktif, 3 informasi terbaru terbit, 3 fasilitas aktif |
| `GET /profil` | `profile` | `PageController@profile` | Profil lengkap, sambutan, visi, misi, informasi layanan dari settings |
| `GET /jadwal-tes` | `schedules.index` | `ScheduleController@index` | Filter `q` (judul/lokasi), `type` (test_type), `status` (open/full/closed), paginasi server-side 6 per halaman + `withQueryString()` |
| `GET /jadwal-tes/{slug}` | `schedules.show` | `ScheduleController@show` | Cari berdasarkan `slug` dan `is_published = true`; selain itu `404` |
| `GET /informasi` | `posts.index` | `PostController@index` | Hanya terbit; filter `type` (news/announcement) dan `q` (judul/ringkasan); paginasi 9 + `withQueryString()` |
| `GET /informasi/{slug}` | `posts.show` | `PostController@show` | Hanya terbit; draft `404` |
| `GET /program` | `programs.index` | `ProgramController@index` | Hanya `is_active`; paginasi 6 |
| `GET /program/{slug}` | `programs.show` | `ProgramController@show` | Hanya aktif; nonaktif `404` |
| `GET /fasilitas` | `facilities.index` | `PageController@facilities` | Hanya aktif; paginasi 9 |

Semua daftar memakai paginasi server-side dan partial paginasi kustom berbahasa Indonesia (`Menampilkan X–Y dari N ...`, tombol `Sebelumnya`/`Berikutnya`).

---

## 6. Spesifikasi Halaman

### 6.1 Layout Publik (`layouts/public.blade.php`)
- Navbar sticky putih: logo ikon `school` + nama unit, menu desktop (Beranda, Profil, Program, Fasilitas, Jadwal Tes & Tarif, Informasi) dengan status aktif, dan tombol `Masuk Admin`.
- Mobile (< `lg`): logo + tombol hamburger Alpine (`x-data`, `x-show`, `x-cloak`, `aria-expanded`, `aria-controls`), panel menu vertikal.
- Footer navy 4 kolom (identitas + alamat, tautan cepat, jam operasional & kontak, hak cipta + tautan admin); bertumpuk 1 kolom di mobile.

### 6.2 Beranda (`/`)
1. **Hero:** badge teal, judul display, subjudul, CTA primer `Lihat Jadwal Tes & Tarif` dan sekunder `Jelajahi Program`, gambar kampus.
2. **Jadwal Tes & Tarif Terdekat:** label seksi, judul, deskripsi, tombol `Lihat Semua Jadwal`, grid 3 kartu jadwal (jenis tes, judul, badge status, tanggal+jam, lokasi/mode, sisa kuota, dua kotak tarif Mahasiswa vs Umum, tombol detail).
3. **Sambutan Kepala Unit:** foto bulat, kutipan sambutan, nama & jabatan, plus visi dan daftar misi.
4. **Program Layanan:** grid 3 kartu (badge kategori, nama, ringkasan, target peserta, tautan detail).
5. **Berita & Pengumuman Terbaru:** grid 3 kartu artikel (gambar, badge tipe, tanggal, judul, ringkasan), tautan `Semua Informasi`.
6. **Fasilitas:** grid 3 kartu (foto, nama, kapasitas, deskripsi).
7. Empty state yang rapi bila data kosong (jangan error).

### 6.3 Profil (`/profil`)
- Header halaman `Profil Unit Bahasa`.
- Kartu sejarah/deskripsi unit, kartu sambutan Kepala Unit (foto, kutipan panjang, nama, jabatan), kartu Visi, kartu Misi (daftar), dan ringkasan layanan pendukung.

### 6.4 Jadwal Tes & Info Tarif (`/jadwal-tes`)
- Header halaman + banner alur 4 langkah (Pilih Jadwal, Isi Data, Bayar Virtual Account, Cetak Kartu Peserta).
- Form filter GET: pencarian nama/lokasi, dropdown Jenis Tes, dropdown Status, tombol `Terapkan` + tautan `Reset`. Alpine boleh dipakai untuk submit otomatis saat select berubah.
- Desktop (≥ `lg`): tabel 8 kolom (Nama & Jenis Tes, Tanggal & Jam, Lokasi/Mode, Kuota, Tarif Mahasiswa, Tarif Umum, Status, Aksi Detail) dalam pembungkus aman.
- Mobile/tablet (< `lg`): tabel disembunyikan, tampil kartu bertumpuk per jadwal dengan dua kotak tarif dan tombol `Detail Jadwal`.
- Empty state dengan tautan reset filter. Paginasi di bawah.

### 6.5 Detail Jadwal (`/jadwal-tes/{slug}`)
- Breadcrumb, badge jenis tes + status (`Pendaftaran Buka`/`Penuh`/`Ditutup`), judul, tombol `Kembali ke Daftar Jadwal`.
- Kolom kiri: kartu rincian (tanggal, waktu, mode & lokasi, ketersediaan kuota), deskripsi lengkap (paragraf), syarat peserta (daftar dari `requirements`), ketentuan pembayaran.
- Kolom kanan sticky: perbandingan Tarif Internal (Mahasiswa/Dosen) vs Tarif Eksternal (Peserta Umum) dengan angka besar tabular, tombol `Daftar Sekarang` (link `registration_link` jika ada & `status = open`; jika tidak ada tampilkan notice pendaftaran via Alpine; jika tidak open tampilkan tombol nonaktif dengan keterangan status).

### 6.6 Berita & Pengumuman (`/informasi` & `/informasi/{slug}`)
- Header + filter tab/kategori (`Semua`, `Berita`, `Pengumuman`) dan pencarian; grid kartu 3 kolom desktop, 1 kolom mobile; paginasi 9.
- Detail: breadcrumb, badge tipe, tanggal terbit, penulis (bila ada relasi user), gambar utama, isi lengkap (paragraf dari newline), tautan kembali.

### 6.7 Program (`/program` & `/program/{slug}`)
- Grid kartu program (kategori, nama, ringkasan, target, tautan `Lihat Detail`), filter pencarian opsional, paginasi 6.
- Detail: breadcrumb, badge kategori, nama, target peserta, gambar (jika ada), deskripsi lengkap, CTA ke `Jadwal Tes & Tarif`.

### 6.8 Fasilitas (`/fasilitas`)
- Grid kartu fasilitas (foto, nama, lokasi, kapasitas, deskripsi), paginasi 9, empty state.

---

## 7. Komponen & Aksesibilitas

- Komponen Blade anonim: `x-status-badge`, `x-schedule-card`, `x-post-card`; partial `partials/pagination`.
- Gunakan elemen semantik: `header`, `nav[aria-label]`, `main`, `section`, `article`, `footer`, `table` dengan `scope="col"`, `aria-current="page"` pada navigasi/paginasi aktif.
- Semua gambar punya `alt` deskriptif; ikon dekoratif `aria-hidden="true"`.
- Fokus keyboard terlihat; tombol mobile memiliki `aria-expanded` dan `aria-controls`.
- Hormati `prefers-reduced-motion` untuk transisi.

---

## 8. Kriteria Selesai & Verifikasi

1. Semua rute publik (`/`, `/profil`, `/jadwal-tes`, `/jadwal-tes/{slug}`, `/informasi`, `/informasi/{slug}`, `/program`, `/program/{slug}`, `/fasilitas`) mengembalikan `200` untuk data terbit/aktif.
2. Konten draft (`is_published = false` / `is_active = false`) tidak tampil di daftar maupun beranda dan menghasilkan `404` saat diakses via slug.
3. Filter, pencarian, dan paginasi bekerja dengan query string yang dipertahankan.
4. `npm run build` sukses tanpa error dan `php artisan test` lulus.
5. Verifikasi visual desktop 1366 px dan mobile 360 px: tidak ada horizontal overflow, kartu/tabel rapi, nominal Rupiah memakai `tabular-nums`.

---

## 9. Prompt Siap Pakai ke Agen

```text
Bangun halaman publik Portal Unit Bahasa (Laravel 13 + Blade + Tailwind CSS v4 + Alpine.js) sesuai docs/PRD.md, design/unit_bahasa_design_system.md, dan file HTML di folder design/. Implementasikan layout publik, komponen status badge/kartu jadwal/kartu artikel/paginasi, serta halaman: Beranda, Profil, Jadwal Tes & Info Tarif (list + filter + search + paginasi + tabel desktop/kartu mobile), Detail Jadwal, Informasi (list + filter + search + paginasi + detail), Program (list + detail), dan Fasilitas. Gunakan model LanguageTest, Post, Program, Facility, SiteSetting dengan helper Portal untuk format Rupiah, tanggal Indonesia, dan URL media. Lindungi konten draft/nonaktif dari publik (daftar tidak menampilkan, detail 404). Pastikan responsif 360 px dan 1366 px tanpa horizontal scroll, output Blade escaped, tanpa framework JS tambahan selain Alpine.js, dan sertakan feature test untuk seluruh rute publik.
```
