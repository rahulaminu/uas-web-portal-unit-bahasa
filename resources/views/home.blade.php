@extends('layouts.public')

@section('title', 'Beranda')

@use('App\Support\Portal')

@php
    $heroImage = Portal::mediaUrl(Portal::setting('hero_image'));
    $headPhoto = Portal::mediaUrl(Portal::setting('head_photo'));
    $missions = Portal::lines(Portal::setting('mission'));
    $categoryStyles = [
        'bg-primary-container text-on-primary-container',
        'bg-teal-container text-on-teal-container',
        'bg-amber-container text-on-amber-container',
    ];
@endphp

@section('content')
    {{-- Hero --}}
    <section class="border-b border-outline bg-surface-card">
        <div class="mx-auto grid max-w-[1240px] grid-cols-1 items-center gap-8 px-4 py-10 md:px-8 md:py-16 lg:grid-cols-12 lg:gap-8">
            <div class="flex flex-col gap-6 lg:col-span-6">
                <span class="inline-flex w-fit items-center gap-2 rounded-full bg-teal-container px-3 py-1 text-on-teal-container">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">verified</span>
                    <span class="font-label text-label-md">{{ Portal::setting('hero_badge') }}</span>
                </span>

                <h1 class="text-balance font-display text-display-lg-mobile text-on-surface md:text-display-lg">
                    {{ Portal::setting('hero_title') }}
                </h1>

                <p class="max-w-prose text-pretty font-body text-body-lg text-on-surface-muted">
                    {{ Portal::setting('hero_subtitle') }}
                </p>

                <div class="flex flex-col gap-3 sm:flex-row">
                    <a href="{{ route('schedules.index') }}"
                       class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-5 py-3 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary-hover">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">calendar_month</span>
                        <span>Lihat Jadwal Tes &amp; Tarif</span>
                    </a>
                    <a href="{{ route('programs.index') }}"
                       class="inline-flex items-center justify-center gap-2 rounded-lg border border-outline-strong bg-surface-card px-5 py-3 font-label text-label-lg text-primary transition-colors duration-150 hover:bg-primary-container">
                        <span>Jelajahi Program</span>
                    </a>
                </div>
            </div>

            @if ($heroImage)
                <div class="lg:col-span-6">
                    <img src="{{ $heroImage }}" alt="Gedung Pusat {{ Portal::setting('site_institution') }} dengan suasana kampus modern"
                         class="aspect-[16/10] w-full rounded-lg object-cover shadow-sm">
                </div>
            @endif
        </div>
    </section>

    {{-- Jadwal Tes Terdekat --}}
    <section class="mx-auto max-w-[1240px] px-4 py-10 md:px-8 md:py-16">
        <div class="mb-8 flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
            <div class="flex flex-col gap-2">
                <span class="font-label text-label-md text-secondary-dark">MODUL KHUSUS PENDAFTARAN</span>
                <h2 class="font-headline text-headline-md text-on-surface md:text-headline-lg">Jadwal Tes Bahasa &amp; Tarif Terdekat</h2>
                <p class="max-w-prose font-body text-body-md text-on-surface-muted">
                    Pilih sesi tes yang tersedia, periksa sisa kuota secara langsung, dan bandingkan tarif internal mahasiswa maupun peserta umum.
                </p>
            </div>
            <a href="{{ route('schedules.index') }}"
               class="inline-flex w-fit shrink-0 items-center gap-2 rounded-lg border border-outline-strong bg-surface-card px-5 py-2.5 font-label text-label-lg text-primary transition-colors duration-150 hover:bg-primary-container">
                <span>Lihat Semua Jadwal</span>
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
            </a>
        </div>

        @if ($upcomingTests->isNotEmpty())
            <div class="grid grid-cols-1 items-stretch gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($upcomingTests as $test)
                    <x-schedule-card :test="$test" />
                @endforeach
            </div>
        @else
            <div class="rounded-md border border-dashed border-outline-strong bg-surface-card p-8 text-center font-body text-body-md text-on-surface-muted">
                Belum ada jadwal tes terbuka yang dipublikasikan saat ini.
            </div>
        @endif
    </section>

    {{-- Sambutan & Visi Misi --}}
    <section id="profil" class="border-y border-outline bg-surface-card py-10 md:py-16">
        <div class="mx-auto flex max-w-[1240px] flex-col gap-8 px-4 md:gap-12 md:px-8">
            <div class="grid grid-cols-1 items-center gap-6 rounded-lg border border-outline bg-surface p-5 md:gap-8 md:p-8 lg:grid-cols-12">
                @if ($headPhoto)
                    <div class="flex justify-center lg:col-span-3">
                        <img src="{{ $headPhoto }}" alt="{{ Portal::setting('head_name') }}, {{ Portal::setting('head_title') }}"
                             class="h-32 w-32 rounded-full border-4 border-surface-card object-cover shadow-sm md:h-40 md:w-40 lg:h-48 lg:w-48">
                    </div>
                @endif
                <div class="flex flex-col gap-4 lg:col-span-9">
                    <span class="font-label text-label-md text-secondary-dark">SAMBUTAN KEPALA UNIT BAHASA</span>
                    <blockquote class="text-pretty font-headline text-headline-sm text-on-surface">
                        &ldquo;{{ Portal::setting('head_greeting') }}&rdquo;
                    </blockquote>
                    <div>
                        <p class="font-title text-title-md text-primary">{{ Portal::setting('head_name') }}</p>
                        <p class="font-body text-body-sm text-on-surface-muted">{{ Portal::setting('head_title') }}</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 md:gap-8">
                <div class="flex flex-col gap-4 rounded-md border border-outline bg-surface-card p-6 md:p-8">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-primary-container text-on-primary-container">
                            <span class="material-symbols-outlined text-[22px]" aria-hidden="true">visibility</span>
                        </span>
                        <h3 class="font-headline text-headline-md text-on-surface">Visi Unit Bahasa</h3>
                    </div>
                    <p class="text-pretty font-body text-body-lg text-on-surface-muted">{{ Portal::setting('vision') }}</p>
                </div>

                <div class="flex flex-col gap-4 rounded-md border border-outline bg-surface-card p-6 md:p-8">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-teal-container text-on-teal-container">
                            <span class="material-symbols-outlined text-[22px]" aria-hidden="true">flag</span>
                        </span>
                        <h3 class="font-headline text-headline-md text-on-surface">Misi Strategis</h3>
                    </div>
                    <ul class="flex flex-col gap-2 font-body text-body-md text-on-surface-muted">
                        @foreach ($missions as $mission)
                            <li class="flex items-start gap-2.5">
                                <span class="material-symbols-outlined mt-0.5 shrink-0 text-[18px] text-secondary-dark" aria-hidden="true">check_circle</span>
                                <span>{{ $mission }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- Program Layanan --}}
    <section id="program" class="mx-auto max-w-[1240px] px-4 py-10 md:px-8 md:py-16">
        <div class="mb-8 flex flex-col gap-2">
            <span class="font-label text-label-md text-secondary-dark">LAYANAN AKADEMIK</span>
            <h2 class="font-headline text-headline-md text-on-surface md:text-headline-lg">Program Layanan Bahasa &amp; Dukungan Program Studi</h2>
        </div>

        @if ($programs->isNotEmpty())
            <div class="grid grid-cols-1 items-stretch gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($programs as $program)
                    <article class="flex flex-col justify-between gap-4 rounded-md border border-outline bg-surface-card p-6 transition-colors duration-150 hover:border-outline-strong">
                        <div class="flex flex-col gap-2">
                            <span class="inline-block w-fit rounded-lg px-2.5 py-1 font-label text-label-md {{ $categoryStyles[$loop->index % 3] }}">
                                {{ $program->category }}
                            </span>
                            <h3 class="mt-1 font-title text-title-lg text-on-surface">{{ $program->name }}</h3>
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
        @else
            <div class="rounded-md border border-dashed border-outline-strong bg-surface-card p-8 text-center font-body text-body-md text-on-surface-muted">
                Belum ada program layanan yang dipublikasikan.
            </div>
        @endif
    </section>

    {{-- Berita & Pengumuman Terbaru --}}
    <section class="border-y border-outline bg-surface-card py-10 md:py-16">
        <div class="mx-auto max-w-[1240px] px-4 md:px-8">
            <div class="mb-8 flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                <div class="flex flex-col gap-2">
                    <span class="font-label text-label-md text-secondary-dark">INFORMASI KAMPUS</span>
                    <h2 class="font-headline text-headline-md text-on-surface md:text-headline-lg">Berita &amp; Pengumuman Terbaru</h2>
                </div>
                <a href="{{ route('posts.index') }}" class="inline-flex w-fit items-center gap-1 font-label text-label-lg text-primary hover:underline">
                    <span>Semua Informasi</span>
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            @if ($latestPosts->isNotEmpty())
                <div class="grid grid-cols-1 items-stretch gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($latestPosts as $post)
                        <x-post-card :post="$post" />
                    @endforeach
                </div>
            @else
                <div class="rounded-md border border-dashed border-outline-strong bg-surface p-8 text-center font-body text-body-md text-on-surface-muted">
                    Belum ada berita atau pengumuman yang diterbitkan.
                </div>
            @endif
        </div>
    </section>

    {{-- Fasilitas --}}
    <section id="fasilitas" class="mx-auto max-w-[1240px] px-4 py-10 md:px-8 md:py-16">
        <div class="mb-8 flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
            <div class="flex flex-col gap-2">
                <span class="font-label text-label-md text-secondary-dark">SARANA &amp; PRASARANA</span>
                <h2 class="font-headline text-headline-md text-on-surface md:text-headline-lg">Fasilitas Unit Bahasa</h2>
            </div>
            <a href="{{ route('facilities.index') }}" class="inline-flex w-fit items-center gap-1 font-label text-label-lg text-primary hover:underline">
                <span>Lihat Semua Fasilitas</span>
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
            </a>
        </div>

        @if ($facilities->isNotEmpty())
            <div class="grid grid-cols-1 items-stretch gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($facilities as $facility)
                    @php $image = Portal::mediaUrl($facility->image); @endphp
                    <article class="flex flex-col overflow-hidden rounded-md border border-outline bg-surface-card shadow-sm">
                        @if ($image)
                            <img src="{{ $image }}" alt="{{ $facility->name }}" loading="lazy" class="h-48 w-full object-cover">
                        @else
                            <div class="flex h-48 w-full items-center justify-center bg-primary-container text-primary">
                                <span class="material-symbols-outlined text-[40px]" aria-hidden="true">apartment</span>
                            </div>
                        @endif
                        <div class="flex flex-1 flex-col gap-1 p-6">
                            <h3 class="font-title text-title-lg text-on-surface">{{ $facility->name }}</h3>
                            @if ($facility->capacity)
                                <span class="font-label text-label-md text-secondary-dark tabular-nums">Kapasitas: {{ $facility->capacity }} kursi</span>
                            @endif
                            <p class="mt-1 font-body text-body-md text-on-surface-muted">{{ $facility->description }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="rounded-md border border-dashed border-outline-strong bg-surface-card p-8 text-center font-body text-body-md text-on-surface-muted">
                Belum ada data fasilitas yang dipublikasikan.
            </div>
        @endif
    </section>
@endsection
