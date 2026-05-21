<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Zaskia  — Creative Portfolio')</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- GSAP & Swup Implementation -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://unpkg.com/swup@4"></script>
    <style>
        /* Menggunakan font sistem yang bersih */
        body { font-family: ui-sans-serif, system-ui, -apple-system, sans-serif; overflow-x: hidden; }
        .text-huge { font-size: clamp(3rem, 10vw, 8rem); }
        
        /* Swup Transition Styles */
        .swup-transition-main {
            transition: opacity 0.4s ease;
        }
        html.is-animating .swup-transition-main {
            opacity: 0;
        }

        /* [INTRO RELOCATED] */
        #intro-overlay {
            position: fixed;
            inset: 0;
            z-index: 99999; /* Higher than anything else */
            background: linear-gradient(135deg, #7dd3fc 0%, #0ea5e9 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            transition: transform 0.8s cubic-bezier(0.85, 0, 0.15, 1), opacity 0.6s ease;
        }

        #intro-overlay.hide {
            pointer-events: none;
            /* Animation handled by GSAP for better 3D control */
        }

        .glass-grid {
            position: absolute;
            inset: 0;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
            grid-template-rows: repeat(auto-fill, minmax(120px, 1fr));
            gap: 1px;
            padding: 1px;
            opacity: 0.4;
        }

        .glass-tile {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
        }

        .road-sign-btn {
            position: relative;
            background-color: #166534; /* Green Sign */
            color: white;
            padding: 2.5rem 5rem;
            border: 6px solid white;
            border-radius: 2rem;
            font-family: 'Permanent Marker', cursive;
            font-size: 3.5rem;
            letter-spacing: 0.1em;
            box-shadow: 0 20px 50px rgba(0,0,0,0.3), inset 0 0 20px rgba(0,0,0,0.2);
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            display: flex;
            align-items: center;
            gap: 2rem;
            user-select: none;
            z-index: 10;
        }

        .road-sign-btn:hover {
            transform: scale(1.05) rotate(-2deg);
            background-color: #15803d;
        }

        .road-sign-btn .icon-p {
            background: white;
            color: #166534;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            font-size: 2rem;
            font-weight: 900;
        }

        .animate-float {
            animation: floatSign 4s ease-in-out infinite;
        }

        @keyframes floatSign {
            0%, 100% { transform: translateY(0) rotate(1deg); }
            50% { transform: translateY(-20px) rotate(-1deg); }
        }
    </style>
    @stack('styles')
</head>

<body class="bg-amber-50 text-emerald-950 selection:bg-emerald-200">

    <!-- Global Intro Overlay (Outside Swup) -->
    <div id="intro-overlay" style="display: none;">
        <div class="glass-grid" id="introGlassGrid"></div>
        <div class="relative animate-float">
            <button id="global-enter-btn" class="road-sign-btn">
                <div class="icon-p">K</div>
                <span>PORTFOLIO</span>
                <span class="arrow">➜</span>
            </button>
            <div class="absolute -bottom-10 left-1/2 -translate-x-1/2 w-4/5 h-4 bg-black/20 blur-xl rounded-full"></div>
        </div>
    </div>

    {{-- Memanggil komponen navbar yang sudah ada --}}
    <x-navbar />

    <main id="swup" class="swup-transition-main">
        @yield('content')
    </main>

    <!-- Footer dengan Animals & Social Links -->
    <footer class="relative mt-40 pb-16 bg-[#231f1d] text-[#a8a29e] overflow-hidden border-t-4 border-[#3a5a40]">
        <div class="absolute inset-0 opacity-10 pointer-events-none" style="background-image: url('https://www.transparenttextures.com/patterns/wood-pattern.png'); filter: invert(1);"></div>

        <style>
            @keyframes slow-wiggle {
                0%, 100% { transform: rotate(-3deg); }
                50% { transform: rotate(3deg); }
            }
            .rotating-animal {
                animation: slow-wiggle 3s ease-in-out infinite;
                transform-origin: top center;
            }
            .delay-1 { animation-delay: 0.5s; }
            .delay-2 { animation-delay: 1s; }
        </style>

        <div class="max-w-6xl mx-auto px-6 relative z-20">
            <div class="flex flex-wrap justify-center items-start gap-6 md:gap-10 -mt-4">
                
                <!-- Pink Pig -->
                <div class="group relative mt-12 transition-transform duration-500 hover:z-30 origin-top hover:rotate-6">
                    <div class="flex justify-center items-center rotating-animal">
                        <svg width="120" height="120" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                            <ellipse cx="50" cy="55" rx="35" ry="30" fill="#EC4899" stroke="#DB2777" stroke-width="2"/>
                            <circle cx="50" cy="30" r="20" fill="#EC4899" stroke="#DB2777" stroke-width="2"/>
                            <ellipse cx="50" cy="25" rx="10" ry="8" fill="#F472B6" stroke="#DB2777" stroke-width="1.5"/>
                            <circle cx="47" cy="25" r="1.5" fill="#DB2777"/>
                            <circle cx="53" cy="25" r="1.5" fill="#DB2777"/>
                            <circle cx="42" cy="26" r="2" fill="#1F2937"/>
                            <circle cx="58" cy="26" r="2" fill="#1F2937"/>
                            <ellipse cx="38" cy="15" rx="6" ry="12" fill="#EC4899" stroke="#DB2777" stroke-width="1.5" transform="rotate(-30 38 15)"/>
                            <ellipse cx="62" cy="15" rx="6" ry="12" fill="#EC4899" stroke="#DB2777" stroke-width="1.5" transform="rotate(30 62 15)"/>
                            <rect x="30" y="80" width="8" height="15" rx="4" fill="#EC4899" stroke="#DB2777" stroke-width="1.5"/>
                            <rect x="45" y="80" width="8" height="15" rx="4" fill="#EC4899" stroke="#DB2777" stroke-width="1.5"/>
                            <rect x="60" y="80" width="8" height="15" rx="4" fill="#EC4899" stroke="#DB2777" stroke-width="1.5"/>
                            <path d="M 80 50 Q 95 45 92 35" stroke="#DB2777" stroke-width="2.5" fill="none" stroke-linecap="round"/>
                            <ellipse cx="50" cy="60" rx="15" ry="12" fill="#F472B6" opacity="0.6"/>
                        </svg>
                    </div>
                    <p class="font-hand text-center text-[#EC4899] font-bold text-xs mt-3 tracking-widest">PINK PIG 🐷</p>
                </div>

                <!-- Instagram Card -->
                <a href="https://www.instagram.com/zskirhma" target="_blank" rel="noopener noreferrer" class="group relative mt-12 transition-transform duration-500 hover:z-30 origin-top hover:rotate-6">
                    <div class="absolute -top-4 left-1/2 -translate-x-1/2 w-3 h-8 bg-[#6d4c41] rounded-sm shadow-md z-20 border-r border-[#3e2723]"></div>
                    <div class="bg-[#f5f5f0] p-3 pb-6 w-32 shadow-xl transform -rotate-2 group-hover:rotate-0 transition duration-300">
                        <div class="bg-[#d7ccc8] h-24 w-full flex items-center justify-center text-[#5d4037] border border-[#d7ccc8] group-hover:bg-[#E1306C] group-hover:text-white transition-colors duration-500">
                            <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.85-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </div>
                        <p class="font-hand text-center text-[#5d4037] font-bold text-xs mt-3 tracking-widest">INSTAGRAM</p>
                    </div>
                </a>

                <!-- Orange Cat -->
                <div class="group relative mt-12 transition-transform duration-500 hover:z-30 origin-top hover:rotate-6">
                    <div class="flex justify-center items-center rotating-animal delay-1">
                        <svg width="120" height="120" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                            <path d="M 30 70 Q 10 65 20 45" stroke="#D97706" stroke-width="3" fill="none" stroke-linecap="round"/>
                            <ellipse cx="50" cy="60" rx="28" ry="22" fill="#F59E0B" stroke="#D97706" stroke-width="2"/>
                            <circle cx="65" cy="40" r="16" fill="#F59E0B" stroke="#D97706" stroke-width="2"/>
                            <polygon points="55,30 52,15 63,26" fill="#F59E0B" stroke="#D97706" stroke-width="1.5"/>
                            <polygon points="75,30 78,15 67,26" fill="#F59E0B" stroke="#D97706" stroke-width="1.5"/>
                            <circle cx="60" cy="38" r="1.5" fill="#1F2937"/>
                            <circle cx="70" cy="38" r="1.5" fill="#1F2937"/>
                            <polygon points="65,42 63,40 67,40" fill="#FCA5A5"/>
                            <path d="M 55 42 L 50 41 M 55 44 L 49 45" stroke="#D97706" stroke-width="1"/>
                            <path d="M 75 42 L 80 41 M 75 44 L 81 45" stroke="#D97706" stroke-width="1"/>
                            <rect x="35" y="75" width="6" height="12" rx="3" fill="#F59E0B" stroke="#D97706" stroke-width="1.5"/>
                            <rect x="45" y="77" width="6" height="12" rx="3" fill="#F59E0B" stroke="#D97706" stroke-width="1.5"/>
                            <rect x="58" y="77" width="6" height="12" rx="3" fill="#F59E0B" stroke="#D97706" stroke-width="1.5"/>
                        </svg>
                    </div>
                    <p class="font-hand text-center text-[#F59E0B] font-bold text-xs mt-3 tracking-widest">ORANGE CAT 🐱</p>
                </div>

                <!-- Let's Talk Card -->
                <div class="group relative mx-2 transition-transform duration-700 ease-in-out hover:scale-105 origin-top hover:rotate-1">
                    <div class="absolute -top-16 left-1/2 -translate-x-1/2 w-[2px] h-16 bg-[#bcaaa4]"></div>
                    <div class="absolute -top-1 left-1/2 -translate-x-1/2 w-3 h-3 bg-[#a1887f] rounded-full z-30 shadow-sm"></div>
                    <div class="bg-[#e6e2dd] p-8 rounded-sm shadow-[0_20px_50px_rgba(0,0,0,0.5)] border border-[#d7ccc8] max-w-sm text-center relative mt-1">
                        <h2 class="font-marker text-4xl text-[#3e2723] mb-2 opacity-90">LET'S TALK</h2>
                        <p class="font-courier text-[#5d4037] mb-6 text-xs uppercase tracking-widest opacity-70">Open for Collaboration</p>
                        <a href="mailto:zskirahma1210@gmail.com" class="inline-block bg-[#3a5a40] text-[#dad7cd] px-6 py-3 font-courier text-base rounded-sm shadow-lg hover:bg-[#344e41] hover:text-white transition-all transform group-hover:-translate-y-1 border border-[#344e41]">
                            zskirahma1210@gmail.com
                        </a>
                    </div>
                </div>

                <!-- Yellow Duck -->
                <div class="group relative mt-12 transition-transform duration-500 hover:z-30 origin-top hover:-rotate-6">
                    <div class="flex justify-center items-center rotating-animal delay-2">
                        <svg width="120" height="120" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                            <ellipse cx="45" cy="60" rx="26" ry="20" fill="#FCD34D" stroke="#D97706" stroke-width="2"/>
                            <circle cx="60" cy="40" r="14" fill="#FCD34D" stroke="#D97706" stroke-width="2"/>
                            <ellipse cx="70" cy="42" rx="7" ry="4" fill="#F97316" stroke="#C2410C" stroke-width="1.5"/>
                            <circle cx="58" cy="38" r="1.5" fill="#1F2937"/>
                            <ellipse cx="40" cy="60" rx="12" ry="7" fill="#FBBF24" stroke="#D97706" stroke-width="1.5" transform="rotate(-10 40 60)"/>
                            <line x1="40" y1="78" x2="40" y2="88" stroke="#F97316" stroke-width="2" stroke-linecap="round"/>
                            <line x1="50" y1="78" x2="50" y2="88" stroke="#F97316" stroke-width="2" stroke-linecap="round"/>
                            <polygon points="36,88 44,88 40,84" fill="#F97316"/>
                            <polygon points="46,88 54,88 50,84" fill="#F97316"/>
                        </svg>
                    </div>
                    <p class="font-hand text-center text-[#FCD34D] font-bold text-xs mt-3 tracking-widest">YELLOW DUCK 🐥</p>
                </div>

                <!-- TikTok Card -->
                <a href="https://www.tiktok.com/@zskamdya" target="_blank" rel="noopener noreferrer" class="group relative mt-16 transition-transform duration-500 hover:z-30 origin-top hover:-rotate-6">
                    <div class="absolute -top-4 left-1/2 -translate-x-1/2 w-3 h-8 bg-[#6d4c41] rounded-sm shadow-md z-20 border-r border-[#3e2723]"></div>
                    <div class="bg-[#f5f5f0] p-3 pb-6 w-32 shadow-xl transform rotate-2 group-hover:rotate-0 transition duration-300">
                        <div class="bg-[#d7ccc8] h-24 w-full flex items-center justify-center text-[#5d4037] border border-[#d7ccc8] group-hover:bg-black group-hover:text-white transition-colors duration-500">
                            <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.17-2.89-.6-4.09-1.47-.88-.64-1.61-1.47-2.11-2.44-.01 2.81.01 5.62-.02 8.43-.01 1.67-.44 3.4-1.49 4.73-1.04 1.34-2.61 2.22-4.28 2.45-1.51.22-3.13.01-4.52-.66-1.5-.72-2.69-2.07-3.19-3.67-.54-1.63-.38-3.48.46-4.99 1.12-2.02 3.44-3.23 5.72-3.05.12 0 .23.01.35.03v4.04c-.66-.11-1.35-.11-2.01.06-.8.2-1.52.71-1.92 1.44-.56.91-.5 2.15.13 3 1.05 1.55 3.51 1.6 4.39.08.38-.63.51-1.39.49-2.13-.01-4.72-.01-9.44-.01-14.17z"/></svg>
                        </div>
                        <p class="font-hand text-center text-[#5d4037] font-bold text-xs mt-3 tracking-widest">TIKTOK</p>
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

    @stack('scripts')
    
    <script>
        // Use standard Swup with GSAP for PPT Slide Animation
        const swup = new Swup({
            animationSelector: '[class*="swup-transition-"]',
        });

        // Intro Relocated Logic - COOLDOWN REMOVED
        const initGlobalIntro = () => {
            const intro = document.getElementById('intro-overlay');
            const btn = document.getElementById('global-enter-btn');
            const grid = document.getElementById('introGlassGrid');
            
            if (!intro) return;

            console.log('[Intro Debug] 1-hour cooldown removed. Always showing on home page.');
            
            if (window.location.pathname === '/') {
                console.log('[Intro Debug] Showing intro (Home Page)');
                intro.style.display = 'flex';
                intro.classList.remove('hide'); // Ensure it's not hidden
                
                // Prevent flicker: Hide landing page content immediately
                if (document.getElementById('swup')) {
                    document.getElementById('swup').style.opacity = '0';
                }
                
                if (grid && grid.children.length === 0) {
                    for (let i = 0; i < 60; i++) {
                        const tile = document.createElement('div');
                        tile.className = 'glass-tile';
                        grid.appendChild(tile);
                    }
                }

                if (btn) {
                    btn.onclick = () => {
                        const tl = gsap.timeline();
                        
                        // 1. Zoom into the button slightly
                        tl.to(btn, { scale: 1.2, opacity: 0, duration: 0.3, ease: 'power2.in' })
                          
                          // 2. Intro Overlay: Zoom Away and Fade
                          .to(intro, { 
                                scale: 2, 
                                opacity: 0, 
                                duration: 1, 
                                ease: 'power4.inOut'
                          }, 0)

                          // 3. Landing Page (#swup): DRAMATIC 3D FLIP-IN
                          .fromTo('#swup', 
                                { 
                                    opacity: 0, 
                                    rotationX: -90, 
                                    z: -500,
                                    transformPerspective: 2000,
                                    transformOrigin: 'top center'
                                }, 
                                { 
                                    opacity: 1, 
                                    rotationX: 0, 
                                    z: 0,
                                    duration: 1.5, 
                                    ease: 'expo.out' 
                                }, 
                                '-=0.6'
                          )
                          .set(intro, { display: 'none' });
                    };

                    // [PARALLAX & TILT LOGIC]
                    intro.addEventListener('mousemove', (e) => {
                        const { clientX, clientY } = e;
                        const xPos = (clientX / window.innerWidth) - 0.5;
                        const yPos = (clientY / window.innerHeight) - 0.5;

                        // Deep Background Tiles (Move slightly)
                        gsap.to(grid, {
                            x: xPos * 30,
                            y: yPos * 30,
                            duration: 1,
                            ease: 'power2.out'
                        });

                        // Green Road Sign (Inverse movement + 3D Tilt)
                        gsap.to(btn, {
                            x: xPos * -50,
                            y: yPos * -50,
                            rotateY: xPos * 25,
                            rotateX: yPos * -25,
                            duration: 1.2,
                            ease: 'power3.out',
                            transformPerspective: 1000
                        });
                    });

                    // Reset when mouse leaves
                    intro.addEventListener('mouseleave', () => {
                        gsap.to([grid, btn], {
                            x: 0,
                            y: 0,
                            rotateX: 0,
                            rotateY: 0,
                            duration: 1.5,
                            ease: 'elastic.out(1, 0.3)'
                        });
                    });
                }
            } else {
                intro.style.display = 'none';
            }
        };

        // Run immediately
        initGlobalIntro();

        // GSAP Slide Logic
        swup.hooks.on('animation:out:start', () => {
            gsap.to('#swup', {
                x: '-100%',
                opacity: 0,
                duration: 0.6,
                ease: 'power2.inOut',
                clearProps: 'all' // Reset for incoming
            });
        });

        swup.hooks.on('animation:in:start', () => {
            gsap.fromTo('#swup', 
                { x: '100%', opacity: 0 }, 
                { x: '0%', opacity: 1, duration: 0.6, ease: 'power2.out' }
            );
        });

        // Crucial: Re-initialize specific scripts on every page load
        swup.hooks.on('page:view', () => {
             if (window.initPortfolioScripts) {
                 window.initPortfolioScripts();
             }
             // Re-check intro if they go back to home
             initGlobalIntro();
        });
    </script>
</body>
</html>
