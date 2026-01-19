<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Project — KIA</title>

    <meta name="description" content="Halaman Project KIA dengan desain modern hijau cream">

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-amber-50 text-gray-800">

<!-- NAVBAR -->
<header class="fixed top-0 w-full bg-amber-50/80 backdrop-blur z-50">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <h1 class="text-2xl font-extrabold text-emerald-700">KIA</h1>
        <nav class="hidden md:flex gap-6 items-center">
            <a href="/" class="px-4 py-2 rounded-lg hover:bg-emerald-50">Home</a>
            <a href="/project" class="px-4 py-2 rounded-lg bg-emerald-100 text-emerald-700">Project</a>
            <a href="/login" class="px-4 py-2 rounded-lg bg-emerald-600 text-white hover:bg-emerald-700">Masuk</a>
        </nav>
    </div>
</header>

<!-- CONTENT -->
<section class="pt-32 pb-24">
    <div class="max-w-7xl mx-auto px-6">
        <div class="bg-white rounded-3xl shadow-xl p-12 text-center">
            <h1 class="text-5xl font-extrabold text-emerald-800 mb-6">
                Nama Developer
            </h1>
            <p class="text-2xl text-emerald-700 font-semibold mb-8">
                {{ $nama }}
            </p>
            <p class="text-gray-600 mb-8 max-w-2xl mx-auto">
                Ini adalah halaman project dari KIA. Project management platform yang dirancang untuk membantu tim bekerja lebih efisien dan terorganisir.
            </p>
            <div class="flex gap-4 justify-center">
                <a href="/" class="px-8 py-3 rounded-xl bg-emerald-600 text-white hover:bg-emerald-700 transition">
                    Kembali ke Home
                </a>
                <a href="/project" class="px-8 py-3 rounded-xl bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200 transition">
                    Refresh
                </a>
            </div>
        </div>

        <!-- FEATURES SECTION -->
        <div class="mt-24 grid md:grid-cols-3 gap-8">
            <div class="bg-white p-8 rounded-2xl shadow hover:-translate-y-1 transition">
                <div class="text-4xl mb-4">📋</div>
                <h3 class="text-lg font-semibold text-emerald-700 mb-2">Manajemen Task</h3>
                <p class="text-gray-600">
                    Kelola semua task dengan mudah dalam satu dashboard yang intuitif.
                </p>
            </div>
            <div class="bg-white p-8 rounded-2xl shadow hover:-translate-y-1 transition">
                <div class="text-4xl mb-4">👥</div>
                <h3 class="text-lg font-semibold text-emerald-700 mb-2">Kolaborasi Tim</h3>
                <p class="text-gray-600">
                    Bekerja sama dengan tim secara real-time dan komunikasi lebih efisien.
                </p>
            </div>
            <div class="bg-white p-8 rounded-2xl shadow hover:-translate-y-1 transition">
                <div class="text-4xl mb-4">📊</div>
                <h3 class="text-lg font-semibold text-emerald-700 mb-2">Analytics</h3>
                <p class="text-gray-600">
                    Pantau progress dan dapatkan insights dari data tim Anda.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="py-8 text-center text-sm text-gray-600 bg-emerald-50">
    © 2026 KIA. All rights reserved.
</footer>

</body>
</html>
