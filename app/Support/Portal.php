<?php

namespace App\Support;

use App\Models\LanguageTest;
use App\Models\SiteSetting;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

final class Portal
{
    /** @var array<string, string|null>|null */
    private static ?array $settings = null;

    /** @return array<string, string|null> */
    public static function settings(): array
    {
        if (self::$settings === null) {
            self::$settings = SiteSetting::query()->pluck('value', 'key')->all();
        }

        return self::$settings;
    }

    public static function flushSettings(): void
    {
        self::$settings = null;
    }

    public static function setting(string $key, ?string $default = null): ?string
    {
        $value = self::settings()[$key] ?? null;

        return filled($value) ? $value : $default;
    }

    public static function rupiah(int|string|null $amount): string
    {
        return 'Rp '.number_format((int) $amount, 0, ',', '.');
    }

    public static function dateLong(CarbonInterface|string|null $date): string
    {
        if (blank($date)) {
            return '-';
        }

        return Carbon::parse($date)->locale('id')->translatedFormat('l, j F Y');
    }

    public static function dateWithDayShort(CarbonInterface|string|null $date): string
    {
        if (blank($date)) {
            return '-';
        }

        return Carbon::parse($date)->locale('id')->translatedFormat('l, j M Y');
    }

    public static function dateShort(CarbonInterface|string|null $date): string
    {
        if (blank($date)) {
            return '-';
        }

        return Carbon::parse($date)->locale('id')->translatedFormat('j M Y');
    }

    public static function timeRange(LanguageTest $test): string
    {
        return self::time($test->start_time).' – '.self::time($test->end_time).' WIB';
    }

    public static function time(?string $time): string
    {
        return str_replace(':', '.', substr((string) $time, 0, 5));
    }

    public static function modeLabel(?string $mode): string
    {
        return match ($mode) {
            'online' => 'Online',
            'hybrid' => 'Hybrid',
            default => 'Offline',
        };
    }

    public static function modeIcon(?string $mode): string
    {
        return match ($mode) {
            'online' => 'laptop_mac',
            'hybrid' => 'devices',
            default => 'location_on',
        };
    }

    public static function statusLabel(?string $status): string
    {
        return match ($status) {
            'open' => 'Buka',
            'full' => 'Penuh',
            'closed' => 'Ditutup',
            default => 'Tidak Diketahui',
        };
    }

    public static function typeLabel(?string $type): string
    {
        return match ($type) {
            'announcement' => 'Pengumuman',
            'news' => 'Berita',
            default => 'Informasi',
        };
    }

    /** @return list<string> */
    public static function lines(?string $text): array
    {
        if (blank($text)) {
            return [];
        }

        return array_values(array_filter(array_map('trim', preg_split('/\R/', $text) ?: [])));
    }

    /** @return list<string> */
    public static function paragraphs(?string $text): array
    {
        if (blank($text)) {
            return [];
        }

        $parts = preg_split('/\R{2,}/', trim($text)) ?: [];

        return array_values(array_filter(array_map('trim', $parts)));
    }

    public static function mediaUrl(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', '/'])) {
            return $path;
        }

        if (Str::startsWith($path, 'images/')) {
            return asset($path);
        }

        return Storage::disk(config('filesystems.media_disk', 'public'))->url($path);
    }
}
