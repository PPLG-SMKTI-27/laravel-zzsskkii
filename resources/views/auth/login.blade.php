<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — KIA</title>

    <meta name="description" content="Halaman login KIA">

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-amber-50 text-gray-800">

<div class="min-h-screen flex items-center justify-center px-6">
    <!-- CARD -->
    <div class="w-full max-w-md bg-white rounded-3xl shadow-xl p-10">
        
        <!-- LOGO -->
        <div class="text-center">
            <a href="/" class="text-3xl font-extrabold text-emerald-700">KIA</a>
            <h2 class="mt-6 text-2xl font-bold text-emerald-800">
                Masuk ke Akun Anda
            </h2>
            <p class="mt-2 text-sm text-gray-600">
                Belum punya akun?
                <a href="/register" class="text-emerald-600 hover:text-emerald-700 font-medium">
                    Daftar sekarang
                </a>
            </p>
        </div>

        <!-- FORM -->
        <form class="mt-8 space-y-4">
            <!-- EMAIL -->
            <div>
                <label class="sr-only">Email</label>
                <input type="email" required
                       placeholder="Alamat Email"
                       class="w-full px-4 py-3 rounded-xl border border-emerald-200 focus:ring-emerald-500 focus:border-emerald-500">
            </div>

            <!-- PASSWORD -->
            <div>
                <label class="sr-only">Password</label>
                <input type="password" required
                       placeholder="Kata Sandi"
                       class="w-full px-4 py-3 rounded-xl border border-emerald-200 focus:ring-emerald-500 focus:border-emerald-500">
            </div>

            <!-- REMEMBER & FORGOT -->
            <div class="flex items-center justify-between text-sm">
                <label class="flex items-center gap-2">
                    <input type="checkbox"
                           class="rounded border-emerald-300 text-emerald-600 focus:ring-emerald-500">
                    Ingat saya
                </label>
                <a href="#" class="text-emerald-600 hover:text-emerald-700">
                    Lupa kata sandi?
                </a>
            </div>

            <!-- BUTTON -->
            <button type="submit"
                    class="w-full py-3 mt-4 rounded-xl bg-emerald-600 text-white font-medium hover:bg-emerald-700 transition">
                Masuk
            </button>
        </form>

        <!-- FOOTER CARD -->
        <div class="mt-8 text-center text-xs text-gray-500 space-y-1">
            <a href="/" class="hover:text-emerald-700">← Kembali ke Beranda</a>
            <p>© 2026 KIA. Hak cipta dilindungi.</p>
        </div>
    </div>
</div>

</body>
</html>
