@extends('layouts.admin')

@section('title', 'Manajemen Fasilitas')

@section('content')
    <form method="GET" action="{{ route('admin.facilities.index') }}" class="flex flex-col gap-3 rounded-md border border-outline bg-surface-card p-4 shadow-sm md:flex-row md:items-end">
        <label class="flex min-w-0 flex-1 flex-col gap-1.5">
            <span class="font-label text-label-md text-on-surface">Cari Fasilitas</span>
            <span class="relative flex min-w-0 items-center">
                <span class="material-symbols-outlined pointer-events-none absolute left-3 text-[20px] text-on-surface-muted" aria-hidden="true">search</span>
                <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama atau lokasi fasilitas..."
                       class="w-full rounded-lg border border-outline-strong bg-surface-card py-2.5 pl-10 pr-3.5 font-body text-body-md text-on-surface placeholder:text-on-surface-muted focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
            </span>
        </label>
        <div class="flex flex-wrap gap-2">
            <button type="submit" class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-primary px-4 py-2.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary-hover">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">search</span>
                <span>Cari</span>
            </button>
            @if ($q !== '')
                <a href="{{ route('admin.facilities.index') }}" class="inline-flex items-center justify-center rounded-lg border border-outline-strong bg-surface-card px-4 py-2.5 font-label text-label-lg text-primary transition-colors duration-150 hover:bg-primary-container">
                    Reset
                </a>
            @endif
        </div>
        <a href="{{ route('admin.facilities.create') }}" class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary-hover md:ml-auto md:w-auto">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">add</span>
            <span>Tambah Fasilitas</span>
        </a>
    </form>

    <p class="font-body text-body-sm text-on-surface-muted tabular-nums">
        @if ($facilities->total() > 0)
            {{ $facilities->total() }} fasilitas ditemukan
        @else
            Tidak ada fasilitas yang sesuai
        @endif
    </p>

    @if ($facilities->isNotEmpty())
        <div class="hidden overflow-hidden rounded-md border border-outline bg-surface-card shadow-sm lg:block">
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left">
                    <thead class="border-b border-outline bg-surface">
                        <tr>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-muted">Nama &amp; Lokasi</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-muted">Kapasitas</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-muted">Status</th>
                            <th scope="col" class="px-4 py-3 text-right font-label text-label-md text-on-surface-muted">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline">
                        @foreach ($facilities as $facility)
                            <tr class="hover:bg-surface">
                                <td class="px-4 py-3.5">
                                    <div class="break-words font-title text-title-md text-on-surface">{{ $facility->name }}</div>
                                    <div class="font-body text-body-sm text-on-surface-muted">{{ $facility->location ?: 'Lokasi belum diisi' }}</div>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3.5 font-body text-body-md text-on-surface tabular-nums">{{ $facility->capacity ? $facility->capacity.' kursi' : '-' }}</td>
                                <td class="whitespace-nowrap px-4 py-3.5">
                                    <span class="rounded-full px-2.5 py-0.5 font-label text-label-md {{ $facility->is_active ? 'bg-teal-container text-on-teal-container' : 'bg-surface-subtle text-on-surface-muted' }}">
                                        {{ $facility->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3.5 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('admin.facilities.edit', ['facility' => $facility]) }}"
                                           class="inline-flex items-center rounded-lg border border-outline-strong bg-surface-card px-3 py-1.5 font-label text-label-md text-primary transition-colors duration-150 hover:bg-primary-container">
                                            Edit
                                        </a>
                                        <x-admin-delete :action="route('admin.facilities.destroy', ['facility' => $facility])" :name="$facility->name" />
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 lg:hidden">
            @foreach ($facilities as $facility)
                <article class="flex flex-col gap-3 rounded-md border border-outline bg-surface-card p-4 shadow-sm">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <h2 class="break-words font-title text-title-md text-on-surface">{{ $facility->name }}</h2>
                            <p class="font-body text-body-sm text-on-surface-muted">{{ $facility->location ?: 'Lokasi belum diisi' }}</p>
                        </div>
                        <span class="shrink-0 rounded-full px-2.5 py-0.5 font-label text-label-sm {{ $facility->is_active ? 'bg-teal-container text-on-teal-container' : 'bg-surface-subtle text-on-surface-muted' }}">
                            {{ $facility->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>
                    <p class="font-body text-body-sm text-on-surface-muted tabular-nums">{{ $facility->capacity ? 'Kapasitas: '.$facility->capacity.' kursi' : 'Kapasitas belum diisi' }}</p>
                    <div class="grid grid-cols-2 gap-2">
                        <a href="{{ route('admin.facilities.edit', ['facility' => $facility]) }}"
                           class="inline-flex w-full items-center justify-center rounded-lg border border-outline-strong bg-surface-card px-3 py-1.5 font-label text-label-md text-primary transition-colors duration-150 hover:bg-primary-container">
                            Edit
                        </a>
                        <x-admin-delete :action="route('admin.facilities.destroy', ['facility' => $facility])" :name="$facility->name" :full="true" />
                    </div>
                </article>
            @endforeach
        </div>

        <div class="pt-1">
            {{ $facilities->links('partials.pagination', ['label' => 'fasilitas']) }}
        </div>
    @else
        <div class="flex flex-col items-center gap-3 rounded-md border border-dashed border-outline-strong bg-surface-card px-6 py-12 text-center">
            <span class="material-symbols-outlined text-[40px] text-on-surface-muted" aria-hidden="true">apartment</span>
            <h2 class="font-title text-title-lg text-on-surface">Fasilitas tidak ditemukan</h2>
            <p class="max-w-md font-body text-body-md text-on-surface-muted">Ubah kata kunci atau tambahkan fasilitas baru.</p>
            <a href="{{ route('admin.facilities.create') }}" class="mt-1 inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary-hover">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
                <span>Tambah Fasilitas</span>
            </a>
        </div>
    @endif
@endsection
