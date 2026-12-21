<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0F294A">
    <title>@yield('title', 'Beranda') — {{ \App\Support\Portal::setting('site_institution', 'Unit Bahasa Perguruan Tinggi') }}</title>
    <meta name="description" content="@yield('meta_description', \App\Support\Portal::setting('site_description', 'Portal resmi Unit Bahasa Perguruan Tinggi.'))">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=block" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-surface font-body text-on-surface antialiased">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-primary focus:px-4 focus:py-2 focus:font-label focus:text-label-lg focus:text-on-primary">
        Lewati ke konten utama
    </a>

    <div class="flex min-h-screen flex-col">
        @include('partials.header')

        <main id="main-content" class="flex-1">
            @yield('content')
        </main>

        @include('partials.footer')
    </div>
</body>
</html>
