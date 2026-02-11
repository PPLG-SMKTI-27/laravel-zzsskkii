@extends('layout.app')

@section('title', 'Projects — KIA')

@section('content')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Patrick+Hand&family=Permanent+Marker&family=Courier+Prime:wght@400;700&display=swap" rel="stylesheet">

<style>
    .font-marker { font-family: 'Permanent Marker', cursive; }
    .font-hand { font-family: 'Patrick Hand', cursive; }
    .font-typewriter { font-family: 'Courier Prime', monospace; }
    
    /* BACKGROUND UTAMA SESUAI REQUEST */
    .bg-grid-sketchbook {
        background-color: #f7f5e6;
        background-image: linear-gradient(#e0ded5 1px, transparent 1px), linear-gradient(90deg, #e0ded5 1px, transparent 1px);
        background-size: 40px 40px;
    }
</style>

<div class="bg-grid-sketchbook min-h-screen relative overflow-hidden border-t-8 border-[#231f1d]">
    
    <div class="absolute top-10 right-0 w-64 h-64 bg-[#6d4c41] rounded-full mix-blend-multiply filter blur-3xl opacity-10 pointer-events-none"></div>

    <div class="pt-32 pb-24 px-6 relative z-10">
        <div class="max-w-7xl mx-auto">
            
            <header class="mb-24 relative">
                <div class="absolute top-4 left-0 w-64 h-12 bg-yellow-200/60 -skew-x-12 -rotate-2 mix-blend-multiply pointer-events-none"></div>

                <div class="grid md:grid-cols-2 gap-12 items-end">
                    <div class="relative">
                        <h1 class="font-marker text-8xl text-[#231f1d] leading-[0.8] tracking-tighter drop-shadow-sm">
                            MY <br>
                            <span class="text-[#3a5a40]">WORKS</span>
                        </h1>
                        <p class="font-typewriter text-[#5d4037] mt-4 tracking-widest text-xs uppercase bg-white/80 inline-block px-2">
                            // Design & Code Journal
                        </p>
                    </div>

                    <div class="relative pl-8 group">
                        <div class="absolute -top-3 left-1/2 w-24 h-6 bg-red-400/80 rotate-2 z-20 shadow-sm opacity-90 backdrop-blur-sm"></div>
                        
                        <div class="bg-[#fff9c4] p-6 shadow-[4px_4px_10px_rgba(0,0,0,0.1)] rotate-1 border border-yellow-200/50 transform transition group-hover:rotate-0 group-hover:scale-105">
                            <h2 class="font-hand text-3xl font-bold text-[#231f1d] border-b-2 border-dashed border-[#231f1d] pb-2 mb-2 inline-block">
                                {{ $nama }}
                            </h2>
                            <p class="font-hand text-xl text-[#5d4037] leading-tight">
                                "Menulis kode di atas kertas grid, menyusun logika seperti menyusun bata. Simpel, Rapi, Fungsional."
                            </p>
                        </div>
                    </div>
                </div>
            </header>

            <div class="relative group mb-32">
                <div class="bg-white p-2 shadow-xl rotate-[-1deg] border border-gray-300 relative">
                    
                    <div class="absolute -top-4 right-20 w-8 h-16 rounded-full border-4 border-[#555] z-30 border-b-transparent"></div>

                    <div class="grid md:grid-cols-2 gap-0 border border-[#231f1d]">
                        
                        <div class="p-8 md:p-12 relative overflow-hidden">
                            <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/diagonal-stripes.png')] opacity-10 pointer-events-none"></div>
                            
                            <span class="font-typewriter text-xs font-bold text-[#3a5a40] uppercase tracking-widest border border-[#3a5a40] px-2 py-1 bg-[#e8f5e9]">
                                Project No. 001
                            </span>
                            
                            <h3 class="font-marker text-5xl text-[#231f1d] mt-6 mb-4 uppercase">
                                {{ $projects[0]['name'] ?? 'Main Project' }}
                            </h3>
                            
                            <p class="font-hand text-2xl text-[#4e342e] mb-8 leading-relaxed">
                                {{ $projects[0]['description'] ?? 'Deskripsi project utama.' }}
                            </p>
                            
                            <div class="flex gap-4">
                                <a href="/" class="bg-[#231f1d] text-white px-6 py-3 font-typewriter text-xs font-bold uppercase hover:bg-[#3a5a40] transition shadow-[4px_4px_0px_#999]">
                                    See Details ->
                                </a>
                            </div>
                        </div>

                        <div class="relative h-full min-h-[300px] bg-[#f0f0f0] flex items-center justify-center overflow-hidden border-l border-[#231f1d]">
                            <img src="{{ asset($projects[0]['image'] ?? 'img/dashboard-preview.jpg') }}" 
                                 alt="Preview" 
                                 class="w-[90%] h-[90%] object-cover shadow-lg rotate-2 border-4 border-white transform group-hover:scale-105 transition duration-700">
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                @forelse($projects as $project)
                <div class="group relative">
                    
                    <div class="absolute -top-3 left-1/2 -translate-x-1/2 w-20 h-8 bg-white/40 rotate-[-2deg] z-20 shadow-sm border-l border-r border-white/60 backdrop-blur-[1px]"></div>

                    <div class="bg-white p-6 h-full shadow-[2px_2px_8px_rgba(0,0,0,0.05)] border border-gray-200 flex flex-col transition-all duration-300 hover:shadow-[5px_5px_15px_rgba(0,0,0,0.1)] hover:-translate-y-1">
                        
                        <div class="flex justify-between items-start mb-4">
                            <div class="text-3xl opacity-80 group-hover:scale-110 transition">
                                @if($loop->index === 0) 📐
                                @elseif($loop->index === 1) 🖊️
                                @elseif($loop->index === 2) 📊
                                @else 💡
                                @endif
                            </div>
                            <span class="font-hand text-lg font-bold
                                @if($project['status'] === 'Active') text-green-700
                                @else text-red-700
                                @endif">
                                {{ $project['status'] }}
                                <svg class="w-full h-1" viewBox="0 0 50 5" preserveAspectRatio="none"><path d="M0,2 Q5,5 10,2 T20,2 T30,2 T40,2 T50,2" stroke="currentColor" fill="none"/></svg>
                            </span>
                        </div>

                        <h4 class="font-typewriter text-xl font-bold text-[#231f1d] mb-2">
                            {{ $project['name'] }}
                        </h4>
                        
                        <p class="font-hand text-xl text-gray-600 mb-6 leading-snug flex-grow">
                            {{ $project['description'] }}
                        </p>
                        
                        @if($project['technologies'] && count($project['technologies']) > 0)
                        <div class="flex flex-wrap gap-2 mt-auto">
                            @foreach($project['technologies'] as $tech)
                            <span class="font-typewriter text-[10px] px-2 py-1 bg-[#e0ded5] text-[#231f1d]">
                                {{ $tech }}
                            </span>
                            @endforeach
                        </div>
                        @endif
                    </div>
                </div>
                @empty
                <div class="col-span-3 text-center py-20 border-2 border-dashed border-gray-300 rounded-lg">
                    <p class="font-hand text-2xl text-gray-400">Halaman masih kosong...</p>
                </div>
                @endforelse
            </div>

        </div>
    </div>
</div>

<footer class="relative pb-16 bg-[#231f1d] text-[#a8a29e] overflow-hidden -mt-2 pt-24 border-t-4 border-[#3a5a40]">
    
    <div class="absolute top-0 left-0 w-full h-16 bg-gradient-to-b from-black/20 to-transparent pointer-events-none"></div>

    <div class="max-w-5xl mx-auto px-6 relative z-20 text-center">
        
        <h3 class="font-marker text-3xl text-[#e6e2dd] mb-8">Get In Touch</h3>
        
        <div class="flex justify-center gap-6">
            <a href="#" class="w-12 h-12 flex items-center justify-center bg-[#3a5a40] text-white rounded-sm hover:bg-white hover:text-[#3a5a40] transition duration-300 shadow-lg font-bold font-typewriter">
                TW
            </a>
            <a href="#" class="w-12 h-12 flex items-center justify-center bg-[#3a5a40] text-white rounded-sm hover:bg-white hover:text-[#3a5a40] transition duration-300 shadow-lg font-bold font-typewriter">
                GH
            </a>
            <a href="#" class="w-12 h-12 flex items-center justify-center bg-[#3a5a40] text-white rounded-sm hover:bg-white hover:text-[#3a5a40] transition duration-300 shadow-lg font-bold font-typewriter">
                DR
            </a>
        </div>

        <div class="mt-12 opacity-60">
            <p class="font-typewriter text-xs text-[#a1887f] tracking-[0.2em] uppercase">
                © 2026 KIA Studio • Samarinda
            </p>
        </div>
    </div>
</footer>
@endsection