@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    @php
        $user = auth()->user();
        $cards = [
            [
                'label' => 'Jadwal Tes Terbit',
                'value' => $stats['tests_published'],
                'note' => $stats['tests_open'].' sesi berstatus buka',
                'icon' => 'calendar_month',
                'url' => route('admin.schedules.index'),
                'valueClass' => 'text-primary',
            ],
            [
                'label' => 'Berita & Pengumuman Terbit',
                'value' => $stats['posts_published'],
                'note' => 'Tampil di portal publik',
                'icon' => 'newspaper',
                'url' => route('admin.posts.index'),
                'valueClass' => 'text-secondary-dark',
            ],
            [
                'label' => 'Program Layanan Aktif',
                'value' => $stats['programs_active'],
                'note' => 'Dukungan program studi & umum',
                'icon' => 'menu_book',
                'url' => route('admin.programs.index'),
                'valueClass' => 'text-on-surface',
            ],
            [
                'label' => 'Fasilitas Aktif',
                'value' => $stats['facilities_active'],
                'note' => 'Sarana dan ruang layanan',
                'icon' => 'meeting_room',
                'url' => route('admin.facilities.index'),
                'valueClass' => 'text-on-surface',
            ],
        ];

        if ($stats['users'] !== null) {
            $cards[] = [
                'label' => 'Total Pengguna',
                'value' => $stats['users'],
                'note' => 'Akun admin & editor',
                'icon' => 'manage_accounts',
                'url' => route('admin.users.index'),
                'valueClass' => 'text-primary',
            ];
        }
    @endphp

    <section class="flex flex-col gap-2">
        <span class="font-label text-label-md text-secondary-dark">RINGKASAN PORTAL</span>
        <h2 class="font-headline text-headline-sm text-on-surface md:text-headline-md">Selamat datang, {{ $user->name }}</h2>
        <p class="max-w-prose font-body text-body-md text-on-surface-muted">
            Kelola jadwal tes bahasa, informasi tarif, berita, program, dan fasilitas portal Unit Bahasa dari panel ini.
        </p>
    </section>

    <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @foreach ($cards as $card)
            <a href="{{ $card['url'] }}" class="flex flex-col gap-1 rounded-md border border-outline bg-surface-card p-5 shadow-sm transition-colors duration-150 hover:border-outline-strong md:p-6">
                <div class="flex items-start justify-between gap-3">
                    <span class="font-label text-label-md text-on-surface-muted">{{ $card['label'] }}</span>
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-primary-container text-primary">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">{{ $card['icon'] }}</span>
                    </span>
                </div>
                <span class="font-headline text-headline-lg tabular-nums {{ $card['valueClass'] }}">{{ $card['value'] }}</span>
                <span class="font-body text-body-sm text-on-surface-muted">{{ $card['note'] }}</span>
            </a>
        @endforeach
    </section>

    <section class="flex flex-col gap-4 rounded-md border border-outline bg-surface-card p-5 shadow-sm md:p-6">
        <div>
            <h2 class="font-title text-title-lg text-on-surface">Akses Cepat</h2>
            <p class="font-body text-body-sm text-on-surface-muted">Pilih modul yang ingin dikelola sesuai hak akses role Anda.</p>
        </div>
        <div class="flex flex-wrap gap-2.5">
            <a href="{{ route('admin.schedules.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-primary px-4 py-2.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary-hover">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
                <span>Tambah Jadwal Tes</span>
            </a>
            <a href="{{ route('admin.posts.create') }}" class="inline-flex items-center gap-2 rounded-lg border border-outline-strong bg-surface-card px-4 py-2.5 font-label text-label-lg text-primary transition-colors duration-150 hover:bg-primary-container">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
                <span>Tambah Informasi</span>
            </a>
            <a href="{{ route('admin.programs.create') }}" class="inline-flex items-center gap-2 rounded-lg border border-outline-strong bg-surface-card px-4 py-2.5 font-label text-label-lg text-primary transition-colors duration-150 hover:bg-primary-container">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
                <span>Tambah Program</span>
            </a>
            <a href="{{ route('admin.facilities.create') }}" class="inline-flex items-center gap-2 rounded-lg border border-outline-strong bg-surface-card px-4 py-2.5 font-label text-label-lg text-primary transition-colors duration-150 hover:bg-primary-container">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
                <span>Tambah Fasilitas</span>
            </a>
            @if ($user->isAdmin())
                <a href="{{ route('admin.settings.edit') }}" class="inline-flex items-center gap-2 rounded-lg border border-outline-strong bg-surface-card px-4 py-2.5 font-label text-label-lg text-primary transition-colors duration-150 hover:bg-primary-container">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">settings</span>
                    <span>Pengaturan Situs</span>
                </a>
                <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-2 rounded-lg border border-outline-strong bg-surface-card px-4 py-2.5 font-label text-label-lg text-primary transition-colors duration-150 hover:bg-primary-container">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">manage_accounts</span>
                    <span>Manajemen Pengguna</span>
                </a>
            @endif
        </div>
    </section>
@endsection
