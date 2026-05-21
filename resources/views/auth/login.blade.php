<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - KIA Studio</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Courier+Prime:wght@400;700&family=Patrick+Hand&family=Permanent+Marker&display=swap" rel="stylesheet">

    <style>
        .font-typewriter { font-family: 'Courier Prime', monospace; }
        .font-hand { font-family: 'Patrick Hand', cursive; }
        .font-marker { font-family: 'Permanent Marker', cursive; }

        body {
            background-color: #f6f2e8;
            background-image:
                linear-gradient(#d8d3c5 1px, transparent 1px),
                linear-gradient(90deg, #d8d3c5 1px, transparent 1px);
            background-size: 28px 28px;
        }

        #loginWaveCanvas {
            position: fixed;
            inset: 0;
            width: 100vw;
            height: 100vh;
            z-index: 0;
            pointer-events: none;
            opacity: 0.78;
        }

        .page-layer {
            position: relative;
            z-index: 10;
        }

        .paper-card {
            background: #fffdf8;
            box-shadow: 0 18px 45px rgba(0, 0, 0, 0.2);
            border: 2px solid #d6d0c3;
        }

        .input-line {
            border: none;
            border-bottom: 2px dashed #9ca3af;
            background: transparent;
        }

        .input-line:focus {
            outline: none;
            border-bottom-color: #111827;
            box-shadow: none;
        }
    </style>
</head>
<body class="min-h-screen text-[#1f2937] antialiased font-typewriter">
    <canvas id="loginWaveCanvas" resize></canvas>

    <main class="page-layer min-h-screen flex items-center justify-center px-5 py-10">
        <section class="w-full max-w-4xl grid md:grid-cols-2 gap-8 items-stretch">
            <div class="paper-card p-8 md:p-10 rotate-[-1deg] relative">
                <div class="absolute -top-4 left-8 w-20 h-8 bg-yellow-200/70 rotate-[-4deg] border border-yellow-300"></div>
                <p class="font-hand text-lg text-emerald-700 mb-2">Welcome back</p>
                <h1 class="font-marker text-4xl md:text-5xl text-[#111827] leading-tight">KIA Studio</h1>
                <p class="mt-4 text-sm text-gray-600 leading-relaxed">
                    Masuk ke dashboard untuk mengelola proyek, status, dan konten portfolio.
                </p>

                <div class="mt-8 border-l-4 border-emerald-500 pl-4">
                    <p class="font-hand text-2xl text-gray-700">"Design with story, build with clarity."</p>
                </div>

                <a href="{{ url('/') }}" class="inline-block mt-8 px-4 py-2 bg-[#111827] text-white text-xs font-bold tracking-[0.2em] uppercase hover:bg-emerald-600 transition">
                    Kembali ke Website
                </a>
            </div>

            <div class="paper-card p-8 md:p-10 rotate-[1deg] relative">
                <div class="absolute -top-4 right-8 w-20 h-8 bg-sky-200/70 rotate-[5deg] border border-sky-300"></div>

                <h2 class="font-marker text-3xl text-[#111827] mb-6">Login Admin</h2>

                @if (session('status'))
                    <div class="mb-4 p-3 border border-green-300 bg-green-50 text-green-700 text-sm">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-4 p-3 border border-red-300 bg-red-50 text-red-700 text-sm">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="block text-xs font-bold tracking-[0.2em] uppercase text-gray-500 mb-2">Email</label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="username"
                            class="input-line w-full px-0 py-2"
                            placeholder="you@example.com"
                        >
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-bold tracking-[0.2em] uppercase text-gray-500 mb-2">Password</label>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            class="input-line w-full px-0 py-2"
                            placeholder="********"
                        >
                    </div>

                    <div class="flex items-center justify-between gap-4">
                        <label for="remember_me" class="inline-flex items-center gap-2 text-sm text-gray-600">
                            <input id="remember_me" type="checkbox" name="remember" class="rounded border-gray-400 text-emerald-600 focus:ring-emerald-500">
                            Remember me
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-sm text-gray-600 hover:text-emerald-700 underline">
                                Lupa password?
                            </a>
                        @endif
                    </div>

                    <button
                        type="submit"
                        class="w-full py-3 bg-[#111827] text-white font-bold tracking-[0.22em] uppercase shadow-[4px_4px_0px_#9ca3af] hover:shadow-none hover:translate-x-[2px] hover:translate-y-[2px] transition"
                    >
                        Log In
                    </button>
                </form>
            </div>
        </section>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/paper@0.12.17/dist/paper-full.min.js"></script>
    <script>
        (function () {
            const canvas = document.getElementById('loginWaveCanvas');
            if (!canvas || typeof window.paper === 'undefined') {
                return;
            }

            paper.setup(canvas);

            const waves = [];
            const pointer = {
                x: paper.view.size.width / 2,
                y: paper.view.size.height / 2,
                radius: 160,
                strength: 0.45,
                active: false
            };

            function createWave(config) {
                const path = new paper.Path({
                    strokeColor: config.color,
                    strokeWidth: config.strokeWidth,
                    strokeCap: 'round',
                    opacity: config.opacity
                });

                const points = [];
                const segmentCount = Math.max(12, Math.round(paper.view.size.width / config.step));
                for (let i = 0; i <= segmentCount; i++) {
                    const x = (i / segmentCount) * paper.view.size.width;
                    path.add(new paper.Point(x, config.baseY));
                    points.push({ baseY: config.baseY, offset: 0, velocity: 0 });
                }

                waves.push({
                    path,
                    points,
                    speed: config.speed,
                    amplitude: config.amplitude,
                    tension: config.tension,
                    damping: config.damping,
                    phase: Math.random() * Math.PI * 2
                });
            }

            function buildScene() {
                paper.project.clear();
                waves.length = 0;
                const h = paper.view.size.height;

                createWave({ baseY: h * 0.26, color: '#34d399', strokeWidth: 2.6, opacity: 0.45, step: 56, speed: 0.018, amplitude: 12, tension: 0.09, damping: 0.84 });
                createWave({ baseY: h * 0.34, color: '#60a5fa', strokeWidth: 2.2, opacity: 0.36, step: 60, speed: 0.015, amplitude: 10, tension: 0.085, damping: 0.85 });
                createWave({ baseY: h * 0.42, color: '#f59e0b', strokeWidth: 2.0, opacity: 0.24, step: 64, speed: 0.013, amplitude: 9, tension: 0.08, damping: 0.86 });
            }

            function applyForce(point, pointX) {
                if (!pointer.active) return;

                const dx = pointX - pointer.x;
                const dy = (point.baseY + point.offset) - pointer.y;
                const distance = Math.sqrt(dx * dx + dy * dy);
                if (distance > pointer.radius) return;

                const falloff = 1 - (distance / pointer.radius);
                point.velocity += (dy > 0 ? 1 : -1) * falloff * falloff * pointer.strength * 4.2;
            }

            paper.view.onMouseMove = function (event) {
                pointer.x = event.point.x;
                pointer.y = event.point.y;
                pointer.active = true;
            };

            paper.view.onFrame = function (event) {
                waves.forEach((wave) => {
                    for (let i = 0; i < wave.path.segments.length; i++) {
                        const point = wave.points[i];
                        const segment = wave.path.segments[i];
                        const target = Math.sin((i * 0.33) + (event.count * wave.speed) + wave.phase) * wave.amplitude;

                        applyForce(point, segment.point.x);

                        point.velocity += (target - point.offset) * wave.tension;
                        point.velocity *= wave.damping;
                        point.offset += point.velocity;
                        segment.point.y = point.baseY + point.offset;
                    }

                    wave.path.smooth({ type: 'continuous' });
                });
            };

            paper.view.onResize = buildScene;

            window.addEventListener('touchmove', function (event) {
                const touch = event.touches && event.touches[0];
                if (!touch) return;
                pointer.x = touch.clientX;
                pointer.y = touch.clientY;
                pointer.active = true;
            }, { passive: true });

            window.addEventListener('touchend', function () { pointer.active = false; }, { passive: true });
            window.addEventListener('mouseleave', function () { pointer.active = false; });
            window.addEventListener('blur', function () { pointer.active = false; });

            buildScene();
        })();
    </script>
</body>
</html>
