# Migrasi Database ke PostgreSQL

Status: aplikasi berjalan dengan **PostgreSQL 17** (lokal via Docker) dan sudah diuji dengan seluruh 26 feature/unit test pada PostgreSQL.

## Catatan kondisi awal

Saat migrasi dilakukan, `.env` lokal ternyata memakai **SQLite** (`DB_CONNECTION=sqlite`), bukan MySQL, dan tidak ada server, dump, atau kredensial MySQL di repositori. Isi database lokal sama persis dengan data seeder:

| Tabel | Baris |
| --- | --- |
| `users` | 2 |
| `language_tests` | 9 |
| `posts` | 11 |
| `programs` | 8 |
| `facilities` | 6 |
| `site_settings` | 25 |

Karena tidak ada data MySQL yang perlu diselamatkan, schema dibangun ulang di PostgreSQL dengan `migrate:fresh --seed`. Tidak ada data pengguna yang hilang.

## 1. PostgreSQL lokal (Docker)

`compose.yaml` menyediakan PostgreSQL 17 di port **5433** (agar tidak bentrok dengan PostgreSQL lain di 5432).

```bash
docker compose up -d
docker compose ps
php artisan migrate:fresh --seed
php artisan test
```

Nilai `.env` lokal yang dipakai:

```dotenv
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5433
DB_DATABASE=unit_bahasa
DB_USERNAME=portal
DB_PASSWORD=portal
DB_SSLMODE=prefer
```

Hentikan container tanpa menghapus data:

```bash
docker compose stop
```

Hapus container beserta volume data lokal:

```bash
docker compose down -v
```

## 2. Supabase (produksi)

1. Buat project Supabase, lalu **nonaktifkan Data API (PostgREST)**.
2. Buka **Connect** dan pilih **Session Pooler** (port `5432`) atau **Direct Connection**. Untuk migration gunakan koneksi langsung/session, bukan transaction pooler `6543`.
3. Isi environment produksi (Vercel) tanpa commit nilainya:

```dotenv
DB_CONNECTION=pgsql
DB_HOST=aws-0-<region>.pooler.supabase.com
DB_PORT=5432
DB_DATABASE=postgres
DB_USERNAME=postgres.<project-ref>
DB_PASSWORD=<password-database>
DB_SSLMODE=require
```

Alternatif satu variabel:

```dotenv
DB_URL=postgresql://postgres.<project-ref>:<password>@aws-0-<region>.pooler.supabase.com:5432/postgres?sslmode=require
```

4. Jalankan migration pada database kosong:

```bash
php artisan migrate --seed --force
```

Jangan memakai `migrate:fresh` di produksi setelah ada data pengguna.

5. Untuk unggahan gambar, arahkan storage ke Supabase Storage (S3-compatible):

```dotenv
FILESYSTEM_DISK=s3
MEDIA_DISK=s3
AWS_ACCESS_KEY_ID=<access-key>
AWS_SECRET_ACCESS_KEY=<secret-key>
AWS_DEFAULT_REGION=<region>
AWS_BUCKET=<bucket>
AWS_ENDPOINT=https://<project-ref>.supabase.co/storage/v1/s3
AWS_USE_PATH_STYLE_ENDPOINT=true
```

## 3. Jika nanti ada data MySQL sungguhan

Schema tidak perlu dipindahkan manual karena seluruh tabel dibuat oleh migration Laravel. Yang perlu dipindahkan hanya baris data. Urutan yang aman:

1. Jalankan `php artisan migrate --force` di PostgreSQL.
2. Ekspor tabel konten dari MySQL (`users`, `language_tests`, `posts`, `programs`, `facilities`, `site_settings`) ke CSV/JSON.
3. Impor per tabel dengan urutan foreign key: `users` → `language_tests`/`posts` → `programs`/`facilities` → `site_settings`.
4. Setelah impor, sinkronkan sequence PostgreSQL:

```sql
SELECT setval(pg_get_serial_sequence('users', 'id'), COALESCE(MAX(id), 1)) FROM users;
```

Ulangi untuk setiap tabel ber-`id` yang diimpor. Jangan gunakan `pgloader` untuk menyalin schema karena akan bentrok dengan migration Laravel.

## 4. Verifikasi yang sudah dilakukan

- `php artisan migrate:fresh --seed` pada PostgreSQL 17: sukses.
- `php artisan test` dengan `DB_CONNECTION=pgsql` dan database uji terpisah: **26 passed, 313 assertions**.
- `php artisan db:show --counts`: seluruh tabel dan jumlah baris sesuai seeder.
- Tidak ada kolom `ENUM` native; seluruh nilai enum divalidasi di aplikasi.
