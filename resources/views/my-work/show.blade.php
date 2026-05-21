@extends('layout.app')

@section('title', $work['title'] . ' — My Work')

@section('content')
<section class="min-h-screen px-6 pt-32 pb-24 bg-[#f7f5e6] relative overflow-hidden">
    <div class="absolute inset-0 pointer-events-none opacity-60"
         style="background-image: linear-gradient(#e0ded5 1px, transparent 1px), linear-gradient(90deg, #e0ded5 1px, transparent 1px); background-size: 40px 40px;">
    </div>

    <div class="max-w-5xl mx-auto relative z-10">
        <a href="/" class="inline-block mb-8 bg-white border border-stone-300 px-4 py-2 font-typewriter text-xs uppercase tracking-[0.18em] text-stone-700 hover:bg-stone-100 transition">
            Kembali
        </a>

        <div class="grid md:grid-cols-2 gap-10 items-start">
            <div class="bg-white p-4 shadow-lg border border-stone-300 rotate-[-1deg]">
                <img src="{{ asset($work['image']) }}" alt="{{ $work['title'] }}" class="w-full aspect-[4/3] object-cover border-2 border-stone-900">
            </div>

            <div>
                <div class="inline-block bg-emerald-100 text-emerald-800 px-4 py-2 border border-emerald-200 font-typewriter text-xs uppercase tracking-[0.2em]">
                    My Work
                </div>

                <h1 class="font-marker text-5xl md:text-6xl text-stone-900 mt-6 leading-[0.95]">
                    {{ $work['title'] }}
                </h1>

                <p class="font-hand text-2xl text-stone-600 mt-5">
                    {{ $work['subtitle'] }}
                </p>

                <div class="mt-8 bg-white border border-stone-300 p-5 shadow-sm rotate-[1deg]">
                    <p class="font-hand text-xl text-stone-700 leading-relaxed">
                        {{ $work['description'] }}
                    </p>
                </div>

                <div class="mt-8">
                    <p class="font-typewriter text-xs uppercase tracking-[0.18em] text-stone-500 mb-3">Teknologi / Fokus</p>
                    <div class="flex flex-wrap gap-3">
                        @foreach ($work['stack'] as $item)
                            <span class="bg-white border border-stone-300 px-3 py-2 font-typewriter text-xs uppercase tracking-[0.16em] text-stone-700">
                                {{ $item }}
                            </span>
                        @endforeach
                    </div>
                </div>

                <div class="mt-8 bg-[#fffdf8] border border-stone-300 p-5">
                    <p class="font-typewriter text-xs uppercase tracking-[0.18em] text-stone-500 mb-2">Lokasi Folder</p>
                    <p class="font-hand text-xl text-stone-700 break-all">{{ $work['folder'] }}</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
