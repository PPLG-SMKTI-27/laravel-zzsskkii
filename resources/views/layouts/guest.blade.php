<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @php($isLoginPage = request()->routeIs('login'))
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        @if ($isLoginPage)
            <style>
                #authWaveCanvas {
                    position: fixed;
                    inset: 0;
                    width: 100vw;
                    height: 100vh;
                    z-index: 0;
                    pointer-events: none;
                    opacity: 0.82;
                }

                .auth-wave-wrap {
                    position: relative;
                    z-index: 10;
                }

                .auth-paper-bg {
                    background-color: #f7f5e6;
                    background-image:
                        linear-gradient(#d9d4c6 1px, transparent 1px),
                        linear-gradient(90deg, #d9d4c6 1px, transparent 1px);
                    background-size: 28px 28px;
                }
            </style>
        @endif
    </head>
    <body class="font-sans text-gray-900 antialiased {{ $isLoginPage ? 'auth-paper-bg' : '' }}">
        @if ($isLoginPage)
            <canvas id="authWaveCanvas" resize></canvas>
        @endif

        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 {{ $isLoginPage ? 'auth-wave-wrap' : 'bg-gray-100' }}">
            <div>
                <a href="/">
                    <x-application-logo class="w-20 h-20 fill-current text-gray-500" />
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
                {{ $slot }}
            </div>
        </div>

        @if ($isLoginPage)
            <script src="https://cdn.jsdelivr.net/npm/paper@0.12.17/dist/paper-full.min.js"></script>
            <script>
                (function () {
                    const canvas = document.getElementById('authWaveCanvas');
                    if (!canvas || typeof window.paper === 'undefined') {
                        return;
                    }

                    paper.setup(canvas);

                    const waves = [];
                    const pointer = {
                        x: paper.view.size.width / 2,
                        y: paper.view.size.height / 2,
                        radius: 150,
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

                        createWave({ baseY: h * 0.28, color: '#34d399', strokeWidth: 2.4, opacity: 0.45, step: 54, speed: 0.018, amplitude: 12, tension: 0.09, damping: 0.84 });
                        createWave({ baseY: h * 0.36, color: '#60a5fa', strokeWidth: 2.2, opacity: 0.35, step: 60, speed: 0.015, amplitude: 10, tension: 0.08, damping: 0.85 });
                    }

                    function applyForce(point, pointX) {
                        if (!pointer.active) return;

                        const dx = pointX - pointer.x;
                        const dy = (point.baseY + point.offset) - pointer.y;
                        const distance = Math.sqrt(dx * dx + dy * dy);
                        if (distance > pointer.radius) return;

                        const falloff = 1 - (distance / pointer.radius);
                        point.velocity += (dy > 0 ? 1 : -1) * falloff * falloff * pointer.strength * 4;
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
                                const target = Math.sin((i * 0.35) + (event.count * wave.speed) + wave.phase) * wave.amplitude;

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
        @endif
    </body>
</html>
