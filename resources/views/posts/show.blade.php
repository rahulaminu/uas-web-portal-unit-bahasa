@extends('layouts.public')

@section('title', $post->title)

@use('App\Support\Portal')

@php
    $thumb = Portal::mediaUrl($post->thumbnail);
    $isAnnouncement = $post->type === 'announcement';
    $paragraphs = Portal::paragraphs($post->content);
    $author = $post->user?->name ?? 'Tim Unit Bahasa';
@endphp

@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($post->excerpt ?? $post->content), 150))

@section('content')
    <section class="border-b border-outline bg-surface-card">
        <div class="mx-auto flex max-w-[880px] flex-col gap-4 px-4 py-8 md:px-8 md:py-10">
            <nav aria-label="Breadcrumb">
                <ol class="flex flex-wrap items-center gap-1.5 font-body text-body-sm text-on-surface-muted">
                    <li><a href="{{ route('home') }}" class="transition-colors duration-150 hover:text-primary">Beranda</a></li>
                    <li aria-hidden="true"><span class="material-symbols-outlined text-[16px]">chevron_right</span></li>
                    <li><a href="{{ route('posts.index') }}" class="transition-colors duration-150 hover:text-primary">Informasi</a></li>
                    <li aria-hidden="true"><span class="material-symbols-outlined text-[16px]">chevron_right</span></li>
                    <li aria-current="page" class="break-words font-label text-label-md text-on-surface">{{ \Illuminate\Support\Str::limit($post->title, 60) }}</li>
                </ol>
            </nav>

            <span class="w-fit rounded-full px-2.5 py-0.5 font-label text-label-sm {{ $isAnnouncement ? 'bg-amber-container text-on-amber-container' : 'bg-primary-container text-on-primary-container' }}">
                {{ Portal::typeLabel($post->type) }}
            </span>

            <h1 class="text-balance font-headline text-headline-md text-on-surface md:text-headline-lg">{{ $post->title }}</h1>

            <p class="font-body text-body-sm text-on-surface-muted tabular-nums">
                Diterbitkan: {{ Portal::dateLong($post->published_at) }} &bull; Oleh {{ $author }}
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-[880px] px-4 py-8 md:px-8 md:py-10">
        <article class="flex flex-col gap-6">
            @if ($thumb)
                <img src="{{ $thumb }}" alt="{{ $post->title }}" class="aspect-[16/9] w-full rounded-lg border border-outline object-cover shadow-sm">
            @endif

            <div class="flex flex-col gap-4 rounded-md border border-outline bg-surface-card p-5 shadow-sm md:p-8">
                @if ($post->excerpt)
                    <p class="border-l-4 border-primary pl-4 font-body text-body-lg text-on-surface">{{ $post->excerpt }}</p>
                @endif

                @foreach ($paragraphs as $paragraph)
                    <p class="text-pretty font-body text-body-lg text-on-surface-muted">{{ $paragraph }}</p>
                @endforeach
            </div>

            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <a href="{{ route('posts.index') }}"
                   class="inline-flex w-fit items-center gap-2 rounded-lg border border-outline-strong bg-surface-card px-4 py-2 font-label text-label-lg text-primary transition-colors duration-150 hover:bg-primary-container">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                    <span>Kembali ke Daftar Informasi</span>
                </a>
                <a href="{{ route('schedules.index') }}"
                   class="inline-flex w-fit items-center gap-2 rounded-lg bg-primary px-4 py-2 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary-hover">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">calendar_month</span>
                    <span>Lihat Jadwal Tes &amp; Tarif</span>
                </a>
            </div>
        </article>
    </section>
@endsection
