<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController as AdminFacilityController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\ProgramController as AdminProgramController;
use App\Http\Controllers\Admin\ScheduleController as AdminScheduleController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\ScheduleController;
use Illuminate\Support\Facades\Route;

// Aset publik disajikan lewat Laravel agar tidak bergantung pada static builder Vercel.
$publicFile = static function (string $dir, string $path, int $maxAge) {
    $base = realpath(public_path($dir));
    $file = realpath(public_path($dir.'/'.$path));

    abort_unless($base && $file && str_starts_with($file, $base.DIRECTORY_SEPARATOR) && is_file($file), 404);

    $mimes = [
        'css' => 'text/css; charset=UTF-8',
        'js' => 'text/javascript; charset=UTF-8',
        'json' => 'application/json',
        'webp' => 'image/webp',
        'png' => 'image/png',
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'svg' => 'image/svg+xml',
        'ico' => 'image/x-icon',
        'txt' => 'text/plain; charset=UTF-8',
    ];
    $mime = $mimes[strtolower(pathinfo($file, PATHINFO_EXTENSION))] ?? 'application/octet-stream';

    return response(file_get_contents($file), 200, [
        'Content-Type' => $mime,
        'Cache-Control' => 'public, max-age='.$maxAge,
    ]);
};

Route::get('/build/{path}', fn (string $path) => $publicFile('build', $path, 31536000))->where('path', '.*');
Route::get('/images/{path}', fn (string $path) => $publicFile('images', $path, 86400))->where('path', '.*');
Route::get('/favicon.ico', fn () => $publicFile('', 'favicon.ico', 86400));
Route::get('/robots.txt', fn () => $publicFile('', 'robots.txt', 86400));

Route::get('/', HomeController::class)->name('home');
Route::get('/profil', [PageController::class, 'profile'])->name('profile');
Route::get('/fasilitas', [PageController::class, 'facilities'])->name('facilities.index');

Route::get('/jadwal-tes', [ScheduleController::class, 'index'])->name('schedules.index');
Route::get('/jadwal-tes/{slug}', [ScheduleController::class, 'show'])->name('schedules.show');

Route::get('/informasi', [PostController::class, 'index'])->name('posts.index');
Route::get('/informasi/{slug}', [PostController::class, 'show'])->name('posts.show');

Route::get('/program', [ProgramController::class, 'index'])->name('programs.index');
Route::get('/program/{slug}', [ProgramController::class, 'show'])->name('programs.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::redirect('/', '/admin/dashboard')->name('home');
        Route::get('/dashboard', DashboardController::class)->name('dashboard');

        Route::resource('jadwal-tes', AdminScheduleController::class)
            ->parameters(['jadwal-tes' => 'languageTest'])
            ->names('schedules');

        Route::resource('informasi', AdminPostController::class)
            ->parameters(['informasi' => 'post'])
            ->names('posts');

        Route::resource('program', AdminProgramController::class)
            ->parameters(['program' => 'program'])
            ->names('programs');

        Route::resource('fasilitas', AdminFacilityController::class)
            ->parameters(['fasilitas' => 'facility'])
            ->names('facilities');

        Route::middleware('role:admin')->group(function () {
            Route::get('/pengaturan', [SettingController::class, 'edit'])->name('settings.edit');
            Route::put('/pengaturan', [SettingController::class, 'update'])->name('settings.update');

            Route::resource('pengguna', UserController::class)
                ->parameters(['pengguna' => 'user'])
                ->names('users');
        });
    });
});
