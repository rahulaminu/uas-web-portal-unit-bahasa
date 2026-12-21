<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\LanguageTest;
use App\Models\Post;
use App\Models\Program;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        $stats = [
            'tests_published' => LanguageTest::query()->published()->count(),
            'tests_open' => LanguageTest::query()->published()->where('status', 'open')->count(),
            'posts_published' => Post::query()->published()->count(),
            'programs_active' => Program::query()->active()->count(),
            'facilities_active' => Facility::query()->active()->count(),
            'users' => $user->isAdmin() ? User::query()->count() : null,
        ];

        return view('admin.dashboard', ['stats' => $stats]);
    }
}
