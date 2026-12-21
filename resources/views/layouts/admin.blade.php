<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0F294A">
    <title>@yield('title', 'Dashboard') — Panel Admin {{ \App\Support\Portal::setting('site_name', 'Unit Bahasa') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=block" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-surface font-body text-on-surface antialiased">
    @php
        $currentUser = auth()->user();
        $menuItems = [
            ['label' => 'Dashboard', 'url' => route('admin.dashboard'), 'icon' => 'dashboard', 'active' => request()->routeIs('admin.dashboard')],
            ['label' => 'Jadwal Tes & Tarif', 'url' => route('admin.schedules.index'), 'icon' => 'calendar_month', 'active' => request()->routeIs('admin.schedules.*')],
            ['label' => 'Berita & Pengumuman', 'url' => route('admin.posts.index'), 'icon' => 'newspaper', 'active' => request()->routeIs('admin.posts.*')],
            ['label' => 'Program', 'url' => route('admin.programs.index'), 'icon' => 'menu_book', 'active' => request()->routeIs('admin.programs.*')],
            ['label' => 'Fasilitas', 'url' => route('admin.facilities.index'), 'icon' => 'meeting_room', 'active' => request()->routeIs('admin.facilities.*')],
        ];

        if ($currentUser?->isAdmin()) {
            $menuItems[] = ['label' => 'Pengaturan Situs', 'url' => route('admin.settings.edit'), 'icon' => 'settings', 'active' => request()->routeIs('admin.settings.*')];
            $menuItems[] = ['label' => 'Manajemen Pengguna', 'url' => route('admin.users.index'), 'icon' => 'manage_accounts', 'active' => request()->routeIs('admin.users.*')];
        }
    @endphp

    <a href="#admin-content" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-primary focus:px-4 focus:py-2 focus:font-label focus:text-label-lg focus:text-on-primary">
        Lewati ke konten utama
    </a>

    <div x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false" class="flex min-h-screen bg-surface">
        {{-- Sidebar Desktop --}}
        <aside class="sticky top-0 hidden h-screen w-64 shrink-0 flex-col justify-between bg-primary text-on-primary lg:flex">
            <div class="flex flex-col gap-8 overflow-y-auto p-6">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-surface-card text-primary">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">school</span>
                    </span>
                    <span class="flex min-w-0 flex-col">
                        <span class="font-headline text-title-md leading-tight text-on-primary">{{ \App\Support\Portal::setting('site_name', 'Unit Bahasa') }}</span>
                        <span class="font-body text-label-sm leading-tight text-primary-container">Panel Pengelola</span>
                    </span>
                </a>

                <nav aria-label="Menu Admin" class="flex flex-col gap-1.5">
                    @foreach ($menuItems as $item)
                        <a href="{{ $item['url'] }}"
                           @if ($item['active']) aria-current="page" @endif
                           class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-label text-label-lg transition-colors duration-150 {{ $item['active'] ? 'bg-secondary-dark text-on-secondary-dark' : 'text-primary-container hover:bg-primary-hover' }}">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">{{ $item['icon'] }}</span>
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </nav>
            </div>

            <div class="border-t border-primary-hover p-6">
                <a href="{{ route('home') }}" class="flex items-center gap-2 font-label text-label-md text-primary-container transition-colors duration-150 hover:text-on-primary">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">open_in_new</span>
                    <span>Lihat Portal Publik</span>
                </a>
            </div>
        </aside>

        {{-- Konten Utama --}}
        <div class="flex min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-30 flex h-[60px] items-center justify-between gap-2 border-b border-outline bg-surface-card px-4 lg:h-[68px] lg:px-8">
                <div class="flex min-w-0 items-center gap-2.5">
                    <button type="button"
                            @click="sidebarOpen = !sidebarOpen"
                            :aria-expanded="sidebarOpen.toString()"
                            aria-controls="admin-mobile-nav"
                            aria-label="Buka menu admin"
                            class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-outline-strong text-primary transition-colors duration-150 hover:bg-primary-container lg:hidden">
                        <span class="material-symbols-outlined text-[22px]" aria-hidden="true" x-text="sidebarOpen ? 'close' : 'menu'">menu</span>
                    </button>
                    <h1 class="truncate font-headline text-title-md text-on-surface lg:text-title-lg">@yield('title', 'Dashboard')</h1>
                </div>

                <div class="flex shrink-0 items-center gap-2 lg:gap-4">
                    <div class="hidden items-center gap-2.5 sm:flex">
                        <span class="hidden max-w-[180px] truncate font-label text-label-lg text-on-surface md:inline">{{ $currentUser?->name }}</span>
                        <span class="rounded-full bg-primary-container px-2.5 py-0.5 font-label text-label-sm text-on-primary-container">{{ ucfirst($currentUser?->role ?? 'editor') }}</span>
                    </div>
                    <span class="rounded-full bg-primary-container px-2.5 py-0.5 font-label text-label-sm text-on-primary-container sm:hidden">{{ ucfirst($currentUser?->role ?? 'editor') }}</span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg border border-outline-strong bg-surface-card px-3 py-1.5 font-label text-label-md text-on-surface transition-colors duration-150 hover:bg-surface-subtle">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">logout</span>
                            <span class="hidden md:inline">Logout</span>
                            <span class="sr-only md:hidden">Logout</span>
                        </button>
                    </form>
                </div>
            </header>

            {{-- Drawer Navigasi Mobile --}}
            <div id="admin-mobile-nav" x-show="sidebarOpen" x-cloak x-transition.origin.top class="border-b border-primary-hover bg-primary px-4 py-3 lg:hidden">
                <p class="px-3 pb-2 font-headline text-title-sm text-on-primary">{{ \App\Support\Portal::setting('site_name', 'Unit Bahasa') }} — Panel Pengelola</p>
                <nav aria-label="Menu Admin Mobile" class="flex flex-col gap-1">
                    @foreach ($menuItems as $item)
                        <a href="{{ $item['url'] }}"
                           @click="sidebarOpen = false"
                           @if ($item['active']) aria-current="page" @endif
                           class="flex items-center gap-3 rounded-lg px-3 py-2 font-label text-label-md transition-colors duration-150 {{ $item['active'] ? 'bg-secondary-dark text-on-secondary-dark' : 'text-primary-container hover:bg-primary-hover' }}">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">{{ $item['icon'] }}</span>
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                    <a href="{{ route('home') }}" @click="sidebarOpen = false"
                       class="mt-1 flex items-center gap-3 rounded-lg px-3 py-2 font-label text-label-md text-primary-container hover:bg-primary-hover">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">open_in_new</span>
                        <span>Lihat Portal Publik</span>
                    </a>
                </nav>
            </div>

            <main id="admin-content" class="flex flex-1 flex-col gap-6 p-4 md:p-6 lg:p-8">
                @include('admin.partials.flash')
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
