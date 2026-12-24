import os
from docx import Document
from docx.shared import Cm, Pt, Inches, RGBColor
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.enum.table import WD_TABLE_ALIGNMENT
from docx.oxml import OxmlElement, parse_xml
from docx.oxml.ns import qn, nsdecls

BASE_DIR = os.path.abspath(os.path.join(os.path.dirname(__file__), "..", ".."))
OUT_DIR = os.path.join(BASE_DIR, "docs", "laporan")
PHOTO_DIR = os.path.join(BASE_DIR, "photo")
os.makedirs(OUT_DIR, exist_ok=True)

DOCX_PATH = os.path.join(OUT_DIR, "Laporan_UAS_WEB_NAMA_NIM.docx")


def set_cell_shading(cell, fill_hex):
    shading = parse_xml(f'<w:shd {nsdecls("w")} w:fill="{fill_hex}"/>')
    cell._tc.get_or_add_tcPr().append(shading)


def add_page_number(run):
    fldChar1 = parse_xml(r'<w:fldChar %s w:fldCharType="begin"/>' % nsdecls('w'))
    instrText = parse_xml(r'<w:instrText %s xml:space="preserve"> PAGE </w:instrText>' % nsdecls('w'))
    fldChar2 = parse_xml(r'<w:fldChar %s w:fldCharType="separate"/>' % nsdecls('w'))
    fldChar3 = parse_xml(r'<w:fldChar %s w:fldCharType="end"/>' % nsdecls('w'))
    run._r.append(fldChar1)
    run._r.append(instrText)
    run._r.append(fldChar2)
    run._r.append(fldChar3)


def configure_document():
    doc = Document()
    for section in doc.sections:
        section.page_width = Cm(21.0)
        section.page_height = Cm(29.7)
        section.left_margin = Cm(4.0)
        section.right_margin = Cm(3.0)
        section.top_margin = Cm(3.0)
        section.bottom_margin = Cm(3.0)
        footer = section.footer
        p = footer.paragraphs[0]
        p.alignment = WD_ALIGN_PARAGRAPH.RIGHT
        r = p.add_run()
        r.font.name = "Times New Roman"
        r.font.size = Pt(10)
        add_page_number(r)

    normal = doc.styles["Normal"]
    normal.font.name = "Times New Roman"
    normal.font.size = Pt(12)
    normal.font.color.rgb = RGBColor(0, 0, 0)
    normal.paragraph_format.line_spacing = 1.5
    normal.paragraph_format.space_after = Pt(6)
    normal.paragraph_format.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY

    for level, size in [(1, 14), (2, 12), (3, 12)]:
        h = doc.styles[f"Heading {level}"]
        h.font.name = "Times New Roman"
        h.font.size = Pt(size)
        h.font.bold = True
        h.font.color.rgb = RGBColor(0, 0, 0)
        h.paragraph_format.line_spacing = 1.5
        h.paragraph_format.space_before = Pt(12 if level == 1 else 8)
        h.paragraph_format.space_after = Pt(6)

    return doc


def add_chapter(doc, title):
    doc.add_page_break()
    p = doc.add_heading(title.upper(), level=1)
    p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    return p


def add_h2(doc, title):
    p = doc.add_heading(title, level=2)
    p.alignment = WD_ALIGN_PARAGRAPH.LEFT
    return p


def add_h3(doc, title):
    p = doc.add_heading(title, level=3)
    p.alignment = WD_ALIGN_PARAGRAPH.LEFT
    return p


def add_p(doc, text, bold=False, align=WD_ALIGN_PARAGRAPH.JUSTIFY):
    p = doc.add_paragraph()
    p.alignment = align
    p.paragraph_format.line_spacing = 1.5
    r = p.add_run(text)
    r.bold = bold
    r.font.name = "Times New Roman"
    r.font.size = Pt(12)
    return p


def add_bullet(doc, text):
    p = doc.add_paragraph(style="List Bullet")
    p.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY
    p.paragraph_format.line_spacing = 1.5
    r = p.add_run(text)
    r.font.name = "Times New Roman"
    r.font.size = Pt(12)
    return p


def add_table(doc, caption, headers, rows):
    cap = doc.add_paragraph()
    cap.alignment = WD_ALIGN_PARAGRAPH.LEFT
    cap.paragraph_format.space_before = Pt(6)
    cap.paragraph_format.space_after = Pt(3)
    rc = cap.add_run(caption)
    rc.bold = True
    rc.font.name = "Times New Roman"
    rc.font.size = Pt(11)

    table = doc.add_table(rows=1 + len(rows), cols=len(headers))
    table.style = "Table Grid"
    table.alignment = WD_TABLE_ALIGNMENT.CENTER

    hdr_cells = table.rows[0].cells
    for i, h in enumerate(headers):
        hdr_cells[i].text = ""
        p = hdr_cells[i].paragraphs[0]
        p.alignment = WD_ALIGN_PARAGRAPH.CENTER
        p.paragraph_format.line_spacing = 1.15
        r = p.add_run(h)
        r.bold = True
        r.font.name = "Times New Roman"
        r.font.size = Pt(10)
        set_cell_shading(hdr_cells[i], "E2E8F0")

    for row_data in rows:
        row_cells = table.add_row().cells
        for i, val in enumerate(row_data):
            row_cells[i].text = ""
            p = row_cells[i].paragraphs[0]
            p.alignment = WD_ALIGN_PARAGRAPH.LEFT
            p.paragraph_format.line_spacing = 1.15
            r = p.add_run(str(val))
            r.font.name = "Times New Roman"
            r.font.size = Pt(10)

    sp = doc.add_paragraph()
    sp.paragraph_format.space_after = Pt(4)


def add_figure(doc, filename, caption, description):
    path = os.path.join(PHOTO_DIR, filename)
    if os.path.exists(path):
        p_img = doc.add_paragraph()
        p_img.alignment = WD_ALIGN_PARAGRAPH.CENTER
        p_img.paragraph_format.space_before = Pt(6)
        p_img.paragraph_format.space_after = Pt(3)
        run = p_img.add_run()
        run.add_picture(path, width=Inches(5.4))

        p_cap = doc.add_paragraph()
        p_cap.alignment = WD_ALIGN_PARAGRAPH.CENTER
        p_cap.paragraph_format.space_after = Pt(4)
        rc = p_cap.add_run(caption)
        rc.bold = True
        rc.font.name = "Times New Roman"
        rc.font.size = Pt(11)

        add_p(doc, description)
    else:
        add_p(doc, f"[{caption} — File {filename} belum tersedia di folder photo/]", bold=True)


def build_report():
    doc = configure_document()

    # ==================== HALAMAN SAMPUL ====================
    add_p(doc, "LAPORAN UJIAN AKHIR SEMESTER (UAS)", bold=True, align=WD_ALIGN_PARAGRAPH.CENTER)
    add_p(doc, "MATA KULIAH PRAKTIK WEB", bold=True, align=WD_ALIGN_PARAGRAPH.CENTER)
    doc.add_paragraph()
    add_p(doc, "PORTAL RESMI UNIT BAHASA PERGURUAN TINGGI", bold=True, align=WD_ALIGN_PARAGRAPH.CENTER)
    add_p(doc, "DENGAN MODUL KHUSUS JADWAL TES BAHASA DAN INFO TARIF", bold=True, align=WD_ALIGN_PARAGRAPH.CENTER)
    doc.add_paragraph()
    doc.add_paragraph()
    add_p(doc, "Disusun Oleh:", align=WD_ALIGN_PARAGRAPH.CENTER)
    add_p(doc, "[NAMA LENGKAP]", bold=True, align=WD_ALIGN_PARAGRAPH.CENTER)
    add_p(doc, "NIM: [NIM]", bold=True, align=WD_ALIGN_PARAGRAPH.CENTER)
    doc.add_paragraph()
    doc.add_paragraph()
    add_p(doc, "Dosen Pengampu: Arifin Noor Asyikin", align=WD_ALIGN_PARAGRAPH.CENTER)
    add_p(doc, "Program Studi D3 Teknik Informatika", align=WD_ALIGN_PARAGRAPH.CENTER)
    add_p(doc, "Semester III — Tahun Akademik 2026", align=WD_ALIGN_PARAGRAPH.CENTER)
    doc.add_paragraph()
    add_p(doc, "Repository: https://github.com/rahulaminu/uas-web-portal-unit-bahasa", align=WD_ALIGN_PARAGRAPH.CENTER)
    add_p(doc, "Website Online: https://unit-bahasa-theta.vercel.app", align=WD_ALIGN_PARAGRAPH.CENTER)

    # ==================== LEMBAR IDENTITAS ====================
    doc.add_page_break()
    add_p(doc, "LEMBAR IDENTITAS MAHASISWA", bold=True, align=WD_ALIGN_PARAGRAPH.CENTER)
    add_table(
        doc,
        "Tabel 0.1 Identitas Proyek dan Mahasiswa",
        ["Komponen", "Keterangan"],
        [
            ["Nama Proyek", "Portal Resmi Unit Bahasa Perguruan Tinggi"],
            ["Modul Khusus", "Jadwal Tes Bahasa dan Info Tarif (tabel language_tests)"],
            ["Nama Mahasiswa", "[NAMA LENGKAP]"],
            ["NIM", "[NIM]"],
            ["Program Studi", "D3 Teknik Informatika"],
            ["Semester / Tahun", "Semester III / 2026"],
            ["Mata Kuliah", "Praktik Web"],
            ["Dosen Pengampu", "Arifin Noor Asyikin"],
            ["Repository GitHub", "https://github.com/rahulaminu/uas-web-portal-unit-bahasa"],
            ["Website Produksi", "https://unit-bahasa-theta.vercel.app"],
        ],
    )

    # ==================== KATA PENGANTAR ====================
    doc.add_page_break()
    add_p(doc, "KATA PENGANTAR", bold=True, align=WD_ALIGN_PARAGRAPH.CENTER)
    add_p(
        doc,
        "Puji syukur ke hadirat Tuhan Yang Maha Esa atas rahmat dan karunia-Nya sehingga laporan Ujian Akhir Semester (UAS) mata kuliah Praktik Web dengan judul 'Portal Resmi Unit Bahasa Perguruan Tinggi dengan Modul Khusus Jadwal Tes Bahasa dan Info Tarif' dapat diselesaikan tepat waktu.",
    )
    add_p(
        doc,
        "Laporan ini disusun untuk mendokumentasikan seluruh tahapan pengembangan aplikasi web berbasis proyek, mulai dari penyusunan Product Requirements Document (PRD), perancangan antarmuka menggunakan Google Stitch, implementasi frontend dan backend dengan Laravel 13, Blade, Tailwind CSS, dan Alpine.js, pengujian otomatis (feature test), migrasi basis data ke PostgreSQL Supabase, hingga deployment ke Vercel.",
    )
    add_p(
        doc,
        "Penulis mengucapkan terima kasih kepada Bapak Arifin Noor Asyikin selaku dosen pengampu mata kuliah Praktik Web atas bimbingan dan arahan selama perkuliahan berlangsung. Penulis menyadari bahwa laporan ini masih memiliki keterbatasan, sehingga kritik dan saran yang membangun sangat diharapkan.",
    )

    # ==================== DAFTAR ISI / GAMBAR / TABEL ====================
    doc.add_page_break()
    add_p(doc, "DAFTAR ISI", bold=True, align=WD_ALIGN_PARAGRAPH.CENTER)
    add_p(
        doc,
        "Catatan: Klik kanan pada daftar isi di Microsoft Word dan pilih 'Update Field' apabila nomor halaman berubah setelah pengisian Nama dan NIM.",
    )
    for item in [
        "HALAMAN SAMPUL",
        "LEMBAR IDENTITAS MAHASISWA",
        "KATA PENGANTAR",
        "DAFTAR ISI, DAFTAR GAMBAR, DAFTAR TABEL",
        "BAB I PENDAHULUAN",
        "BAB II ANALISIS DAN PERANCANGAN SISTEM",
        "BAB III IMPLEMENTASI SISTEM",
        "BAB IV PENGUJIAN SISTEM",
        "BAB V DEPLOYMENT DAN HASIL",
        "BAB VI PENUTUP",
        "DAFTAR PUSTAKA",
        "LAMPIRAN",
    ]:
        add_bullet(doc, item)

    add_p(doc, "DAFTAR GAMBAR", bold=True, align=WD_ALIGN_PARAGRAPH.LEFT)
    add_bullet(doc, "Gambar 2.1 Hasil Desain Awal Seluruh Halaman di Google Stitch (photo/all halaman.png)")
    add_bullet(doc, "Gambar 2.2 Hasil Revisi Desain Tahap 1 di Google Stitch (photo/revisi.png)")
    add_bullet(doc, "Gambar 2.3 Hasil Revisi Desain Tahap 2 di Google Stitch (photo/revisi2.png)")
    add_bullet(doc, "Gambar 4.1 Hasil Eksekusi Feature Test php artisan test (photo/test.png)")
    add_bullet(doc, "Gambar 5.1 Konfigurasi Database PostgreSQL pada Supabase (photo/supabase.png)")
    add_bullet(doc, "Gambar 5.2 Status Deployment Aplikasi pada Vercel (photo/vercel.png)")
    add_bullet(doc, "Gambar 5.3 Tampilan Halaman Website Online (photo/online page.png)")

    add_p(doc, "DAFTAR TABEL", bold=True, align=WD_ALIGN_PARAGRAPH.LEFT)
    add_bullet(doc, "Tabel 0.1 Identitas Proyek dan Mahasiswa")
    add_bullet(doc, "Tabel 2.1 Matriks Hak Akses (Role-Based Access Control)")
    add_bullet(doc, "Tabel 3.1 Spesifikasi Teknologi dan Pustaka Utama")
    add_bullet(doc, "Tabel 3.2 Daftar Tabel Basis Data Aplikasi")
    add_bullet(doc, "Tabel 4.1 Daftar Pengujian Feature Test (php artisan test)")
    add_bullet(doc, "Tabel 5.1 Daftar Kelengkapan Bukti Pengumpulan")

    # ==================== BAB I ====================
    add_chapter(doc, "BAB I PENDAHULUAN")
    add_h2(doc, "1.1 Latar Belakang")
    add_p(
        doc,
        "Unit Bahasa (Unit Pelaksana Teknis Bahasa) di lingkungan perguruan tinggi memiliki peran strategis dalam menyelenggarakan layanan kebahasaan, seperti pelatihan bahasa, penerjemahan, serta pelaksanaan tes kemampuan bahasa (TOEFL Prediction, TOEFL ITP, TOEIC, IELTS Preparation, dan UKBI). Selama ini, penyampaian informasi jadwal tes bahasa, kuota peserta, dan rincian tarif sering kali tersebar di papan pengumuman atau media sosial sehingga sulit dicari secara terstruktur oleh mahasiswa maupun peserta umum.",
    )
    add_p(
        doc,
        "Berdasarkan permasalahan tersebut, dibutuhkan sebuah portal web resmi Unit Bahasa yang terpusat, informatif, responsif di perangkat seluler maupun desktop, serta memiliki panel administrasi untuk memperbarui konten dan jadwal tes secara mandiri.",
    )

    add_h2(doc, "1.2 Rumusan Masalah")
    add_bullet(doc, "Bagaimana merancang dan membangun portal resmi Unit Bahasa perguruan tinggi yang menyajikan informasi profil, program, fasilitas, berita, dan pengumuman secara terstruktur?")
    add_bullet(doc, "Bagaimana menyediakan modul khusus Jadwal Tes Bahasa dan Info Tarif yang memudahkan pengunjung mencari jadwal, memfilter jenis tes/status, dan melihat perbedaan tarif internal serta eksternal?")
    add_bullet(doc, "Bagaimana menerapkan autentikasi dan pembatasan hak akses berbasis peran (admin dan editor) serta validasi server-side yang aman?")

    add_h2(doc, "1.3 Tujuan")
    add_bullet(doc, "Membangun portal informasi Unit Bahasa berbasis web menggunakan Laravel 13, Blade, Tailwind CSS, dan Alpine.js.")
    add_bullet(doc, "Mengimplementasikan modul khusus Jadwal Tes Bahasa dan Info Tarif pada halaman publik dan panel admin (CRUD).")
    add_bullet(doc, "Menerapkan basis data PostgreSQL pada Supabase (dengan Data API dinonaktifkan) serta deployment aplikasi ke Vercel.")

    add_h2(doc, "1.4 Manfaat")
    add_bullet(doc, "Bagi Mahasiswa dan Dosen: Memudahkan pencarian jadwal tes bahasa, kuota, syarat peserta, dan tarif internal secara cepat.")
    add_bullet(doc, "Bagi Masyarakat Umum: Memberikan transparansi informasi program bahasa dan tarif eksternal untuk tes sertifikasi.")
    add_bullet(doc, "Bagi Pengelola Unit Bahasa: Mempermudah pengelolaan konten berita, pengumuman, program, fasilitas, dan jadwal tes melalui panel admin.")

    add_h2(doc, "1.5 Ruang Lingkup")
    add_p(
        doc,
        "Ruang lingkup aplikasi meliputi: (1) Halaman Publik tanpa login (Beranda, Profil & Visi-Misi, Program Layanan, Fasilitas, Berita & Pengumuman, serta Modul Khusus Jadwal Tes Bahasa & Info Tarif beserta detail berbasis slug); (2) Panel Admin terautentikasi dengan dua role yaitu Admin (akses penuh termasuk manajemen pengguna dan pengaturan portal) dan Editor (akses pengelolaan konten dan jadwal tes, ditolak 403 pada manajemen pengguna dan pengaturan); (3) Penyimpanan gambar abstraksi lokal ke Supabase Storage dan deployment produksi di Vercel.",
    )

    # ==================== BAB II ====================
    add_chapter(doc, "BAB II ANALISIS DAN PERANCANGAN SISTEM")
    add_h2(doc, "2.1 Analisis Kebutuhan Sistem")
    add_p(
        doc,
        "Kebutuhan fungsional sistem mencakup penyajian informasi portal akademik, pencarian dan filter jadwal tes bahasa, manajemen konten dinamis oleh editor dan admin, serta manajemen pengguna khusus admin. Kebutuhan nonfungsional mencakup tampilan responsif pada lebar layar 360 px (mobile) dan 1366 px (desktop) tanpa horizontal overflow, proteksi CSRF, escaping output Blade untuk mencegah XSS, validasi server-side, serta paginasi server-side.",
    )

    add_h2(doc, "2.2 Product Requirements Document (PRD)")
    add_p(
        doc,
        "Penyusunan PRD didokumentasikan pada berkas docs/PRD.md sebagai sumber kebenaran spesifikasi fitur, struktur data, dan kriteria selesai (Definition of Done). PRD merinci kebutuhan halaman publik, panel admin, skema 6 tabel basis data (users, language_tests, posts, programs, facilities, site_settings), serta rencana minimal 5 feature test.",
    )

    add_h2(doc, "2.3 Analisis Pengguna dan Hak Akses")
    add_table(
        doc,
        "Tabel 2.1 Matriks Hak Akses (Role-Based Access Control)",
        ["Fitur / Modul", "Publik (Guest)", "Editor", "Admin"],
        [
            ["Beranda, Profil, Program, Fasilitas", "Ya", "Ya", "Ya"],
            ["Daftar & Detail Jadwal Tes Bahasa & Tarif", "Ya", "Ya", "Ya"],
            ["Daftar & Detail Berita & Pengumuman", "Ya", "Ya", "Ya"],
            ["Login, Logout, & Dashboard Admin", "-", "Ya", "Ya"],
            ["CRUD Jadwal Tes & Tarif (language_tests)", "-", "Ya", "Ya"],
            ["CRUD Berita & Pengumuman (posts)", "-", "Ya", "Ya"],
            ["CRUD Program (programs) & Fasilitas (facilities)", "-", "Ya", "Ya"],
            ["Pengaturan Profil Portal (site_settings)", "-", "Tidak (403)", "Ya"],
            ["Manajemen Pengguna (users)", "-", "Tidak (403)", "Ya"],
        ],
    )

    add_h2(doc, "2.4 Perancangan Use Case Diagram")
    add_p(
        doc,
        "Diagram use case terdokumentasi pada berkas docs/diagrams/use-case.md. Aktor Guest berinteraksi dengan seluruh endpoint publik (melihat beranda, profil, program, fasilitas, membaca informasi, serta memfilter dan melihat detail jadwal tes). Aktor Editor melakukan login untuk mengelola jadwal tes, berita/pengumuman, program, dan fasilitas. Aktor Admin memiliki seluruh kemampuan Editor ditambah pengelolaan pengaturan situs dan manajemen pengguna.",
    )

    add_h2(doc, "2.5 Perancangan Flowchart")
    add_p(
        doc,
        "Alur sistem terdokumentasi pada docs/diagrams/flowchart.md yang menggambarkan alur akses publik (pemilihan menu, filter/pencarian, paginasi, dan tampilan detail berdasarkan slug) serta alur panel admin (autentikasi, pengecekan middleware role:admin pada rute sensitif, validasi input server-side, penyimpanan media, dan pembaruan basis data).",
    )

    add_h2(doc, "2.6 Perancangan Entity Relationship Diagram (ERD)")
    add_p(
        doc,
        "Perancangan ERD terdokumentasi pada docs/diagrams/erd.md. Tabel users memiliki relasi one-to-many terhadap tabel language_tests (melalui foreign key user_id dengan nullOnDelete) dan tabel posts (melalui foreign key user_id dengan nullOnDelete). Tabel programs, facilities, dan site_settings berdiri secara independen untuk menyimpan data master layanan, fasilitas, dan konfigurasi portal.",
    )

    add_h2(doc, "2.7 Perancangan System Architecture")
    add_p(
        doc,
        "Arsitektur sistem terdokumentasi pada docs/diagrams/system-architecture.md. Pada lingkungan produksi, permintaan HTTP dari pengguna diterima oleh Vercel (runtime vercel-php@0.9.0 melalui entry point /api/index.php), diproses oleh Laravel 13, terhubung langsung ke PostgreSQL Supabase melalui driver pgsql (dengan Data API Supabase dinonaktifkan), serta menyimpan dan menyajikan file unggahan melalui Supabase Storage.",
    )

    add_h2(doc, "2.8 Perancangan Antarmuka")
    add_p(
        doc,
        "Perancangan antarmuka dilakukan menggunakan Google Stitch berdasarkan prompt terstruktur pada docs/prompt-desain.md, kemudian diekspor ke folder design/ melalui MCP Stitch. Folder design/ memuat desain layar beranda (desktop 1366px dan mobile 360px), jadwal tes & info tarif (desktop dan mobile), detail jadwal tes, berita & pengumuman, serta panel admin (dashboard, form jadwal tes, manajemen pengguna) beserta unit_bahasa_design_system.md.",
    )
    add_figure(
        doc,
        "all halaman.png",
        "Gambar 2.1 Hasil Desain Awal Seluruh Halaman di Google Stitch",
        "Gambar 2.1 menunjukkan hasil generasi desain awal seluruh halaman Portal Unit Bahasa pada Google Stitch sebelum dilakukan revisi tata letak dan kontras tarif.",
    )
    add_figure(
        doc,
        "revisi.png",
        "Gambar 2.2 Hasil Revisi Desain Tahap 1 di Google Stitch",
        "Gambar 2.2 memperlihatkan hasil revisi tahap pertama untuk memperjelas tampilan kartu Jadwal Tes Bahasa dan pemisahan nominal Tarif Internal dan Eksternal.",
    )
    add_figure(
        doc,
        "revisi2.png",
        "Gambar 2.3 Hasil Revisi Desain Tahap 2 di Google Stitch",
        "Gambar 2.3 memperlihatkan hasil revisi tahap kedua untuk menyelaraskan konsistensi komponen antarmuka publik dan panel admin.",
    )

    # ==================== BAB III ====================
    add_chapter(doc, "BAB III IMPLEMENTASI SISTEM")
    add_h2(doc, "3.1 Lingkungan Pengembangan")
    add_table(
        doc,
        "Tabel 3.1 Spesifikasi Teknologi dan Pustaka Utama",
        ["Komponen", "Versi / Detail (dari composer.json & package.json)"],
        [
            ["Bahasa Pemrograman", "PHP ^8.3"],
            ["Framework Backend", "Laravel Framework ^13.0"],
            ["Template Engine", "Blade"],
            ["CSS Framework", "Tailwind CSS ^4.0.0 (@tailwindcss/vite)"],
            ["Interaktivitas Frontend", "Alpine.js ^3.17.6"],
            ["Build Tool", "Vite ^7.0.7 (laravel-vite-plugin ^2.0.0)"],
            ["Storage Driver", "league/flysystem-aws-s3-v3 ^3.35"],
            ["Testing", "PHPUnit ^12.5.12"],
            ["Database Lokal / Produksi", "MySQL / PostgreSQL (Supabase)"],
            ["Hosting Produksi", "Vercel (vercel-php@0.9.0)"],
        ],
    )

    add_h2(doc, "3.2 Implementasi Frontend")
    add_p(
        doc,
        "Antarmuka dibangun menggunakan Blade template dan Tailwind CSS v4 dengan dukungan Alpine.js untuk interaksi ringan seperti toggle menu navigasi mobile pada viewport 360 px, modal konfirmasi hapus, dan preview gambar sebelum unggah. Seluruh tampilan halaman publik dan admin dirancang responsif pada lebar 360 px dan 1366 px.",
    )

    add_h2(doc, "3.3 Implementasi Backend")
    add_p(
        doc,
        "Logika backend diorganisasikan pada routes/web.php dan direktori app/Http/Controllers/. Controller publik terdiri atas HomeController, PageController, ScheduleController, PostController, dan ProgramController. Controller panel admin berada di bawah namespace Admin\\ meliputi DashboardController, ScheduleController, PostController, ProgramController, FacilityController, SettingController, dan UserController. Autentikasi ditangani oleh AuthController, sedangkan pembatasan akses role admin diterapkan menggunakan middleware role:admin pada rute /admin/pengaturan dan /admin/pengguna.",
    )

    add_h2(doc, "3.4 Implementasi Database")
    add_table(
        doc,
        "Tabel 3.2 Daftar Tabel Basis Data Aplikasi",
        ["Nama Tabel", "File Migration", "Fungsi Utama"],
        [
            ["users", "0001_01_01_000000_create_users_table.php & 2026_12_22_000001_add_role_to_users_table.php", "Menyimpan akun pengguna panel admin beserta kolom role (admin/editor)."],
            ["language_tests", "2026_12_21_000001_create_language_tests_table.php", "Tabel modul khusus untuk jadwal tes bahasa, kuota, tarif internal/eksternal, dan status."],
            ["posts", "2026_12_21_000002_create_posts_table.php", "Menyimpan berita (news) dan pengumuman (announcement) dengan slug unik."],
            ["programs", "2026_12_21_000003_create_programs_table.php", "Menyimpan program layanan bahasa dan dukungan program studi."],
            ["facilities", "2026_12_21_000004_create_facilities_table.php", "Menyimpan data fasilitas Unit Bahasa beserta lokasi dan kapasitas."],
            ["site_settings", "2026_12_21_000005_create_site_settings_table.php", "Menyimpan konfigurasi dinamis Hero, Sambutan, Visi-Misi, dan Footer."],
        ],
    )
    add_p(
        doc,
        "Seluruh migration menghindari tipe ENUM native SQL dan menggunakan tipe string standar Laravel agar portabel antara MySQL dan PostgreSQL. Data awal disediakan melalui DatabaseSeeder dan PortalContentSeeder.",
    )

    add_h2(doc, "3.5 Implementasi Modul Khusus")
    add_p(
        doc,
        "Modul khusus Jadwal Tes Bahasa dan Info Tarif diimplementasikan melalui model LanguageTest, ScheduleController (publik), dan Admin\\ScheduleController (admin). Fitur ini mencakup jenis tes bahasa, tanggal pelaksanaan, jam mulai dan selesai, mode (offline/online/hybrid), lokasi, kuota peserta, tarif internal (fee_internal), tarif eksternal (fee_external), persyaratan, tautan pendaftaran, status (open/full/closed), serta status publikasi (is_published). Pengunjung dapat memfilter berdasarkan jenis tes dan status, mencari kata kunci, serta melihat detail lengkap melalui URL /jadwal-tes/{slug}.",
    )

    add_h2(doc, "3.6 Implementasi Panel Admin")
    add_p(
        doc,
        "Panel admin menyediakan Dashboard ringkasan statistik serta CRUD lengkap untuk Jadwal Tes (/admin/jadwal-tes), Berita & Pengumuman (/admin/informasi), Program (/admin/program), Fasilitas (/admin/fasilitas), Pengaturan Portal (/admin/pengaturan), dan Manajemen Pengguna (/admin/pengguna). Setiap daftar dilengkapi paginasi server-side dan validasi input.",
    )

    add_h2(doc, "3.7 Implementasi Storage")
    add_p(
        doc,
        "Pengelolaan unggahan gambar menggunakan abstraksi Storage::disk(...) Laravel dengan driver league/flysystem-aws-s3-v3 sehingga dapat menggunakan disk public saat pengembangan lokal dan beralih ke Supabase Storage (S3-compatible) pada lingkungan produksi tanpa mengubah logika controller.",
    )

    # ==================== BAB IV ====================
    add_chapter(doc, "BAB IV PENGUJIAN SISTEM")
    add_h2(doc, "4.1 Pengujian Halaman Publik")
    add_p(
        doc,
        "Pengujian halaman publik memverifikasi bahwa rute /, /profil, /fasilitas, /jadwal-tes, /jadwal-tes/{slug}, /informasi, /informasi/{slug}, /program, dan /program/{slug} dapat diakses tanpa login (HTTP 200), hanya menampilkan konten berstatus terbit/aktif, serta mendukung filter, pencarian, dan paginasi.",
    )

    add_h2(doc, "4.2 Pengujian Autentikasi dan Hak Akses")
    add_p(
        doc,
        "Pengujian autentikasi memverifikasi pengalihan guest ke /login saat mengakses /admin/*, kegagalan login dengan kredensial salah, keberhasilan login, serta logout. Pengujian hak akses memverifikasi secara khusus bahwa role editor ditolak dengan HTTP 403 Forbidden saat mengakses seluruh rute manajemen pengguna (/admin/pengguna*) dan pengaturan portal (/admin/pengaturan*).",
    )

    add_h2(doc, "4.3 Pengujian CRUD, Validasi, dan Feature Test")
    add_p(
        doc,
        "Pengujian otomatis pada repositori tersimpan di tests/Feature/PublicPagesTest.php (8 method pengujian) dan tests/Feature/AdminBackendTest.php (18 method pengujian). Berikut daftar skenario pengujian yang terdapat pada suite feature test:",
    )
    add_table(
        doc,
        "Tabel 4.1 Daftar Pengujian Feature Test (tests/Feature/)",
        ["No", "Skenario Pengujian (Method)", "Hasil yang Diharapkan", "Status"],
        [
            ["1", "test_all_public_pages_return_successful_responses", "Semua halaman publik mengembalikan HTTP 200", "Tersedia di PublicPagesTest"],
            ["2", "test_homepage_shows_published_content_and_hides_drafts", "Konten terbit tampil, draft tersembunyi", "Tersedia di PublicPagesTest"],
            ["3", "test_schedule_index_supports_filter_search_and_pagination", "Filter, pencarian, dan paginasi jadwal berfungsi", "Tersedia di PublicPagesTest"],
            ["4", "test_editor_is_forbidden_from_all_user_and_setting_routes_with_403", "Editor ditolak dengan HTTP 403 pada rute user & setting", "Tersedia di AdminBackendTest"],
            ["5", "test_admin_can_manage_users_but_cannot_delete_self", "Admin dapat CRUD user, tidak bisa hapus diri sendiri", "Tersedia di AdminBackendTest"],
            ["6", "test_admin_and_editor_can_create_update_and_delete_language_tests_with_slug_and_upload", "CRUD language_tests, slug unik, dan upload gambar berhasil", "Tersedia di AdminBackendTest"],
            ["7", "test_schedule_validation_rejects_invalid_server_side_input", "Input tidak valid ditolak oleh validasi server", "Tersedia di AdminBackendTest"],
            ["8", "test_posts_crud_draft_visibility_and_public_pagination", "CRUD posts, draft tersembunyi, dan paginasi bekerja", "Tersedia di AdminBackendTest"],
        ],
    )
    add_figure(
        doc,
        "test.png",
        "Gambar 4.1 Hasil Eksekusi Feature Test (php artisan test)",
        "Gambar 4.1 menunjukkan hasil eksekusi suite pengujian otomatis menggunakan perintah php artisan test yang berjalan tanpa kegagalan.",
    )

    # ==================== BAB V ====================
    add_chapter(doc, "BAB V DEPLOYMENT DAN HASIL")
    add_h2(doc, "5.1 Persiapan Deployment dan Migrasi Database")
    add_p(
        doc,
        "Konfigurasi deployment terdokumentasi pada docs/deploy-vercel.md dan docs/migrasi-postgresql.md. Aplikasi disiapkan dengan file vercel.json yang mengarahkan seluruh rute ke /api/index.php menggunakan runtime vercel-php@0.9.0. Selain itu, routes/web.php menyediakan penyajian aset /build/* dan /images/* secara aman melalui Laravel agar berjalan konsisten di Vercel.",
    )

    add_h2(doc, "5.2 Integrasi Supabase dan Vercel")
    add_p(
        doc,
        "Basis data produksi menggunakan PostgreSQL pada Supabase dengan Data API dinonaktifkan sesuai ketentuan soal, dan penyimpanan gambar diarahkan ke Supabase Storage melalui konfigurasi environment variable. Aplikasi telah dideploy pada alamat https://unit-bahasa-theta.vercel.app.",
    )
    add_figure(
        doc,
        "supabase.png",
        "Gambar 5.1 Konfigurasi Database PostgreSQL pada Supabase",
        "Gambar 5.1 memperlihatkan proyek Supabase yang digunakan sebagai basis data PostgreSQL produksi untuk Portal Unit Bahasa.",
    )
    add_figure(
        doc,
        "vercel.png",
        "Gambar 5.2 Status Deployment Aplikasi pada Vercel",
        "Gambar 5.2 menunjukkan proses dan status deployment aplikasi Laravel 13 pada platform Vercel.",
    )
    add_figure(
        doc,
        "online page.png",
        "Gambar 5.3 Tampilan Halaman Website Online",
        "Gambar 5.3 memperlihatkan tampilan Portal Resmi Unit Bahasa yang telah berhasil diakses secara online melalui Vercel.",
    )

    add_h2(doc, "5.3 Evaluasi Sistem")
    add_p(
        doc,
        "Seluruh fitur utama portal publik, modul khusus Jadwal Tes Bahasa dan Info Tarif, panel admin dengan RBAC (admin dan editor), validasi server-side, serta 26 method feature test telah diimplementasikan dan diverifikasi pada repository beserta bukti tangkapan layar pengujian, Supabase, Vercel, dan halaman online.",
    )

    # ==================== BAB VI ====================
    add_chapter(doc, "BAB VI PENUTUP")
    add_h2(doc, "6.1 Kesimpulan")
    add_p(
        doc,
        "Portal Resmi Unit Bahasa Perguruan Tinggi beserta modul khusus Jadwal Tes Bahasa dan Info Tarif telah berhasil dirancang dan dibangun menggunakan Laravel 13, Blade, Tailwind CSS, dan Alpine.js. Sistem telah menerapkan pemisahan hak akses admin dan editor (termasuk penolakan 403 bagi editor pada manajemen pengguna), validasi server-side, paginasi, serta konfigurasi deployment ke Supabase PostgreSQL dan Vercel.",
    )

    add_h2(doc, "6.2 Saran")
    add_bullet(doc, "Menambahkan fitur pendaftaran peserta tes secara online terintegrasi dengan pembayaran otomatis pada pengembangan selanjutnya.")
    add_bullet(doc, "Melengkapi seluruh tangkapan layar bukti pengujian, Supabase, dan Vercel pada folder docs/screenshots/ sebelum unggah ke LMS.")

    # ==================== DAFTAR PUSTAKA ====================
    add_chapter(doc, "DAFTAR PUSTAKA")
    for ref in [
        "Laravel Documentation (v13.x). https://laravel.com/docs",
        "Tailwind CSS Documentation (v4.x). https://tailwindcss.com/docs",
        "Alpine.js Documentation (v3.x). https://alpinejs.dev",
        "PostgreSQL Documentation. https://www.postgresql.org/docs/",
        "Supabase Documentation (Database & Storage). https://supabase.com/docs",
        "Vercel Documentation. https://vercel.com/docs",
    ]:
        add_bullet(doc, ref)

    # ==================== LAMPIRAN ====================
    add_chapter(doc, "LAMPIRAN")
    add_p(
        doc,
        "Tautan Repository GitHub: https://github.com/rahulaminu/uas-web-portal-unit-bahasa",
    )
    add_p(
        doc,
        "Tautan Website Online: https://unit-bahasa-theta.vercel.app",
    )
    add_table(
        doc,
        "Tabel 5.1 Daftar Kelengkapan Bukti Pengumpulan",
        ["No", "Bukti yang Diperlukan", "Status Ketersediaan"],
        [
            ["1", "Screenshot Google Stitch & Revisi (photo/all halaman.png, revisi.png, revisi2.png)", "Tersedia & dilampirkan di Bab II"],
            ["2", "Screenshot hasil php artisan test (photo/test.png)", "Tersedia & dilampirkan di Bab IV"],
            ["3", "Screenshot Supabase (photo/supabase.png)", "Tersedia & dilampirkan di Bab V"],
            ["4", "Screenshot deployment Vercel (photo/vercel.png)", "Tersedia & dilampirkan di Bab V"],
            ["5", "Screenshot halaman website online (photo/online page.png)", "Tersedia & dilampirkan di Bab V"],
        ],
    )

    doc.save(DOCX_PATH)
    print(f"Saved DOCX: {DOCX_PATH}")


if __name__ == "__main__":
    build_report()
