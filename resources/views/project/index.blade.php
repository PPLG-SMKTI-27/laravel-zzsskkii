@extends('layout.app')

@section('title', 'Projects — KIA')

@section('content')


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

    .paper-card {
        box-shadow: 0 10px 30px rgba(35, 31, 29, 0.08);
    }
</style>

@php
    $featuredProject = $projects->first();
    $totalProjects = $projects->count();
    $totalCategories = $projects->pluck('category')->filter()->unique()->count();
    $totalTechnologies = $projects
        ->flatMap(fn ($project) => is_array($project->technologies) ? $project->technologies : [])
        ->filter()
        ->unique()
        ->count();
    $statusPalette = [
        'Active' => 'text-green-700 bg-green-100 border-green-200',
        'In Development' => 'text-blue-700 bg-blue-100 border-blue-200',
        'Completed' => 'text-amber-700 bg-amber-100 border-amber-200',
    ];
    $resolveImageUrl = function ($image) {
        if (empty($image)) {
            return asset('img/dashboard-preview.jpg');
        }

        if (\Illuminate\Support\Str::startsWith($image, ['http://', 'https://'])) {
            return $image;
        }

        if (\Illuminate\Support\Str::startsWith($image, 'storage/')) {
            return asset($image);
        }

        return asset('storage/' . ltrim($image, '/'));
    };
@endphp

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

            <section class="grid md:grid-cols-3 gap-4 mb-12">
                <div class="paper-card bg-white border border-[#d6d2c4] p-4 rotate-[-1deg]">
                    <p class="font-typewriter text-[10px] text-[#5d4037] uppercase tracking-[0.2em]">Total Projects</p>
                    <p class="font-marker text-4xl text-[#231f1d] mt-1">{{ $totalProjects }}</p>
                </div>
                <div class="paper-card bg-white border border-[#d6d2c4] p-4 rotate-[1deg]">
                    <p class="font-typewriter text-[10px] text-[#5d4037] uppercase tracking-[0.2em]">Categories</p>
                    <p class="font-marker text-4xl text-[#231f1d] mt-1">{{ $totalCategories }}</p>
                </div>
                <div class="paper-card bg-white border border-[#d6d2c4] p-4 rotate-[-1deg]">
                    <p class="font-typewriter text-[10px] text-[#5d4037] uppercase tracking-[0.2em]">Tech Stack</p>
                    <p class="font-marker text-4xl text-[#231f1d] mt-1">{{ $totalTechnologies }}</p>
                </div>
            </section>

            <div class="relative group mb-20">
                <div class="bg-white p-2 paper-card rotate-[-1deg] border border-gray-300 relative">
                    
                    <div class="absolute -top-4 right-20 w-8 h-16 rounded-full border-4 border-[#555] z-30 border-b-transparent"></div>

                    <div class="grid md:grid-cols-2 gap-0 border border-[#231f1d]">

                        <div class="p-8 md:p-12 relative overflow-hidden">
                            <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/diagonal-stripes.png')] opacity-10 pointer-events-none"></div>

                            <span class="font-typewriter text-xs font-bold text-[#3a5a40] uppercase tracking-widest border border-[#3a5a40] px-2 py-1 bg-[#e8f5e9]">
                                Project No. 001
                            </span>

                            <h3 class="font-marker text-5xl text-[#231f1d] mt-6 mb-4 uppercase">
                                {{ $featuredProject->name ?? 'Main Project' }}
                            </h3>

                            <div class="flex flex-wrap gap-2 mb-5">
                                @if ($featuredProject)
                                    <span class="font-typewriter text-[10px] px-3 py-1 border border-[#231f1d] uppercase tracking-widest bg-[#f7f5e6]">
                                        {{ $featuredProject->category ?: 'General' }}
                                    </span>
                                    <span class="font-typewriter text-[10px] px-3 py-1 border uppercase tracking-widest {{ $statusPalette[$featuredProject->status] ?? 'text-[#231f1d] bg-gray-100 border-gray-300' }}">
                                        {{ $featuredProject->status }}
                                    </span>
                                @endif
                            </div>

                            <p class="font-hand text-2xl text-[#4e342e] mb-8 leading-relaxed">
                                {{ $featuredProject->description ?? 'Deskripsi project utama.' }}
                            </p>

                            @if ($featuredProject && !empty($featuredProject->technologies))
                                <div class="flex flex-wrap gap-2 mb-8">
                                    @foreach ($featuredProject->technologies as $tech)
                                        <span class="font-typewriter text-[10px] px-2 py-1 bg-[#e0ded5] text-[#231f1d] uppercase tracking-wide">
                                            {{ $tech }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif

                            <div class="flex flex-wrap gap-4">
                                <a href="/" class="bg-[#231f1d] text-white px-6 py-3 font-typewriter text-xs font-bold uppercase hover:bg-[#3a5a40] transition shadow-[4px_4px_0px_#999]">
                                    See Details ->
                                </a>
                                <a href="/dashboard" class="bg-white text-[#231f1d] border border-[#231f1d] px-6 py-3 font-typewriter text-xs font-bold uppercase hover:bg-[#f7f5e6] transition">
                                    Open Dashboard
                                </a>
                            </div>
                        </div>

                        <div class="relative h-full min-h-[300px] bg-[#efefef] p-6 border-l border-[#231f1d]">
                            <p class="font-typewriter text-xs text-[#5d4037] uppercase tracking-[0.18em] mb-3">Preview</p>
                            <div class="h-[260px] md:h-[320px] bg-white border border-[#d4d4d4] shadow-inner p-3">
                                <img src="{{ $resolveImageUrl($featuredProject->image ?? null) }}"
                                     alt="{{ $featuredProject->name ?? 'Project Preview' }}"
                                     class="w-full h-full object-cover shadow-lg rotate-1 border-4 border-white transform group-hover:scale-[1.02] transition duration-500"
                                     onerror="this.src='{{ asset('img/dashboard-preview.jpg') }}'">
                            </div>
                            @if ($featuredProject)
                                <div class="mt-4 grid grid-cols-2 gap-2">
                                    <div class="bg-white border border-[#d4d4d4] p-2">
                                        <p class="font-typewriter text-[10px] uppercase text-[#5d4037]">Category</p>
                                        <p class="font-hand text-lg text-[#231f1d] leading-tight">{{ $featuredProject->category ?: '-' }}</p>
                                    </div>
                                    <div class="bg-white border border-[#d4d4d4] p-2">
                                        <p class="font-typewriter text-[10px] uppercase text-[#5d4037]">Tech Used</p>
                                        <p class="font-hand text-lg text-[#231f1d] leading-tight">{{ count($featuredProject->technologies ?? []) }}</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            @php
                $projectCards = $projects->count() > 1 ? $projects->slice(1) : $projects;
            @endphp

            <div class="grid md:grid-cols-3 gap-8">
                @forelse($projectCards as $project)
                <div class="group relative">
                    <div class="absolute -top-3 left-1/2 -translate-x-1/2 w-20 h-8 bg-white/40 rotate-[-2deg] z-20 shadow-sm border-l border-r border-white/60 backdrop-blur-[1px]"></div>

                    <div class="bg-white p-6 h-full shadow-[2px_2px_8px_rgba(0,0,0,0.05)] border border-gray-200 flex flex-col transition-all duration-300 hover:shadow-[5px_5px_15px_rgba(0,0,0,0.1)] hover:-translate-y-1">
                        <div class="h-40 mb-4 bg-[#efefef] border border-[#d4d4d4] p-2">
                            <img src="{{ $resolveImageUrl($project->image ?? null) }}"
                                 alt="{{ $project->name }}"
                                 class="w-full h-full object-cover"
                                 onerror="this.src='{{ asset('img/dashboard-preview.jpg') }}'">
                        </div>

                        <div class="flex justify-between items-start mb-4">
                            <div class="font-typewriter text-xs px-2 py-1 border border-[#231f1d] text-[#231f1d] uppercase tracking-wider">
                                #{{ str_pad((string) ($loop->index + 1), 2, '0', STR_PAD_LEFT) }}
                            </div>
                            <span class="font-typewriter text-[10px] font-bold px-2 py-1 border uppercase tracking-widest {{ $statusPalette[$project->status] ?? 'text-[#231f1d] bg-gray-100 border-gray-300' }}">
                                {{ $project->status }}
                                <svg class="w-full h-1" viewBox="0 0 50 5" preserveAspectRatio="none"><path d="M0,2 Q5,5 10,2 T20,2 T30,2 T40,2 T50,2" stroke="currentColor" fill="none"/></svg>
                            </span>
                        </div>

                        <h4 class="font-typewriter text-xl font-bold text-[#231f1d] mb-2">
                            {{ $project->name }}
                        </h4>

                        <p class="font-typewriter text-[10px] tracking-[0.16em] uppercase text-[#5d4037] mb-2">
                            {{ $project->category ?: 'General' }}
                        </p>

                        <p class="font-hand text-xl text-gray-600 mb-6 leading-snug flex-grow">
                            {{ $project->description }}
                        </p>

                        @if($project->technologies && count($project->technologies) > 0)
                        <div class="flex flex-wrap gap-2 mt-auto">
                            @foreach($project->technologies as $tech)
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
