<?php

namespace Tests\Feature;

use App\Support\Portal;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
        Portal::flushSettings();
    }

    public function test_all_public_pages_return_successful_responses(): void
    {
        $urls = [
            '/',
            '/profil',
            '/jadwal-tes',
            '/jadwal-tes/toefl-prediction-gelombang-i',
            '/informasi',
            '/informasi/pembukaan-pendaftaran-ukbi-adaptif-semester-genap',
            '/program',
            '/program/kursus-intensif-toefl-ielts',
            '/fasilitas',
        ];

        foreach ($urls as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_homepage_shows_published_content_and_hides_drafts(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSeeText('Pusat Sertifikasi & Pengembangan Kompetensi Bahasa Kampus')
            ->assertSeeText('Jadwal Tes Bahasa & Tarif Terdekat')
            ->assertSeeText('TOEFL Prediction Gelombang I')
            ->assertSeeText('TOEFL ITP Digital Remote')
            ->assertSeeText('TOEIC Sertifikasi Karier')
            ->assertSeeText('Rp 75.000')
            ->assertSeeText('Rp 150.000')
            ->assertSeeText('Pembukaan Pendaftaran UKBI Adaptif Syarat Yudisium Semester Genap')
            ->assertDontSeeText('TOEFL Prediction Internal (Draf)')
            ->assertDontSeeText('Draf Program Pelatihan Bahasa Semester Genap');
    }

    public function test_profile_page_shows_vision_and_mission(): void
    {
        $this->get('/profil')
            ->assertOk()
            ->assertSeeText('Profil Unit Bahasa Perguruan Tinggi')
            ->assertSeeText('Visi')
            ->assertSeeText('Misi')
            ->assertSeeText('Menyelenggarakan tes standar bahasa');
    }

    public function test_schedule_index_supports_filter_search_and_pagination(): void
    {
        $this->get('/jadwal-tes')
            ->assertOk()
            ->assertSeeText('8 jadwal tes ditemukan')
            ->assertSeeText('Menampilkan 1–6 dari 8 jadwal tes')
            ->assertSeeText('TOEFL Prediction Gelombang I')
            ->assertDontSeeText('TOEFL Prediction Internal (Draf)');

        $this->get('/jadwal-tes?type=UKBI')
            ->assertOk()
            ->assertSeeText('UKBI Adaptif Gelombang I')
            ->assertDontSeeText('TOEFL Prediction Gelombang I');

        $this->get('/jadwal-tes?status=full')
            ->assertOk()
            ->assertSeeText('UKBI Adaptif Gelombang I')
            ->assertDontSeeText('TOEIC Sertifikasi Karier');

        $this->get('/jadwal-tes?q=Remote')
            ->assertOk()
            ->assertSeeText('TOEFL ITP Digital Remote')
            ->assertDontSeeText('TOEIC Sertifikasi Karier');

        $this->get('/jadwal-tes?page=2')
            ->assertOk()
            ->assertSeeText('Menampilkan 7–8 dari 8 jadwal tes')
            ->assertSeeText('TOEFL ITP Paper-Based Test')
            ->assertSeeText('TOEIC Speaking & Writing');

        $this->get('/jadwal-tes/toefl-prediction-gelombang-i')
            ->assertOk()
            ->assertSeeText('Rincian Pelaksanaan Tes')
            ->assertSeeText('Rp 75.000')
            ->assertSeeText('Rp 150.000')
            ->assertSeeText('Syarat Peserta');

        $this->get('/jadwal-tes/toefl-prediction-internal-draf')->assertNotFound();
    }

    public function test_post_index_supports_type_search_pagination_and_hides_drafts(): void
    {
        $this->get('/informasi')
            ->assertOk()
            ->assertSeeText('10 artikel ditemukan')
            ->assertSeeText('Menampilkan 1–9 dari 10 artikel')
            ->assertSeeText('Pembukaan Pendaftaran UKBI Adaptif Syarat Yudisium Semester Genap')
            ->assertDontSeeText('Draf Program Pelatihan Bahasa Semester Genap (Internal)');

        $this->get('/informasi?type=news')
            ->assertOk()
            ->assertSeeText('Unit Bahasa Gelar Klinik Strategi TOEFL ITP bagi 180 Mahasiswa Beasiswa')
            ->assertDontSeeText('Pembukaan Pendaftaran UKBI Adaptif Syarat Yudisium Semester Genap');

        $this->get('/informasi?q=TOEFL')
            ->assertOk()
            ->assertSeeText('Unit Bahasa Gelar Klinik Strategi TOEFL ITP')
            ->assertDontSeeText('Pembukaan Pendaftaran UKBI Adaptif Syarat Yudisium Semester Genap');

        $this->get('/informasi?page=2')
            ->assertOk()
            ->assertSeeText('Menampilkan 10–10 dari 10 artikel')
            ->assertSeeText('Hasil Tes TOEFL Prediction Gelombang November Telah Terbit');

        $this->get('/informasi/pembukaan-pendaftaran-ukbi-adaptif-semester-genap')
            ->assertOk()
            ->assertSeeText('Diterbitkan:')
            ->assertSeeText('Sehubungan dengan agenda yudisium dan wisuda');

        $this->get('/informasi/draf-program-pelatihan-bahasa-semester-genap')->assertNotFound();
    }

    public function test_program_pages_hide_inactive_records_and_paginate(): void
    {
        $this->get('/program')
            ->assertOk()
            ->assertSeeText('7 program ditemukan')
            ->assertSeeText('Menampilkan 1–6 dari 7 program')
            ->assertSeeText('Kursus Intensif TOEFL & IELTS')
            ->assertDontSeeText('Pelatihan Internal Dosen (Draf)');

        $this->get('/program?page=2')
            ->assertOk()
            ->assertSeeText('Conversation Club');

        $this->get('/program?q=BIPA')
            ->assertOk()
            ->assertSeeText('Bahasa Indonesia bagi Penutur Asing (BIPA)')
            ->assertDontSeeText('Kursus Intensif TOEFL & IELTS');

        $this->get('/program/kursus-intensif-toefl-ielts')
            ->assertOk()
            ->assertSeeText('Deskripsi Program')
            ->assertSeeText('Target Peserta');

        $this->get('/program/pelatihan-internal-dosen-draf')->assertNotFound();
    }

    public function test_facilities_page_hides_inactive_records_and_supports_search(): void
    {
        $this->get('/fasilitas')
            ->assertOk()
            ->assertSeeText('5 fasilitas ditemukan')
            ->assertSeeText('Lab Bahasa Multimedia')
            ->assertSeeText('Ruang Tes CBT')
            ->assertDontSeeText('Ruang Arsip Internal (Nonaktif)');

        $this->get('/fasilitas?q=CBT')
            ->assertOk()
            ->assertSeeText('1 fasilitas ditemukan')
            ->assertSeeText('Ruang Tes CBT')
            ->assertDontSeeText('Lab Bahasa Multimedia');
    }

    public function test_built_assets_and_public_images_are_served_and_traversal_is_blocked(): void
    {
        $manifest = json_decode(file_get_contents(public_path('build/manifest.json')), true);
        $css = '/build/'.$manifest['resources/css/app.css']['file'];

        $this->get($css)->assertOk()->assertHeader('content-type', 'text/css; charset=UTF-8');
        $this->get('/images/facility-cbt.webp')->assertOk()->assertHeader('content-type', 'image/webp');

        $this->get('/build/../.env')->assertNotFound();
        $this->get('/images/../.env')->assertNotFound();
    }
}
