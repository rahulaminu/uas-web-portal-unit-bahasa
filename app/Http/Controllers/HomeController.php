<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\LanguageTest;
use App\Models\Post;
use App\Models\Program;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('home', [
            'upcomingTests' => LanguageTest::query()
                ->published()
                ->where('status', 'open')
                ->orderBy('schedule_date')
                ->orderBy('start_time')
                ->limit(3)
                ->get(),
            'latestPosts' => Post::query()
                ->published()
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->limit(3)
                ->get(),
            'programs' => Program::query()
                ->active()
                ->orderBy('id')
                ->limit(3)
                ->get(),
            'facilities' => Facility::query()
                ->active()
                ->orderBy('id')
                ->limit(3)
                ->get(),
        ]);
    }
}
