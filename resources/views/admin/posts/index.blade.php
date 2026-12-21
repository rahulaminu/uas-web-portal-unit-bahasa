@extends('layouts.admin')

@section('title', 'Manajemen Berita & Pengumuman')

@section('content')
    @php
        $q = $filters['q'];
        $type = $filters['type'];
    @endphp

    <form method="GET" action="{{ route('admin.posts.index') }}" class="flex flex-col gap-3 rounded-md border border-outline bg-surface-card p-4 shadow-sm md:flex-row md:flex-wrap md:items-end">
        <label class="flex min-w-0 flex-1 flex-col gap-1.5 md:min-w-[240px]">
            <span class="font-label text-label-md text-on-surface">Cari Informasi</span>
            <span class="relative flex min-w-0 items-center">
                <span class="material-symbols-outlined pointer-events-none absolute left-3 text-[20px] text-on-surface-muted" aria-hidden="true">search</span>
                <input type="search" name="q" value="{{ $q }}" placeholder="Cari judul atau ringkasan..."
                       class="w-full rounded-lg border border-outline-strong bg-surface-card py-2.5 pl-10 pr-3.5 font-body text-body-md text-on-surface placeholder:text-on-surface-muted focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
            </span>
        </label>

        <label class="flex flex-col gap-1.5 md:w-48">
            <span class="font-label text-label-md text-on-surface">Tipe</span>
            <select name="type" class="w-full rounded-lg border border-outline-strong bg-surface-card px-3 py-2.5 font-body text-body-md text-on-surface focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
                <option value="">Semua Tipe</option>
                <option value="news" @selected($type === 'news')>Berita</option>
                <option value="announcement" @selected($type === 'announcement')>Pengumuman</option>
            </select>
        </label>

        <button type="submit" class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-primary px-4 py-2.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary-hover">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">filter_list</span>
            <span>Filter</span>
        </button>

        @if ($q !== '' || $type !== '')
            <a href="{{ route('admin.posts.index') }}" class="inline-flex items-center justify-center rounded-lg border border-outline-strong bg-surface-card px-4 py-2.5 font-label text-label-lg text-primary transition-colors duration-150 hover:bg-primary-container">
                Reset
            </a>
        @endif

        <a href="{{ route('admin.posts.create') }}" class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary-hover md:ml-auto md:w-auto">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">add</span>
            <span>Tambah Informasi</span>
        </a>
    </form>

    <p class="font-body text-body-sm text-on-surface-muted tabular-nums">
        @if ($posts->total() > 0)
            {{ $posts->total() }} berita &amp; pengumuman ditemukan
        @else
            Tidak ada berita atau pengumuman yang sesuai
        @endif
    </p>

    @if ($posts->isNotEmpty())
        <div class="hidden overflow-hidden rounded-md border border-outline bg-surface-card shadow-sm lg:block">
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left">
                    <thead class="border-b border-outline bg-surface">
                        <tr>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-muted">Judul &amp; Tipe</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-muted">Tanggal Terbit</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-muted">Penulis</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-muted">Status</th>
                            <th scope="col" class="px-4 py-3 text-right font-label text-label-md text-on-surface-muted">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline">
                        @foreach ($posts as $post)
                            @php
                                $isLive = $post->is_published && (! $post->published_at || $post->published_at->lte(now()));
                                $statusLabel = $isLive ? 'Terbit' : ($post->is_published ? 'Terjadwal' : 'Draf');
                            @endphp
                            <tr class="hover:bg-surface">
                                <td class="px-4 py-3.5">
                                    <div class="max-w-[420px] break-words font-title text-title-md text-on-surface">{{ $post->title }}</div>
                                    <div class="font-body text-body-sm text-on-surface-muted">{{ \App\Support\Portal::typeLabel($post->type) }}</div>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3.5 font-body text-body-md text-on-surface-muted tabular-nums">
                                    {{ $post->published_at ? \App\Support\Portal::dateShort($post->published_at) : '-' }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-3.5 font-body text-body-md text-on-surface">{{ $post->user?->name ?? '-' }}</td>
                                <td class="whitespace-nowrap px-4 py-3.5">
                                    <span class="rounded-full px-2.5 py-0.5 font-label text-label-md {{ $isLive ? 'bg-teal-container text-on-teal-container' : 'bg-surface-subtle text-on-surface-muted' }}">{{ $statusLabel }}</span>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3.5 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('admin.posts.edit', ['post' => $post]) }}"
                                           class="inline-flex items-center rounded-lg border border-outline-strong bg-surface-card px-3 py-1.5 font-label text-label-md text-primary transition-colors duration-150 hover:bg-primary-container">
                                            Edit
                                        </a>
                                        <x-admin-delete :action="route('admin.posts.destroy', ['post' => $post])" :name="$post->title" />
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 lg:hidden">
            @foreach ($posts as $post)
                @php
                    $isLive = $post->is_published && (! $post->published_at || $post->published_at->lte(now()));
                    $statusLabel = $isLive ? 'Terbit' : ($post->is_published ? 'Terjadwal' : 'Draf');
                @endphp
                <article class="flex flex-col gap-3 rounded-md border border-outline bg-surface-card p-4 shadow-sm">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <h2 class="break-words font-title text-title-md text-on-surface">{{ $post->title }}</h2>
                            <p class="font-body text-body-sm text-on-surface-muted">{{ \App\Support\Portal::typeLabel($post->type) }} &bull; {{ $post->user?->name ?? '-' }}</p>
                        </div>
                        <span class="shrink-0 rounded-full px-2.5 py-0.5 font-label text-label-sm {{ $isLive ? 'bg-teal-container text-on-teal-container' : 'bg-surface-subtle text-on-surface-muted' }}">{{ $statusLabel }}</span>
                    </div>
                    <p class="font-body text-body-sm text-on-surface-muted tabular-nums">{{ $post->published_at ? \App\Support\Portal::dateShort($post->published_at) : 'Belum dijadwalkan' }}</p>
                    <div class="grid grid-cols-2 gap-2">
                        <a href="{{ route('admin.posts.edit', ['post' => $post]) }}"
                           class="inline-flex w-full items-center justify-center rounded-lg border border-outline-strong bg-surface-card px-3 py-1.5 font-label text-label-md text-primary transition-colors duration-150 hover:bg-primary-container">
                            Edit
                        </a>
                        <x-admin-delete :action="route('admin.posts.destroy', ['post' => $post])" :name="$post->title" :full="true" />
                    </div>
                </article>
            @endforeach
        </div>

        <div class="pt-1">
            {{ $posts->links('partials.pagination', ['label' => 'artikel']) }}
        </div>
    @else
        <div class="flex flex-col items-center gap-3 rounded-md border border-dashed border-outline-strong bg-surface-card px-6 py-12 text-center">
            <span class="material-symbols-outlined text-[40px] text-on-surface-muted" aria-hidden="true">article</span>
            <h2 class="font-title text-title-lg text-on-surface">Informasi tidak ditemukan</h2>
            <p class="max-w-md font-body text-body-md text-on-surface-muted">Ubah kata kunci atau tambahkan berita/pengumuman baru.</p>
            <a href="{{ route('admin.posts.create') }}" class="mt-1 inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary-hover">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
                <span>Tambah Informasi</span>
            </a>
        </div>
    @endif
@endsection
