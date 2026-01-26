<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — KIA Studio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link href="https://fonts.googleapis.com/css2?family=Courier+Prime:wght@400;700&family=Patrick+Hand&family=Permanent+Marker&display=swap" rel="stylesheet">
    
    <style>
        /* Custom Fonts */
        .font-typewriter { font-family: 'Courier Prime', monospace; }
        .font-hand { font-family: 'Patrick Hand', cursive; }
        .font-marker { font-family: 'Permanent Marker', cursive; }

        /* Background Pattern: Kertas Grid */
        .bg-paper-grid {
            background-color: #fdfbf7;
            background-image: 
                linear-gradient(#e5e7eb 1px, transparent 1px), 
                linear-gradient(90deg, #e5e7eb 1px, transparent 1px);
            background-size: 20px 20px;
        }

        /* Efek Selotip */
        .tape {
            background-color: rgba(255, 255, 255, 0.4);
            box-shadow: 0 1px 3px rgba(0,0,0,0.2);
            backdrop-filter: blur(2px);
            border-left: 2px dotted rgba(255,255,255,0.5);
            border-right: 2px dotted rgba(255,255,255,0.5);
        }
    </style>
</head>

<body class="bg-paper-grid text-gray-800 antialiased overflow-hidden min-h-screen flex items-center justify-center relative">

    <div class="absolute top-10 left-10 w-48 h-64 bg-emerald-800 rotate-[-6deg] shadow-lg border-4 border-white p-2 hidden md:block z-0">
        <div class="w-full h-full bg-emerald-900 opacity-50"></div> </div>
    <div class="absolute bottom-20 right-20 w-40 h-40 bg-yellow-200 rotate-[12deg] shadow-md z-0 hidden md:flex items-center justify-center">
        <span class="font-hand text-xl text-yellow-800 rotate-[-12deg] font-bold">Don't Forget!</span>
        <div class="absolute -top-4 left-1/2 -translate-x-1/2 w-20 h-8 bg-red-400/30 rotate-2 tape"></div>
    </div>

    <a href="/" class="absolute top-6 left-6 md:top-10 md:left-[280px] z-20 flex items-center gap-2 group">
        <div class="bg-white border-2 border-black px-4 py-2 font-typewriter font-bold text-xs hover:-translate-y-1 hover:shadow-[4px_4px_0px_rgba(0,0,0,1)] transition-all duration-200">
            &larr; BACK TO HOME
        </div>
    </a>

    <div class="w-full max-w-md relative z-10 px-4">
        
        <div class="relative bg-white p-8 md:p-10 border-2 border-gray-800 shadow-[8px_8px_0px_rgba(0,0,0,0.15)] rotate-1 transform transition hover:rotate-0 duration-300">
            
            <div class="absolute -top-4 left-1/2 -translate-x-1/2 w-32 h-8 bg-yellow-200/60 -rotate-2 tape z-20"></div>

            <div class="text-center mb-8">
                <div class="inline-flex w-16 h-16 bg-emerald-700 text-white border-4 border-white shadow-md items-center justify-center -rotate-6 mb-4 rounded-full">
                    <span class="font-marker text-3xl">K</span>
                </div>
                <h1 class="text-4xl font-marker text-gray-900 tracking-wide mt-2">
                    HELLO <span class="text-emerald-600 underline decoration-wavy decoration-2 decoration-yellow-400">AGAIN!</span>
                </h1>
                <p class="mt-2 font-hand text-xl text-gray-500 font-bold rotate-1">
                    Silakan masuk ke studio.
                </p>
            </div>

            @if ($errors->any() || session('error'))
                <div class="mb-6 p-4 bg-red-100 border-l-4 border-red-500 rotate-[-1deg] shadow-sm relative">
                    <div class="absolute -top-2 left-1/2 -translate-x-1/2 w-16 h-4 bg-white/40 tape"></div>
                    @foreach ($errors->all() as $error)
                        <p class="font-hand text-red-700 font-bold text-lg leading-tight">* {{ $error }}</p>
                    @endforeach
                    @if (session('error'))
                        <p class="font-hand text-red-700 font-bold text-lg leading-tight">* {{ session('error') }}</p>
                    @endif
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="space-y-6">
                @csrf
                
                <div class="relative group">
                    <label class="block font-marker text-gray-800 text-lg mb-1 ml-2 transform -rotate-1 group-focus-within:text-emerald-600 transition-colors">
                        Email Address
                    </label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           placeholder="name@example.com"
                           class="w-full px-4 py-3 bg-gray-50 border-2 border-gray-300 border-dashed focus:border-solid focus:border-black font-typewriter text-sm rounded-sm focus:outline-none focus:bg-yellow-50 focus:shadow-[4px_4px_0px_#000] transition-all placeholder:text-gray-400">
                </div>

                <div class="relative group">
                    <div class="flex justify-between items-center mb-1 ml-2 transform -rotate-1">
                        <label class="font-marker text-gray-800 text-lg group-focus-within:text-emerald-600 transition-colors">Password</label>
                        <a href="#" class="font-hand font-bold text-lg text-red-500 hover:underline decoration-wavy">Lupa password?</a>
                    </div>
                    <input type="password" name="password" required
                           placeholder="••••••••"
                           class="w-full px-4 py-3 bg-gray-50 border-2 border-gray-300 border-dashed focus:border-solid focus:border-black font-typewriter text-sm rounded-sm focus:outline-none focus:bg-yellow-50 focus:shadow-[4px_4px_0px_#000] transition-all placeholder:text-gray-400">
                </div>

                <label class="flex items-center gap-3 cursor-pointer group ml-1 mt-2">
                    <div class="relative flex items-center">
                        <input type="checkbox" name="remember" class="peer h-6 w-6 cursor-pointer appearance-none rounded-sm border-2 border-gray-800 checked:bg-emerald-600 transition-all shadow-[2px_2px_0px_rgba(0,0,0,0.2)]">
                        <svg class="absolute h-4 w-4 text-white opacity-0 peer-checked:opacity-100 left-1 top-1 pointer-events-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                    </div>
                    <span class="font-hand font-bold text-xl text-gray-600 group-hover:text-black transition transform rotate-1">Ingat saya (30 hari)</span>
                </label>

                <button type="submit"
                        class="w-full py-4 mt-6 bg-black text-white font-marker text-xl tracking-wider border-2 border-transparent hover:bg-white hover:text-black hover:border-black hover:shadow-[6px_6px_0px_#10b981] transition-all duration-200 transform hover:-translate-y-1 hover:-rotate-1">
                    MASUK SEKARANG ->
                </button>
            </form>

            <div class="mt-8 text-center border-t-2 border-dashed border-gray-200 pt-6">
                <p class="font-hand text-xl font-bold text-gray-500">
                    Belum punya akun? 
                    <a href="/register" class="inline-block bg-yellow-200 px-2 transform -rotate-2 hover:rotate-2 transition-transform text-black border border-black shadow-[2px_2px_0px_#000]">
                        Daftar disini
                    </a>
                </p>
            </div>
            
            <div class="absolute -right-3 top-20 w-8 h-16 border-4 border-gray-400 rounded-full border-l-0 z-20 opacity-70"></div>

        </div>

        <p class="text-center font-typewriter text-[10px] text-gray-400 mt-8 uppercase tracking-widest">
            © 2026 KIA STUDIO — Est. 2024
        </p>
    </div>
</div>

</body>
</html>