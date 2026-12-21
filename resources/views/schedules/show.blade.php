@extends('layouts.public')

@section('title', $test->title)

@use('App\Support\Portal')

@php
    $requirements = Portal::lines($test->requirements);
    $descriptionParagraphs = Portal::paragraphs($test->description);
    $statusStyles = [
        'open' => 'bg-teal-container text-on-teal-container',
        'full' => 'bg-amber-container text-on-amber-container',
        'closed' => 'bg-surface-subtle text-on-surface-muted',
    ];
    $statusPill = $statusStyles[$test->status] ?? 'bg-surface-subtle text-on-surface-muted';
@endphp

@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($test->description), 150))

@section('content')
    <section class="border-b border-outline bg-surface-card">
        <div class="mx-auto flex max-w-[1240px] flex-col gap-4 px-4 py-6 md:px-8 md:py-8">
            <nav aria-label="Breadcrumb">
                <ol class="flex flex-wrap items-center gap-1.5 font-body text-body-sm text-on-surface-muted">
                    <li><a href="{{ route('home') }}" class="transition-colors duration-150 hover:text-primary">Beranda</a></li>
                    <li aria-hidden="true"><span class="material-symbols-outlined text-[16px]">chevron_right</span></li>
                    <li><a href="{{ route('schedules.index') }}" class="transition-colors duration-150 hover:text-primary">Jadwal Tes &amp; Tarif</a></li>
                    <li aria-hidden="true"><span class="material-symbols-outlined text-[16px]">chevron_right</span></li>
                    <li aria-current="page" class="break-words font-label text-label-md text-on-surface">{{ $test->title }}</li>
                </ol>
            </nav>

            <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                <div class="flex flex-col gap-2">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="rounded-lg bg-primary-container px-2.5 py-1 font-label text-label-md text-on-primary-container">{{ $test->test_type }}</span>
                        <span class="rounded-full px-2.5 py-1 font-label text-label-md {{ $statusPill }}">Pendaftaran {{ Portal::statusLabel($test->status) }}</span>
                    </div>
                    <h1 class="font-headline text-headline-md text-on-surface md:text-headline-lg">{{ $test->title }}</h1>
                    <p class="font-body text-body-md text-on-surface-muted tabular-nums">{{ Portal::dateLong($test->schedule_date) }} &bull; {{ Portal::timeRange($test) }}</p>
                </div>

                <a href="{{ route('schedules.index') }}"
                   class="inline-flex w-fit shrink-0 items-center gap-2 rounded-lg border border-outline-strong bg-surface-card px-4 py-2 font-label text-label-lg text-primary transition-colors duration-150 hover:bg-primary-container">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                    <span>Kembali ke Daftar Jadwal</span>
                </a>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-[1240px] px-4 py-8 md:px-8 md:py-10">
        <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-12 lg:gap-8">
            <div class="flex flex-col gap-6 lg:col-span-7">
                {{-- Rincian Pelaksanaan --}}
                <div class="flex flex-col gap-4 rounded-md border border-outline bg-surface-card p-5 shadow-sm md:p-8">
                    <h2 class="font-headline text-headline-sm text-on-surface">Rincian Pelaksanaan Tes</h2>
                    <dl class="grid grid-cols-1 gap-4 pt-1 sm:grid-cols-2">
                        <div class="flex items-start gap-3 rounded-lg border border-outline bg-surface p-4">
                            <span class="material-symbols-outlined text-[22px] text-primary" aria-hidden="true">event</span>
                            <div class="min-w-0">
                                <dt class="block font-label text-label-md text-on-surface-muted">Tanggal Pelaksanaan</dt>
                                <dd class="font-title text-title-md text-on-surface tabular-nums">{{ Portal::dateLong($test->schedule_date) }}</dd>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 rounded-lg border border-outline bg-surface p-4">
                            <span class="material-symbols-outlined text-[22px] text-primary" aria-hidden="true">schedule</span>
                            <div class="min-w-0">
                                <dt class="block font-label text-label-md text-on-surface-muted">Waktu Ujian</dt>
                                <dd class="font-title text-title-md text-on-surface tabular-nums">{{ Portal::timeRange($test) }}</dd>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 rounded-lg border border-outline bg-surface p-4">
                            <span class="material-symbols-outlined text-[22px] text-primary" aria-hidden="true">{{ Portal::modeIcon($test->mode) }}</span>
                            <div class="min-w-0">
                                <dt class="block font-label text-label-md text-on-surface-muted">Mode &amp; Lokasi</dt>
                                <dd class="font-title text-title-md text-on-surface">{{ Portal::modeLabel($test->mode) }} — {{ $test->location }}</dd>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 rounded-lg border border-outline bg-surface p-4">
                            <span class="material-symbols-outlined text-[22px] text-primary" aria-hidden="true">group</span>
                            <div class="min-w-0">
                                <dt class="block font-label text-label-md text-on-surface-muted">Ketersediaan Kuota</dt>
                                <dd class="font-title text-title-md text-secondary-dark tabular-nums">{{ $test->remaining_quota }} dari {{ $test->quota }} kursi tersedia</dd>
                            </div>
                        </div>
                    </dl>
                </div>

                {{-- Deskripsi Lengkap --}}
                <div class="flex flex-col gap-4 rounded-md border border-outline bg-surface-card p-5 shadow-sm md:p-8">
                    <h2 class="font-headline text-headline-sm text-on-surface">Deskripsi Lengkap</h2>
                    @foreach ($descriptionParagraphs as $paragraph)
                        <p class="text-pretty font-body text-body-md text-on-surface-muted">{{ $paragraph }}</p>
                    @endforeach
                </div>

                {{-- Syarat & Pembayaran --}}
                <div class="grid grid-cols-1 gap-6 rounded-md border border-outline bg-surface-card p-5 shadow-sm sm:grid-cols-2 md:p-8">
                    @if (count($requirements) > 0)
                        <div class="flex flex-col gap-3">
                            <h2 class="font-title text-title-lg text-on-surface">Syarat Peserta</h2>
                            <ul class="flex flex-col gap-2 font-body text-body-md text-on-surface-muted">
                                @foreach ($requirements as $requirement)
                                    <li class="flex items-start gap-2">
                                        <span class="material-symbols-outlined mt-0.5 shrink-0 text-[18px] text-secondary-dark" aria-hidden="true">check_circle</span>
                                        <span>{{ $requirement }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if (count($paymentTerms) > 0)
                        <div class="flex flex-col gap-3">
                            <h2 class="font-title text-title-lg text-on-surface">Ketentuan Pembayaran</h2>
                            <ul class="flex flex-col gap-2 font-body text-body-md text-on-surface-muted">
                                @foreach ($paymentTerms as $term)
                                    <li class="flex items-start gap-2">
                                        <span class="material-symbols-outlined mt-0.5 shrink-0 text-[18px] text-primary" aria-hidden="true">info</span>
                                        <span>{{ $term }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Kartu Tarif & CTA --}}
            <aside class="lg:sticky lg:top-24 lg:col-span-5">
                <div class="flex flex-col gap-6 rounded-md border border-outline bg-surface-card p-5 shadow-sm md:p-8">
                    <div>
                        <span class="font-label text-label-md text-secondary-dark">INFORMASI TARIF RESMI</span>
                        <h2 class="mt-1 font-headline text-headline-sm text-on-surface">Perbandingan Kategori Tarif</h2>
                    </div>

                    <div class="flex flex-col gap-2 rounded-md border border-outline bg-primary-container p-6">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="font-title text-title-md text-on-primary-container">Tarif Internal</span>
                            <span class="rounded-full border border-outline-strong bg-surface-card px-2.5 py-0.5 font-label text-label-sm text-primary">Mahasiswa / Dosen</span>
                        </div>
                        <p class="font-display text-headline-lg text-primary tabular-nums">{{ Portal::rupiah($test->fee_internal) }}</p>
                        <p class="font-body text-body-sm text-on-primary-container">{{ Portal::setting('internal_fee_note') }}</p>
                    </div>

                    <div class="flex flex-col gap-2 rounded-md border border-outline bg-surface p-6">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="font-title text-title-md text-on-surface">Tarif Eksternal</span>
                            <span class="rounded-full bg-surface-subtle px-2.5 py-0.5 font-label text-label-sm text-on-surface-muted">Peserta Umum</span>
                        </div>
                        <p class="font-display text-headline-lg text-on-surface tabular-nums">{{ Portal::rupiah($test->fee_external) }}</p>
                        <p class="font-body text-body-sm text-on-surface-muted">{{ Portal::setting('external_fee_note') }}</p>
                    </div>

                    @if ($test->status === 'open')
                        @if ($test->registration_link)
                            <a href="{{ $test->registration_link }}" target="_blank" rel="noopener noreferrer"
                               class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-primary px-6 py-3.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary-hover">
                                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">how_to_reg</span>
                                <span>Daftar Sekarang</span>
                            </a>
                        @else
                            <div x-data="{ notice: false }" class="flex flex-col gap-4">
                                <button type="button" @click="notice = true"
                                        class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-primary px-6 py-3.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary-hover">
                                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">how_to_reg</span>
                                    <span>Daftar Sekarang</span>
                                </button>
                                <div x-show="notice" x-cloak x-transition aria-live="polite"
                                     class="rounded-lg bg-teal-container p-4 font-body text-body-sm text-on-teal-container">
                                    Formulir pendaftaran peserta telah dibuka. Siapkan KTM/KTP Anda dan hubungi loket Unit Bahasa untuk melanjutkan verifikasi kode Virtual Account.
                                </div>
                            </div>
                        @endif
                    @else
                        <button type="button" disabled
                                class="inline-flex w-full cursor-not-allowed items-center justify-center gap-2 rounded-lg border border-outline bg-surface-subtle px-6 py-3.5 font-label text-label-lg text-on-surface-muted">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">block</span>
                            <span>Pendaftaran {{ Portal::statusLabel($test->status) }}</span>
                        </button>
                        <p class="font-body text-body-sm text-on-surface-muted">
                            @if ($test->status === 'full')
                                Kuota peserta untuk jadwal ini telah penuh. Silakan pilih jadwal lain yang masih berstatus buka.
                            @else
                                Pendaftaran untuk jadwal ini telah ditutup. Silakan pilih jadwal lain yang masih berstatus buka.
                            @endif
                        </p>
                    @endif
                </div>
            </aside>
        </div>
    </section>
@endsection
