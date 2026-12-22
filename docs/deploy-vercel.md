# Deploy ke Vercel

Aplikasi berjalan di Vercel Functions memakai runtime komunitas `vercel-php@0.9.0` (PHP 8.5, tersedia `pdo_pgsql`, `fileinfo`, `intl`). Konfigurasi ada di `vercel.json`, entrypoint di `api/index.php`.

## File yang sudah disiapkan

| File | Fungsi |
| --- | --- |
| `api/index.php` | Entrypoint Laravel; mengarahkan `storage_path()` ke `/tmp/laravel` karena filesystem Vercel read-only |
| `vercel.json` | Build `api/index.php` dengan `vercel-php@0.9.0`; semua rute diarahkan ke `api/index.php` |
| `routes/web.php` | Menyajikan `/build/*`, `/images/*`, `/favicon.ico`, `/robots.txt` dari `public/` lewat Laravel (tidak bergantung static builder Vercel, aman dari path traversal) |
| `AppServiceProvider` | `Vite::createAssetPathsUsing` → URL CSS/JS root-relative (`/build/...`), tidak bergantung nilai `APP_URL` |
| `.vercelignore` | Tidak mengunggah `.env`, `vendor`, `node_modules`, `tests`, `storage/*`, `compose.yaml`, `design/`, `photo/` |
| `public/build/` | Hasil `npm run build` **di-commit** (tidak lagi di-ignore) karena aset statis perlu ada saat build Vercel |

`composer.json` sekarang memuat `league/flysystem-aws-s3-v3` (untuk Supabase Storage) dan script `vercel` (`php artisan package:discover`) yang otomatis dijalankan runtime saat build.

## 1. Siapkan Supabase

1. Buat project Supabase → **Project Settings → Data API → matikan** (sesuai PRD).
2. Ambil koneksi **Session Pooler** (port `5432`), bukan Transaction Pooler `6543`.
3. Buat bucket Storage (mis. `media`) dan set **public** (atau sesuaikan policy), lalu ambil kredensial S3 dari **Storage → S3 Connection**.

## 2. Migrasi database produksi

Jalankan dari lokal dengan environment diarahkan ke Supabase (jangan ubah `.env` lokal permanen, atau pakai `$env:` PowerShell):

```powershell
$env:APP_ENV="production"
$env:DB_CONNECTION="pgsql"
$env:DB_HOST="aws-0-<region>.pooler.supabase.com"
$env:DB_PORT="5432"
$env:DB_DATABASE="postgres"
$env:DB_USERNAME="postgres.<project-ref>"
$env:DB_PASSWORD="<password-database>"
$env:DB_SSLMODE="require"
php artisan migrate --seed --force
```

Jangan jalankan `migrate:fresh` di database yang sudah berisi data.

## 3. Environment variables di Vercel

Tambahkan di **Project Settings → Environment Variables** (untuk Production):

```dotenv
APP_NAME="Unit Bahasa"
APP_ENV=production
APP_KEY=base64:<hasil php artisan key:generate --show>
APP_DEBUG=false
APP_URL=https://<domain-vercel>
APP_LOCALE=en
APP_FALLBACK_LOCALE=en

DB_CONNECTION=pgsql
DB_HOST=aws-0-<region>.pooler.supabase.com
DB_PORT=5432
DB_DATABASE=postgres
DB_USERNAME=postgres.<project-ref>
DB_PASSWORD=<password-database>
DB_SSLMODE=require

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=sync
LOG_CHANNEL=stderr

FILESYSTEM_DISK=s3
MEDIA_DISK=s3
AWS_ACCESS_KEY_ID=<access-key-storage>
AWS_SECRET_ACCESS_KEY=<secret-key-storage>
AWS_DEFAULT_REGION=<region-supabase>
AWS_BUCKET=media
AWS_ENDPOINT=https://<project-ref>.supabase.co/storage/v1/s3
AWS_URL=https://<project-ref>.supabase.co/storage/v1/object/public/media
AWS_USE_PATH_STYLE_ENDPOINT=true
```

Catatan:
- `LOG_CHANNEL=stderr` agar log masuk ke Vercel Runtime Logs.
- `QUEUE_CONNECTION=sync` karena Vercel serverless tidak punya worker antrean.
- Jangan set `APP_CONFIG_CACHE`/config cache: env produksi di-resolve saat runtime, bukan build.
- Jangan commit nilai asli; semua variabel hanya diisi di dashboard Vercel.

## 4. Deploy

### Opsi A — Dashboard (disarankan)

1. Push repo ke GitHub.
2. Di [vercel.com/new](https://vercel.com/new), import repo.
3. Framework Preset: **Other**. Build Command & Output Directory: kosongkan (default).
4. Isi Environment Variables dari langkah 3.
5. Deploy.

### Opsi B — CLI

```powershell
npm i -g vercel
vercel login
vercel link
vercel env add APP_KEY production   # ulangi untuk semua variabel
vercel --prod
```

## 5. Verifikasi setelah deploy

- `/`, `/profil`, `/jadwal-tes`, `/jadwal-tes/{slug}`, `/informasi`, `/program`, `/fasilitas`, `/login` → `200`.
- Login `admin@unitbahasa.test` / `password` (segera ganti password di produksi), lalu ganti password akun admin/editor.
- Upload gambar di admin (`/admin/jadwal-tes` dsb.) → gambar tampil dengan URL Supabase Storage.
- Mode editor → `/admin/pengguna` dan `/admin/pengaturan` → `403`.
- Cek log di Vercel → Runtime Logs bila ada `500`.

## 6. Setelah mengubah CSS/JS

Aset statis tidak di-build di Vercel, jadi setiap perubahan frontend wajib:

```powershell
npm run build
git add public/build
git commit -m "build: rebuild assets"
```

## Catatan penting

- Filesystem Vercel read-only kecuali `/tmp`, sehingga unggahan wajib ke Supabase Storage (`MEDIA_DISK=s3`). Jangan pakai disk `public` di produksi.
- `SESSION_DRIVER=database` dan `CACHE_STORE=database` butuh koneksi DB aktif; tabel `sessions` dan `cache` sudah ada dari migration.
- Jika suatu saat butuh worker antrean atau proses lama, pindahkan ke Vercel Container/FrankenPHP atau cron terpisah — runtime serverless tidak mendukung proses berjalan lama.
- Runtime `vercel-php` adalah runtime komunitas; jika versinya usang, alternatif resminya adalah Docker + FrankenPHP (Vercel Container Registry) dengan `Caddyfile` dan `Dockerfile` multi-stage.
