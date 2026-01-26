<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Projects — KIA Studio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: ui-sans-serif, system-ui, -apple-system, sans-serif; }
    </style>
</head>

<body class="bg-emerald-50 text-emerald-950 antialiased">

<div class="min-h-screen flex">
    <!-- Sidebar -->
    <div class="w-64 bg-emerald-900 text-white shadow-2xl">
        <div class="p-6 border-b border-emerald-700">
            <div class="flex items-center gap-3">
                <div class="inline-flex w-10 h-10 bg-emerald-500 rounded-xl items-center justify-center font-black text-lg">
                    K
                </div>
                <div>
                    <h1 class="font-black text-sm">KIA STUDIO</h1>
                    <p class="text-xs text-emerald-300">Admin Dashboard</p>
                </div>
            </div>
        </div>

        <nav class="p-4 space-y-2">
            <a href="/dashboard" class="flex items-center gap-3 px-4 py-3 rounded-lg text-emerald-200 hover:bg-emerald-800/50 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M3 12a9 9 0 1 0 18 0 9 9 0 0 0-18 0"></path>
                    <path d="M12 7v5l3 3"></path>
                </svg>
                Dashboard
            </a>
            <a href="/admin/projects" class="flex items-center gap-3 px-4 py-3 rounded-lg bg-emerald-800 text-white font-semibold">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="3" width="7" height="7"></rect>
                    <rect x="14" y="3" width="7" height="7"></rect>
                    <rect x="14" y="14" width="7" height="7"></rect>
                    <rect x="3" y="14" width="7" height="7"></rect>
                </svg>
                Kelola Proyek
            </a>
        </nav>

        <div class="absolute bottom-0 left-0 right-0 p-4 border-t border-emerald-700">
            <div class="bg-emerald-800/50 rounded-lg p-4 mb-4">
                <p class="text-xs text-emerald-300 mb-2">Logged in as</p>
                <p class="font-semibold text-sm">{{ auth()->user()->name }}</p>
                <p class="text-xs text-emerald-300">{{ auth()->user()->email }}</p>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-3 rounded-lg bg-red-600 hover:bg-red-700 text-white font-semibold transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                        <polyline points="16 17 21 12 16 7"></polyline>
                        <line x1="21" y1="12" x2="9" y2="12"></line>
                    </svg>
                    Logout
                </button>
            </form>
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col">
        <!-- Top Bar -->
        <div class="bg-white border-b border-emerald-100 px-8 py-6 shadow-sm flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-black text-emerald-900">Kelola Proyek</h2>
                <p class="text-sm text-emerald-600 mt-1">Manage semua proyek Anda di sini</p>
            </div>
            <a href="{{ route('admin.projects.create') }}" class="flex items-center gap-2 px-6 py-3 bg-emerald-600 text-white font-semibold rounded-lg hover:bg-emerald-700 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
                Tambah Proyek
            </a>
        </div>

        <!-- Projects List -->
        <div class="flex-1 p-8">
            @if (session('success'))
                <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg text-green-700 font-semibold">
                    {{ session('success') }}
                </div>
            @endif

            @if ($projects->count() > 0)
                <div class="grid gap-6">
                    @foreach ($projects as $project)
                        <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-emerald-100 hover:shadow-xl transition">
                            <div class="flex gap-6 p-6">
                                <!-- Project Image -->
                                <div class="w-32 h-32 flex-shrink-0 bg-emerald-100 rounded-lg overflow-hidden">
                                    @if ($project->image)
                                        <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->name }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-emerald-100 to-emerald-200">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-emerald-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <rect x="3" y="3" width="18" height="18" rx="2"></rect>
                                                <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                                <path d="M21 15l-5-5L5 21"></path>
                                            </svg>
                                        </div>
                                    @endif
                                </div>

                                <!-- Project Info -->
                                <div class="flex-1">
                                    <div class="flex justify-between items-start mb-2">
                                        <div>
                                            <h3 class="text-xl font-black text-emerald-900">{{ $project->name }}</h3>
                                            <p class="text-sm text-emerald-600 font-semibold">{{ $project->category }}</p>
                                        </div>
                                        <span class="px-3 py-1 rounded-full text-xs font-bold
                                            @if ($project->status === 'Active') bg-green-200 text-green-700
                                            @elseif ($project->status === 'In Development') bg-blue-200 text-blue-700
                                            @else bg-gray-200 text-gray-700
                                            @endif">
                                            {{ $project->status }}
                                        </span>
                                    </div>
                                    <p class="text-sm text-gray-600 mb-4 line-clamp-2">{{ $project->description }}</p>
                                    
                                    @if ($project->technologies && count($project->technologies) > 0)
                                        <div class="flex gap-2 flex-wrap mb-4">
                                            @foreach ($project->technologies as $tech)
                                                <span class="px-2 py-1 bg-emerald-100 text-emerald-700 text-xs rounded font-semibold">{{ $tech }}</span>
                                            @endforeach
                                        </div>
                                    @endif

                                    <!-- Actions -->
                                    <div class="flex gap-3">
                                        <a href="{{ route('admin.projects.edit', $project) }}" class="px-4 py-2 bg-blue-600 text-white text-sm font-semibold rounded-lg hover:bg-blue-700 transition">
                                            Edit
                                        </a>
                                        <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus proyek ini?');" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-4 py-2 bg-red-600 text-white text-sm font-semibold rounded-lg hover:bg-red-700 transition">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-8">
                    {{ $projects->links() }}
                </div>
            @else
                <div class="text-center py-16">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16 text-gray-300 mx-auto mb-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="3" width="7" height="7"></rect>
                        <rect x="14" y="3" width="7" height="7"></rect>
                        <rect x="14" y="14" width="7" height="7"></rect>
                        <rect x="3" y="14" width="7" height="7"></rect>
                    </svg>
                    <p class="text-gray-500 font-semibold mb-4">Belum ada proyek</p>
                    <a href="{{ route('admin.projects.create') }}" class="inline-block px-6 py-3 bg-emerald-600 text-white font-semibold rounded-lg hover:bg-emerald-700 transition">
                        Buat Proyek Pertama
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

</body>
</html>
