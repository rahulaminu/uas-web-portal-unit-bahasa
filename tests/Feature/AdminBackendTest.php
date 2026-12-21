<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\LanguageTest;
use App\Models\Post;
use App\Models\Program;
use App\Models\SiteSetting;
use App\Models\User;
use App\Support\Media;
use App\Support\Portal;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminBackendTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
        Portal::flushSettings();
    }

    private function admin(): User
    {
        return User::query()->where('email', 'admin@unitbahasa.test')->firstOrFail();
    }

    private function editor(): User
    {
        return User::query()->where('email', 'editor@unitbahasa.test')->firstOrFail();
    }

    /** @return array<string, mixed> */
    private function validSchedule(array $overrides = []): array
    {
        return array_merge([
            'title' => 'TOEFL Prediction Gelombang Uji',
            'slug' => '',
            'test_type' => 'TOEFL Prediction',
            'schedule_date' => '2027-03-10',
            'start_time' => '08:30',
            'end_time' => '11:00',
            'mode' => 'offline',
            'location' => 'Ruang CBT Lt. 2',
            'quota' => 30,
            'registered_count' => 0,
            'fee_internal' => 75000,
            'fee_external' => 150000,
            'requirements' => 'Membawa KTM.',
            'description' => 'Deskripsi lengkap jadwal tes uji.',
            'registration_link' => 'https://kampus.ac.id/daftar',
            'status' => 'open',
            'is_published' => '1',
        ], $overrides);
    }

    public function test_guest_is_redirected_to_login_and_login_page_is_accessible(): void
    {
        $this->get('/login')->assertOk()->assertSeeText('Masuk Admin');
        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->get('/admin/pengguna')->assertRedirect('/login');
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_login_failure_and_success_then_logout(): void
    {
        $this->from('/login')
            ->post('/login', ['email' => 'admin@unitbahasa.test', 'password' => 'salah'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/login', ['email' => 'admin@unitbahasa.test', 'password' => 'password'])
            ->assertRedirect('/admin/dashboard');
        $this->assertAuthenticatedAs($this->admin());

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_seeded_accounts_have_expected_roles_and_hashed_passwords(): void
    {
        $this->assertSame('admin', $this->admin()->role);
        $this->assertSame('editor', $this->editor()->role);
        $this->assertNotSame('password', $this->admin()->getRawOriginal('password'));
    }

    public function test_editor_is_forbidden_from_all_user_and_setting_routes_with_403(): void
    {
        $editor = $this->editor();
        $target = User::factory()->editor()->create();

        $this->actingAs($editor)->get('/admin/dashboard')->assertOk();
        $this->actingAs($editor)->get('/admin/jadwal-tes')->assertOk();
        $this->actingAs($editor)->get('/admin/jadwal-tes/create')->assertOk();

        $this->actingAs($editor)->get('/admin/pengguna')->assertForbidden();
        $this->actingAs($editor)->get('/admin/pengguna/create')->assertForbidden();
        $this->actingAs($editor)->post('/admin/pengguna', [
            'name' => 'Hacker', 'email' => 'hacker@unitbahasa.test', 'role' => 'editor', 'password' => 'password123',
        ])->assertForbidden();
        $this->actingAs($editor)->get('/admin/pengguna/'.$target->id.'/edit')->assertForbidden();
        $this->actingAs($editor)->put('/admin/pengguna/'.$target->id, [
            'name' => 'X', 'email' => 'x@unitbahasa.test', 'role' => 'admin',
        ])->assertForbidden();
        $this->actingAs($editor)->delete('/admin/pengguna/'.$target->id)->assertForbidden();
        $this->assertDatabaseHas('users', ['id' => $target->id, 'name' => $target->name]);

        $this->actingAs($editor)->get('/admin/pengaturan')->assertForbidden();
        $this->actingAs($editor)->put('/admin/pengaturan', ['site_name' => 'Hacked'])->assertForbidden();
        $this->assertDatabaseHas('site_settings', ['key' => 'site_name', 'value' => 'Unit Bahasa']);
    }

    public function test_admin_can_manage_users_but_cannot_delete_self(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->get('/admin/dashboard')->assertOk()->assertSeeText('Total Pengguna');
        $this->actingAs($admin)->get('/admin/pengguna')->assertOk()->assertSeeText('admin@unitbahasa.test');

        $this->actingAs($admin)->post('/admin/pengguna', [
            'name' => 'Operator Baru',
            'email' => 'operator@unitbahasa.test',
            'role' => 'editor',
            'password' => 'password123',
        ])->assertRedirect(route('admin.users.index'));
        $created = User::query()->where('email', 'operator@unitbahasa.test')->firstOrFail();
        $this->assertSame('editor', $created->role);

        $this->actingAs($admin)->put('/admin/pengguna/'.$created->id, [
            'name' => 'Operator Diubah',
            'email' => 'operator@unitbahasa.test',
            'role' => 'admin',
            'password' => '',
        ])->assertRedirect(route('admin.users.index'));
        $this->assertSame('admin', $created->fresh()->role);
        $this->assertSame('Operator Diubah', $created->fresh()->name);

        $this->actingAs($admin)->delete('/admin/pengguna/'.$admin->id)
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $admin->id]);

        $this->actingAs($admin)->delete('/admin/pengguna/'.$created->id)
            ->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseMissing('users', ['id' => $created->id]);
    }

    public function test_user_validation_rejects_duplicate_email_and_bad_role(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->from('/admin/pengguna/create')->post('/admin/pengguna', [
            'name' => 'Duplikat',
            'email' => 'editor@unitbahasa.test',
            'role' => 'superuser',
            'password' => 'short',
        ])->assertSessionHasErrors(['email', 'role', 'password']);
    }

    public function test_admin_and_editor_can_create_update_and_delete_language_tests_with_slug_and_upload(): void
    {
        Storage::fake('public');
        $editor = $this->editor();

        $this->actingAs($editor)->post('/admin/jadwal-tes', $this->validSchedule())
            ->assertRedirect(route('admin.schedules.index'));

        $created = LanguageTest::query()->where('title', 'TOEFL Prediction Gelombang Uji')->firstOrFail();
        $this->assertSame('toefl-prediction-gelombang-uji', $created->slug);
        $this->assertSame($editor->id, $created->user_id);

        $this->actingAs($editor)->post('/admin/jadwal-tes', $this->validSchedule())
            ->assertRedirect(route('admin.schedules.index'));
        $second = LanguageTest::query()->where('slug', 'toefl-prediction-gelombang-uji-2')->first();
        $this->assertNotNull($second);

        $file = UploadedFile::fake()->image('poster.jpg', 800, 600);
        $this->actingAs($editor)->put('/admin/jadwal-tes/'.$created->id, $this->validSchedule([
            'title' => 'TOEFL Prediction Gelombang Uji Direvisi',
            'fee_internal' => 90000,
            'status' => 'full',
            'thumbnail' => $file,
        ]))->assertRedirect(route('admin.schedules.index'));

        $created->refresh();
        $this->assertSame(90000, $created->fee_internal);
        $this->assertSame('full', $created->status);
        $this->assertStringStartsWith('language-tests/', $created->thumbnail);
        Storage::disk('public')->assertExists($created->thumbnail);

        $oldThumb = $created->thumbnail;
        $newFile = UploadedFile::fake()->image('poster-baru.webp', 600, 400);
        $this->actingAs($editor)->put('/admin/jadwal-tes/'.$created->id, $this->validSchedule([
            'title' => 'TOEFL Prediction Gelombang Uji Direvisi',
            'fee_internal' => 90000,
            'fee_external' => 175000,
            'thumbnail' => $newFile,
        ]))->assertRedirect(route('admin.schedules.index'));
        $created->refresh();
        $this->assertNotSame($oldThumb, $created->thumbnail);
        Storage::disk('public')->assertMissing($oldThumb);

        $this->actingAs($editor)->delete('/admin/jadwal-tes/'.$created->id)
            ->assertRedirect(route('admin.schedules.index'));
        $this->assertDatabaseMissing('language_tests', ['id' => $created->id]);
        Storage::disk('public')->assertMissing($created->thumbnail);
    }

    public function test_schedule_validation_rejects_invalid_server_side_input(): void
    {
        $admin = $this->admin();

        $cases = [
            'empty required' => [[
                'title' => '',
                'test_type' => '',
                'schedule_date' => '',
                'location' => '',
                'description' => '',
            ], ['title', 'test_type', 'schedule_date', 'location', 'description']],
            'negative fees and zero quota' => [[
                'fee_internal' => -1,
                'fee_external' => -500,
                'quota' => 0,
            ], ['fee_internal', 'fee_external', 'quota']],
            'end time before start time' => [[
                'start_time' => '11:00',
                'end_time' => '10:00',
            ], ['end_time']],
            'end time equals start time' => [[
                'start_time' => '09:00',
                'end_time' => '09:00',
            ], ['end_time']],
            'invalid mode and status' => [[
                'mode' => 'telepati',
                'status' => 'hapus',
            ], ['mode', 'status']],
            'invalid registration link' => [[
                'registration_link' => 'bukan-url',
            ], ['registration_link']],
            'invalid thumbnail mime' => [[
                'thumbnail' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
            ], ['thumbnail']],
        ];

        foreach ($cases as $label => [$overrides, $errors]) {
            $this->actingAs($admin)
                ->from('/admin/jadwal-tes/create')
                ->post('/admin/jadwal-tes', $this->validSchedule($overrides))
                ->assertSessionHasErrors($errors);
        }

        $this->assertDatabaseMissing('language_tests', ['title' => 'TOEFL Prediction Gelombang Uji']);
    }

    public function test_manual_duplicate_slug_is_rejected(): void
    {
        $admin = $this->admin();
        $existing = LanguageTest::query()->firstOrFail();

        $this->actingAs($admin)
            ->from('/admin/jadwal-tes/create')
            ->post('/admin/jadwal-tes', $this->validSchedule(['slug' => $existing->slug]))
            ->assertSessionHasErrors('slug');

        $this->assertSame(1, LanguageTest::query()->where('slug', $existing->slug)->count());
    }

    public function test_media_delete_preserves_seeded_assets_and_ignores_urls(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('images/keep.webp', 'data');
        Storage::disk('public')->put('language-tests/hapus.jpg', 'data');

        Media::delete('images/keep.webp');
        Media::delete('https://example.com/foto.jpg');
        Media::delete('/images/keep.webp');
        Media::delete('language-tests/hapus.jpg');

        Storage::disk('public')->assertExists('images/keep.webp');
        Storage::disk('public')->assertMissing('language-tests/hapus.jpg');
    }

    public function test_dashboard_stats_for_admin_and_editor(): void
    {
        $this->actingAs($this->admin())->get('/admin/dashboard')
            ->assertOk()
            ->assertSeeText('Jadwal Tes Terbit')
            ->assertSeeText('Total Pengguna');

        $this->actingAs($this->editor())->get('/admin/dashboard')
            ->assertOk()
            ->assertSeeText('Jadwal Tes Terbit')
            ->assertDontSeeText('Total Pengguna')
            ->assertDontSeeText('Pengaturan Situs');
    }

    public function test_schedule_index_filter_search_and_pagination_work(): void
    {
        $editor = $this->editor();

        $this->actingAs($editor)->get('/admin/jadwal-tes?q=Digital')
            ->assertOk()
            ->assertSeeText('TOEFL ITP Digital Remote')
            ->assertDontSeeText('TOEIC Sertifikasi Karier');

        $this->actingAs($editor)->get('/admin/jadwal-tes?status=full')
            ->assertOk()
            ->assertSeeText('UKBI Adaptif Gelombang I')
            ->assertDontSeeText('TOEFL ITP Digital Remote');

        $this->actingAs($editor)->get('/admin/jadwal-tes?type=IELTS')
            ->assertOk()
            ->assertSeeText('IELTS Academic Simulation')
            ->assertDontSeeText('UKBI Adaptif Gelombang I');

        $page = $this->actingAs($editor)->get('/admin/jadwal-tes?page=2');
        $page->assertOk();
        $this->assertSame(0, $page->viewData('tests')->count());
    }

    public function test_posts_crud_draft_visibility_and_public_pagination(): void
    {
        Storage::fake('public');
        $editor = $this->editor();

        $this->actingAs($editor)->post('/admin/informasi', [
            'title' => 'Pengumuman Uji Coba Draf',
            'slug' => '',
            'type' => 'announcement',
            'excerpt' => 'Ringkasan draf.',
            'content' => 'Isi draf yang belum terbit.',
            'is_published' => '0',
            'published_at' => '',
        ])->assertRedirect(route('admin.posts.index'));

        $draft = Post::query()->where('title', 'Pengumuman Uji Coba Draf')->firstOrFail();
        $this->assertSame('pengumuman-uji-coba-draf', $draft->slug);
        $this->assertFalse($draft->is_published);
        $this->assertSame($editor->id, $draft->user_id);

        $this->get('/informasi')->assertOk()->assertDontSeeText('Pengumuman Uji Coba Draf');
        $this->get('/informasi/'.$draft->slug)->assertNotFound();

        $this->actingAs($editor)->put('/admin/informasi/'.$draft->id, [
            'title' => 'Pengumuman Uji Coba Terbit',
            'slug' => 'pengumuman-uji-coba-terbit',
            'type' => 'announcement',
            'excerpt' => 'Ringkasan terbit.',
            'content' => 'Isi pengumuman terbit.',
            'is_published' => '1',
            'published_at' => '',
        ])->assertRedirect(route('admin.posts.index'));

        $draft->refresh();
        $this->assertTrue($draft->is_published);
        $this->assertNotNull($draft->published_at);
        $this->get('/informasi')->assertOk()->assertSeeText('Pengumuman Uji Coba Terbit');
        $this->get('/informasi/pengumuman-uji-coba-terbit')->assertOk()->assertSeeText('Isi pengumuman terbit.');

        $this->actingAs($editor)->get('/admin/informasi')
            ->assertOk()
            ->assertViewHas('posts', fn ($posts) => $posts->perPage() === 10 && $posts->total() >= 12);
        $this->actingAs($editor)->get('/admin/informasi?page=2')->assertOk();

        $this->actingAs($editor)->delete('/admin/informasi/'.$draft->id)->assertRedirect(route('admin.posts.index'));
        $this->assertDatabaseMissing('posts', ['id' => $draft->id]);
    }

    public function test_programs_and_facilities_crud_and_inactive_content_hidden(): void
    {
        $editor = $this->editor();

        $this->actingAs($editor)->post('/admin/program', [
            'name' => 'Program Uji Nonaktif',
            'slug' => '',
            'category' => 'Pengujian',
            'target_audience' => 'Mahasiswa',
            'summary' => 'Ringkasan.',
            'description' => 'Deskripsi program uji.',
            'is_active' => '0',
        ])->assertRedirect(route('admin.programs.index'));

        $program = Program::query()->where('name', 'Program Uji Nonaktif')->firstOrFail();
        $this->assertSame('program-uji-nonaktif', $program->slug);
        $this->get('/program?q=Program+Uji')->assertOk()->assertDontSeeText('Program Uji Nonaktif');

        $this->actingAs($editor)->put('/admin/program/'.$program->id, [
            'name' => 'Program Uji Aktif',
            'slug' => 'program-uji-aktif',
            'category' => 'Pengujian',
            'target_audience' => 'Mahasiswa',
            'summary' => 'Ringkasan.',
            'description' => 'Deskripsi program uji aktif.',
            'is_active' => '1',
        ])->assertRedirect(route('admin.programs.index'));
        $this->get('/program?q=Program+Uji')->assertOk()->assertSeeText('Program Uji Aktif');
        $this->get('/program/program-uji-aktif')->assertOk();

        $this->actingAs($editor)->delete('/admin/program/'.$program->id)->assertRedirect(route('admin.programs.index'));
        $this->assertDatabaseMissing('programs', ['id' => $program->id]);

        $this->actingAs($editor)->post('/admin/fasilitas', [
            'name' => 'Fasilitas Uji Nonaktif',
            'slug' => '',
            'location' => 'Gedung Uji',
            'capacity' => 12,
            'description' => 'Deskripsi fasilitas uji.',
            'is_active' => '0',
        ])->assertRedirect(route('admin.facilities.index'));

        $facility = Facility::query()->where('name', 'Fasilitas Uji Nonaktif')->firstOrFail();
        $this->assertSame('fasilitas-uji-nonaktif', $facility->slug);
        $this->get('/fasilitas?q=Fasilitas+Uji')->assertOk()->assertDontSeeText('Fasilitas Uji Nonaktif');

        $this->actingAs($editor)->put('/admin/fasilitas/'.$facility->id, [
            'name' => 'Fasilitas Uji Aktif',
            'slug' => 'fasilitas-uji-aktif',
            'location' => 'Gedung Uji',
            'capacity' => -3,
            'description' => 'Deskripsi fasilitas uji.',
            'is_active' => '1',
        ])->assertSessionHasErrors('capacity');

        $this->actingAs($editor)->put('/admin/fasilitas/'.$facility->id, [
            'name' => 'Fasilitas Uji Aktif',
            'slug' => 'fasilitas-uji-aktif',
            'location' => 'Gedung Uji',
            'capacity' => 12,
            'description' => 'Deskripsi fasilitas uji.',
            'is_active' => '1',
        ])->assertRedirect(route('admin.facilities.index'));
        $this->get('/fasilitas?q=Fasilitas+Uji')->assertOk()->assertSeeText('Fasilitas Uji Aktif');

        $this->actingAs($editor)->delete('/admin/fasilitas/'.$facility->id)->assertRedirect(route('admin.facilities.index'));
        $this->assertDatabaseMissing('facilities', ['id' => $facility->id]);
    }

    public function test_program_and_facility_validation_errors(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->from('/admin/program/create')->post('/admin/program', [
            'name' => '',
            'category' => '',
            'description' => '',
            'is_active' => '1',
        ])->assertSessionHasErrors(['name', 'category', 'description']);

        $this->actingAs($admin)->from('/admin/fasilitas/create')->post('/admin/fasilitas', [
            'name' => '',
            'description' => '',
            'capacity' => 'banyak',
            'is_active' => '1',
        ])->assertSessionHasErrors(['name', 'description', 'capacity']);

        $existing = Program::query()->firstOrFail();
        $this->actingAs($admin)->from('/admin/program/create')->post('/admin/program', [
            'name' => 'Duplikat Slug',
            'slug' => $existing->slug,
            'category' => 'Uji',
            'description' => 'Deskripsi.',
            'is_active' => '1',
        ])->assertSessionHasErrors('slug');
    }

    public function test_admin_can_update_site_settings_and_public_pages_reflect_changes(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->get('/admin/pengaturan')->assertOk()->assertSeeText('Pengaturan Konten Portal');

        $this->actingAs($admin)->put('/admin/pengaturan', [
            'site_name' => 'Unit Bahasa Nusantara',
            'hero_title' => 'Judul Hero Baru Uji',
            'about' => 'Tentang baru untuk halaman profil.',
            'email' => 'halo@unitbahasa.test',
        ])->assertRedirect(route('admin.settings.edit'));

        $this->assertDatabaseHas('site_settings', ['key' => 'site_name', 'value' => 'Unit Bahasa Nusantara']);
        $this->assertDatabaseHas('site_settings', ['key' => 'email', 'value' => 'halo@unitbahasa.test']);

        $this->get('/')->assertOk()->assertSeeText('Judul Hero Baru Uji')->assertSeeText('Unit Bahasa Nusantara');
        $this->get('/profil')->assertOk()->assertSeeText('Tentang baru untuk halaman profil.');

        $this->actingAs($admin)->from('/admin/pengaturan')->put('/admin/pengaturan', [
            'email' => 'bukan-email',
        ])->assertSessionHasErrors('email');
    }

    public function test_all_admin_screens_render_for_admin(): void
    {
        $admin = $this->admin();
        $test = LanguageTest::query()->firstOrFail();
        $post = Post::query()->firstOrFail();
        $program = Program::query()->firstOrFail();
        $facility = Facility::query()->firstOrFail();
        $user = $this->editor();

        $urls = [
            '/admin/dashboard',
            '/admin/jadwal-tes',
            '/admin/jadwal-tes/create',
            '/admin/jadwal-tes/'.$test->id.'/edit',
            '/admin/informasi',
            '/admin/informasi/create',
            '/admin/informasi/'.$post->id.'/edit',
            '/admin/program',
            '/admin/program/create',
            '/admin/program/'.$program->id.'/edit',
            '/admin/fasilitas',
            '/admin/fasilitas/create',
            '/admin/fasilitas/'.$facility->id.'/edit',
            '/admin/pengaturan',
            '/admin/pengguna',
            '/admin/pengguna/create',
            '/admin/pengguna/'.$user->id.'/edit',
        ];

        foreach ($urls as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }

        $this->actingAs($admin)->get('/admin')->assertRedirect('/admin/dashboard');
    }

    public function test_settings_upload_and_invalid_image_are_handled(): void
    {
        Storage::fake('public');
        $admin = $this->admin();

        $this->actingAs($admin)->put('/admin/pengaturan', [
            'hero_image' => UploadedFile::fake()->image('hero-baru.jpg', 1200, 600),
        ])->assertRedirect(route('admin.settings.edit'));

        $path = SiteSetting::query()->where('key', 'hero_image')->value('value');
        $this->assertStringStartsWith('settings/', $path);
        Storage::disk('public')->assertExists($path);

        $this->actingAs($admin)->from('/admin/pengaturan')->put('/admin/pengaturan', [
            'hero_image' => UploadedFile::fake()->create('hero.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors('hero_image');
    }
}
