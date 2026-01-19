<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>KIA — Smart & Simple Solution</title>

    <meta name="description" content="Landing page KIA dengan desain modern hijau cream">

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-amber-50 text-gray-800">

<!-- NAVBAR -->
<header class="fixed top-0 w-full bg-amber-50/80 backdrop-blur z-50">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <h1 class="text-2xl font-extrabold text-emerald-700">KIA</h1>
        <nav class="hidden md:flex gap-6 items-center">
            <a href="/project" class="px-4 py-2 rounded-lg bg-emerald-50 text-emerald-700 hover:bg-emerald-100">Project </a>
            <a href="/login" class="px-4 py-2 rounded-lg bg-emerald-50 text-emerald-700 hover:bg-emerald-100">Masuk</a>
            <a href="/test-image" class="px-4 py-2 rounded-lg bg-emerald-600 text-white hover:bg-emerald-700">Test Image</a>
        </nav>
    </div>
</header>

<!-- HERO -->
<section class="pt-32 pb-24">
    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-12 items-center">
        <div>
            <span class="inline-block mb-4 px-4 py-1 text-sm rounded-full bg-emerald-100 text-emerald-700">
                Platform Produktivitas Modern
            </span>
            <h2 class="text-4xl sm:text-5xl font-extrabold text-emerald-800 leading-tight">
                Kelola Pekerjaan<br>Lebih Cepat & Rapi
            </h2>
            <p class="mt-6 text-gray-700">
                KIA membantu Anda mengatur workflow, tim, dan target
                dalam satu platform yang aman dan mudah digunakan.
            </p>
            <div class="mt-8 flex gap-4">
                <a href="/register" class="px-8 py-3 rounded-xl bg-emerald-600 text-white hover:bg-emerald-700">
                    Mulai Sekarang
                </a>
                <a href="#features" class="px-8 py-3 rounded-xl bg-white text-emerald-700 shadow hover:bg-emerald-50">
                    Lihat Fitur
                </a>
            </div>
        </div>

        <!-- HERO CARD -->
        <div class="bg-white rounded-3xl shadow-xl p-6">
            <img src="{{ asset('img/ 5.jpg') }}"
                 class="rounded-2xl"
                 alt="Dashboard Preview">
        </div>
    </div>
</section>

<!-- FEATURES -->
<section id="features" class="bg-emerald-50 py-24">
    <div class="max-w-7xl mx-auto px-6">
        <h3 class="text-3xl font-bold text-center text-emerald-800">
            Kenapa Memilih KIA?
        </h3>

        <div class="mt-16 grid md:grid-cols-3 gap-10">
            <div class="bg-white p-8 rounded-2xl shadow hover:-translate-y-1 transition">
                <h4 class="text-lg font-semibold text-emerald-700">UI Sederhana</h4>
                <p class="mt-3 text-gray-600">
                    Desain clean yang nyaman dipakai setiap hari.
                </p>
            </div>
            <div class="bg-white p-8 rounded-2xl shadow hover:-translate-y-1 transition">
                <h4 class="text-lg font-semibold text-emerald-700">Keamanan Tinggi</h4>
                <p class="mt-3 text-gray-600">
                    Data Anda terlindungi dengan sistem modern.
                </p>
            </div>
            <div class="bg-white p-8 rounded-2xl shadow hover:-translate-y-1 transition">
                <h4 class="text-lg font-semibold text-emerald-700">Support Cepat</h4>
                <p class="mt-3 text-gray-600">
                    Tim kami siap membantu kapan saja.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- PRICING -->
<section id="pricing" class="py-24">
    <div class="max-w-5xl mx-auto px-6 text-center">
        <h3 class="text-3xl font-bold text-emerald-800">Paket Harga</h3>

        <div class="mt-16 grid md:grid-cols-2 gap-10">
            <div class="bg-white p-10 rounded-3xl shadow">
                <h4 class="text-xl font-semibold text-emerald-700">Starter</h4>
                <p class="mt-3 text-gray-600">Cocok untuk individu</p>
                <p class="mt-6 text-4xl font-bold">Gratis</p>
            </div>

            <div class="bg-emerald-600 p-10 rounded-3xl text-white shadow-xl">
                <h4 class="text-xl font-semibold">Professional</h4>
                <p class="mt-3 opacity-90">Untuk tim & bisnis</p>
                <p class="mt-6 text-4xl font-bold">Rp 99.000</p>
                <p class="text-sm opacity-80">/ bulan</p>
            </div>
        </div>
    </div>
</section>

<!-- CONTACT -->
<section id="contact" class="bg-emerald-50 py-24">
    <div class="max-w-3xl mx-auto px-6">
        <h3 class="text-3xl font-bold text-center text-emerald-800">Hubungi Kami</h3>

        <form class="mt-12 bg-white p-10 rounded-3xl shadow space-y-4">
            <input type="text" placeholder="Nama"
                   class="w-full px-4 py-3 rounded-xl border border-emerald-200">
            <input type="email" placeholder="Email"
                   class="w-full px-4 py-3 rounded-xl border border-emerald-200">
            <textarea rows="4" placeholder="Pesan"
                      class="w-full px-4 py-3 rounded-xl border border-emerald-200"></textarea>

            <button class="w-full py-3 rounded-xl bg-emerald-600 text-white hover:bg-emerald-700">
                Kirim Pesan
            </button>
        </form>
    </div>
</section>

<!-- FOOTER -->
<footer class="py-8 text-center text-sm text-gray-600">
    © 2026 KIA. All rights reserved.
</footer>

</body>
</html>
