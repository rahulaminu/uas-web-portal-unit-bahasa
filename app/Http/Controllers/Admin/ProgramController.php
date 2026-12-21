<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Program;
use App\Support\Media;
use App\Support\Slug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProgramController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim(mb_substr((string) $request->query('q', ''), 0, 100));

        $programs = Program::query()
            ->when($q !== '', fn ($query) => $query->where(function ($query) use ($q): void {
                $query->whereLike('name', "%{$q}%")
                    ->orWhereLike('category', "%{$q}%");
            }))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.programs.index', [
            'programs' => $programs,
            'q' => $q,
        ]);
    }

    public function create(): View
    {
        return view('admin.programs.form', [
            'program' => new Program(['is_active' => true]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->normalizeSlug($request);
        $data = $request->validate($this->rules($request));

        $data['slug'] = filled($data['slug'] ?? null)
            ? $data['slug']
            : Slug::unique(Program::class, $data['name']);
        $data['thumbnail'] = Media::store($request->file('thumbnail'), null, 'programs');

        Program::query()->create($data);

        return redirect()
            ->route('admin.programs.index')
            ->with('status', 'Program layanan berhasil ditambahkan.');
    }

    public function edit(Program $program): View
    {
        return view('admin.programs.form', compact('program'));
    }

    public function update(Request $request, Program $program): RedirectResponse
    {
        $this->normalizeSlug($request);
        $data = $request->validate($this->rules($request, $program));

        $data['slug'] = filled($data['slug'] ?? null)
            ? $data['slug']
            : Slug::unique(Program::class, $data['name'], $program->id);
        unset($data['thumbnail']);

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = Media::store($request->file('thumbnail'), $program->thumbnail, 'programs');
        }

        $program->update($data);

        return redirect()
            ->route('admin.programs.index')
            ->with('status', 'Program layanan berhasil diperbarui.');
    }

    public function destroy(Program $program): RedirectResponse
    {
        Media::delete($program->thumbnail);
        $program->delete();

        return redirect()
            ->route('admin.programs.index')
            ->with('status', 'Program layanan berhasil dihapus.');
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

    /** @return array<string, array<int, mixed>> */
    private function rules(Request $request, ?Program $program = null): array
    {
        $slugRules = ['nullable', 'string', 'max:180', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'];

        if (filled($request->input('slug'))) {
            $slugRules[] = Rule::unique('programs', 'slug')->ignore($program?->id);
        }

        return [
            'name' => ['required', 'string', 'max:150'],
            'slug' => $slugRules,
            'category' => ['required', 'string', 'max:100'],
            'target_audience' => ['nullable', 'string', 'max:150'],
            'summary' => ['nullable', 'string'],
            'description' => ['required', 'string'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active' => ['required', 'boolean'],
        ];
    }
}
