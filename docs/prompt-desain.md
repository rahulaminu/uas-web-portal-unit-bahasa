# Prompt Desain UI/UX — Portal Unit Bahasa Perguruan Tinggi

Dokumen ini berisi prompt terstruktur untuk digunakan pada **Google Stitch** (Tugas 3 & 4) guna menghasilkan desain UI yang selaras dengan [docs/PRD.md](PRD.md), sebelum diekspor ke folder `design/` melalui MCP Stitch (Tugas 6).

---

## 1. Panduan Gaya Visual (Design System Brief)

Gunakan arahan visual berikut secara konsisten pada seluruh layar:
- **Bahasa Antarmuka:** Bahasa Indonesia formal-akademik yang bersih dan ramah pengguna.
- **Palet Warna:**
  - *Primary:* Academic Deep Navy (`#0F294A`) untuk header, aksen utama, dan tombol primer.
  - *Secondary / Accent:* Teal (`#0D9488`) untuk badge status buka (`Buka`), penanda layanan bahasa, dan elemen interaktif sekunder.
  - *Highlight:* Warm Amber (`#D97706`) untuk badge unggulan / CTA penting.
  - *Background:* Soft Slate (`#F8FAFC`) dan Putih (`#FFFFFF`) untuk kartu konten.
  - *Text:* Slate Dark (`#0F172A`) untuk judul/isi dan (`#475569`) untuk metadata.
- **Tipografi:** `Plus Jakarta Sans` (heading tegas, bobot 600–700) dan `Inter` (body text & tabel tarif, angka tabular agar nominal Rupiah rapi sejajar).
- **Target Responsivitas:**
  - **Desktop:** `1366px` (grid 12 kolom, tabel jadwal lengkap).
  - **Mobile:** `360px` (1 kolom, menu hamburger, tabel berubah menjadi kartu ringkas bebas overflow).

---

## 2. Master Prompt Google Stitch (Prompt Utama)

Salin dan jalankan prompt berikut di Google Stitch untuk membuat proyek desain awal:

```text
Buatkan desain UI web modern, bersih, dan profesional bertema akademik untuk "Portal Resmi Unit Bahasa Perguruan Tinggi" dengan modul khusus "Jadwal Tes Bahasa dan Info Tarif". Gunakan bahasa Indonesia untuk seluruh teks antarmuka.

Identitas Visual:
- Warna utama: Deep Navy (#0F294A), aksen Teal (#0D9488), highlight Amber (#D97706), latar bersih (#F8FAFC / #FFFFFF), border halus (#E2E8F0).
- Tipografi: Plus Jakarta Sans & Inter, gaya modern institutional education portal.
- Tata letak harus rapi dan responsif untuk desktop (1366px) dan mobile (360px).

Halaman yang perlu dibuat:
1. Beranda (Public Home) — Desktop 1366px & Mobile 360px:
   - Navbar sticky berisi logo "Unit Bahasa", menu (Beranda, Profil, Program, Fasilitas, Jadwal Tes & Tarif, Informasi), dan tombol "Masuk Admin".
   - Hero section dengan headline kuat tentang layanan sertifikasi & pelatihan bahasa kampus, subjudul singkat, foto/ilustrasi suasana kampus modern, serta 2 tombol CTA: "Lihat Jadwal Tes & Tarif" (primer) dan "Jelajahi Program" (sekunder).
   - Seksi Sambutan Kepala Unit Bahasa: foto profil persegi/bulat rapi, nama & jabatan, serta kutipan sambutan.
   - Seksi Unggulan Modul Khusus "Jadwal Tes Bahasa & Tarif Terdekat": tampilkan 3 kartu jadwal tes terbaru (TOEFL Prediction, TOEFL ITP, TOEIC) lengkap dengan tanggal, jam, mode (Offline/Online), kuota tersisa, tarif Mahasiswa vs Umum dalam Rupiah, badge status "Buka", dan tombol "Lihat Semua Jadwal".
   - Seksi Visi & Misi dalam layout 2 kolom yang seimbang.
   - Seksi Program Layanan Bahasa & Dukungan Program Studi (grid 3 kartu dengan kategori dan target peserta).
   - Seksi Berita & Pengumuman Terbaru (tab atau label Berita/Pengumuman, thumbnail, tanggal, ringkasan singkat).
   - Seksi Fasilitas Unit Bahasa (kartu foto Lab Bahasa, Ruang Tes CBT, Self-Access Center dengan info kapasitas).
   - Footer lengkap berisi identitas Unit Bahasa, alamat kampus, jam operasional, email/telepon, tautan cepat, dan copyright.

2. Halaman Modul Khusus: Jadwal Tes Bahasa & Info Tarif — Desktop 1366px & Mobile 360px:
   - Header halaman dengan judul "Jadwal Tes Bahasa & Info Tarif" dan banner ringkas informasi alur pendaftaran.
   - Bar filter & pencarian: input cari nama tes, dropdown Jenis Tes (Semua, TOEFL Prediction, TOEFL ITP, TOEIC, IELTS, UKBI), dropdown Status (Semua, Buka, Penuh, Ditutup).
   - Daftar jadwal tes: pada desktop 1366px gunakan tabel yang sangat rapi dan mudah dipindai (kolom: Nama & Jenis Tes, Tanggal & Jam, Lokasi/Mode, Kuota, Tarif Mahasiswa, Tarif Umum, Status, Aksi Detail). Pada mobile 360px ubah menjadi daftar kartu bertumpuk tanpa scroll horizontal.
   - Komponen paginasi di bagian bawah.

3. Halaman Detail Jadwal Tes & Info Tarif:
   - Breadcrumb, judul tes, badge jenis tes & status pendaftaran.
   - Kartu rincian jadwal (tanggal, waktu, mode, lokasi, kuota).
   - Kartu perbandingan Tarif Internal (Mahasiswa/Dosen) dan Tarif Eksternal (Umum) dengan tipografi harga yang menonjol serta tombol "Daftar Sekarang".
   - Seksi Syarat Peserta, Ketentuan Pembayaran, dan Deskripsi Lengkap.

4. Halaman Berita & Pengumuman (List & Detail):
   - Filter kategori (Semua, Berita, Pengumuman), kolom pencarian, grid kartu artikel 3 kolom di desktop (1 kolom di mobile), serta paginasi.

5. Panel Admin — Dashboard & CRUD Jadwal Tes Bahasa (Desktop 1366px & Mobile 360px):
   - Sidebar kiri berwarna Navy gelap (#0F294A) dengan menu: Dashboard, Jadwal Tes & Tarif (aktif), Berita & Pengumuman, Program, Fasilitas, Pengaturan Situs, Manajemen Pengguna.
   - Topbar berisi nama admin/editor, badge role ("Admin" atau "Editor"), dan tombol Logout.
   - Area utama CRUD Jadwal Tes: 4 kartu ringkasan statistik di atas, tombol "+ Tambah Jadwal Tes", bar filter pencarian, tabel data dengan tombol aksi Edit dan Hapus, serta tampilan form tambah/edit jadwal tes yang memuat field lengkap termasuk tarif internal, tarif eksternal, kuota, dan upload gambar.
```

---

## 3. Prompt Tambahan per Layar (Untuk Generasi/Penyempurnaan Spesifik)

Gunakan prompt berikut apabila ingin menghasilkan atau memperbaiki layar tertentu secara terpisah di Google Stitch:

### 3.1 Prompt Layar Mobile 360px (Beranda & Jadwal Tes)
```text
Buatkan tampilan versi mobile lebar 360px untuk Portal Unit Bahasa dengan fokus pada keterbacaan dan nol horizontal overflow:
1. Beranda Mobile (360px): header ringkas dengan logo dan ikon hamburger menu, hero vertikal dengan tombol CTA full-width, kartu jadwal tes disusun vertikal 1 kolom dengan harga Tarif Mahasiswa & Umum ditampilkan berdampingan dalam kotak kecil yang kontras, serta footer bertumpuk rapi.
2. Halaman Jadwal Tes & Tarif Mobile (360px): filter disusun vertikal 2 baris yang ringkas, daftar jadwal tidak menggunakan tabel lebar melainkan kartu per jadwal dengan badge status di kanan atas, informasi tanggal/lokasi dengan ikon kecil, serta dua kolom harga (Mahasiswa vs Umum) dan tombol "Detail Jadwal" full-width.
```

### 3.2 Prompt Layar Form CRUD Admin & Manajemen Pengguna
```text
Buatkan desain halaman Panel Admin Laravel untuk modul "Tambah/Edit Jadwal Tes Bahasa & Tarif" dan halaman "Manajemen Pengguna" (khusus Admin):
- Layout konsisten dengan sidebar admin dan topbar.
- Form Tambah/Edit Jadwal Tes menggunakan grid 2 kolom yang rapi: Judul Tes, Slug (otomatis), Jenis Tes, Tanggal Pelaksanaan, Jam Mulai & Jam Selesai, Mode (Offline/Online/Hybrid), Lokasi Ruangan, Kuota, Tarif Mahasiswa (Rp), Tarif Umum (Rp), Status (Buka/Penuh/Ditutup), Toggle Publikasi, Upload Gambar Poster, Syarat Peserta, dan Deskripsi.
- Sertakan contoh tampilan pesan error validasi server di bawah input dan notifikasi alert sukses di bagian atas form.
- Untuk halaman Manajemen Pengguna: tabel daftar user dengan kolom Nama, Email, Badge Role (Admin / Editor), Tanggal Dibuat, dan tombol Edit/Hapus, serta tombol "+ Tambah Pengguna".
```

---

## 4. Rencana & Log Revisi Desain (Tugas 4 — Minimal 2 Kali Revisi)

Sesuai ketentuan Tugas 4, setelah menjalankan prompt di atas di Google Stitch, lakukan **minimal 2 kali revisi** dan catat perubahannya pada tabel berikut sebagai bukti laporan:

| Revisi Ke- | Target Layar | Prompt Revisi yang Dijalankan di Stitch | Ringkasan Perubahan Hasil |
| :---: | --- | --- | --- |
| **Revisi 1** | Halaman Beranda & Jadwal Tes (Desktop 1366px & Mobile 360px) | *"Perjelas kontras kartu Jadwal Tes & Info Tarif pada halaman Beranda dan halaman Jadwal Tes: pisahkan secara visual nominal Tarif Mahasiswa (Internal) dan Tarif Umum (Eksternal) menggunakan dua badge/kotak harga bersebelahan, tambahkan indikator sisa kuota, dan pastikan tampilan mobile 360px menggunakan kartu penuh tanpa tabel terpotong."* | *(Isi setelah dijalankan di Stitch)* |
| **Revisi 2** | Panel Admin (Dashboard & CRUD Jadwal Tes) + Konsistensi Navigasi | *"Rapikan sidebar dan topbar Panel Admin agar memiliki indikator badge role (Admin/Editor) yang jelas, tambahkan state kosong/validasi pada form Tambah Jadwal Tes, serta samakan ukuran font, radius kartu (rounded-xl), dan jarak antar-seksi di seluruh halaman publik agar konsisten."* | *(Isi setelah dijalankan di Stitch)* |
| **Revisi 3 (Opsional)** | Detail Jadwal Tes & Halaman Informasi | *(Tambahkan jika ada perbaikan lanjutan sebelum ekspor ke `design/`)* | *(Opsional)* |

---

## 5. Catatan Ekspor ke Folder `design/` (Tugas 6)
Setelah revisi selesai di Google Stitch:
1. Pastikan API Key Stitch telah dibuat (simpan screenshot dengan key disamarkan untuk bukti Tugas 5).
2. Hubungkan MCP Stitch ke Antigravity IDE dan periksa daftar proyek Stitch.
3. Ekspor aset HTML/desain seluruh layar ke folder `design/` di root proyek agar menjadi acuan langsung saat implementasi Blade + Tailwind CSS + Alpine.js pada Tugas 8 dan 9.
