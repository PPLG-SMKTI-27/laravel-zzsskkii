@extends('layout.app')

@section('title', 'KIA — Digital Designer Portfolio')

@section('content')
    <section class="min-h-screen flex flex-col justify-center px-6 md:px-12 pt-20">
        <div class="max-w-7xl mx-auto w-full">
            <h1 class="text-huge font-black leading-[0.85] tracking-tighter uppercase text-emerald-800">
                Digital<br>
                <span class="ml-0 md:ml-24 text-emerald-600">Designer</span>
            </h1>
            
            <div class="grid md:grid-cols-12 mt-12 gap-8 items-end">
                <div class="md:col-span-4 border-l-4 border-emerald-500 pl-6 py-2">
                    <p class="text-lg font-medium leading-relaxed">
                        Menciptakan pengalaman visual yang bermakna melalui desain yang presisi dan estetika yang abadi. Berbasis di Indonesia, bekerja secara global.
                    </p>
                </div>
                <div class="md:col-span-8 overflow-hidden rounded-sm">
                    <img src="{{ asset('img/hero-portfolio.jpg') }}" 
                         alt="Hero Work" 
                         class="w-full h-[400px] object-cover grayscale hover:grayscale-0 transition duration-700">
                </div>
            </div>
        </div>
    </section>

    <section id="work" class="py-32 px-6">
        <div class="max-w-7xl mx-auto">
            <h2 class="text-xs font-bold uppercase tracking-[0.3em] text-emerald-500 mb-20">Proyek Pilihan / 2024 — 2026</h2>
            
            <div class="grid md:grid-cols-12 gap-12 items-center mb-40 group">
                <div class="md:col-span-7 overflow-hidden bg-emerald-100">
                    <img src="{{ asset('img/project-1.jpg') }}" 
                         alt="Project 1" 
                         class="w-full aspect-video object-cover transform group-hover:scale-105 transition duration-1000">
                </div>
                <div class="md:col-span-5">
                    <span class="text-sm font-mono text-emerald-400 mb-4 block">01/</span>
                    <h3 class="text-4xl font-bold mb-4 uppercase tracking-tight">Eco-Commerce Interface</h3>
                    <p class="text-gray-600 mb-8 leading-relaxed">Transformasi digital untuk brand fashion berkelanjutan dengan fokus pada konversi dan narasi visual.</p>
                    <a href="#" class="inline-block border-b-2 border-emerald-800 pb-1 text-sm font-black uppercase tracking-widest hover:text-emerald-500 hover:border-emerald-500 transition">View Case Study</a>
                </div>
            </div>

            <div class="grid md:grid-cols-12 gap-12 items-center mb-40 group">
                <div class="md:col-span-5 order-2 md:order-1">
                    <span class="text-sm font-mono text-emerald-400 mb-4 block">02/</span>
                    <h3 class="text-4xl font-bold mb-4 uppercase tracking-tight">Corporate Identity</h3>
                    <p class="text-gray-600 mb-8 leading-relaxed">Membangun kembali identitas visual perusahaan teknologi hijau agar lebih relevan di pasar modern.</p>
                    <a href="#" class="inline-block border-b-2 border-emerald-800 pb-1 text-sm font-black uppercase tracking-widest hover:text-emerald-500 hover:border-emerald-500 transition">View Case Study</a>
                </div>
                <div class="md:col-span-7 order-1 md:order-2 overflow-hidden bg-emerald-100">
                    <img src="{{ asset('img/project-2.jpg') }}" 
                         alt="Project 2" 
                         class="w-full aspect-video object-cover transform group-hover:scale-105 transition duration-1000">
                </div>
            </div>
        </div>
    </section>

    <section id="about" class="bg-emerald-900 py-32 text-amber-50">
        <div class="max-w-5xl mx-auto px-6 grid md:grid-cols-2 gap-20 items-center">
            <div>
                <h2 class="text-5xl font-black uppercase tracking-tighter mb-8">Filosofi<br>Desain</h2>
                <p class="text-emerald-200 text-lg leading-relaxed mb-6">
                    Saya percaya bahwa desain yang baik bukan hanya tentang bagaimana sesuatu terlihat, tetapi bagaimana itu berfungsi dan memberikan perasaan kepada penggunanya.
                </p>
                <div class="flex gap-4">
                    <div class="h-[1px] w-12 bg-emerald-500 mt-3"></div>
                    <p class="text-sm uppercase tracking-widest font-bold">KIA — Creative Mind</p>
                </div>
            </div>
            <div class="relative">
                <img src="{{ asset('img/profile.jpg') }}" alt="Kia Profile" class="w-full rounded-sm grayscale contrast-125">
                <div class="absolute -bottom-6 -left-6 bg-emerald-500 p-8 hidden md:block">
                    <p class="text-emerald-950 font-black text-2xl">EST 1998.</p>
                </div>
            </div>
        </div>
    </section>

    <footer id="contact" class="py-24 px-6">
        <div class="max-w-7xl mx-auto text-center">
            <h2 class="text-xs font-bold uppercase tracking-[0.5em] text-emerald-500 mb-8">Katakan Halo</h2>
            <a href="mailto:hello@kia.com" class="text-3xl md:text-7xl font-black text-emerald-800 hover:text-emerald-500 transition duration-300 break-words">HELLO@KIA.COM</a>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 mt-32 border-t border-emerald-100 pt-12">
                <div class="text-left">
                    <p class="text-[10px] font-bold uppercase tracking-widest text-emerald-400 mb-4">Sosial</p>
                    <ul class="space-y-2 font-bold uppercase text-xs">
                        <li><a href="#" class="hover:opacity-50">Instagram</a></li>
                        <li><a href="#" class="hover:opacity-50">LinkedIn</a></li>
                        <li><a href="#" class="hover:opacity-50">Behance</a></li>
                    </ul>
                </div>
                <div class="text-left">
                    <p class="text-[10px] font-bold uppercase tracking-widest text-emerald-400 mb-4">Lokasi</p>
                    <p class="font-bold uppercase text-xs">Jakarta,<br>Indonesia</p>
                </div>
                <div class="md:col-span-2 text-right self-end">
                    <p class="text-[10px] font-medium text-gray-400">© 2026 KIA. DESIGNED WITH PRECISION.</p>
                </div>
            </div>
        </div>
    </footer>
@endsection