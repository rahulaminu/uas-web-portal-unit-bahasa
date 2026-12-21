**SOAL UJIAN AKHIR SEMESTER**

**PRAKTIK WEB (UJIAN BERBASIS PROJECT)**

| **Mata kuliah** | **WEB** |
| --- | --- |
| Program studi | Teknik Informatika |
| Semester / tahun akademik | Semester III |
| Dosen pengampu | Arifin Noor Asyikin |
| Jenis ujian | Praktik berbasis project (take-home) |
| Pembagian tugas dan batas pengumpulan | Edlink Tanggal 29 Desember 2026 |

## Petunjuk umum

Ujian ini berupa proyek: setiap mahasiswa membangun satu portal institusi perguruan tinggi dari PRD sampai online, dengan alur praktikum 1 sampai 12**Mata kuliah:** WEB

-   **Bentuk:** proyek individu, dikerjakan di luar kelas
-   **Waktu:** 7 hari sejak soal dibagikan (sesuaikan)
-   **Stack wajib:** Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL (lokal), lalu PostgreSQL di Supabase dan Vercel untuk versi online.
-   **Alat bantu:** Google Stitch, Antigravity IDE, dan OpenCode boleh dan wajib dipakai. Prompt yang dipakai harus disimpan sebagai bukti.
-   Setiap mahasiswa mengerjakan satu project
-   Ujian bersifat individu. Kerja sama, penyalinan, dan penggunaan pekerjaan orang lain tanpa izin dianggap pelanggaran akademik.
-   Alat bantu seperti dokumentasi, tutorial, dan AI boleh dipakai untuk belajar, tetapi mahasiswa wajib memahami dan dapat menjelaskan seluruh pekerjaannya. Kode atau laporan yang tidak dapat dijelaskan dinilai tidak orisinal.

**Aturan.**

1.  Menyalin proyek teman, atau memakai kode yang tidak dipahami, dinilai nol untuk komponen aplikasi.
2.  Jangan mengunggah .env, API key, atau password ke GitHub.
3.  Mahasiswa wajib menjelaskan kode miliknya saat demo dan menjawab pertanyaan penguji.
4.  Terlambat mengumpulkan mengurangi nilai sesuai ketentuan dosen.

## Bagian A: Tugas wajib semua project

Setiap mahasiswa mengerjakan 12 tugas berikut untuk project yang diperoleh. Modul khusus project (Bagian B) menjadi isi PRD dan aplikasinya.

| No | Tugas | Bukti yang dikumpulkan |
| --- | --- | --- |
| 1 | Susun PRD portal institusi sesuai project, mencakup fitur publik, fitur admin, hak akses, data, dan kriteria selesai. | docs/PRD.md |
| 2 | Buat AGENTS.md dan prompt desain dari PRD. | AGENTS.md, docs/prompt-desain.md |
| 3 | Buat akun Google Stitch. | Tangkapan layar halaman proyek |
| 4 | Jalankan prompt desain di Stitch, lalu revisi minimal dua kali. | Tangkapan layar semua halaman dan daftar revisi |
| 5 | Buat API key Stitch. | Tangkapan layar dengan key disamarkan |
| 6 | Hubungkan MCP Stitch ke Antigravity IDE dan ekspor desain ke folder design/. | Hasil perintah daftar proyek Stitch, isi design/ |
| 7 | Instal OpenCode dan buat proyek Laravel 13. | Hasil opencode --version, repositori Git |
| 8 | Buat prompt frontend dari PRD, lalu bangun halaman publik. | Berkas prompt, tangkapan layar desktop dan mobile |
| 9 | Buat prompt backend dari PRD, lalu bangun migration, login, role, dan CRUD admin, termasuk modul khusus. | Berkas prompt, hasil php artisan test |
| 10 | Buat akun dan proyek Supabase. | Tangkapan layar dashboard, Data API nonaktif |
| 11 | Migrasikan database dari MySQL ke PostgreSQL dan pindahkan unggahan gambar ke Supabase Storage. | Tabel di Table Editor, hasil migrate --seed |
| 12 | Deploy ke Vercel dan uji fitur publik dan admin di internet. | URL Vercel, tautan GitHub, akun admin uji dikirim terpisah |

**Syarat teknis untuk semua project.**

-   Minimal 4 tabel utama selain users, termasuk tabel modul khusus.
-   Dua role: admin (semua modul) dan editor (hanya konten yang ditentukan di PRD).
-   Validasi di server, paginasi, dan slug unik pada konten publik.
-   Minimal 5 feature test, termasuk satu yang membuktikan editor ditolak (403) pada manajemen pengguna.
-   Tampilan rapi pada lebar 360 px dan 1366 px.

## Bagian B: Daftar

Semua project memuat fitur dasar portal (hero, sambutan, berita, pengumuman, visi-misi, program studi, fasilitas, footer). Kolom **Modul khusus** wajib ada di halaman publik dan di CRUD admin, dan menjadi pembeda penilaian.

| No | Institusi | Modul khusus | Data utama |
| --- | --- | --- | --- |
| 1 | Unit bahasa | Jadwal tes bahasa dan info tarif | language\_tests |

## Rubrik penilaian

| Komponen | Tugas | Yang dinilai | Bobot (%) |
| --- | --- | --- | --- |
| PRD dan prompt agen | 1, 2 | Kejelasan fitur, hak akses, kriteria selesai; prompt terstruktur | 15 |
| Desain dan MCP | 3, 4, 5, 6 | Desain sesuai PRD, MCP berfungsi, ekspor ke design/ | 10 |
| Frontend | 7, 8 | Kesesuaian dengan desain, responsif, Blade dan Tailwind rapi | 15 |
| Backend dan modul khusus | 9 | Migration, role, CRUD, validasi, test, modul khusus project | 30 |
| Database | 10, 11 | Berjalan di PostgreSQL, gambar di Storage, Data API nonaktif | 10 |
| Deployment | 12 | URL Vercel dapat diakses, admin dan publik berfungsi | 10 |
| Demo dan tanya jawab | Semua | Penjelasan kode, alur kerja dengan agen, perbaikan kesalahan agen | 10 |

# D. Hasil Pekerjaan yang Dikumpulkan

| **No** | **Hasil** | **Ketentuan** |
| --- | --- | --- |
| 1 | Tautan project ONLINE | Dapat dibuka tanpa login. Berisi rangkaian (diagram), kode, dan pustaka (libraries.txt). Simulasi harus dapat dijalankan |
| 2 | Berkas halaman web | Diunggah ke LMS atau tautan penyimpanan (mis. Google Drive atau repositori) yang dapat diakses dosen |
| 3 | Laporan praktikum (PDF)<br><br>Folder docs/ berisi PRD, prompt, dan tangkapan layar | Nama berkas: Laporan\_UAS\_WEB\_NAMA\_NIM>.pdf |
| 4 | Video simulasi di YouTube | Durasi 5 sampai 8 menit, status unlisted atau public, |
| 5 | Link Github | Satu tempat (LMS atau formulir) berisi keempat tautan atau berkas di atas |