<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Portal Resmi STIKes Banua Sehat')</title>
    <meta name="description" content="@yield('meta_description', 'Portal resmi STIKes Banua Sehat, sekolah tinggi ilmu kesehatan di Kalimantan Selatan.')">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Wix+Madefor+Display:wght@600;700&family=Instrument+Sans:wght@400;500;600&family=Spline+Sans+Mono:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
    <a href="#konten"
       class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded focus:bg-light-primary focus:px-4 focus:py-2 focus:font-label focus:text-label-lg focus:text-light-on-primary">
        Lewati ke konten utama
    </a>

    <div class="min-h-screen flex flex-col">
        <x-navbar />

        <main id="konten" class="flex-1">
            @yield('content')
        </main>

        <x-footer />
    </div>
</body>
</html>
