<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin — KIA Studio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link href="https://fonts.googleapis.com/css2?family=Courier+Prime:wght@400;700&family=Patrick+Hand&family=Permanent+Marker&display=swap" rel="stylesheet">
    
    <style>
        /* Typography */
        .font-typewriter { font-family: 'Courier Prime', monospace; }
        .font-hand { font-family: 'Patrick Hand', cursive; }
        .font-marker { font-family: 'Permanent Marker', cursive; }

        /* Background Pattern */
        .bg-paper-grid {
            background-color: #f7f5e6;
            background-image: 
                linear-gradient(#d1d5db 1px, transparent 1px), 
                linear-gradient(90deg, #d1d5db 1px, transparent 1px);
            background-size: 24px 24px;
        }

        /* Texture untuk Sidebar (Karton Hitam) */
        .bg-carton {
            background-color: #1a1818;
            background-image: url("data:image/svg+xml,%3Csvg width='40' height='40' viewBox='0 0 40 40' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M0 0h40v40H0V0zm20 20h20v20H20V20zM0 20h20v20H0V20z' fill='%23262626' fill-opacity='0.4' fill-rule='evenodd'/%3E%3C/svg%3E");
        }

        /* Washi Tape Effect */
        .tape {
            background-color: rgba(255, 255, 255, 0.4);
            box-shadow: 0 1px 3px rgba(0,0,0,0.2);
            backdrop-filter: blur(1px);
            position: absolute;
            z-index: 10;
        }
        
        /* Efek Kertas Sobek (Jagged Edge) via CSS Mask */
        .torn-paper {
            background: white;
            position: relative;
        }
        .torn-paper::after {
            content: "";
            position: absolute;
            top: 0; bottom: 0; right: -8px;
            width: 10px;
            background-size: 10px 20px;
            background-repeat: repeat-y;
            background-image: linear-gradient(45deg, transparent 33%, white 33%, white 66%, transparent 66%),
                              linear-gradient(135deg, transparent 33%, white 33%, white 66%, transparent 66%);
        }

        /* Input Style */
        .input-hand {
            background: transparent;
            border: none;
            border-bottom: 2px dashed #9ca3af;
            font-family: 'Courier Prime', monospace;
            padding: 8px 0;
        }
        .input-hand:focus {
            outline: none;
            border-bottom: 2px solid #000;
            background-color: rgba(255,255,0,0.1);
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #555; border-radius: 10px; }

        /* Paper.js Wave Layer */
        #dashboardWaveCanvas {
            position: fixed;
            inset: 0;
            width: 100vw;
            height: 100vh;
            z-index: 0;
            pointer-events: none;
            opacity: 0.75;
        }

        .dashboard-layer {
            position: relative;
            z-index: 10;
        }
    </style>
</head>

<body class="bg-paper-grid text-[#231f1d] antialiased font-typewriter overflow-hidden">

<div id="dashboardContent">
<canvas id="dashboardWaveCanvas" resize></canvas>

<div class="min-h-screen flex dashboard-layer">
    
    <aside class="w-72 bg-carton text-gray-200 shadow-[4px_0_15px_rgba(0,0,0,0.5)] fixed h-screen flex flex-col z-30 relative border-r-[3px] border-[#333] border-dashed">
        
        <div class="p-8 pb-10 relative">
            <div class="tape bg-yellow-200/50 -top-0 left-1/2 -translate-x-1/2 w-24 h-8 rotate-1"></div>
            
            <div class="flex flex-col items-center justify-center gap-2 transform -rotate-1">
                <div class="w-20 h-20 bg-white text-[#1a1818] flex items-center justify-center border-4 border-gray-300 shadow-xl rounded-full mb-2">
                    <span class="font-marker text-5xl pt-2">K</span>
                </div>
                <div class="text-center">
                    <h1 class="font-marker text-2xl tracking-widest text-white shadow-black drop-shadow-md">KIA STUDIO</h1>
                    <div class="inline-block bg-[#333] px-2 py-0.5 mt-1 transform rotate-2">
                        <p class="font-typewriter text-xs text-yellow-500 font-bold tracking-[0.2em] uppercase">Control Room</p>
                    </div>
                </div>
            </div>
        </div>

        <nav class="flex-1 px-4 space-y-6 overflow-y-auto mt-2">
            
            <p class="px-4 text-xs font-hand font-bold text-gray-500 uppercase tracking-widest border-b border-gray-700 pb-1 mb-4">Main Menu</p>

            <a href="/dashboard" class="relative group block pl-2">
                <div class="absolute inset-y-0 left-0 w-full bg-[#f7f5e6] shadow-[2px_2px_5px_rgba(0,0,0,0.5)] transform -rotate-1 skew-x-[-2deg] z-0 rounded-sm border-l-4 border-red-500"></div>
                
                <div class="relative z-10 flex items-center gap-4 px-4 py-3 text-[#1a1818]">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25zM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25z" />
                    </svg>
                    <span class="font-bold font-typewriter tracking-wider">DASHBOARD</span>
                    <div class="absolute right-4 text-red-600 animate-pulse">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                        </svg>
                    </div>
                </div>
            </a>

            
        </nav>

        <div class="p-6 relative mt-auto">
            <div class="absolute -top-6 right-8 w-6 h-12 border-2 border-gray-500 rounded-full z-20 bg-transparent border-b-0"></div>

            <div class="bg-[#2a2a2a] p-4 border border-gray-600 shadow-lg transform rotate-2 relative">
                <div class="absolute -top-3 left-1/2 -translate-x-1/2 w-4 h-4 rounded-full bg-red-800 shadow-sm border border-red-900 z-30"></div>

                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-gray-700 rounded-full flex items-center justify-center font-marker text-white text-lg border border-gray-500">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <div class="overflow-hidden">
                        <p class="font-typewriter font-bold text-sm text-gray-200 truncate">{{ auth()->user()->name }}</p>
                        <p class="text-[10px] uppercase tracking-widest text-gray-500">Admin</p>
                    </div>
                </div>
                
                <form action="{{ route('logout') }}" method="POST" class="mt-3 pt-2 border-t border-dashed border-gray-600 text-center">
                    @csrf
                    <button type="submit" class="flex items-center justify-center gap-1 w-full text-xs font-bold text-red-400 hover:text-red-300 hover:underline uppercase tracking-widest transition">
                         <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3 h-3">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5.636 5.636a9 9 0 1 0 12.728 0M12 3v9" />
                        </svg>
                        Sign Out
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <div class="flex-1 ml-72 flex flex-col h-screen overflow-hidden relative">
        
        <div class="px-8 py-6 z-20 flex justify-between items-end relative">
            <div>
                <div class="inline-block bg-yellow-200 px-4 py-1 transform -rotate-1 shadow-sm border border-yellow-300 mb-2">
                    <p class="font-hand text-yellow-900 font-bold text-lg">Tgl: {{ date('d M Y') }}</p>
                </div>
                <h2 class="text-4xl font-marker text-[#231f1d] drop-shadow-sm">Dashboard Overview</h2>
            </div>
            
            <a href="/" class="group relative">
                <div class="bg-white border-2 border-[#231f1d] px-6 py-2 shadow-[4px_4px_0px_#231f1d] group-hover:shadow-none group-hover:translate-x-[2px] group-hover:translate-y-[2px] transition-all flex items-center gap-2">
                    <span class="font-bold text-xs uppercase tracking-[0.2em]">View Site</span>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </div>
            </a>
        </div>

        <div class="flex-1 p-8 overflow-y-auto relative">
            <div class="absolute top-10 right-10 w-32 h-32 border-4 border-dashed border-gray-300 rounded-full opacity-30 pointer-events-none rotate-12"></div>

            <div class="grid md:grid-cols-3 gap-8 mb-12 px-4">
                
                <div class="relative group">
                    <div class="tape bg-white/40 -top-3 left-1/2 -translate-x-1/2 w-20 h-6 rotate-[-2deg]"></div>
                    <div class="bg-[#fff9c4] p-6 shadow-md rotate-[-2deg] transition-transform group-hover:rotate-0 group-hover:scale-105 border border-yellow-200 h-full">
                        <div class="flex justify-between items-start">
                            <p class="font-hand text-2xl font-bold text-[#5d4037]">Total Proyek</p>
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-10 h-10 text-[#5d4037] opacity-80">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 0 1 4.5 9.75h15A2.25 2.25 0 0 1 21.75 12v.75m-8.69-6.44-2.12-2.12a1.5 1.5 0 0 0-1.061-.44H4.5A2.25 2.25 0 0 0 2.25 6v12a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9a2.25 2.25 0 0 0-2.25-2.25h-5.379a1.5 1.5 0 0 1-1.06-.44Z" />
                            </svg>
                        </div>
                        <p class="text-5xl font-marker text-[#231f1d] mt-4 text-center">{{ $projects->count() }}</p>
                    </div>
                </div>

                <div class="relative group mt-4 md:mt-0">
                    <div class="tape bg-white/40 -top-3 left-1/2 -translate-x-1/2 w-20 h-6 rotate-1"></div>
                    <div class="bg-[#e1f5fe] p-6 shadow-md rotate-[1deg] transition-transform group-hover:rotate-0 group-hover:scale-105 border border-blue-200 h-full">
                        <div class="flex justify-between items-start">
                            <p class="font-hand text-2xl font-bold text-blue-900">Aktif</p>
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-10 h-10 text-blue-900 opacity-80">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.877-5.877M16.338 3.449a6.001 6.001 0 0 0-4.764-1.481l-3.031 3.032a6.002 6.002 0 0 0-1.48 4.763l2.94 2.94-7.53 7.53c-.76.76-.361 2.25 1 2.25h13.25a2.25 2.25 0 0 0 2.25-2.25v-13.25c0-1.36-1.49-1.76-2.25-1l-7.53 7.53-2.94-2.94Z" />
                            </svg>
                        </div>
                        <p class="text-5xl font-marker text-[#231f1d] mt-4 text-center">{{ $projects->where('status', 'Active')->count() }}</p>
                    </div>
                </div>

                <div class="relative group mt-4 md:mt-0">
                    <div class="tape bg-white/40 -top-3 left-1/2 -translate-x-1/2 w-20 h-6 rotate-2"></div>
                    <div class="bg-[#fce4ec] p-6 shadow-md rotate-[3deg] transition-transform group-hover:rotate-0 group-hover:scale-105 border border-pink-200 h-full">
                        <div class="flex justify-between items-start">
                            <p class="font-hand text-2xl font-bold text-pink-900">Development</p>
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-10 h-10 text-pink-900 opacity-80">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 6.75 22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3-4.5 18" />
                            </svg>
                        </div>
                        <p class="text-5xl font-marker text-[#231f1d] mt-4 text-center">{{ $projects->where('status', 'In Development')->count() }}</p>
                    </div>
                </div>
            </div>

            <div class="mb-12 relative">
                <div class="flex justify-between items-end mb-6 border-b-2 border-black pb-2 border-dashed">
                    <h3 class="text-3xl font-marker text-[#231f1d]">Project List</h3>
                    <button onclick="openCreateModal()" class="flex items-center gap-2 px-4 py-2 bg-[#231f1d] text-white font-bold text-xs uppercase tracking-widest hover:bg-gray-700 transform hover:-translate-y-1 transition shadow-[3px_3px_0px_#999]">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        Buat Baru
                    </button>
                </div>

                @if ($projects->count() > 0)
                    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                        @foreach ($projects as $project)
                            <div class="relative bg-white p-6 shadow-[5px_5px_0px_rgba(0,0,0,0.1)] border border-gray-300 hover:border-black transition group">
                                <div class="absolute -top-3 left-0 bg-gray-200 border border-gray-300 border-b-0 w-24 h-4 rounded-t-md"></div>
                                
                                <div class="flex justify-between items-start mb-2 mt-2">
                                    <h4 class="text-xl font-bold font-typewriter text-black border-b-2 border-yellow-300 inline-block">{{ $project->name }}</h4>
                                    
                                    <span class="transform rotate-3 px-2 py-1 text-xs font-bold border font-hand shadow-sm
                                        @if ($project->status === 'Active') bg-green-100 text-green-800 border-green-300
                                        @elseif ($project->status === 'In Development') bg-blue-100 text-blue-800 border-blue-300
                                        @else bg-gray-200 text-gray-700 border-gray-400
                                        @endif">
                                        {{ $project->status }}
                                    </span>
                                </div>

                                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-3">{{ $project->category }}</p>
                                <p class="font-hand text-lg text-gray-600 leading-snug mb-4 h-16 overflow-hidden">{{ Str::limit($project->description, 100) }}</p>

                                @if ($project->technologies && (is_array($project->technologies) ? count($project->technologies) : strlen($project->technologies)) > 0)
                                    <div class="flex gap-2 flex-wrap mb-6">
                                        @foreach ($project->technologies as $tech)
                                            <span class="px-2 bg-yellow-100 border border-yellow-400 text-yellow-900 text-[10px] font-bold font-typewriter">{{ $tech }}</span>
                                        @endforeach
                                    </div>
                                @endif

                                <div class="flex gap-3 pt-4 border-t-2 border-dashed border-gray-200">
                                    <button onclick="openEditModal({{ $project->id }}, '{{ addslashes($project->name) }}', '{{ addslashes($project->description) }}', '{{ addslashes($project->category) }}', '{{ $project->status }}', '{{ is_array($project->technologies) ? implode(', ', $project->technologies) : $project->technologies }}')" class="flex-1 flex items-center justify-center gap-1 font-hand font-bold text-blue-600 hover:bg-blue-50 py-1 border border-transparent hover:border-blue-200 rounded">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                        </svg>
                                        Edit
                                    </button>
                                    <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" style="display:inline;" class="flex-1" data-confirm-delete data-confirm-message="Sobek halaman proyek ini?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-full flex items-center justify-center gap-1 font-hand font-bold text-red-600 hover:bg-red-50 py-1 border border-transparent hover:border-red-200 rounded">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                            </svg>
                                            Buang
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-16 bg-white border-2 border-dashed border-gray-300 rotate-1 max-w-lg mx-auto">
                        <p class="font-hand text-2xl text-gray-400 mb-4">"Belum ada proyek di meja kerja..."</p>
                        <button onclick="openCreateModal()" class="inline-block px-6 py-2 bg-yellow-300 border-2 border-black shadow-[3px_3px_0px_#000] font-bold font-typewriter hover:-translate-y-1 transition">
                            MULAI PROYEK BARU
                        </button>
                    </div>
                @endif
            </div>
            
            <p class="text-center font-hand text-gray-400 mt-10 mb-4">~ End of Page ~</p>
        </div>
    </div>
</div>
</div>

<div id="appPopup" class="hidden fixed inset-0 z-[80] bg-black/35 backdrop-blur-md p-4 flex items-center justify-center">
    <div id="appPopupCard" class="w-full max-w-md border-2 shadow-2xl bg-white">
        <div class="p-6 border-b border-black/10">
            <h3 id="appPopupTitle" class="text-2xl font-marker text-[#231f1d]">Notifikasi</h3>
            <p id="appPopupMessage" class="mt-2 text-base font-hand text-[#231f1d]"></p>
            <ul id="appPopupList" class="mt-3 list-disc list-inside text-sm font-typewriter hidden"></ul>
        </div>
        <div class="p-4 flex items-center justify-end gap-3 bg-white/80">
            <button id="appPopupCancel" type="button" class="hidden px-4 py-2 font-hand font-bold text-gray-600 hover:text-black">Batal</button>
            <button id="appPopupOk" type="button" class="px-5 py-2 font-typewriter font-bold uppercase tracking-wider border border-black text-[#231f1d] bg-white hover:bg-black hover:text-white transition">Oke</button>
        </div>
    </div>
</div>

<div id="projectModal" class="hidden fixed inset-0 bg-[#231f1d]/80 backdrop-blur-sm flex items-center justify-center z-50 p-4">
    <div class="bg-[#fdfbf7] w-full max-w-xl relative shadow-2xl transform rotate-1 border border-gray-300">
        
        <div class="tape bg-yellow-200/80 -top-4 left-1/2 -translate-x-1/2 w-40 h-8 rotate-1"></div>

        <div class="p-8">
            <div class="flex justify-between items-start mb-6 border-b-2 border-black pb-2">
                <h3 id="modalTitle" class="text-3xl font-marker text-[#231f1d]">Project Form</h3>
                <button onclick="closeModal()" class="text-red-500 hover:scale-110 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-8 h-8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form id="projectForm" method="POST" class="space-y-6">
                @csrf
                <div id="methodField"></div>

                <div>
                    <label class="block font-hand font-bold text-lg text-gray-500">Nama Proyek:</label>
                    <input type="text" id="projectName" name="name" required
                           class="w-full input-hand text-xl font-bold text-[#231f1d]" 
                           placeholder="...">
                </div>

                <div>
                    <label class="block font-hand font-bold text-lg text-gray-500">Cerita / Deskripsi:</label>
                    <textarea id="projectDescription" name="description" rows="3" required 
                              class="w-full input-hand text-base leading-relaxed bg-[url('https://www.transparenttextures.com/patterns/lined-paper.png')]"
                              placeholder="Tulis detailnya disini..."></textarea>
                </div>

                <div class="grid md:grid-cols-2 gap-8">
                    <div>
                        <label class="block font-hand font-bold text-lg text-gray-500">Kategori:</label>
                        <input type="text" id="projectCategory" name="category" required
                               class="w-full input-hand" 
                               placeholder="e.g. Web App">
                    </div>

                    <div>
                        <label class="block font-hand font-bold text-lg text-gray-500">Status:</label>
                        <select id="projectStatus" name="status" required 
                                class="w-full input-hand cursor-pointer">
                            <option value="Active">Active (Hijau)</option>
                            <option value="In Development">On Progress (Biru)</option>
                            <option value="Completed">Selesai (Abu)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block font-hand font-bold text-lg text-gray-500">Teknologi (pakai koma):</label>
                    <input type="text" id="projectTechnologies" name="technologies"
                           class="w-full input-hand text-sm" 
                           placeholder="Laravel, Tailwind, dll">
                </div>

                <div class="flex gap-4 mt-8 pt-4 border-t-2 border-dashed border-gray-300">
                    <button type="submit" class="flex-1 px-6 py-3 bg-[#231f1d] text-white font-bold font-typewriter uppercase tracking-widest shadow-[4px_4px_0px_#999] hover:shadow-none hover:translate-x-[2px] hover:translate-y-[2px] transition-all">
                        <span id="submitBtnText">SIMPAN DATA</span>
                    </button>
                    <button type="button" onclick="closeModal()" class="px-6 py-3 font-hand font-bold text-gray-500 hover:text-red-500 hover:underline">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/paper@0.12.17/dist/paper-full.min.js"></script>
<script>
    (function () {
        const canvas = document.getElementById('dashboardWaveCanvas');
        if (!canvas || typeof window.paper === 'undefined') {
            return;
        }

        paper.setup(canvas);

        const waves = [];
        const pointer = {
            x: paper.view.size.width / 2,
            y: paper.view.size.height / 2,
            radius: 180,
            strength: 0.52,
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

            createWave({ baseY: h * 0.2, color: '#34d399', strokeWidth: 2.7, opacity: 0.42, step: 56, speed: 0.017, amplitude: 13, tension: 0.085, damping: 0.84 });
            createWave({ baseY: h * 0.28, color: '#60a5fa', strokeWidth: 2.5, opacity: 0.38, step: 60, speed: 0.015, amplitude: 11, tension: 0.085, damping: 0.85 });
            createWave({ baseY: h * 0.36, color: '#f59e0b', strokeWidth: 2.1, opacity: 0.25, step: 64, speed: 0.013, amplitude: 10, tension: 0.08, damping: 0.86 });
        }

        function applyForce(point, pointX) {
            if (!pointer.active) return;

            const dx = pointX - pointer.x;
            const dy = (point.baseY + point.offset) - pointer.y;
            const distance = Math.sqrt(dx * dx + dy * dy);
            if (distance > pointer.radius) return;

            const falloff = 1 - (distance / pointer.radius);
            point.velocity += (dy > 0 ? 1 : -1) * falloff * falloff * pointer.strength * 4.5;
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

<script>
    const appPopupEl = document.getElementById('appPopup');
    const appPopupCardEl = document.getElementById('appPopupCard');
    const appPopupTitleEl = document.getElementById('appPopupTitle');
    const appPopupMessageEl = document.getElementById('appPopupMessage');
    const appPopupListEl = document.getElementById('appPopupList');
    const appPopupOkEl = document.getElementById('appPopupOk');
    const appPopupCancelEl = document.getElementById('appPopupCancel');
    const dashboardContentEl = document.getElementById('dashboardContent');

    const popupStyleMap = {
        success: {
            card: ['bg-green-50', 'border-green-600'],
            title: ['text-green-800'],
            ok: ['bg-green-600', 'text-white', 'border-green-700', 'hover:bg-green-700', 'hover:text-white']
        },
        error: {
            card: ['bg-red-50', 'border-red-600'],
            title: ['text-red-800'],
            ok: ['bg-red-600', 'text-white', 'border-red-700', 'hover:bg-red-700', 'hover:text-white']
        },
        delete: {
            card: ['bg-gray-100', 'border-gray-600'],
            title: ['text-gray-800'],
            ok: ['bg-gray-700', 'text-white', 'border-gray-800', 'hover:bg-gray-800', 'hover:text-white']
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
        dashboardContentEl.classList.remove('blur-sm');
        dashboardContentEl.classList.remove('pointer-events-none');
        popupOnConfirm = null;
        popupOnCancel = null;
    }

    function openAppPopup(options) {
        const type = options.type || 'success';
        const popupStyle = popupStyleMap[type] || popupStyleMap.success;
        const message = options.message || '';
        const listItems = Array.isArray(options.items) ? options.items : [];

        appPopupCardEl.classList.remove(...popupResetClasses);
        appPopupTitleEl.classList.remove(...popupResetClasses);
        appPopupOkEl.classList.remove(...popupResetClasses);

        appPopupCardEl.classList.add(...popupStyle.card);
        appPopupTitleEl.classList.add(...popupStyle.title);
        appPopupOkEl.classList.add(...popupStyle.ok);

        appPopupTitleEl.textContent = options.title || 'Notifikasi';
        appPopupMessageEl.textContent = message;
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
        dashboardContentEl.classList.add('blur-sm');
        dashboardContentEl.classList.add('pointer-events-none');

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

    function openCreateModal() {
        document.getElementById('modalTitle').textContent = 'Project Baru';
        document.getElementById('submitBtnText').textContent = 'Tempel Proyek';
        document.getElementById('projectForm').action = '{{ route("admin.projects.store") }}';
        document.getElementById('methodField').innerHTML = '@csrf';
        document.getElementById('projectForm').reset();
        document.getElementById('projectModal').classList.remove('hidden');
    }

    function openEditModal(id, name, description, category, status, technologies) {
        document.getElementById('modalTitle').textContent = 'Revisi Proyek';
        document.getElementById('submitBtnText').textContent = 'Simpan Revisi';
        document.getElementById('projectForm').action = `/admin/projects/${id}`;
        document.getElementById('methodField').innerHTML = '@csrf @method("PUT")';
        
        document.getElementById('projectName').value = name;
        document.getElementById('projectDescription').value = description;
        document.getElementById('projectCategory').value = category;
        document.getElementById('projectStatus').value = status;
        document.getElementById('projectTechnologies').value = technologies;
        
        document.getElementById('projectModal').classList.remove('hidden');
    }

    function closeModal() {
        document.getElementById('projectModal').classList.add('hidden');
    }

    document.getElementById('projectModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeModal();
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

    @if ($errors->any())
        openAppPopup({
            type: 'error',
            title: 'Gagal Menyimpan',
            message: 'Periksa data berikut:',
            items: @json($errors->all()),
            confirmText: 'Tutup',
            showConfirmButton: false,
            autoCloseMs: 2600
        });
    @elseif (session('success'))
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
