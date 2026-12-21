<?php

namespace Database\Seeders;

use App\Models\Facility;
use App\Models\LanguageTest;
use App\Models\Post;
use App\Models\Program;
use App\Models\SiteSetting;
use App\Support\Portal;
use Illuminate\Database\Seeder;

class PortalContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedSettings();
        $this->seedLanguageTests();
        $this->seedPosts();
        $this->seedPrograms();
        $this->seedFacilities();

        Portal::flushSettings();
    }

    private function seedSettings(): void
    {
        $settings = [
            'site_name' => 'Unit Bahasa',
            'site_tagline' => 'Perguruan Tinggi',
            'site_institution' => 'Unit Bahasa Perguruan Tinggi',
            'site_description' => 'Portal resmi Unit Bahasa Perguruan Tinggi untuk layanan sertifikasi, pelatihan bahasa, dan informasi jadwal tes.',
            'hero_badge' => 'Layanan Sertifikasi & Pelatihan Bahasa Resmi',
            'hero_title' => 'Pusat Sertifikasi & Pengembangan Kompetensi Bahasa Kampus',
            'hero_subtitle' => 'Penyelenggara resmi tes kemampuan bahasa TOEFL Prediction, TOEFL ITP, TOEIC, IELTS, dan UKBI Adaptif, serta program pelatihan akademik terstandar bagi sivitas akademika dan masyarakat umum.',
            'hero_image' => 'images/hero-campus.webp',
            'head_name' => 'Prof. Dr. Ratna Kusumawardhani, M.Pd.',
            'head_title' => 'Kepala Unit Pelaksana Teknis (UPT) Bahasa Perguruan Tinggi',
            'head_photo' => 'images/kepala-unit.webp',
            'head_greeting' => 'Penguasaan bahasa internasional dan kemahiran berbahasa Indonesia yang baik merupakan fondasi utama daya saing lulusan di tingkat global. Kami berkomitmen menghadirkan layanan sertifikasi yang kredibel, transparan, dan mudah diakses oleh seluruh sivitas akademika.',
            'head_greeting_full' => "Unit Bahasa hadir sebagai mitra strategis seluruh program studi dalam menyiapkan lulusan yang mampu bersaing di tingkat nasional dan internasional. Melalui layanan tes resmi, pelatihan terstruktur, serta pendampingan akademik, kami berupaya memastikan setiap mahasiswa dan dosen memperoleh akses yang setara terhadap pengembangan kompetensi bahasa.\n\nKami mengundang seluruh sivitas akademika untuk memanfaatkan layanan kami secara bertanggung jawab. Setiap proses pendaftaran, pelaksanaan tes, dan penerbitan sertifikat dikelola dengan prinsip transparansi, akuntabilitas, dan pelayanan prima.",
            'vision' => 'Menjadi pusat layanan pendidikan, pelatihan, dan sertifikasi bahasa berstandar internasional yang unggul, akuntabel, serta mendukung internasionalisasi tridarma perguruan tinggi pada tahun 2030.',
            'mission' => "Menyelenggarakan tes standar bahasa (TOEFL, TOEIC, IELTS, UKBI) secara objektif dan terjadwal.\nMenyediakan pelatihan bahasa akademik dan persiapan sertifikasi bagi mahasiswa serta dosen.\nMendukung program studi dalam pemenuhan standar kelulusan dan publikasi ilmiah internasional.\nMengembangkan layanan kebahasaan yang inklusif, transparan, dan berbasis teknologi.",
            'about' => "Unit Bahasa Perguruan Tinggi adalah unit pelaksana teknis yang berfokus pada penyelenggaraan layanan kebahasaan bagi sivitas akademika dan masyarakat umum. Sejak awal berdirinya, unit ini melayani kebutuhan tes kemampuan bahasa, pelatihan bahasa akademik, penerjemahan, serta pengembangan kemahiran berbahasa Indonesia.\n\nSeluruh layanan dilaksanakan oleh tim pengelola dan pengajar yang kompeten di bidangnya. Unit Bahasa juga menjalin kerja sama dengan lembaga sertifikasi nasional dan internasional untuk memastikan standar pelaksanaan tes yang kredibel dan diakui.",
            'service_support' => "Layanan Unit Bahasa dirancang untuk mendukung kebutuhan seluruh program studi, mulai dari pemenuhan syarat kelulusan dan yudisium, persiapan studi lanjut, hingga publikasi ilmiah internasional.\n\nProgram studi dapat mengajukan pelatihan khusus sesuai kebutuhan kurikulum, uji coba tes, maupun pendampingan penulisan akademik berbahasa Inggris.",
            'address' => 'Gedung Pusat Bahasa Lt. 1–3, Kompleks Kampus Terpadu, Jl. Pendidikan Raya No. 12, Yogyakarta 55281',
            'footer_description' => 'UPT Pusat Bahasa & Sertifikasi Akademik',
            'office_hours' => 'Senin – Jumat: 08.00 – 16.00 WIB',
            'phone' => '(0274) 550-2190',
            'email' => 'unitbahasa@kampus.ac.id',
            'payment_terms' => "Pembayaran melalui Virtual Account Bank Mitra maksimal 1x24 jam setelah mendaftar.\nBiaya pendaftaran yang sudah dibayarkan tidak dapat dikembalikan, namun dapat dijadwalkan ulang H-3.",
            'internal_fee_note' => 'Berlaku bagi mahasiswa aktif D3/S1/S2/S3 dan dosen tetap dengan melampirkan NIM/NIDN.',
            'external_fee_note' => 'Berlaku bagi alumni, pelamar kerja, mahasiswa luar kampus, dan masyarakat umum.',
        ];

        foreach ($settings as $key => $value) {
            SiteSetting::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }

    private function seedLanguageTests(): void
    {
        $defaultRequirements = [
            'Membawa Kartu Tanda Mahasiswa (KTM) aktif untuk tarif internal, atau KTP/SIM untuk peserta umum.',
            'Hadir di lokasi tes minimal 30 menit sebelum tes dimulai.',
            'Mengenakan pakaian rapi dan bersepatu.',
        ];

        $tests = [
            [
                'title' => 'TOEFL Prediction Gelombang I',
                'slug' => 'toefl-prediction-gelombang-i',
                'test_type' => 'TOEFL Prediction',
                'schedule_date' => '2027-01-12',
                'start_time' => '08:30:00',
                'end_time' => '11:00:00',
                'mode' => 'offline',
                'location' => 'Ruang CBT Lt. 2 Gedung Bahasa',
                'quota' => 40,
                'registered_count' => 22,
                'fee_internal' => 75000,
                'fee_external' => 150000,
                'status' => 'open',
                'is_published' => true,
                'thumbnail' => 'images/facility-cbt.webp',
                'requirements' => implode("\n", $defaultRequirements),
                'description' => "Tes TOEFL Prediction merupakan uji kemampuan bahasa Inggris berbasis standar TOEFL ITP yang diselenggarakan secara resmi oleh Unit Bahasa Perguruan Tinggi. Sertifikat hasil tes berlaku untuk syarat yudisium, pendaftaran wisuda, seleksi beasiswa internal kampus, serta evaluasi kemampuan akademik.\n\nUjian dilaksanakan menggunakan sistem Computer-Based Testing (CBT) dengan tiga bagian utama: Listening Comprehension (50 soal), Structure and Written Expression (40 soal), dan Reading Comprehension (50 soal). Sertifikat dapat diambil maksimal 3 hari kerja setelah pelaksanaan tes.",
            ],
            [
                'title' => 'TOEFL ITP Digital Remote',
                'slug' => 'toefl-itp-digital-remote',
                'test_type' => 'TOEFL ITP',
                'schedule_date' => '2027-01-15',
                'start_time' => '09:00:00',
                'end_time' => '11:30:00',
                'mode' => 'online',
                'location' => 'Pengawasan Zoom & ETS Browser',
                'quota' => 25,
                'registered_count' => 16,
                'fee_internal' => 550000,
                'fee_external' => 625000,
                'status' => 'open',
                'is_published' => true,
                'thumbnail' => 'images/facility-lab.webp',
                'requirements' => implode("\n", [
                    'Menggunakan laptop/PC dengan kamera, mikrofon, dan koneksi internet stabil minimal 2 Mbps.',
                    'Memasang aplikasi ETS Secure Browser dan Zoom versi terbaru paling lambat H-1.',
                    'Menunjukkan kartu identitas (KTM/KTP) saat verifikasi ruang ujian daring.',
                ]),
                'description' => "TOEFL ITP Digital Remote adalah tes resmi TOEFL ITP yang dilaksanakan secara daring dengan pengawasan langsung melalui Zoom dan ETS Secure Browser. Skor yang dihasilkan diakui oleh perguruan tinggi penyelenggara dan mitra kerja sama.\n\nPeserta akan menerima tautan ruang ujian daring dan kode akses H-1 sebelum pelaksanaan. Pastikan perangkat telah lolos uji sistem (system check) yang disediakan panitia.",
            ],
            [
                'title' => 'TOEIC Sertifikasi Karier',
                'slug' => 'toeic-sertifikasi-karier',
                'test_type' => 'TOEIC',
                'schedule_date' => '2027-01-17',
                'start_time' => '08:00:00',
                'end_time' => '10:30:00',
                'mode' => 'offline',
                'location' => 'Lab Bahasa Multimedia 1',
                'quota' => 40,
                'registered_count' => 16,
                'fee_internal' => 450000,
                'fee_external' => 575000,
                'status' => 'open',
                'is_published' => true,
                'thumbnail' => 'images/facility-lab.webp',
                'requirements' => implode("\n", $defaultRequirements),
                'description' => "TOEIC Listening & Reading mengukur kemampuan berbahasa Inggris untuk konteks dunia kerja dan profesional. Tes terdiri atas 100 soal Listening dan 100 soal Reading yang dikerjakan selama kurang lebih 120 menit.\n\nSertifikat TOEIC dapat digunakan untuk melamar pekerjaan, syarat magang, serta melengkapi portofolio kompetensi mahasiswa tingkat akhir.",
            ],
            [
                'title' => 'UKBI Adaptif Gelombang I',
                'slug' => 'ukbi-adaptif-gelombang-i',
                'test_type' => 'UKBI',
                'schedule_date' => '2027-01-20',
                'start_time' => '13:00:00',
                'end_time' => '15:00:00',
                'mode' => 'offline',
                'location' => 'Ruang CBT Lt. 2 Gedung Bahasa',
                'quota' => 40,
                'registered_count' => 40,
                'fee_internal' => 50000,
                'fee_external' => 135000,
                'status' => 'full',
                'is_published' => true,
                'thumbnail' => 'images/facility-cbt.webp',
                'requirements' => implode("\n", [
                    'Membawa KTM aktif atau KTP asli peserta.',
                    'Hadir 30 menit sebelum sesi dimulai untuk proses registrasi ulang.',
                    'Menggunakan perangkat komputer yang disediakan panitia di ruang CBT.',
                ]),
                'description' => "Uji Kemahiran Berbahasa Indonesia (UKBI) Adaptif adalah tes kemahiran berbahasa Indonesia yang mengukur kemampuan mendengarkan, membaca, menulis, dan berbicara sesuai standar Badan Bahasa.\n\nHasil UKBI menjadi salah satu syarat yudisium bagi mahasiswa tingkat akhir. Sesi gelombang ini telah memenuhi kuota peserta; silakan memilih jadwal gelombang berikutnya.",
            ],
            [
                'title' => 'IELTS Academic Simulation',
                'slug' => 'ielts-academic-simulation',
                'test_type' => 'IELTS',
                'schedule_date' => '2027-01-24',
                'start_time' => '08:00:00',
                'end_time' => '12:00:00',
                'mode' => 'offline',
                'location' => 'Aula Gedung Bahasa',
                'quota' => 30,
                'registered_count' => 16,
                'fee_internal' => 225000,
                'fee_external' => 325000,
                'status' => 'open',
                'is_published' => true,
                'thumbnail' => 'images/info-ielts.webp',
                'requirements' => implode("\n", $defaultRequirements),
                'description' => "IELTS Academic Simulation dirancang untuk memetakan kesiapan peserta sebelum mengikuti tes IELTS resmi. Simulasi mencakup Listening, Reading, dan Writing dalam suasana ujian yang mendekati kondisi sebenarnya.\n\nPeserta akan memperoleh laporan skor prediksi beserta catatan perbaikan dari pengajar. Hasil simulasi tidak menggantikan sertifikat IELTS resmi, namun sangat bermanfaat untuk evaluasi belajar mandiri.",
            ],
            [
                'title' => 'TOEFL Prediction Periode Desember',
                'slug' => 'toefl-prediction-periode-desember',
                'test_type' => 'TOEFL Prediction',
                'schedule_date' => '2026-12-28',
                'start_time' => '08:30:00',
                'end_time' => '11:00:00',
                'mode' => 'offline',
                'location' => 'Ruang CBT Lt. 2 Gedung Bahasa',
                'quota' => 40,
                'registered_count' => 40,
                'fee_internal' => 75000,
                'fee_external' => 150000,
                'status' => 'closed',
                'is_published' => true,
                'thumbnail' => 'images/facility-cbt.webp',
                'requirements' => implode("\n", $defaultRequirements),
                'description' => "Tes TOEFL Prediction periode Desember 2026 diselenggarakan untuk memenuhi kebutuhan mahasiswa menjelang akhir semester. Pendaftaran untuk periode ini telah ditutup karena kuota dan jadwal administrasi telah selesai.\n\nPeserta yang sudah terdaftar tetap wajib hadir sesuai jadwal dan membawa dokumen yang dipersyaratkan.",
            ],
            [
                'title' => 'TOEFL ITP Paper-Based Test',
                'slug' => 'toefl-itp-paper-based-test',
                'test_type' => 'TOEFL ITP',
                'schedule_date' => '2027-02-02',
                'start_time' => '08:00:00',
                'end_time' => '10:30:00',
                'mode' => 'offline',
                'location' => 'Aula Gedung Bahasa',
                'quota' => 50,
                'registered_count' => 12,
                'fee_internal' => 550000,
                'fee_external' => 625000,
                'status' => 'open',
                'is_published' => true,
                'thumbnail' => 'images/hero-campus.webp',
                'requirements' => implode("\n", $defaultRequirements),
                'description' => "TOEFL ITP Paper-Based Test merupakan tes resmi yang dilaksanakan secara luring dengan naskah soal cetak dan lembar jawaban komputer. Tes mencakup Listening Comprehension, Structure and Written Expression, serta Reading Comprehension.\n\nPeserta akan menerima sertifikat skor resmi dari lembaga penyelenggara mitra dalam waktu 7–10 hari kerja setelah pelaksanaan tes.",
            ],
            [
                'title' => 'TOEIC Speaking & Writing',
                'slug' => 'toeic-speaking-writing',
                'test_type' => 'TOEIC',
                'schedule_date' => '2027-02-07',
                'start_time' => '09:00:00',
                'end_time' => '11:30:00',
                'mode' => 'hybrid',
                'location' => 'Lab Bahasa Multimedia 2 & Zoom',
                'quota' => 20,
                'registered_count' => 4,
                'fee_internal' => 500000,
                'fee_external' => 650000,
                'status' => 'open',
                'is_published' => true,
                'thumbnail' => 'images/facility-lab.webp',
                'requirements' => implode("\n", [
                    'Membawa KTM aktif untuk tarif internal atau KTP untuk peserta umum.',
                    'Menggunakan headset dengan mikrofon yang telah diperiksa panitia.',
                    'Hadir 30 menit sebelum sesi untuk briefing teknis.',
                ]),
                'description' => "TOEIC Speaking & Writing mengukur kemampuan produksi bahasa lisan dan tulisan dalam konteks profesional. Peserta mengerjakan tugas berbasis komputer dengan perekaman suara untuk sesi Speaking.\n\nPelaksanaan tes bersifat hybrid: pengerjaan Speaking dilakukan di Lab Bahasa Multimedia 2, sedangkan sesi Writing dapat diikuti secara daring melalui platform resmi.",
            ],
            [
                'title' => 'TOEFL Prediction Internal (Draf)',
                'slug' => 'toefl-prediction-internal-draf',
                'test_type' => 'TOEFL Prediction',
                'schedule_date' => '2027-02-10',
                'start_time' => '08:30:00',
                'end_time' => '11:00:00',
                'mode' => 'offline',
                'location' => 'Ruang CBT Lt. 2 Gedung Bahasa',
                'quota' => 30,
                'registered_count' => 0,
                'fee_internal' => 75000,
                'fee_external' => 150000,
                'status' => 'open',
                'is_published' => false,
                'thumbnail' => 'images/facility-cbt.webp',
                'requirements' => implode("\n", $defaultRequirements),
                'description' => 'Jadwal draf internal yang belum boleh tampil di halaman publik.',
            ],
        ];

        foreach ($tests as $test) {
            LanguageTest::query()->updateOrCreate(
                ['slug' => $test['slug']],
                $test + ['user_id' => null],
            );
        }
    }

    private function seedPosts(): void
    {
        $posts = [
            [
                'title' => 'Pembukaan Pendaftaran UKBI Adaptif Syarat Yudisium Semester Genap',
                'slug' => 'pembukaan-pendaftaran-ukbi-adaptif-semester-genap',
                'type' => 'announcement',
                'excerpt' => 'Mahasiswa tingkat akhir diimbau mendaftar tes UKBI sebelum batas unggah berkas wisuda periode Februari 2027.',
                'thumbnail' => 'images/info-ukbi.webp',
                'published_at' => '2026-12-18 09:00:00',
                'content' => "Sehubungan dengan agenda yudisium dan wisuda periode Februari 2027, Unit Bahasa Perguruan Tinggi membuka pendaftaran Uji Kemahiran Berbahasa Indonesia (UKBI) Adaptif gelombang I dan II. Seluruh mahasiswa program sarjana dan pascasarjana yang belum memenuhi skor minimal kelulusan diharapkan segera memilih jadwal melalui modul Jadwal Tes Bahasa & Info Tarif.\n\nPeserta wajib membawa Kartu Tanda Mahasiswa (KTM) asli serta bukti pembayaran Virtual Account yang telah terverifikasi sistem. Hasil uji dapat diunduh secara digital melalui portal akademik 2x24 jam setelah sesi ujian berakhir.",
            ],
            [
                'title' => 'Unit Bahasa Gelar Klinik Strategi TOEFL ITP bagi 180 Mahasiswa Beasiswa',
                'slug' => 'klinik-strategi-toefl-itp-mahasiswa-beasiswa',
                'type' => 'news',
                'excerpt' => 'Kegiatan intensif dua hari membekali peserta dengan teknik manajemen waktu untuk sesi Listening, Structure, dan Reading.',
                'thumbnail' => 'images/info-toefl.webp',
                'published_at' => '2026-12-14 10:30:00',
                'content' => "Unit Bahasa Perguruan Tinggi menyelenggarakan Klinik Strategi TOEFL ITP selama dua hari bagi 180 mahasiswa penerima beasiswa. Kegiatan ini dirancang untuk meningkatkan kesiapan peserta dalam menghadapi tes TOEFL ITP resmi yang menjadi salah satu syarat pengajuan beasiswa.\n\nPeserta memperoleh materi manajemen waktu, pembahasan soal Listening Comprehension, Structure and Written Expression, serta simulasi Reading Comprehension. Berdasarkan hasil evaluasi pascakegiatan, rata-rata skor simulasi peserta meningkat sebesar 47 poin dibandingkan tes awal.",
            ],
            [
                'title' => 'Penyesuaian Jam Operasional Layanan Legalisasi Sertifikat Akhir Tahun',
                'slug' => 'penyesuaian-jam-layanan-legalisasi-akhir-tahun',
                'type' => 'announcement',
                'excerpt' => 'Loket pelayanan tatap muka tetap buka Senin–Jumat pukul 08.00–15.30 WIB selama masa libur perkuliahan.',
                'thumbnail' => 'images/info-ielts.webp',
                'published_at' => '2026-12-10 08:00:00',
                'content' => "Dalam rangka masa libur perkuliahan akhir tahun, layanan legalisasi sertifikat dan pengambilan dokumen di Unit Bahasa mengalami penyesuaian jam operasional. Loket pelayanan tatap muka tetap buka setiap Senin hingga Jumat pukul 08.00–15.30 WIB.\n\nLayanan pengajuan legalisasi secara daring tetap dapat diakses 24 jam melalui portal akademik. Dokumen yang diajukan sebelum pukul 12.00 WIB akan diproses pada hari kerja yang sama, sedangkan pengajuan setelah pukul 12.00 WIB diproses pada hari kerja berikutnya.",
            ],
            [
                'title' => 'Jadwal Tes TOEFL Prediction Januari 2027 Resmi Dibuka',
                'slug' => 'jadwal-tes-toefl-prediction-januari-2027',
                'type' => 'announcement',
                'excerpt' => 'Pendaftaran TOEFL Prediction Gelombang I dibuka dengan kuota 40 kursi dan tarif khusus mahasiswa.',
                'thumbnail' => 'images/info-ukbi.webp',
                'published_at' => '2026-12-05 09:00:00',
                'content' => "Unit Bahasa resmi membuka pendaftaran Tes TOEFL Prediction Gelombang I yang akan dilaksanakan pada Senin, 12 Januari 2027 di Ruang CBT Lt. 2 Gedung Bahasa. Kuota peserta dibatasi 40 kursi dengan dua kategori tarif, yaitu tarif internal mahasiswa/dosen dan tarif eksternal umum.\n\nCalon peserta dapat melihat rincian jadwal, syarat, dan tarif pada halaman Jadwal Tes & Info Tarif. Pendaftaran ditutup otomatis apabila kuota telah terpenuhi.",
            ],
            [
                'title' => 'Pelatihan Bahasa Inggris Akademik untuk Dosen Muda Batch 4',
                'slug' => 'pelatihan-bahasa-inggris-akademik-dosen-muda',
                'type' => 'news',
                'excerpt' => 'Program EAP batch keempat diikuti 36 dosen dari berbagai fakultas dengan fokus penulisan abstrak dan presentasi ilmiah.',
                'thumbnail' => 'images/info-toefl.webp',
                'published_at' => '2026-11-28 13:00:00',
                'content' => "Program pelatihan English for Academic Purposes (EAP) batch keempat resmi dibuka untuk 36 dosen muda dari berbagai fakultas. Pelatihan berlangsung selama delapan pekan dengan materi utama penulisan abstrak, presentasi ilmiah, dan penyusunan artikel jurnal internasional.\n\nSetiap peserta didampingi oleh pengajar berpengalaman dan diminta menyelesaikan satu draf artikel sebagai luaran akhir pelatihan. Unit Bahasa berencana membuka batch kelima pada semester genap 2026/2027.",
            ],
            [
                'title' => 'Pendaftaran Program BIPA Semester Genap 2026/2027',
                'slug' => 'pendaftaran-program-bipa-semester-genap',
                'type' => 'announcement',
                'excerpt' => 'Program Bahasa Indonesia bagi Penutur Asing hadir kembali dengan kelas reguler dan kelas intensif.',
                'thumbnail' => 'images/info-ielts.webp',
                'published_at' => '2026-11-21 08:30:00',
                'content' => "Unit Bahasa membuka pendaftaran Program Bahasa Indonesia bagi Penutur Asing (BIPA) untuk semester genap 2026/2027. Program tersedia dalam skema kelas reguler dua kali seminggu dan kelas intensif empat kali seminggu.\n\nMateri mencakup empat keterampilan berbahasa serta pengenalan budaya Indonesia. Pendaftar internasional diharapkan menyiapkan salinan paspor dan mengikuti tes penempatan awal secara daring.",
            ],
            [
                'title' => 'Mahasiswa Unit Bahasa Raih Juara Debat Bahasa Inggris Tingkat Nasional',
                'slug' => 'mahasiswa-juara-debat-bahasa-inggris-nasional',
                'type' => 'news',
                'excerpt' => 'Tim debat binaan Unit Bahasa berhasil menempati posisi pertama pada kompetisi antarperguruan tinggi.',
                'thumbnail' => 'images/info-toefl.webp',
                'published_at' => '2026-11-15 11:00:00',
                'content' => "Tim debat bahasa Inggris binaan Unit Bahasa berhasil meraih juara pertama pada kompetisi debat antarperguruan tinggi tingkat nasional yang berlangsung akhir pekan lalu. Kompetisi diikuti oleh 48 tim dari berbagai universitas di Indonesia.\n\nKeberhasilan ini merupakan hasil pembinaan rutin melalui Conversation Club dan kelas Public Speaking yang diselenggarakan Unit Bahasa. Seluruh anggota tim menyampaikan apresiasi kepada para pengajar yang telah mendampingi persiapan mereka.",
            ],
            [
                'title' => 'Layanan Penerjemahan Dokumen Akademik Selama Masa Ujian Akhir',
                'slug' => 'layanan-penerjemahan-dokumen-akademik-ujian-akhir',
                'type' => 'announcement',
                'excerpt' => 'Waktu pengerjaan penerjemahan dokumen resmi diperpanjang menjadi 5 hari kerja selama masa ujian akhir.',
                'thumbnail' => 'images/info-ukbi.webp',
                'published_at' => '2026-11-08 09:15:00',
                'content' => "Menjelang masa ujian akhir semester, volume permintaan penerjemahan dokumen akademik mengalami peningkatan. Sebagai konsekuensi, waktu pengerjaan layanan penerjemahan dan proofreading diperpanjang dari 3 hari kerja menjadi 5 hari kerja.\n\nPemohon diimbau mengunggah dokumen melalui kanal resmi Unit Bahasa dan mencantumkan nama program studi serta tenggat waktu yang dibutuhkan. Layanan ekspres tetap tersedia dengan biaya tambahan sesuai ketentuan.",
            ],
            [
                'title' => 'Workshop Academic Writing dan Publikasi Jurnal Internasional',
                'slug' => 'workshop-academic-writing-publikasi-jurnal-internasional',
                'type' => 'news',
                'excerpt' => 'Workshop menghadirkan narasumber berpengalaman untuk membahas struktur artikel dan strategi memilih jurnal bereputasi.',
                'thumbnail' => 'images/info-ielts.webp',
                'published_at' => '2026-11-02 14:00:00',
                'content' => "Unit Bahasa bersama perpustakaan pusat menyelenggarakan Workshop Academic Writing dan Publikasi Jurnal Internasional bagi dosen dan mahasiswa pascasarjana. Workshop membahas struktur artikel ilmiah, parafrase, serta strategi memilih jurnal bereputasi yang sesuai dengan bidang keilmuan.\n\nPeserta juga memperoleh pendampingan langsung untuk menyunting abstrak berbahasa Inggris. Rekaman materi dan panduan penulisan dapat diakses melalui portal pembelajaran internal kampus.",
            ],
            [
                'title' => 'Hasil Tes TOEFL Prediction Gelombang November Telah Terbit',
                'slug' => 'hasil-tes-toefl-prediction-november-terbit',
                'type' => 'announcement',
                'excerpt' => 'Peserta dapat mengunduh laporan skor sementara dan mengambil sertifikat fisik di loket Unit Bahasa.',
                'thumbnail' => 'images/info-toefl.webp',
                'published_at' => '2026-10-26 10:00:00',
                'content' => "Hasil Tes TOEFL Prediction Gelombang November telah resmi diterbitkan. Peserta dapat mengunduh laporan skor sementara melalui portal akademik menggunakan akun masing-masing.\n\nSertifikat fisik dapat diambil di loket Unit Bahasa pada jam kerja dengan menunjukkan KTM atau kartu identitas asli. Bagi peserta yang berhalangan mengambil langsung, pengambilan dapat diwakilkan dengan surat kuasa sederhana dan fotokopi identitas.",
            ],
            [
                'title' => 'Draf Program Pelatihan Bahasa Semester Genap (Internal)',
                'slug' => 'draf-program-pelatihan-bahasa-semester-genap',
                'type' => 'news',
                'excerpt' => 'Draf internal yang belum dipublikasikan.',
                'thumbnail' => 'images/info-ielts.webp',
                'published_at' => '2026-12-19 09:00:00',
                'is_published' => false,
                'content' => 'Konten draf internal yang tidak boleh tampil di halaman publik.',
            ],
        ];

        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => $post['slug']],
                $post + ['is_published' => true, 'user_id' => null],
            );
        }
    }

    private function seedPrograms(): void
    {
        $programs = [
            [
                'name' => 'Kursus Intensif TOEFL & IELTS',
                'slug' => 'kursus-intensif-toefl-ielts',
                'category' => 'Pelatihan Persiapan Tes',
                'target_audience' => 'Mahasiswa S1/S2 & Umum',
                'summary' => 'Pendampingan strategi pengerjaan soal Listening, Structure, Reading, dan Academic Writing selama 16 pertemuan.',
                'description' => "Kursus Intensif TOEFL & IELTS dirancang untuk peserta yang ingin meningkatkan skor tes dalam waktu terukur. Materi mencakup penguatan kosakata akademik, strategi menjawab soal, serta simulasi tes berkala dengan pembahasan menyeluruh.\n\nKelas diselenggarakan dalam 16 pertemuan dengan dua kali simulasi penuh. Peserta memperoleh modul latihan, akses bank soal digital, dan konsultasi belajar mandiri bersama pengajar.",
                'thumbnail' => 'images/info-toefl.webp',
                'is_active' => true,
            ],
            [
                'name' => 'Bahasa Inggris Akademik (EAP)',
                'slug' => 'bahasa-inggris-akademik-eap',
                'category' => 'Dukungan Program Studi',
                'target_audience' => 'Mahasiswa Baru & Dosen',
                'summary' => 'Program terintegrasi kurikulum fakultas untuk mendukung penyusunan abstrak, presentasi ilmiah, dan jurnal bereputasi.',
                'description' => "English for Academic Purposes (EAP) merupakan program kerja sama Unit Bahasa dengan fakultas untuk memperkuat kemampuan bahasa Inggris akademik. Pembelajaran berfokus pada membaca teks ilmiah, menulis abstrak, menyusun presentasi, serta berpartisipasi dalam diskusi akademik.\n\nJadwal dan materi dapat disesuaikan dengan kebutuhan kurikulum program studi. Pengajar EAP berasal dari tim Unit Bahasa yang berpengalaman mendampingi penulisan jurnal internasional.",
                'thumbnail' => 'images/info-ielts.webp',
                'is_active' => true,
            ],
            [
                'name' => 'Penerjemahan & Proofreading',
                'slug' => 'penerjemahan-proofreading',
                'category' => 'Layanan Profesional',
                'target_audience' => 'Dosen, Peneliti & Alumni',
                'summary' => 'Jasa penerjemahan dokumen resmi akademik, ijazah, transkrip, serta penyuntingan naskah artikel berbahasa Inggris.',
                'description' => "Layanan Penerjemahan & Proofreading melayani kebutuhan sivitas akademika dan alumni untuk dokumen resmi seperti ijazah, transkrip, surat keterangan, abstrak, serta naskah artikel ilmiah. Penerjemahan dilakukan oleh penerjemah yang memahami terminologi bidang keilmuan.\n\nProses proofreading mencakup pemeriksaan tata bahasa, kejelasan kalimat, konsistensi istilah, dan kesesuaian gaya penulisan akademik. Waktu pengerjaan reguler adalah 3–5 hari kerja tergantung panjang dokumen.",
                'thumbnail' => 'images/info-ukbi.webp',
                'is_active' => true,
            ],
            [
                'name' => 'TOEIC Career Preparation',
                'slug' => 'toeic-career-preparation',
                'category' => 'Pelatihan Persiapan Tes',
                'target_audience' => 'Mahasiswa Tingkat Akhir & Pencari Kerja',
                'summary' => 'Pelatihan khusus menghadapi TOEIC Listening & Reading untuk kebutuhan dunia kerja dan seleksi karier.',
                'description' => "TOEIC Career Preparation membantu peserta memahami format tes TOEIC Listening & Reading serta membangun strategi menjawab soal secara efisien. Materi mencakup latihan kosakata bisnis, pemahaman percakapan, dan pembacaan dokumen kerja.\n\nProgram terdiri atas 10 pertemuan yang dilengkapi simulasi tes dan analisis hasil. Peserta yang menyelesaikan seluruh pertemuan memperoleh rekomendasi jadwal tes TOEIC resmi di Unit Bahasa.",
                'thumbnail' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Bahasa Indonesia bagi Penutur Asing (BIPA)',
                'slug' => 'bahasa-indonesia-bagi-penutur-asing-bipa',
                'category' => 'Program Internasional',
                'target_audience' => 'Mahasiswa Asing & Ekspatriat',
                'summary' => 'Pembelajaran Bahasa Indonesia untuk penutur asing dengan pengenalan budaya dan komunikasi sehari-hari.',
                'description' => "Program BIPA dirancang bagi mahasiswa asing, peneliti tamu, dan ekspatriat yang ingin menguasai Bahasa Indonesia. Pembelajaran menekankan kemampuan mendengarkan, berbicara, membaca, dan menulis dalam konteks kehidupan kampus dan masyarakat.\n\nKelas tersedia dalam level pemula hingga mahir. Peserta juga diajak mengenal budaya Indonesia melalui kegiatan kunjungan dan diskusi tematik.",
                'thumbnail' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Pelatihan Bahasa Mandarin Dasar',
                'slug' => 'pelatihan-bahasa-mandarin-dasar',
                'category' => 'Pelatihan Bahasa Asing',
                'target_audience' => 'Mahasiswa & Umum',
                'summary' => 'Kelas pengenalan Bahasa Mandarin untuk komunikasi dasar, pengenalan aksara, dan pelafalan nada.',
                'description' => "Pelatihan Bahasa Mandarin Dasar membekali peserta dengan kemampuan berkomunikasi sederhana dalam situasi sehari-hari. Materi mencakup pengenalan aksara Hanzi, sistem pinyin, nada, serta percakapan dasar seperti perkenalan dan transaksi sederhana.\n\nKelas diselenggarakan dalam 12 pertemuan dengan latihan mendengarkan dan berbicara. Program ini terbuka bagi mahasiswa dan masyarakat umum tanpa prasyarat kemampuan awal.",
                'thumbnail' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Conversation Club',
                'slug' => 'conversation-club',
                'category' => 'Pengembangan Komunikasi',
                'target_audience' => 'Mahasiswa Aktif',
                'summary' => 'Kegiatan rutin mingguan untuk melatih kelancaran berbicara bahasa Inggris dalam suasana santai dan suportif.',
                'description' => "Conversation Club adalah wadah bagi mahasiswa untuk rutin berlatih berbicara bahasa Inggris di luar jam kuliah. Setiap pertemuan mengangkat tema aktual seperti karier, budaya, teknologi, dan isu kampus.\n\nKegiatan dipandu oleh fasilitator Unit Bahasa dan bersifat terbuka untuk seluruh program studi. Peserta didorong berpartisipasi aktif dalam diskusi kelompok kecil maupun presentasi singkat.",
                'thumbnail' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Pelatihan Internal Dosen (Draf)',
                'slug' => 'pelatihan-internal-dosen-draf',
                'category' => 'Dukungan Program Studi',
                'target_audience' => 'Dosen',
                'summary' => 'Program nonaktif yang belum ditampilkan ke publik.',
                'description' => 'Konten program nonaktif untuk pengujian penyaringan halaman publik.',
                'thumbnail' => null,
                'is_active' => false,
            ],
        ];

        foreach ($programs as $program) {
            Program::query()->updateOrCreate(['slug' => $program['slug']], $program);
        }
    }

    private function seedFacilities(): void
    {
        $facilities = [
            [
                'name' => 'Lab Bahasa Multimedia',
                'slug' => 'lab-bahasa-multimedia',
                'location' => 'Gedung Pusat Bahasa Lt. 2',
                'capacity' => 40,
                'description' => 'Perangkat audio-visual terisolasi untuk pelatihan menyimak dan kelas praktikum program studi.',
                'image' => 'images/facility-lab.webp',
                'is_active' => true,
            ],
            [
                'name' => 'Ruang Tes CBT',
                'slug' => 'ruang-tes-cbt',
                'location' => 'Gedung Pusat Bahasa Lt. 2',
                'capacity' => 40,
                'description' => 'Ruang ujian berbasis komputer dengan sekat akustik standar ETS untuk tes TOEFL, TOEIC, dan UKBI.',
                'image' => 'images/facility-cbt.webp',
                'is_active' => true,
            ],
            [
                'name' => 'Self-Access Center (SAC)',
                'slug' => 'self-access-center-sac',
                'location' => 'Gedung Pusat Bahasa Lt. 1',
                'capacity' => 32,
                'description' => 'Pojok belajar mandiri dengan koleksi buku referensi persiapan tes dan ruang diskusi kelompok kecil.',
                'image' => 'images/facility-sac.webp',
                'is_active' => true,
            ],
            [
                'name' => 'Aula Seminar Bahasa',
                'slug' => 'aula-seminar-bahasa',
                'location' => 'Gedung Pusat Bahasa Lt. 3',
                'capacity' => 120,
                'description' => 'Aula serbaguna untuk sosialisasi tes, seminar akademik, dan pelatihan peningkatan kompetensi bahasa.',
                'image' => 'images/hero-campus.webp',
                'is_active' => true,
            ],
            [
                'name' => 'Studio Rekaman & Multimedia',
                'slug' => 'studio-rekaman-multimedia',
                'location' => 'Gedung Pusat Bahasa Lt. 2',
                'capacity' => 6,
                'description' => 'Studio perekaman untuk latihan berbicara, produksi media pembelajaran bahasa, dan simulasi tes speaking.',
                'image' => 'images/info-toefl.webp',
                'is_active' => true,
            ],
            [
                'name' => 'Ruang Arsip Internal (Nonaktif)',
                'slug' => 'ruang-arsip-internal-nonaktif',
                'location' => 'Gedung Pusat Bahasa Lt. 1',
                'capacity' => 4,
                'description' => 'Fasilitas nonaktif untuk pengujian penyaringan halaman publik.',
                'image' => null,
                'is_active' => false,
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::query()->updateOrCreate(['slug' => $facility['slug']], $facility);
        }
    }
}
