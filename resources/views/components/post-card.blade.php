@props(['post'])

@use('App\Support\Portal')

@php
    $url = route('posts.show', $post->slug);
    $thumb = Portal::mediaUrl($post->thumbnail);
    $isAnnouncement = $post->type === 'announcement';
@endphp

<a href="{{ $url }}" class="group flex h-full flex-col overflow-hidden rounded-md border border-outline bg-surface transition-colors duration-150 hover:border-outline-strong">
    @if ($thumb)
        <img src="{{ $thumb }}" alt="{{ $post->title }}" loading="lazy" class="h-44 w-full object-cover">
    @else
        <div class="flex h-44 w-full items-center justify-center bg-primary-container text-primary">
            <span class="material-symbols-outlined text-[40px]" aria-hidden="true">newspaper</span>
        </div>
    @endif

    <div class="flex flex-1 flex-col gap-2 p-6">
        <div class="flex items-center justify-between gap-2">
            <span class="rounded-full px-2.5 py-0.5 font-label text-label-sm {{ $isAnnouncement ? 'bg-amber-container text-on-amber-container' : 'bg-primary-container text-on-primary-container' }}">
                {{ Portal::typeLabel($post->type) }}
            </span>
            <span class="font-body text-body-sm text-on-surface-muted tabular-nums">{{ Portal::dateShort($post->published_at) }}</span>
        </div>
        <h3 class="font-title text-title-md text-on-surface transition-colors duration-150 group-hover:text-primary">{{ $post->title }}</h3>
        @if ($post->excerpt)
            <p class="font-body text-body-sm text-on-surface-muted">{{ $post->excerpt }}</p>
        @endif
        <span class="mt-auto inline-flex items-center gap-1 pt-2 font-label text-label-md text-primary">
            Baca Selengkapnya
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
        </span>
    </div>
</a>
