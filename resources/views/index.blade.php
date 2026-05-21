@extends('layout.app')

@section('title', 'KIA — Creative Scrapbook')

@section('content')
    <style>

        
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

        /* Paper.js Wave Layer */
        #waveCanvas {
            position: fixed;
            inset: 0;
            width: 100vw;
            height: 100vh;
            z-index: 0;
            pointer-events: none;
            opacity: 0.9;
        }

        .page-layer {
            position: relative;
            z-index: 10;
        }
    </style>

    <canvas id="waveCanvas" resize></canvas>

    <div class="text-stone-800 overflow-x-hidden page-layer">



        <header class="min-h-screen flex flex-col items-center justify-center px-6 pt-32 pb-20 relative">
            <div class="max-w-6xl w-full grid md:grid-cols-2 gap-12 items-center">
                <div class="relative z-10 order-2 md:order-1">
                    <div class="inline-block bg-yellow-200 px-4 py-1 -rotate-2 mb-4 shadow-sm border-2 border-dashed border-yellow-400">
                        <p class="font-hand text-xl font-bold text-stone-700">Hi there! </p>
                    </div>
                    
                    <h1 class="font-marker text-6xl md:text-8xl text-stone-900 leading-[0.9] mb-6 drop-shadow-sm rotate-1">
                        PORTO <br>
                        <span class="text-emerald-600 relative inline-block">
                            FOLIO
                            <svg class="absolute w-full h-4 -bottom-2 left-0 text-yellow-400 -z-10" viewBox="0 0 100 10" preserveAspectRatio="none"><path d="M0 5 Q 50 10 100 5" stroke="currentColor" stroke-width="8" fill="none" /></svg>
                        </span>
                    </h1>

                    <p class="text-lg md:text-xl leading-relaxed bg-white/80 p-4 shadow-sm border border-stone-300 rounded-lg -rotate-1 max-w-md relative">
                        <span class="absolute -top-3 left-1/2 w-4 h-4 rounded-full bg-red-400 shadow-sm border border-red-500"></span>
                        Siswi dari SMK TI Airlangga Samarinda yang sedang belajar dan mengembangkan kemampuan di bidang desain dan web development.
                    </p>
                </div>

                <div class="relative order-1 md:order-2 flex justify-center">
                    <div class="tape tape-pink -top-4 left-1/3 -rotate-3"></div>
                    <div class="tape tape-blue bottom-10 -right-4 rotate-12"></div>

                    <div class="polaroid rotate-3 max-w-sm w-full bg-[#fffdf8]">
                        <div class="w-full min-h-[400px] border-2 border-stone-100 bg-[#faf6ea] p-6 flex flex-col justify-between">
                            <div>
                                <div class="inline-block bg-emerald-100 text-emerald-800 px-3 py-1 border border-emerald-200 font-typewriter text-xs uppercase tracking-[0.2em]">
                                    Profil Singkat
                                </div>
                                <h3 class="font-marker text-4xl text-stone-900 mt-6 leading-tight">Student<br>Profile</h3>
                                <p class="font-hand text-2xl text-stone-600 mt-4">SMK TI Airlangga Samarinda</p>
                            </div>

                            <div class="space-y-3 mt-8">
                                <div class="bg-white border border-stone-200 px-4 py-3 rotate-[-1deg] shadow-sm">
                                    <p class="font-typewriter text-[10px] uppercase tracking-[0.18em] text-stone-500">Fokus Belajar</p>
                                    <p class="font-hand text-xl text-stone-800">Web Design dan Web Development</p>
                                </div>
                                <div class="bg-white border border-stone-200 px-4 py-3 rotate-[1deg] shadow-sm">
                                    <p class="font-typewriter text-[10px] uppercase tracking-[0.18em] text-stone-500">Tujuan</p>
                                    <p class="font-hand text-xl text-stone-800">Terus belajar dan mengembangkan kemampuan lewat project.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <div class="bg-white/80 py-5 -rotate-1 scale-[1.01] border-y-2 border-dashed border-stone-300 overflow-hidden relative z-20 shadow-sm backdrop-blur-sm">
            <div class="max-w-7xl mx-auto px-6 flex justify-between items-center font-marker text-xl md:text-2xl text-stone-600 tracking-[0.18em]">
                <span>SMK TI</span>
                <span>AIRLANGGA</span>
                <span>SAMARINDA</span>
                <span class="hidden md:inline">PORTFOLIO</span>
            </div>
        </div>

        <!-- [SERVICES SECTION] -->
        <section id="services" class="py-32 px-6 relative overflow-hidden">
            <div class="max-w-6xl mx-auto">
                <div class="flex flex-col items-center mb-16">
                    <h2 class="font-marker text-5xl md:text-6xl mb-4 relative inline-block">
                        Kemampuan Saya
                        <svg class="absolute w-[120%] -bottom-4 -left-[10%] text-yellow-400" height="20" viewBox="0 0 100 20" preserveAspectRatio="none">
                            <path d="M0,10 Q50,20 100,5" fill="none" stroke="currentColor" stroke-width="3"/>
                        </svg>
                    </h2>
                </div>

                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                    <!-- Service 1 -->
                    <div class="group relative">
                        <div class="tape tape-yellow -top-3 left-10 rotate-12"></div>
                        <div class="bg-white p-6 shadow-lg border border-stone-200 rotate-1 group-hover:rotate-0 transition-transform duration-300 h-full">
                            <div class="text-4xl mb-4">🎨</div>
                            <h3 class="font-marker text-2xl mb-2">Desain Dasar</h3>
                            <p class="font-hand text-lg text-stone-600">Membuat tampilan layout yang rapi, sederhana, dan nyaman dilihat untuk website.</p>
                        </div>
                    </div>

                    <!-- Service 2 -->
                    <div class="group relative lg:mt-12">
                        <div class="tape tape-pink -top-3 right-10 -rotate-12"></div>
                        <div class="bg-white p-6 shadow-lg border border-stone-200 -rotate-1 group-hover:rotate-0 transition-transform duration-300 h-full">
                            <div class="text-4xl mb-4">💻</div>
                            <h3 class="font-marker text-2xl mb-2">Web Development</h3>
                            <p class="font-hand text-lg text-stone-600">Belajar membangun website sederhana menggunakan HTML, CSS, JavaScript, dan Laravel.</p>
                        </div>
                    </div>

                    <!-- Service 3 -->
                    <div class="group relative">
                        <div class="tape tape-blue shadow-none -top-4 left-1/2 -translate-x-1/2 rotate-2"></div>
                        <div class="bg-white p-6 shadow-lg border border-stone-200 rotate-2 group-hover:rotate-0 transition-transform duration-300 h-full">
                            <div class="text-4xl mb-4">📱</div>
                            <h3 class="font-marker text-2xl mb-2">UI Layout</h3>
                            <p class="font-hand text-lg text-stone-600">Menyusun tampilan halaman agar isi lebih jelas, teratur, dan mudah dipahami pengguna.</p>
                        </div>
                    </div>

                    <!-- Service 4 -->
                    <div class="group relative lg:mt-8">
                        <div class="tape tape-yellow opacity-50 -top-2 left-4 rotate-45"></div>
                        <div class="bg-white p-6 shadow-lg border border-stone-200 -rotate-2 group-hover:rotate-0 transition-transform duration-300 h-full">
                            <div class="text-4xl mb-4">✍️</div>
                            <h3 class="font-marker text-2xl mb-2">Belajar & Berkembang</h3>
                            <p class="font-hand text-lg text-stone-600">Masih terus belajar, mencoba hal baru, dan memperbaiki hasil kerja dari setiap project.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="work" class="py-24 px-6 relative">
            <div class="max-w-6xl mx-auto">
                <div class="flex flex-col items-center mb-16">
                    <h2 class="font-marker text-5xl md:text-6xl mb-4 relative inline-block">
                        My Work
                        <svg class="absolute w-[120%] -bottom-4 -left-[10%] text-emerald-500" height="20" viewBox="0 0 100 20" preserveAspectRatio="none">
                            <path d="M0,10 Q50,20 100,5" fill="none" stroke="currentColor" stroke-width="3"/>
                        </svg>
                    </h2>
                    <p class="font-hand text-2xl text-stone-600 text-center max-w-2xl">
                        Beberapa project yang saya kerjakan dan simpan di folder project saya.
                    </p>
                </div>

                <div class="grid md:grid-cols-3 gap-10">
                    <div class="group relative">
                        <div class="tape tape-yellow -top-3 left-1/2 -translate-x-1/2 rotate-2"></div>
                        <div class="polaroid -rotate-2 group-hover:rotate-0 transition duration-500 bg-white p-3 pb-4 h-full flex flex-col">
                            <div class="overflow-hidden border-2 border-stone-900 rounded-sm">
                                <img src="{{ asset('img/my-work-1.jpg') }}" alt="Training UUK Posyandu KIA" class="w-full aspect-[4/3] object-cover hover:scale-105 transition duration-700">
                            </div>
                            <div class="mt-4 px-2 flex flex-col flex-1">
                                <h3 class="font-bold text-2xl">Training UUK Posyandu KIA</h3>
                                <p class="font-hand text-stone-500 text-lg">Latihan project web untuk kebutuhan UUK dan tema posyandu.</p>
                                <a href="{{ route('my-work.show', 'training-uuk-posyandu-kia') }}" class="inline-block mt-5 bg-stone-900 text-white px-4 py-2 font-typewriter text-xs uppercase tracking-[0.18em] hover:bg-emerald-600 transition self-start">
                                    Buka Project
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="group relative md:mt-10">
                        <div class="tape tape-pink -top-3 left-1/2 -translate-x-1/2 -rotate-3"></div>
                        <div class="polaroid rotate-1 group-hover:rotate-0 transition duration-500 bg-white p-3 pb-4 h-full flex flex-col">
                            <div class="overflow-hidden border-2 border-stone-900 rounded-sm">
                                <img src="{{ asset('img/my-work-2.jpg') }}" alt="Absensi Siswa" class="w-full aspect-[4/3] object-cover hover:scale-105 transition duration-700">
                            </div>
                            <div class="mt-4 px-2 flex flex-col flex-1">
                                <h3 class="font-bold text-2xl">Absensi Siswa</h3>
                                <p class="font-hand text-stone-500 text-lg">Project berbasis Laravel untuk belajar membuat sistem absensi siswa.</p>
                                <a href="{{ route('my-work.show', 'absensi-siswa') }}" class="inline-block mt-5 bg-stone-900 text-white px-4 py-2 font-typewriter text-xs uppercase tracking-[0.18em] hover:bg-emerald-600 transition self-start">
                                    Buka Project
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="group relative">
                        <div class="tape tape-blue -top-3 left-1/2 -translate-x-1/2 rotate-3"></div>
                        <div class="polaroid -rotate-1 group-hover:rotate-0 transition duration-500 bg-white p-3 pb-4 h-full flex flex-col">
                            <div class="overflow-hidden border-2 border-stone-900 rounded-sm">
                                <img src="{{ asset('img/my-work-3.jpg') }}" alt="KIA Eskul" class="w-full aspect-[4/3] object-cover hover:scale-105 transition duration-700">
                            </div>
                            <div class="mt-4 px-2 flex flex-col flex-1">
                                <h3 class="font-bold text-2xl">KIA Eskul</h3>
                                <p class="font-hand text-stone-500 text-lg">Project web untuk pengelolaan kegiatan ekstrakurikuler dan latihan dashboard.</p>
                                <a href="{{ route('my-work.show', 'kia-eskul') }}" class="inline-block mt-5 bg-stone-900 text-white px-4 py-2 font-typewriter text-xs uppercase tracking-[0.18em] hover:bg-emerald-600 transition self-start">
                                    Buka Project
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- [ABOUT ME SECTION] -->
        <section id="about" class="pt-24 pb-40 px-6 relative">
            <div class="max-w-5xl mx-auto grid md:grid-cols-2 gap-16 items-center">
                <div class="relative order-2 md:order-1">
                    <div class="inline-block bg-emerald-100 text-emerald-800 px-4 py-1 rotate-1 mb-6 font-hand font-bold text-xl">
                        Perkenalan Diri
                    </div>
                    <h2 class="font-marker text-5xl text-stone-900 mb-6 drop-shadow-sm">Tentang Saya</h2>
                    <div class="font-hand text-2xl text-stone-700 leading-relaxed space-y-4">
                        <p>Saya adalah siswi dari SMK TI Airlangga Samarinda yang memiliki minat pada desain dan pembuatan website.</p>
                        <p>Saya terbiasa belajar membuat tampilan web, menyusun layout sederhana, dan mencoba mengerjakan project sekolah maupun latihan pribadi untuk menambah pengalaman.</p>
                    </div>
                    
                    <div class="mt-8 flex gap-4">
                        <div class="bg-white p-3 rotate-[-5deg] shadow-md border border-stone-200 font-marker text-emerald-600">Design</div>
                        <div class="bg-white p-3 rotate-[3deg] shadow-md border border-stone-200 font-marker text-yellow-600">Coding</div>
                        <div class="bg-white p-3 rotate-[-2deg] shadow-md border border-stone-200 font-marker text-pink-600">Learning</div>
                    </div>
                </div>

                <div class="relative order-1 md:order-2">
                    <div class="tape tape-pink -top-5 left-1/4 -rotate-12"></div>
                    <div class="polaroid rotate-3 bg-[#fffdf8]">
                        <div class="w-full min-h-[420px] bg-[#fbf8ef] border-2 border-stone-100 p-6 flex flex-col">
                            <div class="flex items-center justify-between mb-6">
                                <p class="font-marker text-3xl text-stone-900">Currently Learning</p>
                                <span class="font-typewriter text-[10px] uppercase tracking-[0.2em] text-stone-500">2026</span>
                            </div>

                            <div class="grid gap-4 flex-1">
                                <div class="bg-white border border-stone-200 p-4 rotate-[-1deg] shadow-sm">
                                    <p class="font-typewriter text-[10px] uppercase tracking-[0.18em] text-stone-500">HTML & CSS</p>
                                    <p class="font-hand text-xl text-stone-800">Membuat layout halaman yang lebih rapi dan nyaman dilihat.</p>
                                </div>

                                <div class="bg-white border border-stone-200 p-4 rotate-[1deg] shadow-sm">
                                    <p class="font-typewriter text-[10px] uppercase tracking-[0.18em] text-stone-500">JavaScript</p>
                                    <p class="font-hand text-xl text-stone-800">Belajar interaksi sederhana agar website terasa lebih hidup.</p>
                                </div>

                                <div class="bg-white border border-stone-200 p-4 rotate-[-1deg] shadow-sm">
                                    <p class="font-typewriter text-[10px] uppercase tracking-[0.18em] text-stone-500">Laravel</p>
                                    <p class="font-hand text-xl text-stone-800">Memahami dasar backend, routing, dan membuat project latihan.</p>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4 font-hand text-2xl text-stone-400 text-center italic">Masih bertumbuh, masih belajar.</div>
                    </div>
                </div>
            </div>
        </section>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/paper@0.12.17/dist/paper-full.min.js"></script>
    <script>
        (function () {
            const canvas = document.getElementById('waveCanvas');
            if (!canvas || typeof window.paper === 'undefined') {
                return;
            }

            paper.setup(canvas);

            const waves = [];
            const pointer = {
                x: paper.view.size.width / 2,
                y: paper.view.size.height / 2,
                radius: 180,
                strength: 0.55,
                active: false
            };

            function lerp(a, b, t) {
                return a + (b - a) * t;
            }

            function createWave(config) {
                const path = new paper.Path({
                    strokeColor: config.color,
                    strokeWidth: config.strokeWidth,
                    strokeCap: 'round',
                    opacity: config.opacity
                });

                const segmentCount = Math.max(14, Math.round(paper.view.size.width / config.step));
                const points = [];

                for (let i = 0; i <= segmentCount; i++) {
                    const x = (i / segmentCount) * paper.view.size.width;
                    const y = config.baseY;
                    path.add(new paper.Point(x, y));
                    points.push({
                        baseY: y,
                        offset: 0,
                        velocity: 0
                    });
                }

                path.smooth({ type: 'continuous' });

                waves.push({
                    path,
                    points,
                    speed: config.speed,
                    amplitude: config.amplitude,
                    tension: config.tension,
                    damping: config.damping,
                    phase: Math.random() * Math.PI * 2,
                    noiseScale: config.noiseScale
                });
            }

            function buildScene() {
                paper.project.clear();
                waves.length = 0;

                const h = paper.view.size.height;

                createWave({
                    baseY: h * 0.22,
                    color: '#34d399',
                    strokeWidth: 3,
                    opacity: 0.62,
                    step: 58,
                    speed: 0.016,
                    amplitude: 18,
                    tension: 0.08,
                    damping: 0.84,
                    noiseScale: 1.15
                });

                createWave({
                    baseY: h * 0.3,
                    color: '#60a5fa',
                    strokeWidth: 2.5,
                    opacity: 0.5,
                    step: 52,
                    speed: 0.02,
                    amplitude: 15,
                    tension: 0.09,
                    damping: 0.83,
                    noiseScale: 1.25
                });

                createWave({
                    baseY: h * 0.38,
                    color: '#f59e0b',
                    strokeWidth: 2,
                    opacity: 0.35,
                    step: 64,
                    speed: 0.014,
                    amplitude: 12,
                    tension: 0.075,
                    damping: 0.86,
                    noiseScale: 0.95
                });
            }

            function applyPointerForce(wave, point, pointX) {
                if (!pointer.active) {
                    return;
                }

                const dx = pointX - pointer.x;
                const dy = (point.baseY + point.offset) - pointer.y;
                const distance = Math.sqrt(dx * dx + dy * dy);

                if (distance > pointer.radius) {
                    return;
                }

                const falloff = 1 - (distance / pointer.radius);
                const push = (pointer.strength * falloff * falloff) * 5;
                point.velocity += (dy > 0 ? 1 : -1) * push;
            }

            paper.view.onMouseMove = function (event) {
                pointer.x = event.point.x;
                pointer.y = event.point.y;
                pointer.active = true;
            };

            paper.view.onFrame = function (event) {
                waves.forEach((wave) => {
                    for (let i = 0; i < wave.path.segments.length; i++) {
                        const segment = wave.path.segments[i];
                        const point = wave.points[i];
                        const phase = (i * 0.32) + (event.count * wave.speed) + wave.phase;
                        const targetOffset = Math.sin(phase) * wave.amplitude * wave.noiseScale;

                        applyPointerForce(wave, point, segment.point.x);

                        point.velocity += (targetOffset - point.offset) * wave.tension;
                        point.velocity *= wave.damping;
                        point.offset += point.velocity;

                        segment.point.y = point.baseY + point.offset;
                    }

                    wave.path.smooth({ type: 'continuous' });
                });

                if (!pointer.active) {
                    pointer.x = lerp(pointer.x, paper.view.size.width / 2, 0.03);
                    pointer.y = lerp(pointer.y, paper.view.size.height / 2, 0.03);
                }
            };

            paper.view.onResize = function () {
                buildScene();
            };

            window.addEventListener('mouseleave', function () {
                pointer.active = false;
            });

            window.addEventListener('blur', function () {
                pointer.active = false;
            });

            window.addEventListener('touchmove', function (event) {
                const touch = event.touches && event.touches[0];
                if (!touch) {
                    return;
                }

                pointer.x = touch.clientX;
                pointer.y = touch.clientY;
                pointer.active = true;
            }, { passive: true });

            window.addEventListener('touchend', function () {
                pointer.active = false;
            }, { passive: true });

            buildScene();
        })();
    </script>
@endsection
