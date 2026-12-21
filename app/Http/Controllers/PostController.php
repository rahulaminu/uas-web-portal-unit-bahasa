<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim(mb_substr((string) $request->query('q', ''), 0, 100));
        $type = (string) $request->query('type', '');

        if (! in_array($type, ['news', 'announcement'], true)) {
            $type = '';
        }

        $posts = Post::query()
            ->published()
            ->when($type !== '', fn ($query) => $query->where('type', $type))
            ->when($q !== '', fn ($query) => $query->where(function ($query) use ($q): void {
                $query->whereLike('title', "%{$q}%")
                    ->orWhereLike('excerpt', "%{$q}%");
            }))
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(9)
            ->withQueryString();

        return view('posts.index', [
            'posts' => $posts,
            'filters' => compact('q', 'type'),
        ]);
    }

    public function show(string $slug): View
    {
        $post = Post::query()
            ->published()
            ->with('user')
            ->where('slug', $slug)
            ->firstOrFail();

        return view('posts.show', [
            'post' => $post,
        ]);
    }
}
