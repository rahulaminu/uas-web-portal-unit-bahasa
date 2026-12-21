@extends('layouts.public')

@section('title', 'Program Layanan')

@use('App\Support\Portal')

@php
    $categoryStyles = [
        'bg-primary-container text-on-primary-container',
        'bg-teal-container text-on-teal-container',
        'bg-amber-container text-on-amber-container',
    ];
@endphp

@section('meta_description', 'Program layanan bahasa, pelatihan persiapan tes, dukungan program studi, dan layanan kebahasaan profesional Unit Bahasa.')

@section('content')
    <section class="border-b border-outline bg-surface-card">
        <div class="mx-auto flex max-w-[1240px] flex-col gap-2 px-4 py-8 md:px-8 md:py-10">
            <span class="font-label text-label-md text-secondary-dark">LAYANAN AKADEMIK</span>
            <h1 class="font-headline text-headline-md text-on-surface md:text-headline-lg">Program Layanan Bahasa</h1>
            <p class="max-w-prose font-body text-body-lg text-on-surface-muted">
                Program pelatihan, pendampingan akademik, dan layanan kebahasaan yang mendukung kebutuhan mahasiswa, dosen, serta mitra program studi.
            </p>
        </div>
    </section>

    <section class="mx-auto flex max-w-[1240px] flex-col gap-6 px-4 py-8 md:px-8 md:py-10">
        <div class="flex flex-col gap-4 rounded-md border border-outline bg-surface-card p-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="font-body text-body-sm text-on-surface-muted tabular-nums">
                    @if ($programs->total() > 0)
                        {{ $programs->total() }} program ditemukan
                    @else
                        Tidak ada program yang sesuai
                    @endif
                </p>
            </div>
            <form method="GET" action="{{ route('programs.index') }}" class="flex w-full flex-col gap-2 sm:w-auto sm:flex-row">
                <label class="relative flex flex-1 items-center sm:w-72">
                    <span class="sr-only">Cari program layanan</span>
                    <span class="material-symbols-outlined pointer-events-none absolute left-3 text-[20px] text-on-surface-muted" aria-hidden="true">search</span>
                    <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama atau kategori program..."
                           class="w-full rounded-lg border border-outline-strong bg-surface-card py-2.5 pl-10 pr-3.5 font-body text-body-md text-on-surface placeholder:text-on-surface-muted focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
                </label>
                <button type="submit"
                        class="inline-flex items-center justify-center rounded-lg bg-primary px-4 py-2.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary-hover">
                    Cari
                </button>
                @if ($q !== '')
                    <a href="{{ route('programs.index') }}"
                       class="inline-flex items-center justify-center rounded-lg border border-outline-strong bg-surface-card px-4 py-2.5 font-label text-label-lg text-primary transition-colors duration-150 hover:bg-primary-container">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        @if ($programs->isNotEmpty())
            <div class="grid grid-cols-1 items-stretch gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($programs as $program)
                    <article class="flex flex-col justify-between gap-4 rounded-md border border-outline bg-surface-card p-6 shadow-sm transition-colors duration-150 hover:border-outline-strong">
                        <div class="flex flex-col gap-2">
                            <span class="inline-block w-fit rounded-lg px-2.5 py-1 font-label text-label-md {{ $categoryStyles[$loop->index % 3] }}">
                                {{ $program->category }}
                            </span>
                            <h2 class="mt-1 font-title text-title-lg text-on-surface">{{ $program->name }}</h2>
                            <p class="font-body text-body-md text-on-surface-muted">{{ $program->summary }}</p>
                        </div>
                        <div class="flex flex-col gap-2 border-t border-outline pt-3">
                            @if ($program->target_audience)
                                <span class="font-label text-label-md text-on-surface-muted">Target: {{ $program->target_audience }}</span>
                            @endif
                            <a href="{{ route('programs.show', $program->slug) }}"
                               class="inline-flex w-fit items-center gap-1 font-label text-label-md text-primary hover:underline">
                                <span>Lihat Detail Program</span>
                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="pt-2">
                {{ $programs->links('partials.pagination', ['label' => 'program']) }}
            </div>
        @else
            <div class="flex flex-col items-center gap-3 rounded-md border border-dashed border-outline-strong bg-surface-card px-6 py-12 text-center">
                <span class="material-symbols-outlined text-[40px] text-on-surface-muted" aria-hidden="true">menu_book</span>
                <h2 class="font-title text-title-lg text-on-surface">Program tidak ditemukan</h2>
                <p class="max-w-md font-body text-body-md text-on-surface-muted">Coba gunakan kata kunci lain untuk menemukan program layanan yang sesuai.</p>
                <a href="{{ route('programs.index') }}"
                   class="mt-1 inline-flex items-center justify-center rounded-lg bg-primary px-4 py-2.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary-hover">
                    Lihat Semua Program
                </a>
            </div>
        @endif
    </section>
@endsection
