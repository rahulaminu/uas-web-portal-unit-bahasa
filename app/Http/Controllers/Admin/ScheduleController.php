<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LanguageTest;
use App\Support\Media;
use App\Support\Slug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim(mb_substr((string) $request->query('q', ''), 0, 100));
        $type = (string) $request->query('type', '');
        $status = (string) $request->query('status', '');

        if (! in_array($status, ['open', 'full', 'closed'], true)) {
            $status = '';
        }

        $testTypes = LanguageTest::query()
            ->select('test_type')
            ->distinct()
            ->orderBy('test_type')
            ->pluck('test_type');

        if ($type !== '' && ! $testTypes->contains($type)) {
            $type = '';
        }

        $tests = LanguageTest::query()
            ->when($q !== '', fn ($query) => $query->where(function ($query) use ($q): void {
                $query->whereLike('title', "%{$q}%")
                    ->orWhereLike('location', "%{$q}%")
                    ->orWhereLike('test_type', "%{$q}%");
            }))
            ->when($type !== '', fn ($query) => $query->where('test_type', $type))
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->orderByDesc('schedule_date')
            ->orderByDesc('start_time')
            ->paginate(10)
            ->withQueryString();

        return view('admin.schedules.index', [
            'tests' => $tests,
            'testTypes' => $testTypes,
            'filters' => compact('q', 'type', 'status'),
        ]);
    }

    public function create(): View
    {
        return view('admin.schedules.form', [
            'test' => new LanguageTest([
                'schedule_date' => now()->addWeek()->toDateString(),
                'start_time' => '08:30',
                'end_time' => '11:00',
                'mode' => 'offline',
                'quota' => 40,
                'registered_count' => 0,
                'status' => 'open',
                'is_published' => true,
            ]),
            'testTypes' => $this->testTypes(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->normalizeSlug($request);
        $data = $request->validate($this->rules($request));

        $data['slug'] = filled($data['slug'] ?? null)
            ? $data['slug']
            : Slug::unique(LanguageTest::class, $data['title']);
        $data['registered_count'] = (int) ($data['registered_count'] ?? 0);
        $data['user_id'] = $request->user()->id;
        $data['thumbnail'] = Media::store($request->file('thumbnail'), null, 'language-tests');

        LanguageTest::query()->create($data);

        return redirect()
            ->route('admin.schedules.index')
            ->with('status', 'Jadwal tes berhasil ditambahkan.');
    }

    public function edit(LanguageTest $languageTest): View
    {
        return view('admin.schedules.form', [
            'test' => $languageTest,
            'testTypes' => $this->testTypes(),
        ]);
    }

    public function update(Request $request, LanguageTest $languageTest): RedirectResponse
    {
        $this->normalizeSlug($request);
        $data = $request->validate($this->rules($request, $languageTest));

        $data['slug'] = filled($data['slug'] ?? null)
            ? $data['slug']
            : Slug::unique(LanguageTest::class, $data['title'], $languageTest->id);
        $data['registered_count'] = (int) ($data['registered_count'] ?? $languageTest->registered_count);
        unset($data['thumbnail']);

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = Media::store($request->file('thumbnail'), $languageTest->thumbnail, 'language-tests');
        }

        $languageTest->update($data);

        return redirect()
            ->route('admin.schedules.index')
            ->with('status', 'Jadwal tes berhasil diperbarui.');
    }

    public function destroy(LanguageTest $languageTest): RedirectResponse
    {
        Media::delete($languageTest->thumbnail);
        $languageTest->delete();

        return redirect()
            ->route('admin.schedules.index')
            ->with('status', 'Jadwal tes berhasil dihapus.');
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
    private function rules(Request $request, ?LanguageTest $languageTest = null): array
    {
        $slugRules = ['nullable', 'string', 'max:160', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'];

        if (filled($request->input('slug'))) {
            $slugRules[] = Rule::unique('language_tests', 'slug')->ignore($languageTest?->id);
        }

        return [
            'title' => ['required', 'string', 'max:150'],
            'slug' => $slugRules,
            'test_type' => ['required', 'string', 'max:100'],
            'schedule_date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'mode' => ['required', Rule::in(['offline', 'online', 'hybrid'])],
            'location' => ['required', 'string', 'max:150'],
            'quota' => ['required', 'integer', 'min:1'],
            'registered_count' => ['nullable', 'integer', 'min:0'],
            'fee_internal' => ['required', 'integer', 'min:0'],
            'fee_external' => ['required', 'integer', 'min:0'],
            'requirements' => ['nullable', 'string'],
            'description' => ['required', 'string'],
            'registration_link' => ['nullable', 'url', 'max:255'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['required', Rule::in(['open', 'full', 'closed'])],
            'is_published' => ['required', 'boolean'],
        ];
    }

    /** @return list<string> */
    private function testTypes(): array
    {
        $types = ['TOEFL Prediction', 'TOEFL ITP', 'TOEIC', 'IELTS', 'UKBI'];

        return $types;
    }
}
