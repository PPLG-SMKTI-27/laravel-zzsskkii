@extends('layout.app')

@section('title', 'KIA — Creative Scrapbook')

@section('content')
    <style>
        /* Import Fonts: Marker (Judul), Patrick Hand (Tulisan), Courier (Isi) */
        @import url('https://fonts.googleapis.com/css2?family=Courier+Prime:wght@400;700&family=Patrick+Hand&family=Permanent+Marker&display=swap');
        
        body { 
            font-family: 'Courier Prime', monospace; 
            background-color: #f7f5e6;
            /* Pola Grid Kertas Tulis */
            background-image: linear-gradient(#e0ded5 1px, transparent 1px), linear-gradient(90deg, #e0ded5 1px, transparent 1px);
            background-size: 40px 40px;
        }

        .font-marker { font-family: 'Permanent Marker', cursive; }
        .font-hand { font-family: 'Patrick Hand', cursive; }
        
        /* Efek Selotip (Tape) */
        .tape {
            position: absolute;
            height: 30px;
            width: 100px;
            background-color: rgba(255, 255, 255, 0.4);
            box-shadow: 0 1px 3px rgba(0,0,0,0.2);
            backdrop-filter: blur(2px);
            z-index: 10;
        }
        .tape-yellow { background-color: rgba(250, 204, 21, 0.6); }
        .tape-pink { background-color: rgba(244, 114, 182, 0.6); }
        .tape-blue { background-color: rgba(96, 165, 250, 0.6); }

        /* Efek Kertas Polaroid */
        .polaroid {
            background: white;
            padding: 1rem 1rem 3rem 1rem;
            box-shadow: 5px 5px 15px rgba(0,0,0,0.15);
            transition: transform 0.3s ease;
        }
        .polaroid:hover {
            transform: scale(1.02) rotate(0deg) !important;
            z-index: 20;
        }

        /* Scribble Animation */
        .scribble-hover:hover {
            animation: shake 0.5s cubic-bezier(.36,.07,.19,.97) both;
        }
        @keyframes shake {
            10%, 90% { transform: translate3d(-1px, 0, 0) rotate(-1deg); }
            20%, 80% { transform: translate3d(2px, 0, 0) rotate(2deg); }
            30%, 50%, 70% { transform: translate3d(-4px, 0, 0) rotate(-4deg); }
            40%, 60% { transform: translate3d(4px, 0, 0) rotate(4deg); }
        }

        /* Rotating Pig Animation */
        @keyframes rotatePig {
            0% { 
                transform: rotate(0deg);
            }
            100% { 
                transform: rotate(360deg);
            }
        }

        .rotating-pig {
            animation: rotatePig 3s linear infinite;
            display: inline-block;
            transform-origin: center center;
        }
    </style>

    <div class="text-stone-800 overflow-x-hidden">

        <nav class="fixed top-0 w-full z-50 pt-4 px-4 pointer-events-none">
            <div class="max-w-6xl mx-auto flex justify-between items-start pointer-events-auto">
                <a href="/" class="bg-stone-900 text-white p-3 -rotate-2 shadow-lg hover:rotate-2 transition transform inline-block">
                    <span class="font-marker text-xl tracking-widest">KIA STUDIO</span>
                </a>
                
                <div class="hidden md:flex gap-6 bg-white px-6 py-3 shadow-md rotate-1 border border-stone-200" 
                     style="clip-path: polygon(2% 0, 100% 2%, 98% 100%, 0% 98%);">
                    <a href="#work" class="font-hand text-xl font-bold hover:text-emerald-600 hover:underline decoration-wavy decoration-2">My Work</a>
                    <a href="#services" class="font-hand text-xl font-bold hover:text-emerald-600 hover:underline decoration-wavy decoration-2">Services</a>
                    <a href="#about" class="font-hand text-xl font-bold hover:text-emerald-600 hover:underline decoration-wavy decoration-2">About Me</a>
                </div>

                <a href="mailto:zskirahma1210@gmail.com" class="bg-emerald-500 text-white px-6 py-2 font-hand font-bold text-lg rounded-full shadow-lg hover:bg-emerald-600 hover:scale-110 transition -rotate-3">
                    Say Hello! ✎
                </a>
            </div>
        </nav>

        <header class="min-h-screen flex flex-col items-center justify-center px-6 pt-32 pb-20 relative">
            <div class="max-w-6xl w-full grid md:grid-cols-2 gap-12 items-center">
                <div class="relative z-10 order-2 md:order-1">
                    <div class="inline-block bg-yellow-200 px-4 py-1 -rotate-2 mb-4 shadow-sm border-2 border-dashed border-yellow-400">
                        <p class="font-hand text-xl font-bold text-stone-700">Hi, I'm Kia ! </p>
                    </div>
                    
                    <h1 class="font-marker text-6xl md:text-8xl text-stone-900 leading-[0.9] mb-6 drop-shadow-sm rotate-1">
                        DIGITAL <br>
                        <span class="text-emerald-600 relative inline-block">
                            DESIGNER
                            <svg class="absolute w-full h-4 -bottom-2 left-0 text-yellow-400 -z-10" viewBox="0 0 100 10" preserveAspectRatio="none"><path d="M0 5 Q 50 10 100 5" stroke="currentColor" stroke-width="8" fill="none" /></svg>
                        </span>
                    </h1>

                    <p class="text-lg md:text-xl leading-relaxed bg-white/80 p-4 shadow-sm border border-stone-300 rounded-lg -rotate-1 max-w-lg relative">
                        <span class="absolute -top-3 left-1/2 w-4 h-4 rounded-full bg-red-400 shadow-sm border border-red-500"></span>
                        Menciptakan desain yang "fun", fungsional, dan penuh cerita. Berbasis di Indonesia, siap mewarnai internet.
                    </p>
                </div>

                <div class="relative order-1 md:order-2 flex justify-center">
                    <div class="tape tape-pink -top-4 left-1/3 -rotate-3"></div>
                    <div class="tape tape-blue bottom-10 -right-4 rotate-12"></div>

                    <div class="polaroid rotate-3 max-w-sm w-full">
                        <img src="{{ asset('img/hero-portfolio.jpg') }}" alt="Me Working" class="w-full h-[400px] object-cover grayscale contrast-125 border-2 border-stone-100">
                        <div class="mt-4 text-center font-hand text-2xl text-stone-500">
                            My messy workspace 📸
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <div class="bg-stone-900 text-white py-6 -rotate-1 scale-105 border-y-4 border-dashed border-stone-600 overflow-hidden relative z-20 shadow-xl">
            <div class="max-w-7xl mx-auto px-6 flex justify-between items-center font-marker text-2xl opacity-70 tracking-widest">
                <span>GOOGLE</span>
                <span>SPOTIFY</span>
                <span>AIRBNB</span>
                <span class="hidden md:inline">NETFLIX</span>
            </div>
        </div>

        <section id="work" class="py-32 px-6">
            <div class="max-w-6xl mx-auto">
                <div class="flex flex-col items-center mb-20">
                    <h2 class="font-marker text-5xl md:text-6xl mb-4 relative inline-block">
                        Selected Projects
                        <svg class="absolute w-[120%] -bottom-4 -left-[10%] text-emerald-500" height="20" viewBox="0 0 100 20" preserveAspectRatio="none">
                            <path d="M0,10 Q50,20 100,5" fill="none" stroke="currentColor" stroke-width="3"/>
                        </svg>
                    </h2>
                </div>

                <div class="grid md:grid-cols-2 gap-16 md:gap-24">
                    <div class="group relative">
                        <div class="tape tape-yellow -top-3 left-1/2 -translate-x-1/2 rotate-2"></div>
                        <div class="polaroid -rotate-2 group-hover:rotate-1 transition duration-500 bg-white p-3 pb-4">
                            <div class="overflow-hidden border-2 border-stone-900 rounded-sm">
                                <img src="{{ asset('img/project-1.jpg') }}" class="w-full aspect-[4/3] object-cover hover:scale-110 transition duration-700">
                            </div>
                            <div class="mt-4 flex justify-between items-start px-2">
                                <div>
                                    <h3 class="font-bold text-2xl">NeoBank App</h3>
                                    <p class="font-hand text-stone-500 text-lg">Mobile UI, Fintech</p>
                                </div>
                            </div>
                            <a href="#" class="block mt-4 text-center bg-stone-900 text-white font-hand py-2 rounded-sm hover:bg-emerald-600 transition">See Details -></a>
                        </div>
                    </div>

                    <div class="group relative md:mt-20">
                        <div class="tape tape-pink -top-3 right-10 -rotate-45"></div>
                        <div class="polaroid rotate-1 group-hover:-rotate-1 transition duration-500 bg-white p-3 pb-4">
                            <div class="overflow-hidden border-2 border-stone-900 rounded-sm">
                                <img src="{{ asset('img/project-2.jpg') }}" class="w-full aspect-[4/3] object-cover hover:scale-110 transition duration-700">
                            </div>
                            <div class="mt-4 flex justify-between items-start px-2">
                                <div>
                                    <h3 class="font-bold text-2xl">Kopi Kenangan</h3>
                                    <p class="font-hand text-stone-500 text-lg">Website, E-commerce</p>
                                </div>
                            </div>
                            <a href="#" class="block mt-4 text-center bg-stone-900 text-white font-hand py-2 rounded-sm hover:bg-emerald-600 transition">See Details -></a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <footer class="relative mt-40 pb-16 bg-[#231f1d] text-[#a8a29e] overflow-hidden border-t-4 border-[#3a5a40]">
            <div class="absolute inset-0 opacity-10 pointer-events-none" style="background-image: url('https://www.transparenttextures.com/patterns/wood-pattern.png'); filter: invert(1);"></div>

            <div class="max-w-5xl mx-auto px-6 relative z-20">
                <div class="flex flex-wrap justify-center items-start gap-8 md:gap-16 -mt-4">
                    
                    <!-- Rotating Pink Pig in Footer -->
                    <div class="group relative mt-12 transition-transform duration-500 hover:z-30 origin-top hover:rotate-6">
                        <div class="flex justify-center items-center">
                            <div class="rotating-pig">
                                <svg width="150" height="150" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                                    <!-- Body -->
                                    <ellipse cx="50" cy="55" rx="35" ry="30" fill="#EC4899" stroke="#DB2777" stroke-width="2"/>
                                    
                                    <!-- Head -->
                                    <circle cx="50" cy="30" r="20" fill="#EC4899" stroke="#DB2777" stroke-width="2"/>
                                    
                                    <!-- Snout -->
                                    <ellipse cx="50" cy="25" rx="10" ry="8" fill="#F472B6" stroke="#DB2777" stroke-width="1.5"/>
                                    
                                    <!-- Nostrils -->
                                    <circle cx="47" cy="25" r="1.5" fill="#DB2777"/>
                                    <circle cx="53" cy="25" r="1.5" fill="#DB2777"/>
                                    
                                    <!-- Eyes -->
                                    <circle cx="42" cy="26" r="2" fill="#1F2937"/>
                                    <circle cx="58" cy="26" r="2" fill="#1F2937"/>
                                    
                                    <!-- Ears -->
                                    <ellipse cx="38" cy="15" rx="6" ry="12" fill="#EC4899" stroke="#DB2777" stroke-width="1.5" transform="rotate(-30 38 15)"/>
                                    <ellipse cx="62" cy="15" rx="6" ry="12" fill="#EC4899" stroke="#DB2777" stroke-width="1.5" transform="rotate(30 62 15)"/>
                                    
                                    <!-- Legs -->
                                    <rect x="30" y="80" width="8" height="15" rx="4" fill="#EC4899" stroke="#DB2777" stroke-width="1.5"/>
                                    <rect x="45" y="80" width="8" height="15" rx="4" fill="#EC4899" stroke="#DB2777" stroke-width="1.5"/>
                                    <rect x="60" y="80" width="8" height="15" rx="4" fill="#EC4899" stroke="#DB2777" stroke-width="1.5"/>
                                    
                                    <!-- Tail -->
                                    <path d="M 80 50 Q 95 45 92 35" stroke="#DB2777" stroke-width="2.5" fill="none" stroke-linecap="round"/>
                                    
                                    <!-- Belly spot -->
                                    <ellipse cx="50" cy="60" rx="15" ry="12" fill="#F472B6" opacity="0.6"/>
                                </svg>
                            </div>
                        </div>
                        <p class="font-hand text-center text-[#EC4899] font-bold text-sm mt-3 tracking-widest">PINK PIG 🐷</p>
                    </div>
                    
                    <a href="https://www.instagram.com/zskirhma" target="_blank" rel="noopener noreferrer" class="group relative mt-12 transition-transform duration-500 hover:z-30 origin-top hover:rotate-6">
                        <div class="absolute -top-4 left-1/2 -translate-x-1/2 w-3 h-8 bg-[#6d4c41] rounded-sm shadow-md z-20 border-r border-[#3e2723]"></div>
                        <div class="bg-[#f5f5f0] p-3 pb-6 w-36 shadow-xl transform -rotate-2 group-hover:rotate-0 transition duration-300">
                            <div class="bg-[#d7ccc8] h-28 w-full flex items-center justify-center text-[#5d4037] border border-[#d7ccc8] group-hover:bg-[#E1306C] group-hover:text-white transition-colors duration-500">
                                <svg class="w-10 h-10" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.85-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                            </div>
                            <p class="font-hand text-center text-[#5d4037] font-bold text-sm mt-3 tracking-widest">INSTAGRAM</p>
                        </div>
                    </a>

                    <div class="group relative mx-4 transition-transform duration-700 ease-in-out hover:scale-105 origin-top hover:rotate-1">
                        <div class="absolute -top-16 left-1/2 -translate-x-1/2 w-[2px] h-16 bg-[#bcaaa4]"></div>
                        <div class="absolute -top-1 left-1/2 -translate-x-1/2 w-3 h-3 bg-[#a1887f] rounded-full z-30 shadow-sm"></div>
                        <div class="bg-[#e6e2dd] p-10 rounded-sm shadow-[0_20px_50px_rgba(0,0,0,0.5)] border border-[#d7ccc8] max-w-sm text-center relative mt-1">
                            <h2 class="font-marker text-5xl text-[#3e2723] mb-2 opacity-90">LET'S TALK</h2>
                            <p class="font-courier text-[#5d4037] mb-8 text-sm uppercase tracking-widest opacity-70">Open for Collaboration</p>
                            <a href="mailto:zskirahma1210@gmail.com" class="inline-block bg-[#3a5a40] text-[#dad7cd] px-8 py-3 font-courier text-lg rounded-sm shadow-lg hover:bg-[#344e41] hover:text-white transition-all transform group-hover:-translate-y-1 border border-[#344e41]">
                                zskirahma1210@gmail.com
                            </a>
                        </div>
                    </div>

                    <a href="https://www.tiktok.com/@zskamdya" target="_blank" rel="noopener noreferrer" class="group relative mt-16 transition-transform duration-500 hover:z-30 origin-top hover:-rotate-6">
                        <div class="absolute -top-4 left-1/2 -translate-x-1/2 w-3 h-8 bg-[#6d4c41] rounded-sm shadow-md z-20 border-r border-[#3e2723]"></div>
                        <div class="bg-[#f5f5f0] p-3 pb-6 w-36 shadow-xl transform rotate-2 group-hover:rotate-0 transition duration-300">
                            <div class="bg-[#d7ccc8] h-28 w-full flex items-center justify-center text-[#5d4037] border border-[#d7ccc8] group-hover:bg-black group-hover:text-white transition-colors duration-500">
                                <svg class="w-10 h-10" fill="currentColor" viewBox="0 0 24 24"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.17-2.89-.6-4.09-1.47-.88-.64-1.61-1.47-2.11-2.44-.01 2.81.01 5.62-.02 8.43-.01 1.67-.44 3.4-1.49 4.73-1.04 1.34-2.61 2.22-4.28 2.45-1.51.22-3.13.01-4.52-.66-1.5-.72-2.69-2.07-3.19-3.67-.54-1.63-.38-3.48.46-4.99 1.12-2.02 3.44-3.23 5.72-3.05.12 0 .23.01.35.03v4.04c-.66-.11-1.35-.11-2.01.06-.8.2-1.52.71-1.92 1.44-.56.91-.5 2.15.13 3 1.05 1.55 3.51 1.6 4.39.08.38-.63.51-1.39.49-2.13-.01-4.72-.01-9.44-.01-14.17z"/></svg>
                            </div>
                            <p class="font-hand text-center text-[#5d4037] font-bold text-sm mt-3 tracking-widest">TIKTOK</p>
                        </div>
                    </a>

                </div>

                <div class="mt-20 text-center border-t border-[#3e2723] pt-8 opacity-60">
                    <p class="font-courier text-xs text-[#a1887f] tracking-[0.2em] uppercase">
                        © 2026 KIA Studio • Samarinda, ID
                    </p>
                </div>
            </div>
        </footer>
    </div>
@endsection