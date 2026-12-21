@extends('layouts.public')

@section('title', 'Jadwal Tes & Info Tarif')

@use('App\Support\Portal')

@php
    $hasActiveFilters = $filters['q'] !== '' || $filters['type'] !== '' || $filters['status'] !== '';
    $steps = [
        ['title' => 'Pilih Jadwal', 'text' => 'periksa kuota tersedia'],
        ['title' => 'Isi Data', 'text' => 'pilih kategori tarif'],
        ['title' => 'Bayar Virtual Account', 'text' => 'sesuai nominal'],
        ['title' => 'Cetak Kartu Peserta', 'text' => 'ikuti tes'],
    ];
@endphp

@section('meta_description', 'Jadwal tes bahasa resmi beserta rincian tarif internal mahasiswa/dosen dan tarif eksternal umum.')

@section('content')
    <section class="border-b border-outline bg-surface-card">
        <div class="mx-auto flex max-w-[1240px] flex-col gap-6 px-4 py-8 md:px-8 md:py-10">
            <div class="flex flex-col gap-1">
                <span class="font-label text-label-md text-secondary-dark">MODUL KHUSUS PENDAFTARAN</span>
                <h1 class="font-headline text-headline-md text-on-surface md:text-headline-lg">Jadwal Tes Bahasa &amp; Info Tarif</h1>
                <p class="max-w-prose font-body text-body-lg text-on-surface-muted">
                    Daftar lengkap jadwal pelaksanaan tes kemampuan bahasa resmi beserta rincian tarif internal (Mahasiswa/Dosen) dan eksternal (Umum).
                </p>
            </div>

            <ol class="grid grid-cols-1 gap-3 rounded-md border border-outline bg-primary-container p-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($steps as $step)
                    <li class="flex items-center gap-3">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-primary font-label text-label-md text-on-primary tabular-nums">{{ $loop->iteration }}</span>
                        <span class="font-body text-body-sm text-on-primary-container"><strong>{{ $step['title'] }}</strong> {{ $step['text'] }}</span>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    <section class="mx-auto flex max-w-[1240px] flex-col gap-6 px-4 py-8 md:px-8 md:py-10">
        <form method="GET" action="{{ route('schedules.index') }}" x-data class="grid grid-cols-1 items-end gap-4 rounded-md border border-outline bg-surface-card p-4 md:grid-cols-12">
            <label class="flex flex-col gap-1.5 md:col-span-5">
                <span class="font-label text-label-md text-on-surface">Cari Nama Tes</span>
                <span class="relative flex items-center">
                    <span class="material-symbols-outlined pointer-events-none absolute left-3 text-[20px] text-on-surface-muted" aria-hidden="true">search</span>
                    <input type="search" name="q" value="{{ $filters['q'] }}" placeholder="Cari nama jadwal atau lokasi..."
                           class="w-full rounded-lg border border-outline-strong bg-surface-card py-2.5 pl-10 pr-3.5 font-body text-body-md text-on-surface placeholder:text-on-surface-muted focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
                </span>
            </label>

            <label class="flex flex-col gap-1.5 md:col-span-3">
                <span class="font-label text-label-md text-on-surface">Jenis Tes</span>
                <select name="type" @change="$el.form.submit()"
                        class="w-full rounded-lg border border-outline-strong bg-surface-card px-3.5 py-2.5 font-body text-body-md text-on-surface focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
                    <option value="">Semua Jenis Tes</option>
                    @foreach ($testTypes as $testType)
                        <option value="{{ $testType }}" @selected($filters['type'] === $testType)>{{ $testType }}</option>
                    @endforeach
                </select>
            </label>

            <label class="flex flex-col gap-1.5 md:col-span-2">
                <span class="font-label text-label-md text-on-surface">Status</span>
                <select name="status" @change="$el.form.submit()"
                        class="w-full rounded-lg border border-outline-strong bg-surface-card px-3.5 py-2.5 font-body text-body-md text-on-surface focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
                    <option value="">Semua Status</option>
                    <option value="open" @selected($filters['status'] === 'open')>Buka</option>
                    <option value="full" @selected($filters['status'] === 'full')>Penuh</option>
                    <option value="closed" @selected($filters['status'] === 'closed')>Ditutup</option>
                </select>
            </label>

            <div class="md:col-span-2">
                <button type="submit"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary-hover">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">search</span>
                    <span>Terapkan</span>
                </button>
            </div>
        </form>

        <div class="flex flex-wrap items-center justify-between gap-2">
            <p class="font-body text-body-sm text-on-surface-muted tabular-nums">
                @if ($tests->total() > 0)
                    {{ $tests->total() }} jadwal tes ditemukan
                @else
                    Tidak ada jadwal tes yang sesuai dengan filter
                @endif
            </p>
            @if ($hasActiveFilters)
                <a href="{{ route('schedules.index') }}" class="inline-flex items-center gap-1 font-label text-label-md text-primary hover:underline">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">restart_alt</span>
                    <span>Reset Filter</span>
                </a>
            @endif
        </div>

        @if ($tests->isNotEmpty())
            {{-- Tabel Desktop --}}
            <div class="hidden overflow-hidden rounded-md border border-outline bg-surface-card shadow-sm lg:block">
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse text-left">
                        <thead class="border-b border-outline bg-surface">
                            <tr>
                                <th scope="col" class="px-4 py-3.5 font-label text-label-md text-on-surface-muted">Nama &amp; Jenis Tes</th>
                                <th scope="col" class="px-4 py-3.5 font-label text-label-md text-on-surface-muted">Tanggal &amp; Jam</th>
                                <th scope="col" class="px-4 py-3.5 font-label text-label-md text-on-surface-muted">Lokasi / Mode</th>
                                <th scope="col" class="px-4 py-3.5 font-label text-label-md text-on-surface-muted">Kuota</th>
                                <th scope="col" class="px-4 py-3.5 font-label text-label-md text-on-surface-muted">Tarif Mahasiswa</th>
                                <th scope="col" class="px-4 py-3.5 font-label text-label-md text-on-surface-muted">Tarif Umum</th>
                                <th scope="col" class="px-4 py-3.5 font-label text-label-md text-on-surface-muted">Status</th>
                                <th scope="col" class="px-4 py-3.5 text-right font-label text-label-md text-on-surface-muted">Aksi Detail</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline">
                            @foreach ($tests as $test)
                                <tr class="transition-colors duration-150 hover:bg-surface">
                                    <td class="px-4 py-4">
                                        <div class="font-title text-title-md text-on-surface">{{ $test->title }}</div>
                                        <div class="font-body text-body-sm text-on-surface-muted">{{ $test->test_type }}</div>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4 tabular-nums">
                                        <div class="font-body text-body-md text-on-surface">{{ Portal::dateShort($test->schedule_date) }}</div>
                                        <div class="font-body text-body-sm text-on-surface-muted">{{ Portal::timeRange($test) }}</div>
                                    </td>
                                    <td class="px-4 py-4">
                                        <div class="font-label text-label-md text-on-surface">{{ Portal::modeLabel($test->mode) }}</div>
                                        <div class="max-w-[200px] font-body text-body-sm text-on-surface-muted">{{ $test->location }}</div>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4 tabular-nums">
                                        <div class="font-title text-title-md text-on-surface">{{ $test->remaining_quota }} / {{ $test->quota }}</div>
                                        <div class="font-body text-body-sm text-on-surface-muted">kursi tersedia</div>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4">
                                        <div class="font-title text-title-md text-primary tabular-nums">{{ Portal::rupiah($test->fee_internal) }}</div>
                                        <div class="font-body text-body-sm text-on-surface-muted">Internal</div>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4">
                                        <div class="font-title text-title-md text-on-surface tabular-nums">{{ Portal::rupiah($test->fee_external) }}</div>
                                        <div class="font-body text-body-sm text-on-surface-muted">Eksternal</div>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4">
                                        <x-status-badge :status="$test->status" />
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4 text-right">
                                        <a href="{{ route('schedules.show', $test->slug) }}"
                                           class="inline-flex items-center gap-1 rounded-lg border border-outline-strong bg-surface-card px-3 py-2 font-label text-label-md text-primary transition-colors duration-150 hover:bg-primary-container">
                                            <span>Detail</span>
                                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Kartu Mobile & Tablet --}}
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:hidden">
                @foreach ($tests as $test)
                    <x-schedule-card :test="$test" cta="Detail Jadwal" />
                @endforeach
            </div>

            <div class="pt-2">
                {{ $tests->links('partials.pagination', ['label' => 'jadwal tes']) }}
            </div>
        @else
            <div class="flex flex-col items-center gap-3 rounded-md border border-dashed border-outline-strong bg-surface-card px-6 py-12 text-center">
                <span class="material-symbols-outlined text-[40px] text-on-surface-muted" aria-hidden="true">event_busy</span>
                <h2 class="font-title text-title-lg text-on-surface">Jadwal tes tidak ditemukan</h2>
                <p class="max-w-md font-body text-body-md text-on-surface-muted">Coba gunakan kata kunci lain atau kembalikan filter ke semua jenis tes dan status.</p>
                <a href="{{ route('schedules.index') }}"
                   class="mt-1 inline-flex items-center justify-center rounded-lg bg-primary px-4 py-2.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary-hover">
                    Reset Filter
                </a>
            </div>
        @endif
    </section>
@endsection
