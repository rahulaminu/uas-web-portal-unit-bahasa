@extends('layouts.public')

@section('title', $program->name)

@use('App\Support\Portal')

@php
    $thumb = Portal::mediaUrl($program->thumbnail);
    $paragraphs = Portal::paragraphs($program->description);
@endphp

@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($program->summary ?? $program->description), 150))

@section('content')
    <section class="border-b border-outline bg-surface-card">
        <div class="mx-auto flex max-w-[1240px] flex-col gap-4 px-4 py-6 md:px-8 md:py-8">
            <nav aria-label="Breadcrumb">
                <ol class="flex flex-wrap items-center gap-1.5 font-body text-body-sm text-on-surface-muted">
                    <li><a href="{{ route('home') }}" class="transition-colors duration-150 hover:text-primary">Beranda</a></li>
                    <li aria-hidden="true"><span class="material-symbols-outlined text-[16px]">chevron_right</span></li>
                    <li><a href="{{ route('programs.index') }}" class="transition-colors duration-150 hover:text-primary">Program</a></li>
                    <li aria-hidden="true"><span class="material-symbols-outlined text-[16px]">chevron_right</span></li>
                    <li aria-current="page" class="break-words font-label text-label-md text-on-surface">{{ $program->name }}</li>
                </ol>
            </nav>

            <div class="flex flex-col gap-2">
                <span class="w-fit rounded-lg bg-primary-container px-2.5 py-1 font-label text-label-md text-on-primary-container">{{ $program->category }}</span>
                <h1 class="text-balance font-headline text-headline-md text-on-surface md:text-headline-lg">{{ $program->name }}</h1>
                @if ($program->summary)
                    <p class="max-w-prose font-body text-body-lg text-on-surface-muted">{{ $program->summary }}</p>
                @endif
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-[1240px] px-4 py-8 md:px-8 md:py-10">
        <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-12 lg:gap-8">
            <div class="flex flex-col gap-6 lg:col-span-7">
                @if ($thumb)
                    <img src="{{ $thumb }}" alt="{{ $program->name }}" class="aspect-[16/9] w-full rounded-md border border-outline object-cover shadow-sm">
                @endif

                <div class="flex flex-col gap-4 rounded-md border border-outline bg-surface-card p-5 shadow-sm md:p-8">
                    <h2 class="font-headline text-headline-sm text-on-surface">Deskripsi Program</h2>
                    @foreach ($paragraphs as $paragraph)
                        <p class="text-pretty font-body text-body-md text-on-surface-muted">{{ $paragraph }}</p>
                    @endforeach
                </div>
            </div>

            <aside class="flex flex-col gap-4 rounded-md border border-outline bg-surface-card p-5 shadow-sm md:p-8 lg:col-span-5">
                <span class="font-label text-label-md text-secondary-dark">INFORMASI PROGRAM</span>
                <dl class="flex flex-col gap-3">
                    <div class="rounded-lg border border-outline bg-surface p-4">
                        <dt class="font-label text-label-md text-on-surface-muted">Kategori Layanan</dt>
                        <dd class="mt-1 font-title text-title-md text-on-surface">{{ $program->category }}</dd>
                    </div>
                    @if ($program->target_audience)
                        <div class="rounded-lg border border-outline bg-surface p-4">
                            <dt class="font-label text-label-md text-on-surface-muted">Target Peserta</dt>
                            <dd class="mt-1 font-title text-title-md text-on-surface">{{ $program->target_audience }}</dd>
                        </div>
                    @endif
                </dl>

                <a href="{{ route('schedules.index') }}"
                   class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-primary px-5 py-3 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary-hover">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">calendar_month</span>
                    <span>Lihat Jadwal Tes &amp; Tarif</span>
                </a>
                <a href="{{ route('programs.index') }}"
                   class="inline-flex w-full items-center justify-center gap-2 rounded-lg border border-outline-strong bg-surface-card px-5 py-3 font-label text-label-lg text-primary transition-colors duration-150 hover:bg-primary-container">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                    <span>Kembali ke Daftar Program</span>
                </a>
            </aside>
        </div>
    </section>
@endsection
