@extends('layouts.admin')

@section('title', 'Manajemen Jadwal Tes & Tarif')

@section('content')
    @php
        $q = $filters['q'];
        $type = $filters['type'];
        $status = $filters['status'];
        $hasActiveFilters = $q !== '' || $type !== '' || $status !== '';
    @endphp

    <form method="GET" action="{{ route('admin.schedules.index') }}" class="flex flex-col gap-3 rounded-md border border-outline bg-surface-card p-4 shadow-sm md:flex-row md:flex-wrap md:items-end">
        <label class="flex min-w-0 flex-1 flex-col gap-1.5 md:min-w-[220px]">
            <span class="font-label text-label-md text-on-surface">Cari Jadwal</span>
            <span class="relative flex min-w-0 items-center">
                <span class="material-symbols-outlined pointer-events-none absolute left-3 text-[20px] text-on-surface-muted" aria-hidden="true">search</span>
                <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama, jenis, atau lokasi..."
                       class="w-full rounded-lg border border-outline-strong bg-surface-card py-2.5 pl-10 pr-3.5 font-body text-body-md text-on-surface placeholder:text-on-surface-muted focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
            </span>
        </label>

        <label class="flex flex-col gap-1.5 md:w-44">
            <span class="font-label text-label-md text-on-surface">Jenis Tes</span>
            <select name="type" class="w-full rounded-lg border border-outline-strong bg-surface-card px-3 py-2.5 font-body text-body-md text-on-surface focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
                <option value="">Semua Jenis</option>
                @foreach ($testTypes as $testType)
                    <option value="{{ $testType }}" @selected($type === $testType)>{{ $testType }}</option>
                @endforeach
            </select>
        </label>

        <label class="flex flex-col gap-1.5 md:w-36">
            <span class="font-label text-label-md text-on-surface">Status</span>
            <select name="status" class="w-full rounded-lg border border-outline-strong bg-surface-card px-3 py-2.5 font-body text-body-md text-on-surface focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
                <option value="">Semua Status</option>
                <option value="open" @selected($status === 'open')>Buka</option>
                <option value="full" @selected($status === 'full')>Penuh</option>
                <option value="closed" @selected($status === 'closed')>Ditutup</option>
            </select>
        </label>

        <div class="flex flex-wrap gap-2">
            <button type="submit" class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-primary px-4 py-2.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary-hover">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">filter_list</span>
                <span>Filter</span>
            </button>
            @if ($hasActiveFilters)
                <a href="{{ route('admin.schedules.index') }}" class="inline-flex items-center justify-center rounded-lg border border-outline-strong bg-surface-card px-4 py-2.5 font-label text-label-lg text-primary transition-colors duration-150 hover:bg-primary-container">
                    Reset
                </a>
            @endif
        </div>

        <a href="{{ route('admin.schedules.create') }}" class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary-hover md:ml-auto md:w-auto">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">add</span>
            <span>Tambah Jadwal</span>
        </a>
    </form>

    <div class="flex flex-wrap items-center justify-between gap-2">
        <p class="font-body text-body-sm text-on-surface-muted tabular-nums">
            @if ($tests->total() > 0)
                {{ $tests->total() }} jadwal tes ditemukan
            @else
                Tidak ada jadwal tes yang sesuai
            @endif
        </p>
        @if ($hasActiveFilters)
            <a href="{{ route('admin.schedules.index') }}" class="inline-flex items-center gap-1 font-label text-label-md text-primary hover:underline">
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
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-muted">Nama &amp; Jenis Tes</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-muted">Tanggal &amp; Mode</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-muted">Kuota</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-muted">Tarif Internal</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-muted">Tarif Eksternal</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-muted">Status</th>
                            <th scope="col" class="px-4 py-3 text-right font-label text-label-md text-on-surface-muted">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline">
                        @foreach ($tests as $test)
                            <tr class="hover:bg-surface">
                                <td class="px-4 py-3.5">
                                    <div class="font-title text-title-md text-on-surface">{{ $test->title }}</div>
                                    <div class="font-body text-body-sm text-on-surface-muted">{{ $test->test_type }}</div>
                                    <span class="mt-1 inline-flex rounded-full px-2 py-0.5 font-label text-label-sm {{ $test->is_published ? 'bg-primary-container text-on-primary-container' : 'bg-surface-subtle text-on-surface-muted' }}">
                                        {{ $test->is_published ? 'Terbit' : 'Draf' }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3.5 tabular-nums">
                                    <div class="font-body text-body-md text-on-surface">{{ \App\Support\Portal::dateShort($test->schedule_date) }}</div>
                                    <div class="font-body text-body-sm text-on-surface-muted">{{ \App\Support\Portal::modeLabel($test->mode) }} &bull; {{ \App\Support\Portal::time($test->start_time) }}</div>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3.5 font-body text-body-md text-on-surface tabular-nums">{{ $test->registered_count }} / {{ $test->quota }}</td>
                                <td class="whitespace-nowrap px-4 py-3.5 font-label text-label-lg text-primary tabular-nums">{{ \App\Support\Portal::rupiah($test->fee_internal) }}</td>
                                <td class="whitespace-nowrap px-4 py-3.5 font-body text-body-md text-on-surface tabular-nums">{{ \App\Support\Portal::rupiah($test->fee_external) }}</td>
                                <td class="whitespace-nowrap px-4 py-3.5">
                                    <x-status-badge :status="$test->status" />
                                </td>
                                <td class="whitespace-nowrap px-4 py-3.5 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('admin.schedules.edit', ['languageTest' => $test]) }}"
                                           class="inline-flex items-center rounded-lg border border-outline-strong bg-surface-card px-3 py-1.5 font-label text-label-md text-primary transition-colors duration-150 hover:bg-primary-container">
                                            Edit
                                        </a>
                                        <x-admin-delete :action="route('admin.schedules.destroy', ['languageTest' => $test])" :name="$test->title" />
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Kartu Mobile --}}
        <div class="grid grid-cols-1 gap-4 lg:hidden">
            @foreach ($tests as $test)
                <article class="flex flex-col gap-3 rounded-md border border-outline bg-surface-card p-4 shadow-sm">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <h2 class="break-words font-title text-title-md text-on-surface">{{ $test->title }}</h2>
                            <p class="font-body text-body-sm text-on-surface-muted">{{ $test->test_type }}</p>
                        </div>
                        <div class="flex shrink-0 flex-col items-end gap-1">
                            <x-status-badge :status="$test->status" />
                            <span class="rounded-full px-2 py-0.5 font-label text-label-sm {{ $test->is_published ? 'bg-primary-container text-on-primary-container' : 'bg-surface-subtle text-on-surface-muted' }}">
                                {{ $test->is_published ? 'Terbit' : 'Draf' }}
                            </span>
                        </div>
                    </div>

                    <div class="flex flex-col gap-1 font-body text-body-sm text-on-surface-muted">
                        <span class="tabular-nums">{{ \App\Support\Portal::dateShort($test->schedule_date) }} &bull; {{ \App\Support\Portal::timeRange($test) }}</span>
                        <span>{{ \App\Support\Portal::modeLabel($test->mode) }} &bull; {{ $test->location }}</span>
                        <span class="tabular-nums">Kuota: {{ $test->registered_count }} / {{ $test->quota }} kursi (sisa {{ $test->remaining_quota }})</span>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-2 rounded-lg border border-outline bg-surface p-2.5 font-body text-body-sm tabular-nums">
                        <span>Internal: <strong class="text-primary">{{ \App\Support\Portal::rupiah($test->fee_internal) }}</strong></span>
                        <span>Umum: <strong>{{ \App\Support\Portal::rupiah($test->fee_external) }}</strong></span>
                    </div>

                    <div class="grid grid-cols-2 gap-2">
                        <a href="{{ route('admin.schedules.edit', ['languageTest' => $test]) }}"
                           class="inline-flex w-full items-center justify-center rounded-lg border border-outline-strong bg-surface-card px-3 py-1.5 font-label text-label-md text-primary transition-colors duration-150 hover:bg-primary-container">
                            Edit
                        </a>
                        <x-admin-delete :action="route('admin.schedules.destroy', ['languageTest' => $test])" :name="$test->title" :full="true" />
                    </div>
                </article>
            @endforeach
        </div>

        <div class="pt-1">
            {{ $tests->links('partials.pagination', ['label' => 'jadwal tes']) }}
        </div>
    @else
        <div class="flex flex-col items-center gap-3 rounded-md border border-dashed border-outline-strong bg-surface-card px-6 py-12 text-center">
            <span class="material-symbols-outlined text-[40px] text-on-surface-muted" aria-hidden="true">event_busy</span>
            <h2 class="font-title text-title-lg text-on-surface">Jadwal tes tidak ditemukan</h2>
            <p class="max-w-md font-body text-body-md text-on-surface-muted">Ubah filter pencarian atau tambahkan jadwal tes baru untuk modul ini.</p>
            <a href="{{ route('admin.schedules.create') }}" class="mt-1 inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary-hover">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
                <span>Tambah Jadwal Tes</span>
            </a>
        </div>
    @endif
@endsection
