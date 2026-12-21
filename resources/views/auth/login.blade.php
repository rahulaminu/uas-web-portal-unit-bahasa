<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0F294A">
    <title>Masuk Panel Admin — {{ \App\Support\Portal::setting('site_name', 'Unit Bahasa') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=block" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-surface px-4 py-10 font-body text-on-surface antialiased">
    <div class="w-full max-w-md">
        <a href="{{ route('home') }}" class="flex items-center justify-center gap-3">
            <span class="flex h-11 w-11 items-center justify-center rounded-lg bg-primary text-on-primary">
                <span class="material-symbols-outlined text-[24px]" aria-hidden="true">school</span>
            </span>
            <span class="flex flex-col">
                <span class="font-headline text-title-lg leading-tight text-primary">{{ \App\Support\Portal::setting('site_name', 'Unit Bahasa') }}</span>
                <span class="font-body text-label-md leading-tight text-on-surface-muted">{{ \App\Support\Portal::setting('site_institution', 'Unit Bahasa Perguruan Tinggi') }}</span>
            </span>
        </a>

        <div class="mt-6 rounded-md border border-outline bg-surface-card p-6 shadow-sm md:p-8">
            <span class="font-label text-label-md text-secondary-dark">PANEL PENGELOLA</span>
            <h1 class="mt-1 font-headline text-headline-md text-on-surface">Masuk Admin</h1>
            <p class="mt-2 font-body text-body-md text-on-surface-muted">
                Gunakan akun pengelola Unit Bahasa untuk mengakses dashboard, jadwal tes, berita, program, dan fasilitas.
            </p>

            @if (session('status'))
                <div role="status" class="mt-5 flex items-start gap-2 rounded-lg border border-secondary-dark bg-teal-container p-3.5 text-on-teal-container">
                    <span class="material-symbols-outlined mt-0.5 shrink-0 text-[18px]" aria-hidden="true">check_circle</span>
                    <p class="font-body text-body-sm">{{ session('status') }}</p>
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="mt-6 flex flex-col gap-4">
                @csrf

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-on-surface">Email</span>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                           placeholder="nama@kampus.ac.id"
                           class="w-full rounded-lg border border-outline-strong bg-surface-card px-3.5 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-muted focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary @error('email') border-error @enderror">
                    @error('email')
                        <span class="font-body text-body-sm text-error">{{ $message }}</span>
                    @enderror
                </label>

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-on-surface">Password</span>
                    <input type="password" name="password" required autocomplete="current-password" placeholder="Masukkan password"
                           class="w-full rounded-lg border border-outline-strong bg-surface-card px-3.5 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-muted focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary @error('password') border-error @enderror">
                    @error('password')
                        <span class="font-body text-body-sm text-error">{{ $message }}</span>
                    @enderror
                </label>

                <label class="inline-flex w-fit items-center gap-2 font-body text-body-sm text-on-surface-muted">
                    <input type="checkbox" name="remember" value="1" @checked(old('remember'))
                           class="h-4 w-4 rounded border-outline-strong text-primary focus:ring-primary">
                    <span>Ingat saya di perangkat ini</span>
                </label>

                <button type="submit"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-primary px-5 py-3 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary-hover">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">login</span>
                    <span>Masuk Panel Admin</span>
                </button>
            </form>
        </div>

        <div class="mt-4 text-center">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 font-label text-label-md text-primary hover:underline">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Portal Publik</span>
            </a>
        </div>
    </div>
</body>
</html>
