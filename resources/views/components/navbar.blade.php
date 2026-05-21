<header class="fixed top-0 w-full z-[100] transition-all duration-300 pt-6 px-6 pointer-events-none" x-data="{ mobileMenuOpen: false }">
    <div class="max-w-7xl mx-auto flex justify-between items-start pointer-events-auto">
        
        <!-- Logo Sticker -->
        <a href="/" class="group bg-stone-900 text-white p-3 -rotate-3 shadow-xl hover:rotate-0 transition-transform duration-300 inline-block border-2 border-stone-800">
            <span class="font-marker text-xl md:text-2xl tracking-widest leading-none">KIA STUDIO</span>
        </a>

        <!-- Navigation Links Sticker (Desktop) -->
        <nav class="hidden md:flex gap-8 bg-white px-8 py-3 shadow-lg rotate-1 border border-stone-200 relative group/nav" 
             style="clip-path: polygon(2% 0%, 98% 1%, 100% 98%, 0% 100%);">
            
            <a href="/project" class="font-hand text-xl font-bold text-stone-800 hover:text-emerald-600 hover:underline hover:decoration-wavy hover:decoration-2 transition-colors">
                My Work
            </a>
            
            <a href="/#services" class="font-hand text-xl font-bold text-stone-800 hover:text-emerald-600 hover:underline hover:decoration-wavy hover:decoration-2 transition-colors">
                Services
            </a>
            
            <a href="/#about" class="font-hand text-xl font-bold text-stone-800 hover:text-emerald-600 hover:underline hover:decoration-wavy hover:decoration-2 transition-colors">
                About Me
            </a>

            <!-- Subtle Tape Effect -->
            <div class="absolute -top-3 left-1/2 -translate-x-1/2 w-12 h-6 bg-white/40 rotate-1 shadow-sm border-x border-white/60 pointer-events-none"></div>
        </nav>

        <!-- CTA Button Sticker -->
        <div class="flex items-center gap-2 md:gap-4">
            <a href="/login" class="hidden sm:flex bg-emerald-500 text-white px-4 md:px-6 py-2 md:py-2.5 font-hand font-bold text-lg md:text-xl rounded-full shadow-xl hover:bg-emerald-600 hover:scale-110 active:scale-95 transition-all duration-300 -rotate-2 items-center gap-2 border-2 border-emerald-400/30">
                Say Hello! <span class="text-xl md:text-2xl opacity-90">✎</span>
            </a>

            <!-- Mobile Toggle -->
            <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden bg-stone-900 text-white p-2 shadow-lg rotate-2 hover:rotate-0 transition-all border-2 border-stone-800 pointer-events-auto">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                </svg>
            </button>
        </div>
    </div>

    <!-- Mobile Menu - Scrapbook Style -->
    <div x-show="mobileMenuOpen" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-10"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 translate-y-10"
         class="fixed inset-x-6 top-28 bg-[#fffcf0] border-2 border-stone-300 shadow-2xl p-8 z-[110] md:hidden flex flex-col gap-6 items-center text-center rotate-1 pointer-events-auto"
         @click.away="mobileMenuOpen = false"
         style="clip-path: polygon(1% 1%, 99% 0%, 100% 99%, 0% 100%);">
        
        <div class="absolute -top-4 left-1/2 -translate-x-1/2 w-24 h-8 bg-white/60 rotate-1 shadow-sm border-x border-stone-200"></div>

        <a href="/" @click="mobileMenuOpen = false" class="font-marker text-3xl text-stone-800 hover:text-emerald-600">Home</a>
        <a href="/project" @click="mobileMenuOpen = false" class="font-hand text-3xl font-bold text-stone-700 hover:text-emerald-600">My Work</a>
        <a href="/#services" @click="mobileMenuOpen = false" class="font-hand text-3xl font-bold text-stone-700 hover:text-emerald-600">Services</a>
        <a href="/#about" @click="mobileMenuOpen = false" class="font-hand text-3xl font-bold text-stone-700 hover:text-emerald-600">About Me</a>
        
        <div class="w-full h-0.5 bg-stone-200 border-b border-dashed border-stone-400 my-2"></div>
        
        <a href="/login" @click="mobileMenuOpen = false" class="bg-emerald-500 text-white px-8 py-3 font-marker text-xl -rotate-1 shadow-lg w-full flex items-center justify-center gap-2">
            SAY HELLO! <span class="text-2xl">✎</span>
        </a>
    </div>
</header>