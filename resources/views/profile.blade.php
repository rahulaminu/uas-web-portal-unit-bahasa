@extends('layouts.public')

@section('title', 'Profil')

@use('App\Support\Portal')

@php
    $headPhoto = Portal::mediaUrl(Portal::setting('head_photo'));
    $missions = Portal::lines(Portal::setting('mission'));
    $aboutParagraphs = Portal::paragraphs(Portal::setting('about'));
    $supportParagraphs = Portal::paragraphs(Portal::setting('service_support'));
    $greetingParagraphs = Portal::paragraphs(Portal::setting('head_greeting_full'));
@endphp

@section('meta_description', 'Profil, sejarah, sambutan Kepala Unit, visi, dan misi Unit Bahasa Perguruan Tinggi.')

@section('content')
    <section class="border-b border-outline bg-surface-card">
        <div class="mx-auto flex max-w-[1240px] flex-col gap-2 px-4 py-8 md:px-8 md:py-10">
            <span class="font-label text-label-md text-secondary-dark">PROFIL INSTITUSI</span>
            <h1 class="font-headline text-headline-md text-on-surface md:text-headline-lg">Profil {{ Portal::setting('site_institution') }}</h1>
            <p class="max-w-prose font-body text-body-lg text-on-surface-muted">
                Mengenal lebih dekat Unit Bahasa, komitmen pelayanan, serta arah pengembangan layanan kebahasaan di lingkungan perguruan tinggi.
            </p>
        </div>
    </section>

    <section class="mx-auto flex max-w-[1240px] flex-col gap-8 px-4 py-10 md:px-8 md:py-16">
        <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-12 lg:gap-8">
            <div class="flex flex-col gap-4 rounded-md border border-outline bg-surface-card p-6 shadow-sm md:p-8 lg:col-span-7">
                <span class="font-label text-label-md text-secondary-dark">TENTANG UNIT BAHASA</span>
                <h2 class="font-headline text-headline-sm text-on-surface md:text-headline-md">Sejarah &amp; Peran Unit Bahasa</h2>
                @foreach ($aboutParagraphs as $paragraph)
                    <p class="text-pretty font-body text-body-md text-on-surface-muted">{{ $paragraph }}</p>
                @endforeach
            </div>

            <div class="flex flex-col gap-4 rounded-md border border-outline bg-surface p-6 shadow-sm md:p-8 lg:col-span-5">
                @if ($headPhoto)
                    <img src="{{ $headPhoto }}" alt="{{ Portal::setting('head_name') }}, {{ Portal::setting('head_title') }}"
                         class="h-32 w-32 rounded-full border-4 border-surface-card object-cover shadow-sm md:h-40 md:w-40">
                @endif
                <span class="font-label text-label-md text-secondary-dark">SAMBUTAN KEPALA UNIT BAHASA</span>
                @foreach ($greetingParagraphs as $paragraph)
                    <p class="text-pretty font-body text-body-md text-on-surface-muted">{{ $paragraph }}</p>
                @endforeach
                <div class="border-t border-outline pt-3">
                    <p class="font-title text-title-md text-primary">{{ Portal::setting('head_name') }}</p>
                    <p class="font-body text-body-sm text-on-surface-muted">{{ Portal::setting('head_title') }}</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 items-stretch gap-6 md:grid-cols-2 md:gap-8">
            <div class="flex flex-col gap-4 rounded-md border border-outline bg-surface-card p-6 shadow-sm md:p-8">
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-primary-container text-on-primary-container">
                        <span class="material-symbols-outlined text-[22px]" aria-hidden="true">visibility</span>
                    </span>
                    <h2 class="font-headline text-headline-md text-on-surface">Visi</h2>
                </div>
                <p class="text-pretty font-body text-body-lg text-on-surface-muted">{{ Portal::setting('vision') }}</p>
            </div>

            <div class="flex flex-col gap-4 rounded-md border border-outline bg-surface-card p-6 shadow-sm md:p-8">
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-teal-container text-on-teal-container">
                        <span class="material-symbols-outlined text-[22px]" aria-hidden="true">flag</span>
                    </span>
                    <h2 class="font-headline text-headline-md text-on-surface">Misi</h2>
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

        <div class="flex flex-col gap-4 rounded-md border border-outline bg-surface-card p-6 shadow-sm md:p-8">
            <span class="font-label text-label-md text-secondary-dark">LAYANAN PENDUKUNG</span>
            <h2 class="font-headline text-headline-sm text-on-surface md:text-headline-md">Dukungan untuk Program Studi &amp; Sivitas Akademika</h2>
            @foreach ($supportParagraphs as $paragraph)
                <p class="text-pretty font-body text-body-md text-on-surface-muted">{{ $paragraph }}</p>
            @endforeach

            <dl class="grid grid-cols-1 gap-4 border-t border-outline pt-5 sm:grid-cols-2">
                <div class="rounded-lg border border-outline bg-surface p-4">
                    <dt class="font-label text-label-md text-on-surface-muted">Jam Operasional Layanan</dt>
                    <dd class="mt-1 font-title text-title-md text-on-surface tabular-nums">{{ Portal::setting('office_hours') }}</dd>
                </div>
                <div class="rounded-lg border border-outline bg-surface p-4">
                    <dt class="font-label text-label-md text-on-surface-muted">Lokasi Layanan</dt>
                    <dd class="mt-1 font-body text-body-md text-on-surface">{{ Portal::setting('address') }}</dd>
                </div>
            </dl>

            <div class="flex flex-col gap-3 pt-2 sm:flex-row">
                <a href="{{ route('schedules.index') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-5 py-2.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary-hover">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">calendar_month</span>
                    <span>Lihat Jadwal Tes &amp; Tarif</span>
                </a>
                <a href="{{ route('programs.index') }}"
                   class="inline-flex items-center justify-center rounded-lg border border-outline-strong bg-surface-card px-5 py-2.5 font-label text-label-lg text-primary transition-colors duration-150 hover:bg-primary-container">
                    Jelajahi Program Layanan
                </a>
            </div>
        </div>
    </section>
@endsection
