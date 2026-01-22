<header class="fixed top-0 w-full z-[100] transition-all duration-300">
    <div class="absolute inset-0 bg-amber-50/70 backdrop-blur-md border-b border-emerald-100/50"></div>

    <div class="relative max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <a href="/" class="group flex items-center gap-1">
            <span class="text-2xl font-black tracking-tighter text-emerald-800 transition group-hover:text-emerald-600">
                KIA<span class="text-emerald-500">.</span>
            </span>
        </a>

        <nav class="hidden md:flex gap-1 items-center">
            <a href="/" class="px-5 py-2 text-sm font-bold uppercase tracking-widest text-emerald-900/70 hover:text-emerald-600 transition duration-300">
                Home
            </a>
            <a href="/project" class="relative px-5 py-2 text-sm font-bold uppercase tracking-widest text-emerald-900/70 hover:text-emerald-600 transition group">
                Project
                <span class="absolute bottom-1 left-5 right-5 h-0.5 bg-emerald-500 scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-left"></span>
            </a>
            
            <div class="ml-4 h-6 w-[1px] bg-emerald-100"></div>

            <a href="/login" class="ml-4 px-6 py-2.5 rounded-full bg-emerald-800 text-white text-xs font-black uppercase tracking-[0.2em] shadow-lg shadow-emerald-900/10 hover:bg-emerald-700 hover:-translate-y-0.5 active:scale-95 transition-all duration-300">
                Masuk
            </a>
        </nav>

        <button class="md:hidden p-2 text-emerald-800">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
            </svg>
        </button>
    </div>
</header>