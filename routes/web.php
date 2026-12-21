<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\ScheduleController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/profil', [PageController::class, 'profile'])->name('profile');
Route::get('/fasilitas', [PageController::class, 'facilities'])->name('facilities.index');

Route::get('/jadwal-tes', [ScheduleController::class, 'index'])->name('schedules.index');
Route::get('/jadwal-tes/{slug}', [ScheduleController::class, 'show'])->name('schedules.show');

Route::get('/informasi', [PostController::class, 'index'])->name('posts.index');
Route::get('/informasi/{slug}', [PostController::class, 'show'])->name('posts.show');

Route::get('/program', [ProgramController::class, 'index'])->name('programs.index');
Route::get('/program/{slug}', [ProgramController::class, 'show'])->name('programs.show');
