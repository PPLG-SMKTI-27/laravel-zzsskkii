<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Zaskia  — Creative Portfolio')</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Menggunakan font sistem yang bersih */
        body { font-family: ui-sans-serif, system-ui, -apple-system, sans-serif; }
        .text-huge { font-size: clamp(3rem, 10vw, 8rem); }
    </style>
    @stack('styles')
</head>

<body class="bg-amber-50 text-emerald-950 selection:bg-emerald-200">

    {{-- Memanggil komponen navbar yang sudah ada --}}
    <x-navbar />

    <main>
        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
