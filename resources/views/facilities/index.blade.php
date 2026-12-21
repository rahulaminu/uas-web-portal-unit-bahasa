@extends('layouts.public')

@section('title', 'Fasilitas')

@use('App\Support\Portal')

@section('meta_description', 'Fasilitas Unit Bahasa Perguruan Tinggi: laboratorium bahasa, ruang tes CBT, self-access center, dan ruang pendukung layanan kebahasaan.')

@section('content')
    <section class="border-b border-outline bg-surface-card">
        <div class="mx-auto flex max-w-[1240px] flex-col gap-2 px-4 py-8 md:px-8 md:py-10">
            <span class="font-label text-label-md text-secondary-dark">SARANA &amp; PRASARANA</span>
            <h1 class="font-headline text-headline-md text-on-surface md:text-headline-lg">Fasilitas Unit Bahasa</h1>
            <p class="max-w-prose font-body text-body-lg text-on-surface-muted">
                Ruang dan perangkat pendukung yang digunakan untuk pelaksanaan tes, pelatihan bahasa, serta kegiatan belajar mandiri sivitas akademika.
            </p>
        </div>
    </section>

    <section class="mx-auto flex max-w-[1240px] flex-col gap-6 px-4 py-8 md:px-8 md:py-10">
        <div class="flex flex-col gap-4 rounded-md border border-outline bg-surface-card p-4 sm:flex-row sm:items-end sm:justify-between">
            <p class="font-body text-body-sm text-on-surface-muted tabular-nums">
                @if ($facilities->total() > 0)
                    {{ $facilities->total() }} fasilitas ditemukan
                @else
                    Tidak ada fasilitas yang sesuai
                @endif
            </p>
            <form method="GET" action="{{ route('facilities.index') }}" class="flex w-full flex-col gap-2 sm:w-auto sm:flex-row">
                <label class="relative flex flex-1 items-center sm:w-72">
                    <span class="sr-only">Cari fasilitas</span>
                    <span class="material-symbols-outlined pointer-events-none absolute left-3 text-[20px] text-on-surface-muted" aria-hidden="true">search</span>
                    <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama fasilitas..."
                           class="w-full rounded-lg border border-outline-strong bg-surface-card py-2.5 pl-10 pr-3.5 font-body text-body-md text-on-surface placeholder:text-on-surface-muted focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
                </label>
                <button type="submit"
                        class="inline-flex items-center justify-center rounded-lg bg-primary px-4 py-2.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary-hover">
                    Cari
                </button>
                @if ($q !== '')
                    <a href="{{ route('facilities.index') }}"
                       class="inline-flex items-center justify-center rounded-lg border border-outline-strong bg-surface-card px-4 py-2.5 font-label text-label-lg text-primary transition-colors duration-150 hover:bg-primary-container">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        @if ($facilities->isNotEmpty())
            <div class="grid grid-cols-1 items-stretch gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($facilities as $facility)
                    @php $image = Portal::mediaUrl($facility->image); @endphp
                    <article class="flex flex-col overflow-hidden rounded-md border border-outline bg-surface-card shadow-sm transition-colors duration-150 hover:border-outline-strong">
                        @if ($image)
                            <img src="{{ $image }}" alt="{{ $facility->name }}" loading="lazy" class="h-48 w-full object-cover">
                        @else
                            <div class="flex h-48 w-full items-center justify-center bg-primary-container text-primary">
                                <span class="material-symbols-outlined text-[40px]" aria-hidden="true">apartment</span>
                            </div>
                        @endif
                        <div class="flex flex-1 flex-col gap-1 p-6">
                            <h2 class="font-title text-title-lg text-on-surface">{{ $facility->name }}</h2>
                            <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                                @if ($facility->location)
                                    <span class="inline-flex items-center gap-1 font-body text-body-sm text-on-surface-muted">
                                        <span class="material-symbols-outlined text-[16px] text-primary" aria-hidden="true">location_on</span>
                                        {{ $facility->location }}
                                    </span>
                                @endif
                                @if ($facility->capacity)
                                    <span class="font-label text-label-md text-secondary-dark tabular-nums">Kapasitas: {{ $facility->capacity }} kursi</span>
                                @endif
                            </div>
                            <p class="mt-2 font-body text-body-md text-on-surface-muted">{{ $facility->description }}</p>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="pt-2">
                {{ $facilities->links('partials.pagination', ['label' => 'fasilitas']) }}
            </div>
        @else
            <div class="flex flex-col items-center gap-3 rounded-md border border-dashed border-outline-strong bg-surface-card px-6 py-12 text-center">
                <span class="material-symbols-outlined text-[40px] text-on-surface-muted" aria-hidden="true">apartment</span>
                <h2 class="font-title text-title-lg text-on-surface">Fasilitas tidak ditemukan</h2>
                <p class="max-w-md font-body text-body-md text-on-surface-muted">Coba gunakan kata kunci lain untuk menemukan fasilitas yang sesuai.</p>
                <a href="{{ route('facilities.index') }}"
                   class="mt-1 inline-flex items-center justify-center rounded-lg bg-primary px-4 py-2.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary-hover">
                    Lihat Semua Fasilitas
                </a>
            </div>
        @endif
    </section>
@endsection
