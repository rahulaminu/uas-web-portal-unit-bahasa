<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Support\Media;
use App\Support\Slug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim(mb_substr((string) $request->query('q', ''), 0, 100));

        $facilities = Facility::query()
            ->when($q !== '', fn ($query) => $query->where(function ($query) use ($q): void {
                $query->whereLike('name', "%{$q}%")
                    ->orWhereLike('location', "%{$q}%");
            }))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.facilities.index', [
            'facilities' => $facilities,
            'q' => $q,
        ]);
    }

    public function create(): View
    {
        return view('admin.facilities.form', [
            'facility' => new Facility(['is_active' => true]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->normalizeSlug($request);
        $data = $request->validate($this->rules($request));

        $data['slug'] = filled($data['slug'] ?? null)
            ? $data['slug']
            : Slug::unique(Facility::class, $data['name']);
        $data['image'] = Media::store($request->file('image'), null, 'facilities');

        Facility::query()->create($data);

        return redirect()
            ->route('admin.facilities.index')
            ->with('status', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Facility $facility): View
    {
        return view('admin.facilities.form', compact('facility'));
    }

    public function update(Request $request, Facility $facility): RedirectResponse
    {
        $this->normalizeSlug($request);
        $data = $request->validate($this->rules($request, $facility));

        $data['slug'] = filled($data['slug'] ?? null)
            ? $data['slug']
            : Slug::unique(Facility::class, $data['name'], $facility->id);
        unset($data['image']);

        if ($request->hasFile('image')) {
            $data['image'] = Media::store($request->file('image'), $facility->image, 'facilities');
        }

        $facility->update($data);

        return redirect()
            ->route('admin.facilities.index')
            ->with('status', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        Media::delete($facility->image);
        $facility->delete();

        return redirect()
            ->route('admin.facilities.index')
            ->with('status', 'Fasilitas berhasil dihapus.');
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
    private function rules(Request $request, ?Facility $facility = null): array
    {
        $slugRules = ['nullable', 'string', 'max:180', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'];

        if (filled($request->input('slug'))) {
            $slugRules[] = Rule::unique('facilities', 'slug')->ignore($facility?->id);
        }

        return [
            'name' => ['required', 'string', 'max:150'],
            'slug' => $slugRules,
            'location' => ['nullable', 'string', 'max:150'],
            'capacity' => ['nullable', 'integer', 'min:0'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active' => ['required', 'boolean'],
        ];
    }
}
