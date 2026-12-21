@props(['test', 'cta' => null])

@use('App\Support\Portal')

<article class="flex h-full flex-col justify-between gap-4 rounded-md border border-outline bg-surface-card p-5 shadow-sm transition-colors duration-150 hover:border-outline-strong md:p-6">
    <div class="flex flex-col gap-4">
        <header class="flex items-start justify-between gap-2">
            <div class="min-w-0">
                <span class="font-label text-label-md text-on-surface-muted">{{ $test->test_type }}</span>
                <h3 class="mt-1 font-title text-title-lg text-on-surface">{{ $test->title }}</h3>
            </div>
            <x-status-badge :status="$test->status" />
        </header>

        <div class="flex flex-col gap-2 font-body text-body-sm text-on-surface-muted">
            <div class="flex items-start gap-2">
                <span class="material-symbols-outlined shrink-0 text-[18px] text-primary" aria-hidden="true">event</span>
                <span class="tabular-nums">{{ Portal::dateWithDayShort($test->schedule_date) }} &bull; {{ Portal::timeRange($test) }}</span>
            </div>
            <div class="flex items-start gap-2">
                <span class="material-symbols-outlined shrink-0 text-[18px] text-primary" aria-hidden="true">{{ Portal::modeIcon($test->mode) }}</span>
                <span>{{ Portal::modeLabel($test->mode) }} — {{ $test->location }}</span>
            </div>
            <div class="flex items-start gap-2">
                <span class="material-symbols-outlined shrink-0 text-[18px] text-primary" aria-hidden="true">group</span>
                <span class="tabular-nums">Sisa kuota: <strong class="text-on-surface">{{ $test->remaining_quota }} dari {{ $test->quota }} kursi</strong></span>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-2 rounded-lg border border-outline bg-surface p-4">
            <div>
                <span class="block font-label text-label-sm text-on-surface-muted">Tarif Mahasiswa</span>
                <span class="mt-1 block font-title text-title-md text-primary tabular-nums">{{ Portal::rupiah($test->fee_internal) }}</span>
            </div>
            <div>
                <span class="block font-label text-label-sm text-on-surface-muted">Tarif Umum</span>
                <span class="mt-1 block font-title text-title-md text-on-surface tabular-nums">{{ Portal::rupiah($test->fee_external) }}</span>
            </div>
        </div>
    </div>

    <footer class="border-t border-outline pt-3">
        <a href="{{ route('schedules.show', $test->slug) }}"
           class="inline-flex w-full items-center justify-center rounded-lg bg-primary px-4 py-2.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary-hover">
            {{ $cta ?? ($test->status === 'open' ? 'Lihat Detail & Daftar' : 'Lihat Detail') }}
        </a>
    </footer>
</article>
