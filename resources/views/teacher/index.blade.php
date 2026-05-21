<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Activity Log</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-stone-100 text-stone-900 min-h-screen">
    <div class="max-w-5xl mx-auto px-4 py-8">
        <div class="flex items-center justify-between gap-3 mb-6">
            <div>
                <h1 class="text-2xl font-bold">Teacher Panel</h1>
                <p class="text-sm text-stone-600">Activity log dari middleware `LogActivity`</p>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="px-4 py-2 rounded-md bg-red-600 text-white hover:bg-red-700">
                    Logout
                </button>
            </form>
        </div>

        <div class="bg-white rounded-lg border border-stone-200 shadow-sm">
            <div class="px-4 py-3 border-b border-stone-200">
                <h2 class="font-semibold">Log Activity Terbaru</h2>
            </div>
            <div class="p-4">
                @if (count($activityLogs) === 0)
                    <p class="text-sm text-stone-500">Belum ada log activity ditemukan di `storage/logs/activity.log`.</p>
                @else
                    <div class="space-y-2 max-h-[70vh] overflow-auto">
                        @foreach ($activityLogs as $line)
                            <div class="text-xs font-mono bg-stone-50 text-stone-800 p-3 rounded-md border border-stone-200 break-all">
                                {{ $line }}
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</body>
</html>
