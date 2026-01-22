@extends('layout.app')

@section('title', 'Projects — KIA')

@section('content')
<div class="pt-32 pb-24 px-6">
    <div class="max-w-7xl mx-auto">
        
        <header class="mb-20">
            <div class="grid md:grid-cols-2 gap-8 items-end">
                <div>
                    <h1 class="text-huge font-black leading-[0.85] tracking-tighter uppercase text-emerald-800">
                        Our<br>
                        <span class="text-emerald-500">Works</span>
                    </h1>
                </div>
                <div class="pb-4">
                    <p class="text-xs font-bold uppercase tracking-[0.3em] text-emerald-400 mb-2">// Developer Profile</p>
                    <h2 class="text-2xl font-bold text-emerald-900">{{ $nama }}</h2>
                    <p class="text-gray-600 mt-4 leading-relaxed max-w-md">
                        Membangun sistem yang efisien dengan teknologi modern. KIA adalah bukti bagaimana struktur dan estetika bertemu dalam satu platform.
                    </p>
                </div>
            </div>
        </header>

        <div class="relative group overflow-hidden rounded-[2.5rem] bg-emerald-900 p-8 md:p-16 mb-24 text-amber-50">
            <div class="absolute top-0 right-0 w-1/2 h-full bg-emerald-800/20 skew-x-12 translate-x-20"></div>
            
            <div class="relative z-10 grid md:grid-cols-2 gap-12 items-center">
                <div>
                    <span class="px-4 py-1 rounded-full bg-emerald-500 text-[10px] font-black uppercase tracking-widest text-emerald-950">
                        {{ $projects[0]['category'] ?? 'Featured' }}
                    </span>
                    <h3 class="text-4xl md:text-5xl font-black mt-6 mb-4 tracking-tighter uppercase">{{ $projects[0]['name'] ?? 'KIA' }}</h3>
                    <p class="text-emerald-100/70 mb-8 leading-relaxed">
                        {{ $projects[0]['description'] ?? 'Deskripsi project' }}
                    </p>
                    <div class="flex gap-4">
                        <a href="/" class="px-8 py-4 rounded-full bg-emerald-500 text-emerald-950 font-black text-xs uppercase tracking-widest hover:bg-emerald-400 transition transform active:scale-95">
                            Home
                        </a>
                        <a href="/project" class="px-8 py-4 rounded-full border border-emerald-500 text-emerald-500 font-black text-xs uppercase tracking-widest hover:bg-emerald-500 hover:text-emerald-950 transition">
                            Refresh
                        </a>
                    </div>
                </div>
                <div class="hidden md:block">
                    <img src="{{ asset($projects[0]['image'] ?? 'img/dashboard-preview.jpg') }}" 
                         alt="{{ $projects[0]['name'] ?? 'Preview' }}" 
                         class="rounded-3xl shadow-2xl rotate-2 group-hover:rotate-0 transition duration-700">
                </div>
            </div>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            @forelse($projects as $project)
            <div class="group p-10 rounded-[2rem] bg-white border border-emerald-50 shadow-sm hover:shadow-xl hover:border-emerald-200 transition-all duration-500">
                <div class="flex justify-between items-start mb-8">
                    <div class="w-14 h-14 bg-emerald-100 rounded-2xl flex items-center justify-center text-2xl group-hover:scale-110 transition duration-500">
                        @if($loop->index === 0) 📋
                        @elseif($loop->index === 1) 👥
                        @elseif($loop->index === 2) 📊
                        @elseif($loop->index === 3) 👩🏻‍💻
                        @else 💡
                        @endif
                    </div>
                    <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest 
                        @if($project['status'] === 'Active') bg-green-100 text-green-700
                        @else bg-yellow-100 text-yellow-700
                        @endif">
                        {{ $project['status'] }}
                    </span>
                </div>
                <h4 class="text-xl font-black text-emerald-800 uppercase tracking-tight mb-3">{{ $project['name'] }}</h4>
                <p class="text-gray-500 text-sm leading-relaxed mb-4">
                    {{ $project['description'] }}
                </p>
                <div class="flex flex-wrap gap-2">
                    @foreach($project['technologies'] as $tech)
                    <span class="px-3 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700">
                        {{ $tech }}
                    </span>
                    @endforeach
                </div>
            </div>
            @empty
            <div class="col-span-3 text-center py-12">
                <p class="text-gray-500">Tidak ada project yang tersedia saat ini.</p>
            </div>
            @endforelse
        </div>

    </div>
</div>

<footer class="py-12 px-6 border-t border-emerald-100 bg-amber-50/50">
    <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-6">
        <p class="text-xs font-bold text-emerald-900/40 uppercase tracking-[0.2em]">© 2026 KIA STUDIO — ALL RIGHTS RESERVED.</p>
        <div class="flex gap-8 text-[10px] font-black uppercase tracking-widest text-emerald-800">
            <a href="#" class="hover:text-emerald-500 transition">Twitter</a>
            <a href="#" class="hover:text-emerald-500 transition">Github</a>
            <a href="#" class="hover:text-emerald-500 transition">Dribbble</a>
        </div>
    </div>
</footer>
@endsection