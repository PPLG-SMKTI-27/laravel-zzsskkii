<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — KIA Studio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: ui-sans-serif, system-ui, -apple-system, sans-serif; }
    </style>
</head>

<body class="bg-amber-50 text-emerald-950 antialiased selection:bg-emerald-200">

<div class="min-h-screen flex items-center justify-center px-6 py-12">
    
    <a href="/" class="absolute top-10 left-10 hidden md:flex items-center gap-2 text-xs font-black uppercase tracking-widest text-emerald-800 hover:text-emerald-500 transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        Back to Home
    </a>

    <div class="w-full max-w-md">
        
        <div class="text-center mb-10">
            <div class="inline-flex w-14 h-14 bg-emerald-800 rounded-2xl items-center justify-center rotate-3 mb-6 shadow-xl shadow-emerald-900/20">
                <span class="text-white font-black text-2xl">K</span>
            </div>
            <h1 class="text-3xl font-black tracking-tighter uppercase text-emerald-900">
                Welcome <span class="text-emerald-500">Back.</span>
            </h1>
            <p class="mt-3 text-sm font-medium text-emerald-800/60">
                Belum punya akun? 
                <a href="/register" class="text-emerald-600 hover:underline font-bold">Daftar sekarang</a>
            </p>
        </div>

        <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-emerald-900/5 p-10 border border-emerald-50">
            <form action="#" method="POST" class="space-y-5">
                <div>
                    <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-emerald-800/50 mb-2 ml-1">Email Address</label>
                    <input type="email" required
                           placeholder="name@example.com"
                           class="w-full px-6 py-4 rounded-2xl bg-emerald-50/30 border border-emerald-100 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all placeholder:text-emerald-200">
                </div>

                <div>
                    <div class="flex justify-between items-center mb-2 ml-1">
                        <label class="text-[10px] font-black uppercase tracking-[0.2em] text-emerald-800/50">Password</label>
                        <a href="#" class="text-[10px] font-black uppercase tracking-widest text-emerald-500 hover:text-emerald-700">Forgot?</a>
                    </div>
                    <input type="password" required
                           placeholder="••••••••"
                           class="w-full px-6 py-4 rounded-2xl bg-emerald-50/30 border border-emerald-100 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all placeholder:text-emerald-200">
                </div>

                <label class="flex items-center gap-3 cursor-pointer group ml-1">
                    <div class="relative flex items-center">
                        <input type="checkbox" class="peer h-5 w-5 cursor-pointer appearance-none rounded-md border border-emerald-200 checked:bg-emerald-600 transition-all">
                        <svg class="absolute h-3.5 w-3.5 text-white opacity-0 peer-checked:opacity-100 ml-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="4"><path d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <span class="text-xs font-bold text-emerald-800/70 group-hover:text-emerald-600 transition">Ingat saya untuk 30 hari</span>
                </label>

                <button type="submit"
                        class="w-full py-4 mt-4 rounded-full bg-emerald-800 text-white text-xs font-black uppercase tracking-[0.2em] shadow-xl shadow-emerald-900/10 hover:bg-emerald-700 hover:-translate-y-1 active:scale-95 transition-all duration-300">
                    Sign In to Account
                </button>
            </form>

            <div class="relative my-8 text-center">
                <span class="absolute inset-x-0 top-1/2 h-px bg-emerald-50"></span>
                <span class="relative bg-white px-4 text-[10px] font-black uppercase tracking-widest text-emerald-200">Secure Access</span>
            </div>

            <p class="text-center text-[10px] text-emerald-800/40 font-bold uppercase tracking-widest leading-relaxed">
                © 2026 KIA STUDIO — BY ACCESSING THIS SYSTEM YOU AGREE TO OUR TERMS.
            </p>
        </div>

        <div class="mt-8 text-center md:hidden">
            <a href="/" class="text-xs font-black uppercase tracking-widest text-emerald-800/50">← Back to Home</a>
        </div>
    </div>
</div>

</body>
</html>