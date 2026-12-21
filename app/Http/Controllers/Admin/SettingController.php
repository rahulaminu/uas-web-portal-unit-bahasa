<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Support\Media;
use App\Support\Portal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    /** @var list<string> */
    public const TEXT_FIELDS = [
        'site_name',
        'site_tagline',
        'site_institution',
        'site_description',
        'hero_badge',
        'hero_title',
        'hero_subtitle',
        'head_name',
        'head_title',
        'head_greeting',
        'head_greeting_full',
        'vision',
        'mission',
        'about',
        'service_support',
        'address',
        'footer_description',
        'office_hours',
        'phone',
        'payment_terms',
        'internal_fee_note',
        'external_fee_note',
    ];

    /** @var list<string> */
    public const IMAGE_FIELDS = ['hero_image', 'head_photo'];

    public function edit(): View
    {
        return view('admin.settings.edit', [
            'settings' => Portal::settings(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $rules = [];

        foreach (self::TEXT_FIELDS as $field) {
            $rules[$field] = ['nullable', 'string', 'max:5000'];
        }

        $rules['email'] = ['nullable', 'email', 'max:255'];

        foreach (self::IMAGE_FIELDS as $field) {
            $rules[$field] = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'];
        }

        $data = $request->validate($rules);

        foreach (self::TEXT_FIELDS as $field) {
            if (array_key_exists($field, $data)) {
                SiteSetting::query()->updateOrCreate(['key' => $field], ['value' => $data[$field]]);
            }
        }

        if (array_key_exists('email', $data)) {
            SiteSetting::query()->updateOrCreate(['key' => 'email'], ['value' => $data['email']]);
        }

        foreach (self::IMAGE_FIELDS as $field) {
            if ($request->hasFile($field)) {
                $path = Media::store($request->file($field), Portal::setting($field), 'settings');
                SiteSetting::query()->updateOrCreate(['key' => $field], ['value' => $path]);
            }
        }

        Portal::flushSettings();

        return redirect()
            ->route('admin.settings.edit')
            ->with('status', 'Pengaturan portal berhasil diperbarui.');
    }
}
