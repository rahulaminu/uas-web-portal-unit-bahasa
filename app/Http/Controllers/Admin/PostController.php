<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Support\Media;
use App\Support\Slug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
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
            ->with('user')
            ->when($q !== '', fn ($query) => $query->where(function ($query) use ($q): void {
                $query->whereLike('title', "%{$q}%")
                    ->orWhereLike('excerpt', "%{$q}%");
            }))
            ->when($type !== '', fn ($query) => $query->where('type', $type))
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.posts.index', [
            'posts' => $posts,
            'filters' => compact('q', 'type'),
        ]);
    }

    public function create(): View
    {
        return view('admin.posts.form', [
            'post' => new Post([
                'type' => 'news',
                'is_published' => true,
                'published_at' => now(),
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->normalizeSlug($request);
        $data = $request->validate($this->rules($request));

        $data['slug'] = filled($data['slug'] ?? null)
            ? $data['slug']
            : Slug::unique(Post::class, $data['title']);
        $data['published_at'] = $this->publishedAt($data);
        $data['user_id'] = $request->user()->id;
        $data['thumbnail'] = Media::store($request->file('thumbnail'), null, 'posts');

        Post::query()->create($data);

        return redirect()
            ->route('admin.posts.index')
            ->with('status', 'Berita atau pengumuman berhasil ditambahkan.');
    }

    public function edit(Post $post): View
    {
        return view('admin.posts.form', compact('post'));
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        $this->normalizeSlug($request);
        $data = $request->validate($this->rules($request, $post));

        $data['slug'] = filled($data['slug'] ?? null)
            ? $data['slug']
            : Slug::unique(Post::class, $data['title'], $post->id);
        $data['published_at'] = $this->publishedAt($data, $post);
        unset($data['thumbnail']);

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = Media::store($request->file('thumbnail'), $post->thumbnail, 'posts');
        }

        $post->update($data);

        return redirect()
            ->route('admin.posts.index')
            ->with('status', 'Berita atau pengumuman berhasil diperbarui.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        Media::delete($post->thumbnail);
        $post->delete();

        return redirect()
            ->route('admin.posts.index')
            ->with('status', 'Berita atau pengumuman berhasil dihapus.');
    }

    private function normalizeSlug(Request $request): void
    {
        $slug = $request->input('slug');

        if (is_string($slug) && trim($slug) !== '') {
            $request->merge(['slug' => Str::slug($slug)]);
        } else {
            $request->merge(['slug' => null]);
        }
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function publishedAt(array $data, ?Post $post = null): mixed
    {
        $publishedAt = filled($data['published_at'] ?? null)
            ? Carbon::parse($data['published_at'])
            : null;

        if ((bool) $data['is_published'] && $publishedAt === null) {
            return $post?->published_at ?? now();
        }

        return $publishedAt;
    }

    /** @return array<string, array<int, mixed>> */
    private function rules(Request $request, ?Post $post = null): array
    {
        $slugRules = ['nullable', 'string', 'max:180', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'];

        if (filled($request->input('slug'))) {
            $slugRules[] = Rule::unique('posts', 'slug')->ignore($post?->id);
        }

        return [
            'title' => ['required', 'string', 'max:200'],
            'slug' => $slugRules,
            'type' => ['required', Rule::in(['news', 'announcement'])],
            'excerpt' => ['nullable', 'string'],
            'content' => ['required', 'string'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_published' => ['required', 'boolean'],
            'published_at' => ['nullable', 'date'],
        ];
    }
}
