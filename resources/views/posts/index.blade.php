@extends('layouts.public')

@section('title', 'Berita & Pengumuman')

@use('App\Support\Portal')

@php
    $q = $filters['q'];
    $type = $filters['type'];
    $tabs = [
        ['label' => 'Semua', 'value' => ''],
        ['label' => 'Berita', 'value' => 'news'],
        ['label' => 'Pengumuman', 'value' => 'announcement'],
    ];
    $tabUrl = function (string $value) use ($q): string {
        return route('posts.index', array_filter(['type' => $value, 'q' => $q], fn ($item) => $item !== ''));
    };
@endphp

@section('meta_description', 'Berita dan pengumuman resmi Unit Bahasa Perguruan Tinggi seputar jadwal tes, pelatihan, dan layanan kebahasaan.')

@section('content')
    <section class="border-b border-outline bg-surface-card">
        <div class="mx-auto flex max-w-[1240px] flex-col gap-2 px-4 py-8 md:px-8 md:py-10">
            <span class="font-label text-label-md text-secondary-dark">INFORMASI RESMI</span>
            <h1 class="font-headline text-headline-md text-on-surface md:text-headline-lg">Berita &amp; Pengumuman</h1>
            <p class="max-w-prose font-body text-body-lg text-on-surface-muted">
                Informasi terkini mengenai jadwal sertifikasi, pengumuman yudisium bahasa, serta kegiatan pelatihan di lingkungan Unit Bahasa.
            </p>
        </div>
    </section>

    <section class="mx-auto flex max-w-[1240px] flex-col gap-6 px-4 py-8 md:px-8 md:py-10">
        <div class="flex flex-col gap-4 rounded-md border border-outline bg-surface-card p-4 md:flex-row md:items-center md:justify-between">
            <nav aria-label="Filter kategori informasi" class="flex flex-wrap items-center gap-2">
                @foreach ($tabs as $tab)
                    <a href="{{ $tabUrl($tab['value']) }}"
                       @if ($type === $tab['value']) aria-current="page" @endif
                       class="rounded-full px-4 py-2 font-label text-label-md transition-colors duration-150 {{ $type === $tab['value'] ? 'bg-primary text-on-primary' : 'bg-surface-subtle text-on-surface-muted hover:bg-primary-container hover:text-primary' }}">
                        {{ $tab['label'] }}
                    </a>
                @endforeach
            </nav>

            <form method="GET" action="{{ route('posts.index') }}" class="flex w-full flex-col gap-2 sm:flex-row md:w-auto">
                @if ($type !== '')
                    <input type="hidden" name="type" value="{{ $type }}">
                @endif
                <label class="relative flex flex-1 items-center md:w-72">
                    <span class="sr-only">Cari berita atau pengumuman</span>
                    <span class="material-symbols-outlined pointer-events-none absolute left-3 text-[20px] text-on-surface-muted" aria-hidden="true">search</span>
                    <input type="search" name="q" value="{{ $q }}" placeholder="Cari judul atau ringkasan..."
                           class="w-full rounded-lg border border-outline-strong bg-surface-card py-2.5 pl-10 pr-3.5 font-body text-body-md text-on-surface placeholder:text-on-surface-muted focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
                </label>
                <button type="submit"
                        class="inline-flex items-center justify-center rounded-lg bg-primary px-4 py-2.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary-hover">
                    Cari
                </button>
            </form>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-2">
            <p class="font-body text-body-sm text-on-surface-muted tabular-nums">
                @if ($posts->total() > 0)
                    {{ $posts->total() }} artikel ditemukan
                @else
                    Tidak ada artikel yang sesuai dengan filter
                @endif
            </p>
            @if ($q !== '' || $type !== '')
                <a href="{{ route('posts.index') }}" class="inline-flex items-center gap-1 font-label text-label-md text-primary hover:underline">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">restart_alt</span>
                    <span>Reset Filter</span>
                </a>
            @endif
        </div>

        @if ($posts->isNotEmpty())
            <div class="grid grid-cols-1 items-stretch gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($posts as $post)
                    <x-post-card :post="$post" />
                @endforeach
            </div>

            <div class="pt-2">
                {{ $posts->links('partials.pagination', ['label' => 'artikel']) }}
            </div>
        @else
            <div class="flex flex-col items-center gap-3 rounded-md border border-dashed border-outline-strong bg-surface-card px-6 py-12 text-center">
                <span class="material-symbols-outlined text-[40px] text-on-surface-muted" aria-hidden="true">article</span>
                <h2 class="font-title text-title-lg text-on-surface">Artikel tidak ditemukan</h2>
                <p class="max-w-md font-body text-body-md text-on-surface-muted">Coba gunakan kata kunci lain atau tampilkan seluruh kategori informasi.</p>
                <a href="{{ route('posts.index') }}"
                   class="mt-1 inline-flex items-center justify-center rounded-lg bg-primary px-4 py-2.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary-hover">
                    Lihat Semua Informasi
                </a>
            </div>
        @endif
    </section>
@endsection
