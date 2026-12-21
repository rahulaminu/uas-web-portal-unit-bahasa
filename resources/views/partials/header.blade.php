@php
    $navItems = [
        ['label' => 'Beranda', 'url' => route('home'), 'active' => request()->routeIs('home')],
        ['label' => 'Profil', 'url' => route('profile'), 'active' => request()->routeIs('profile')],
        ['label' => 'Program', 'url' => route('programs.index'), 'active' => request()->routeIs('programs.*')],
        ['label' => 'Fasilitas', 'url' => route('facilities.index'), 'active' => request()->routeIs('facilities.*')],
        ['label' => 'Jadwal Tes & Tarif', 'url' => route('schedules.index'), 'active' => request()->routeIs('schedules.*')],
        ['label' => 'Informasi', 'url' => route('posts.index'), 'active' => request()->routeIs('posts.*')],
    ];
@endphp

<header x-data="{ open: false }" @keydown.escape.window="open = false" class="sticky top-0 z-40 border-b border-outline bg-surface-card">
    <div class="mx-auto flex h-[72px] max-w-[1240px] items-center justify-between gap-4 px-4 md:px-8">
        <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-3" aria-label="Beranda {{ \App\Support\Portal::setting('site_institution', 'Unit Bahasa Perguruan Tinggi') }}">
            <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-primary text-on-primary">
                <span class="material-symbols-outlined text-[22px]" aria-hidden="true">school</span>
            </span>
            <span class="flex flex-col">
                <span class="font-headline text-title-md leading-tight text-primary">{{ \App\Support\Portal::setting('site_name', 'Unit Bahasa') }}</span>
                <span class="font-body text-label-md leading-tight text-on-surface-muted">{{ \App\Support\Portal::setting('site_tagline', 'Perguruan Tinggi') }}</span>
            </span>
        </a>

        <nav aria-label="Navigasi Utama" class="hidden items-center gap-5 lg:flex xl:gap-6">
            @foreach ($navItems as $item)
                <a href="{{ $item['url'] }}"
                   @if ($item['active']) aria-current="page" @endif
                   class="whitespace-nowrap border-b-2 py-1 font-label text-label-lg transition-colors duration-150 {{ $item['active'] ? 'border-primary text-primary' : 'border-transparent text-on-surface-muted hover:text-primary' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="flex shrink-0 items-center gap-2">
            <a href="{{ route('admin.dashboard') }}"
               class="hidden items-center justify-center gap-2 rounded-lg border border-outline-strong bg-surface-card px-4 py-2 font-label text-label-lg text-primary transition-colors duration-150 hover:bg-primary-container lg:inline-flex">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">admin_panel_settings</span>
                <span>Masuk Admin</span>
            </a>
            <button type="button"
                    @click="open = !open"
                    :aria-expanded="open.toString()"
                    aria-controls="mobile-menu"
                    aria-label="Buka menu navigasi"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-outline-strong text-primary transition-colors duration-150 hover:bg-primary-container lg:hidden">
                <span class="material-symbols-outlined text-[24px]" aria-hidden="true" x-text="open ? 'close' : 'menu'">menu</span>
            </button>
        </div>
    </div>

    <div id="mobile-menu" x-show="open" x-cloak x-transition.origin.top class="border-t border-outline bg-surface-card lg:hidden">
        <nav aria-label="Navigasi Mobile" class="mx-auto flex max-w-[1240px] flex-col gap-1 px-4 py-3 md:px-8">
            @foreach ($navItems as $item)
                <a href="{{ $item['url'] }}"
                   @click="open = false"
                   @if ($item['active']) aria-current="page" @endif
                   class="rounded-lg px-3 py-2.5 font-label text-label-lg transition-colors duration-150 {{ $item['active'] ? 'bg-primary-container text-primary' : 'text-on-surface-muted hover:bg-surface hover:text-primary' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
            <a href="{{ route('admin.dashboard') }}" @click="open = false"
               class="mt-2 inline-flex items-center justify-center gap-2 rounded-lg border border-outline-strong px-4 py-2.5 font-label text-label-lg text-primary hover:bg-primary-container">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">admin_panel_settings</span>
                <span>Masuk Admin</span>
            </a>
        </nav>
    </div>
</header>
