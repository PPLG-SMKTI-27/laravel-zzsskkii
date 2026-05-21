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

<div id="adminContent" class="min-h-screen flex">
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
                                        <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" style="display:inline;" data-confirm-delete data-confirm-message="Yakin ingin menghapus proyek ini?">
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

<div id="appPopup" class="hidden fixed inset-0 z-[80] bg-black/35 backdrop-blur-md p-4 flex items-center justify-center">
    <div id="appPopupCard" class="w-full max-w-md border-2 shadow-2xl bg-white rounded-xl overflow-hidden">
        <div class="p-6 border-b border-black/10">
            <h3 id="appPopupTitle" class="text-2xl font-black text-emerald-900">Notifikasi</h3>
            <p id="appPopupMessage" class="mt-2 text-base text-gray-700"></p>
            <ul id="appPopupList" class="mt-3 list-disc list-inside text-sm text-gray-700 hidden"></ul>
        </div>
        <div class="p-4 flex items-center justify-end gap-3 bg-white/80">
            <button id="appPopupCancel" type="button" class="hidden px-4 py-2 font-semibold text-gray-600 hover:text-black">Batal</button>
            <button id="appPopupOk" type="button" class="px-5 py-2 font-bold border rounded-lg border-black text-[#231f1d] bg-white hover:bg-black hover:text-white transition">Oke</button>
        </div>
    </div>
</div>

<script>
    const appPopupEl = document.getElementById('appPopup');
    const appPopupCardEl = document.getElementById('appPopupCard');
    const appPopupTitleEl = document.getElementById('appPopupTitle');
    const appPopupMessageEl = document.getElementById('appPopupMessage');
    const appPopupListEl = document.getElementById('appPopupList');
    const appPopupOkEl = document.getElementById('appPopupOk');
    const appPopupCancelEl = document.getElementById('appPopupCancel');
    const adminContentEl = document.getElementById('adminContent');

    const popupStyleMap = {
        success: {
            card: ['bg-green-50', 'border-green-600'],
            title: ['text-green-800'],
            ok: ['bg-green-600', 'text-white', 'border-green-700', 'hover:bg-green-700']
        },
        error: {
            card: ['bg-red-50', 'border-red-600'],
            title: ['text-red-800'],
            ok: ['bg-red-600', 'text-white', 'border-red-700', 'hover:bg-red-700']
        },
        delete: {
            card: ['bg-gray-100', 'border-gray-600'],
            title: ['text-gray-800'],
            ok: ['bg-gray-700', 'text-white', 'border-gray-800', 'hover:bg-gray-800']
        }
    };

    const popupResetClasses = [
        'bg-green-50', 'border-green-600', 'text-green-800', 'bg-green-600', 'border-green-700', 'hover:bg-green-700',
        'bg-red-50', 'border-red-600', 'text-red-800', 'bg-red-600', 'border-red-700', 'hover:bg-red-700',
        'bg-gray-100', 'border-gray-600', 'text-gray-800', 'bg-gray-700', 'border-gray-800', 'hover:bg-gray-800',
        'text-white'
    ];

    let popupOnConfirm = null;
    let popupOnCancel = null;
    let popupAutoCloseTimer = null;

    function closeAppPopup() {
        if (popupAutoCloseTimer) {
            clearTimeout(popupAutoCloseTimer);
            popupAutoCloseTimer = null;
        }
        appPopupEl.classList.add('hidden');
        adminContentEl.classList.remove('blur-sm');
        adminContentEl.classList.remove('pointer-events-none');
        popupOnConfirm = null;
        popupOnCancel = null;
    }

    function openAppPopup(options) {
        const type = options.type || 'success';
        const popupStyle = popupStyleMap[type] || popupStyleMap.success;
        const listItems = Array.isArray(options.items) ? options.items : [];

        appPopupCardEl.classList.remove(...popupResetClasses);
        appPopupTitleEl.classList.remove(...popupResetClasses);
        appPopupOkEl.classList.remove(...popupResetClasses);

        appPopupCardEl.classList.add(...popupStyle.card);
        appPopupTitleEl.classList.add(...popupStyle.title);
        appPopupOkEl.classList.add(...popupStyle.ok);

        appPopupTitleEl.textContent = options.title || 'Notifikasi';
        appPopupMessageEl.textContent = options.message || '';
        appPopupOkEl.textContent = options.confirmText || 'Oke';
        appPopupOkEl.classList.toggle('hidden', options.showConfirmButton === false);

        if (options.showCancel) {
            appPopupCancelEl.classList.remove('hidden');
            appPopupCancelEl.textContent = options.cancelText || 'Batal';
        } else {
            appPopupCancelEl.classList.add('hidden');
        }

        if (listItems.length > 0) {
            appPopupListEl.classList.remove('hidden');
            appPopupListEl.innerHTML = '';
            listItems.forEach(function (item) {
                const li = document.createElement('li');
                li.textContent = item;
                appPopupListEl.appendChild(li);
            });
        } else {
            appPopupListEl.classList.add('hidden');
            appPopupListEl.innerHTML = '';
        }

        popupOnConfirm = typeof options.onConfirm === 'function' ? options.onConfirm : null;
        popupOnCancel = typeof options.onCancel === 'function' ? options.onCancel : null;

        appPopupEl.classList.remove('hidden');
        adminContentEl.classList.add('blur-sm');
        adminContentEl.classList.add('pointer-events-none');

        if (typeof options.autoCloseMs === 'number' && options.autoCloseMs > 0) {
            popupAutoCloseTimer = setTimeout(function () {
                closeAppPopup();
            }, options.autoCloseMs);
        }
    }

    appPopupOkEl.addEventListener('click', function () {
        const onConfirm = popupOnConfirm;
        closeAppPopup();
        if (onConfirm) {
            onConfirm();
        }
    });

    appPopupCancelEl.addEventListener('click', function () {
        const onCancel = popupOnCancel;
        closeAppPopup();
        if (onCancel) {
            onCancel();
        }
    });

    appPopupEl.addEventListener('click', function (event) {
        if (event.target === appPopupEl) {
            closeAppPopup();
        }
    });

    document.querySelectorAll('form[data-confirm-delete]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();
            openAppPopup({
                type: 'delete',
                title: 'Konfirmasi Hapus',
                message: form.dataset.confirmMessage || 'Yakin ingin menghapus data ini?',
                confirmText: 'Hapus',
                cancelText: 'Batal',
                showCancel: true,
                onConfirm: function () {
                    form.submit();
                }
            });
        });
    });

    @if (session('success'))
        openAppPopup({
            type: 'success',
            title: 'Berhasil',
            message: @json(session('success')),
            confirmText: 'Sip',
            showConfirmButton: false,
            autoCloseMs: 2200
        });
    @endif
</script>

</body>
</html>
