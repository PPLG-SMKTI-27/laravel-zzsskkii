<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Proyek — KIA Studio</title>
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
                <h2 class="text-2xl font-black text-emerald-900">Edit Proyek</h2>
                <p class="text-sm text-emerald-600 mt-1">Update informasi proyek Anda</p>
            </div>
            <a href="{{ route('admin.projects.index') }}" class="flex items-center gap-2 px-4 py-2 rounded-lg bg-gray-200 text-gray-700 hover:bg-gray-300 transition font-semibold text-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="19" y1="12" x2="5" y2="12"></line>
                    <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
                Kembali
            </a>
        </div>

        <!-- Form Content -->
        <div class="flex-1 p-8">
            <div class="bg-white rounded-2xl shadow-lg p-8 max-w-4xl">
                @if ($errors->any())
                    <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                        <p class="text-red-700 font-semibold mb-2">Ada error:</p>
                        <ul class="text-red-600 text-sm space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>• {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.projects.update', $project) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Nama Project -->
                    <div>
                        <label class="block text-sm font-bold text-emerald-900 mb-2">Nama Proyek</label>
                        <input type="text" name="title" value="{{ old('title', $project->title) }}" required
                               class="w-full px-4 py-3 border border-emerald-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition" 
                               placeholder="Nama proyek Anda">
                    </div>

                    <!-- Deskripsi -->
                    <div>
                        <label class="block text-sm font-bold text-emerald-900 mb-2">Deskripsi</label>
                        <textarea name="description" rows="5" required 
                                  class="w-full px-4 py-3 border border-emerald-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition"
                                  placeholder="Jelaskan proyek Anda...">{{ old('description', $project->description) }}</textarea>
                    </div>

                    <!-- Grid 2 Kolom -->
                    <div class="grid md:grid-cols-2 gap-6">
                        <!-- Kategori -->
                        <div>
                            <label class="block text-sm font-bold text-emerald-900 mb-2">Kategori</label>
                            <input type="text" name="category" value="{{ old('category', $project->category) }}" required
                                   class="w-full px-4 py-3 border border-emerald-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition" 
                                   placeholder="e.g. Web Application">
                        </div>

                        <!-- Status -->
                        <div>
                            <label class="block text-sm font-bold text-emerald-900 mb-2">Status</label>
                            <select name="status" required 
                                    class="w-full px-4 py-3 border border-emerald-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition">
                                <option value="Active" {{ old('status', $project->status) === 'Active' ? 'selected' : '' }}>Active</option>
                                <option value="In Development" {{ old('status', $project->status) === 'In Development' ? 'selected' : '' }}>In Development</option>
                                <option value="Completed" {{ old('status', $project->status) === 'Completed' ? 'selected' : '' }}>Completed</option>
                            </select>
                        </div>
                    </div>

                    <!-- Teknologi -->
                    <div>
                        <label class="block text-sm font-bold text-emerald-900 mb-2">Teknologi (Pisahkan dengan koma)</label>
                        <input type="text" name="technologies" value="{{ old('technologies', $project->technologies ? implode(', ', $project->technologies) : '') }}"
                               class="w-full px-4 py-3 border border-emerald-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition" 
                               placeholder="e.g. Laravel, Vue.js, Tailwind CSS">
                        <p class="text-xs text-gray-500 mt-1">Contoh: Laravel, Vue.js, MySQL</p>
                    </div>

                    <!-- Image Upload -->
                    <div>
                        <label class="block text-sm font-bold text-emerald-900 mb-2">Gambar Proyek</label>
                        @if ($project->image)
                            <div class="mb-4 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                                <p class="text-sm text-blue-700 font-semibold mb-3">Gambar saat ini:</p>
                                <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->name }}" class="h-32 rounded-lg">
                            </div>
                        @endif
                        <div class="border-2 border-dashed border-emerald-200 rounded-lg p-6 text-center hover:border-emerald-400 transition cursor-pointer group">
                            <input type="file" name="image" accept="image/*" id="image-input"
                                   class="hidden" onchange="updateImageName(this)">
                            <label for="image-input" class="cursor-pointer block">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-emerald-400 mx-auto mb-2 group-hover:text-emerald-600 transition" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                    <polyline points="17 8 12 3 7 8"></polyline>
                                    <line x1="12" y1="3" x2="12" y2="15"></line>
                                </svg>
                                <p class="text-sm font-semibold text-emerald-700">Update Gambar</p>
                                <p class="text-xs text-gray-500 mt-1">PNG, JPG, GIF (Max. 2MB)</p>
                            </label>
                            <p id="image-name" class="text-xs text-emerald-600 mt-2"></p>
                        </div>
                    </div>

                    <!-- Buttons -->
                    <div class="flex gap-4 pt-4">
                        <button type="submit" class="flex-1 px-6 py-3 bg-emerald-600 text-white font-bold rounded-lg hover:bg-emerald-700 transition">
                            Simpan Perubahan
                        </button>
                        <a href="{{ route('admin.projects.index') }}" class="flex-1 px-6 py-3 bg-gray-200 text-gray-700 font-bold rounded-lg hover:bg-gray-300 transition text-center">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function updateImageName(input) {
        const fileName = input.files[0]?.name || '';
        document.getElementById('image-name').textContent = fileName ? `File: ${fileName}` : '';
    }
</script>

</body>
</html>
