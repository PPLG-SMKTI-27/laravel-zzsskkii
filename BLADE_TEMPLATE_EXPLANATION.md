# Data Display dengan Blade Templating Engine

## 1. Apa itu Blade?

Blade adalah templating engine bawaan Laravel yang memudahkan menampilkan data dinamis di HTML.

**Perbedaan:**
```html
<!-- HTML biasa: Statis, tidak bisa tampilkan data dinamis -->
<h1>My Portfolio</h1>

<!-- Blade: Dinamis, bisa tampilkan data dari controller -->
<h1>{{ $nama }}</h1>
```

---

## 2. Blade Syntax Dasar

### 2.1 Echo Data: {{ }}

```blade
<!-- Display variable -->
{{ $project->name }}

<!-- Output: My Portfolio -->
```

**Proses:**
```
1. Controller: $project = Project::find(1)
2. Pass ke view: view('project.show', compact('project'))
3. Blade render: {{ $project->name }}
4. HTML output: <h1>My Portfolio</h1>
```

**Di Project Anda:**
```blade
<!-- resources/views/project/index.blade.php -->
<h1>{{ $nama }}</h1>
<!-- Output: KIA Studio (dari controller) -->

<h3>{{ $projects[0]['name'] ?? 'Main Project' }}</h3>
<!-- Output: Nama project pertama, atau 'Main Project' jika kosong -->
```

### 2.2 Conditional: @if, @else, @endif

```blade
@if (auth()->check())
    <!-- Tampilkan jika user login -->
    <p>Welcome, {{ auth()->user()->name }}!</p>
@else
    <!-- Tampilkan jika user tidak login -->
    <p>Please login first</p>
@endif
```

**Di Project Anda:**
```blade
<!-- resources/views/dashboard.blade.php -->
@if ($projects->count() > 0)
    <!-- Ada project yang dibuat user -->
    <div>User memiliki {{ $projects->count() }} project</div>
@else
    <!-- Tidak ada project -->
    <p>Belum ada project. Buat yang pertama!</p>
@endif
```

### 2.3 Looping: @foreach

```blade
@foreach ($projects as $project)
    <div>
        <h3>{{ $project->name }}</h3>
        <p>{{ $project->description }}</p>
    </div>
@endforeach
```

**Proses:**
```
$projects = [Project1, Project2, Project3, ...]

@foreach ($projects as $project)
    Iteration 1: $project = Project1
    Iteration 2: $project = Project2
    Iteration 3: $project = Project3
    ...
@endforeach
```

**Di Project Anda:**
```blade
<!-- resources/views/project/index.blade.php -->
@foreach ($projects as $project)
    <div class="project-card">
        <h3 class="font-marker text-5xl">{{ $project->name }}</h3>
        <p class="font-hand text-2xl">{{ $project->description }}</p>
        
        <!-- Nested foreach untuk technologies array -->
        <div class="technologies">
            @foreach ($project->technologies as $tech)
                <span class="badge">{{ $tech }}</span>
            @endforeach
        </div>
    </div>
@endforeach
```

### 2.4 Template Inheritance: @extends, @section, @yield

```blade
<!-- resources/views/layout/app.blade.php (Parent layout) -->
<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'Default Title')</title>
    @stack('styles')
</head>
<body>
    <nav>Navigation</nav>
    
    <main>
        @yield('content')
    </main>
    
    @stack('scripts')
</body>
</html>
```

**Child view extends parent:**
```blade
<!-- resources/views/project/index.blade.php (Child view) -->
@extends('layout.app')

@section('title', 'Projects — KIA')

@section('content')
    <h1>All Projects</h1>
    @foreach ($projects as $project)
        <h3>{{ $project->name }}</h3>
    @endforeach
@endsection

@push('styles')
    <style>
        /* Custom styles untuk page ini */
        .project-card { color: green; }
    </style>
@endpush
```

**Bagaimana bekerja:**
```
1. Parent layout (app.blade.php):
   - Define struktur HTML utama
   - Define @yield('content'), @yield('title'), @stack('styles')
   
2. Child view (project/index.blade.php):
   - @extends('layout.app') → Inherit dari parent
   - @section('title', '...') → Fill @yield('title')
   - @section('content') ... @endsection → Fill @yield('content')
   - @push('styles') → Add ke @stack('styles')

3. Final render:
   - Gabungan parent layout + child content
   - Child @section override parent @yield
```

**Di Project Anda:**
```blade
<!-- resources/views/layout/app.blade.php -->
<html>
<head>
    <title>@yield('title', 'KIA — Creative Portfolio')</title>
    @stack('styles')
</head>
<body>
    <x-navbar />
    <main>
        @yield('content')
    </main>
    @stack('scripts')
</body>
</html>

<!-- resources/views/project/index.blade.php -->
@extends('layout.app')
@section('title', 'Projects — KIA')
@section('content')
    <!-- Project content di sini -->
@endsection
```

### 2.5 Component: <x-component-name />

```blade
<!-- resources/views/components/navbar.blade.php -->
<nav class="navbar">
    <a href="/">Home</a>
    <a href="/project">Projects</a>
</nav>

<!-- Menggunakan component di view lain -->
<!-- resources/views/layout/app.blade.php -->
<x-navbar />
<!-- Otomatis include: resources/views/components/navbar.blade.php -->
```

**Di Project Anda:**
```blade
<!-- resources/views/layout/app.blade.php -->
<body>
    {{-- Memanggil komponen navbar yang sudah ada --}}
    <x-navbar />
    
    <main>
        @yield('content')
    </main>
</body>
```

---

## 3. Blade Processing Pipeline

### Step 1: Controller Prepare Data

```php
// app/Http/Controllers/ProjectController.php
public function index()
{
    // Query dari database
    $projects = Project::where('status', 'Active')->get();
    // Result: Collection([Project1, Project2, ...])
    
    // Add extra data
    $nama = 'KIA Studio';
    
    // Pass ke view
    return view('project.index', compact('projects', 'nama'));
}
```

**Data yang dikirim:**
```php
[
    'projects' => Collection([Project1, Project2, ...]),
    'nama' => 'KIA Studio'
]
```

### Step 2: View Receive Data

```blade
<!-- resources/views/project/index.blade.php -->
<!-- Blade otomatis terima $projects dan $nama -->
```

### Step 3: Blade Processing

```blade
<h1>{{ $nama }}</h1>
<!-- Blade process: echo $nama -->
<!-- Output: <h1>KIA Studio</h1> -->

@foreach ($projects as $project)
    <!-- Blade process: loop through $projects -->
    <h3>{{ $project->name }}</h3>
    <!-- Blade process: echo $project->name -->
@endforeach
```

### Step 4: Render to HTML

```html
<!-- Final HTML -->
<h1>KIA Studio</h1>
<h3>Project 1 Name</h3>
<h3>Project 2 Name</h3>
<h3>Project 3 Name</h3>
```

### Step 5: Send to Browser

```
Browser receive HTML dan render di screen
```

---

## 4. Contoh Real: Display Project List

### Controller Side

```php
// app/Http/Controllers/ProjectController.php
public function index()
{
    // 1. Query database
    $projects = Project::where('status', 'Active')->get();
    
    // 2. Add context data
    $nama = 'KIA Studio';
    
    // 3. Pass ke view
    return view('project.index', compact('projects', 'nama'));
}
```

**Data dalam $projects:**
```php
Collection([
    Project {
        id: 1,
        name: 'Web Portfolio',
        description: 'Amazing portfolio',
        technologies: ['Laravel', 'Vue', 'MySQL'],
        status: 'Active',
        user_id: 1
    },
    Project {
        id: 2,
        name: 'Mobile App',
        description: 'Mobile application',
        technologies: ['React Native'],
        status: 'Active',
        user_id: 1
    }
])
```

### Blade View Side

```blade
<!-- resources/views/project/index.blade.php -->
@extends('layout.app')

@section('title', 'Projects — KIA')

@section('content')

<h1 class="font-marker text-8xl">
    MY WORKS
</h1>

<!-- Display nama dari controller -->
<h2 class="font-hand text-3xl">
    {{ $nama }}
</h2>
<!-- Output: KIA Studio -->

<!-- Loop melalui projects -->
@foreach ($projects as $project)
    <div class="project-card">
        
        <!-- Display project name -->
        <h3 class="font-marker text-5xl">
            {{ $project->name }}
        </h3>
        <!-- Output: Web Portfolio, Mobile App -->
        
        <!-- Display project description -->
        <p class="font-hand text-2xl">
            {{ $project->description }}
        </p>
        <!-- Output: Amazing portfolio, Mobile application -->
        
        <!-- Display technologies -->
        <div class="technologies">
            @foreach ($project->technologies as $tech)
                <span class="badge">{{ $tech }}</span>
            @endforeach
        </div>
        <!-- Output: 
            Iteration 1: <span>Laravel</span> <span>Vue</span> <span>MySQL</span>
            Iteration 2: <span>React Native</span>
        -->
        
    </div>
@endforeach

@endsection
```

### Final HTML Output

```html
<!DOCTYPE html>
<html>
<head>
    <title>Projects — KIA</title>
</head>
<body>
    <nav>Navigation</nav>
    
    <main>
        <h1 class="font-marker text-8xl">MY WORKS</h1>
        
        <h2 class="font-hand text-3xl">KIA Studio</h2>
        
        <div class="project-card">
            <h3 class="font-marker text-5xl">Web Portfolio</h3>
            <p class="font-hand text-2xl">Amazing portfolio</p>
            <div class="technologies">
                <span class="badge">Laravel</span>
                <span class="badge">Vue</span>
                <span class="badge">MySQL</span>
            </div>
        </div>
        
        <div class="project-card">
            <h3 class="font-marker text-5xl">Mobile App</h3>
            <p class="font-hand text-2xl">Mobile application</p>
            <div class="technologies">
                <span class="badge">React Native</span>
            </div>
        </div>
    </main>
</body>
</html>
```

---

## 5. Bukti Implementasi di Project Anda

### Bukti 1: Echo Variable

```blade
<!-- resources/views/project/index.blade.php, line 47 -->
<h2 class="font-hand text-3xl font-bold text-[#231f1d]">
    {{ $nama }}
</h2>
```

**Bukti:** Display `$nama` dari controller dengan syntax `{{ }}`

### Bukti 2: Array Access

```blade
<!-- resources/views/project/index.blade.php, line 56 -->
<h3 class="font-marker text-5xl">
    {{ $projects[0]['name'] ?? 'Main Project' }}
</h3>

<p class="font-hand text-2xl">
    {{ $projects[0]['description'] ?? 'Deskripsi project utama.' }}
</p>
```

**Bukti:** 
- Access array: `$projects[0]['name']`
- Null coalescing: `?? 'default'`

### Bukti 3: Foreach Loop

```blade
<!-- resources/views/project/index.blade.php -->
@foreach ($projects as $project)
    <div>
        <h3>{{ $project->name }}</h3>
        <p>{{ $project->description }}</p>
    </div>
@endforeach
```

**Bukti:** Loop through `$projects` collection

### Bukti 4: Nested Foreach

```blade
<!-- Loop project -->
@foreach ($projects as $project)
    <!-- Display project data -->
    <h3>{{ $project->name }}</h3>
    
    <!-- Loop technologies dalam project -->
    @foreach ($project->technologies as $tech)
        <span>{{ $tech }}</span>
    @endforeach
@endforeach
```

**Bukti:** Nested loop untuk array dalam collection

### Bukti 5: Template Inheritance

```blade
<!-- resources/views/layout/app.blade.php -->
<title>@yield('title', 'KIA — Creative Portfolio')</title>
<main>
    @yield('content')
</main>

<!-- resources/views/project/index.blade.php -->
@extends('layout.app')
@section('title', 'Projects — KIA')
@section('content')
    <!-- Content di sini -->
@endsection
```

**Bukti:** 
- Parent layout dengan `@yield()`
- Child view dengan `@extends()` dan `@section()`

### Bukti 6: Component

```blade
<!-- resources/views/layout/app.blade.php -->
<x-navbar />
```

**Bukti:** Include komponen dengan `<x-component-name />`

### Bukti 7: Conditional

```blade
@if ($projects->count() > 0)
    <!-- Ada project -->
@else
    <!-- Tidak ada project -->
@endif
```

**Bukti:** Conditional dengan `@if` dan `@else`

### Bukti 8: Auth Check

```blade
@if (auth()->check())
    <!-- User login -->
@else
    <!-- User not login -->
@endif
```

**Bukti:** Check authentication di Blade

### Bukti 9: Stack for Styles & Scripts

```blade
<!-- resources/views/layout/app.blade.php -->
@stack('styles')
@stack('scripts')

<!-- resources/views/project/index.blade.php -->
@push('styles')
    <style>...</style>
@endpush

@push('scripts')
    <script>...</script>
@endpush
```

**Bukti:** Push CSS/JS ke stack dari child view

---

## 6. Blade Security Features

### 6.1 XSS Prevention: Automatic Escaping

```blade
<!-- Data dari user input -->
{{ $user_input }}
<!-- Output: ESCAPED (safe) -->

<!-- Example: -->
<!-- $user_input = '<script>alert("hack")</script>' -->
<!-- Output: &lt;script&gt;alert("hack")&lt;/script&gt; -->
<!-- Aman! Script tidak dijalankan -->
```

### 6.2 Raw Output (jika diperlukan)

```blade
<!-- Jika ingin output raw HTML (risiko security) -->
{!! $html_content !!}
<!-- Output: HTML NOT ESCAPED -->
```

### 6.3 CSRF Token

```blade
<!-- Form protection -->
<form method="POST" action="/admin/projects">
    @csrf
    <!-- Blade generate hidden CSRF token -->
    <!-- Output: <input type="hidden" name="_token" value="xyz..."> -->
    
    <input name="name" type="text">
    <button type="submit">Submit</button>
</form>
```

---

## 7. Data Flow Diagram: Controller to View

```
┌────────────────────────────────────┐
│ 1. CONTROLLER: Query Database      │
│ $projects = Project::where(...)... │
│ $nama = 'KIA Studio'               │
└──────────────┬──────────────────────┘
               ↓
┌────────────────────────────────────┐
│ 2. PACKAGE DATA                    │
│ compact('projects', 'nama')        │
│ ['projects' => [...], 'nama' => '']│
└──────────────┬──────────────────────┘
               ↓
┌────────────────────────────────────┐
│ 3. PASS TO VIEW                    │
│ view('project.index', compact(...))│
└──────────────┬──────────────────────┘
               ↓
┌────────────────────────────────────┐
│ 4. BLADE VIEW: Receive Data        │
│ $projects dan $nama siap dipakai   │
└──────────────┬──────────────────────┘
               ↓
┌────────────────────────────────────┐
│ 5. BLADE PROCESSING                │
│ {{ $nama }} → Process & Echo       │
│ @foreach → Loop & Render           │
└──────────────┬──────────────────────┘
               ↓
┌────────────────────────────────────┐
│ 6. HTML GENERATION                 │
│ <h1>KIA Studio</h1>                │
│ <h3>Project 1</h3>                 │
│ ...                                │
└──────────────┬──────────────────────┘
               ↓
┌────────────────────────────────────┐
│ 7. SEND TO BROWSER                 │
│ Browser render HTML & display      │
└────────────────────────────────────┘
```

---

## 9. Hasil Desain Tampilan Website: Public Pages

### Page 1: Project Showcase Page (/project)

#### Layout Overview

```
┌─────────────────────────────────────────────────────────────────┐
│ HEADER: MY WORKS                                                │
│ ┌──────────────────┐ ┌─────────────────────────────────────┐   │
│ │ MY WORKS         │ │ 📌 KIA STUDIO                       │   │
│ │ WORKS            │ │ "Menulis kode di atas kertas grid" │   │
│ └──────────────────┘ └─────────────────────────────────────┘   │
├─────────────────────────────────────────────────────────────────┤
│ FEATURED PROJECT (Project #1)                                   │
│ ┌────────────────────────────┬────────────────────────────┐     │
│ │ Project No. 001            │                            │     │
│ │ [PROJECT NAME]             │ [PROJECT IMAGE/PREVIEW]    │     │
│ │ [PROJECT DESCRIPTION]      │ [ROTATE 2DEG]              │     │
│ │ [See Details ->]           │                            │     │
│ └────────────────────────────┴────────────────────────────┘     │
├─────────────────────────────────────────────────────────────────┤
│ PROJECT GRID (Projects #2 - #N)                                 │
│ ┌──────────────┐ ┌──────────────┐ ┌──────────────┐             │
│ │ 📐 [STATUS]  │ │ 🖊️ [STATUS]  │ │ 📊 [STATUS]  │             │
│ │ [NAME]       │ │ [NAME]       │ │ [NAME]       │             │
│ │ [DESC...]    │ │ [DESC...]    │ │ [DESC...]    │             │
│ │ [TECH TAGS]  │ │ [TECH TAGS]  │ │ [TECH TAGS]  │             │
│ └──────────────┘ └──────────────┘ └──────────────┘             │
├─────────────────────────────────────────────────────────────────┤
│ FOOTER: Get In Touch                                            │
│ [TW] [GH] [DR]                                                  │
│ © 2026 KIA Studio • Samarinda                                   │
└─────────────────────────────────────────────────────────────────┘
```

#### Design Details

**Background:**
```blade
<!-- Grid sketchbook background -->
<div class="bg-grid-sketchbook">
    Background: Cream (#f7f5e6)
    Grid pattern: Light gray lines (40px gap)
    Effect: Like sketcher notebook paper
</div>
```

**Header Section:**
```blade
<!-- Main title -->
<h1 class="font-marker text-8xl">
    MY <br>
    <span class="text-[#3a5a40]">WORKS</span>
</h1>
<!-- Font: Permanent Marker (handwriting style) -->
<!-- Color: Dark brown (#231f1d) + forest green (#3a5a40) -->
<!-- Size: 8xl (very large) -->

<!-- Studio name in post-it note -->
<div class="bg-[#fff9c4] p-6 shadow-[4px_4px_10px] rotate-1">
    {{ $nama }}
</div>
<!-- Style: Yellow post-it note -->
<!-- Rotation: 1 degree -->
<!-- Hover effect: Rotate to 0, scale up -->
```

**Featured Project Card:**
```blade
<div class="grid md:grid-cols-2 gap-0">
    <!-- Left: Text -->
    <div class="p-8">
        <h3 class="font-marker text-5xl">
            {{ $projects[0]['name'] }}
        </h3>
        <p class="font-hand text-2xl">
            {{ $projects[0]['description'] }}
        </p>
    </div>
    
    <!-- Right: Image -->
    <div class="bg-[#f0f0f0] flex items-center justify-center">
        <img src="{{ asset($projects[0]['image']) }}" 
             class="rotate-2 border-4 border-white">
    </div>
</div>
```

**Project Grid Cards:**
```blade
@forelse($projects as $project)
<div class="bg-white p-6 shadow-md border border-gray-200">
    
    <!-- Status emoji -->
    @if($loop->index === 0) 📐
    @elseif($loop->index === 1) 🖊️
    @elseif($loop->index === 2) 📊
    @endif
    
    <!-- Title -->
    <h4 class="font-typewriter text-xl font-bold">
        {{ $project['name'] }}
    </h4>
    
    <!-- Description -->
    <p class="font-hand text-xl text-gray-600">
        {{ $project['description'] }}
    </p>
    
    <!-- Technologies -->
    <div class="flex flex-wrap gap-2">
        @foreach($project['technologies'] as $tech)
        <span class="bg-[#e0ded5] text-[#231f1d] px-2 py-1">
            {{ $tech }}
        </span>
        @endforeach
    </div>
    
</div>
@endforelse
```

#### Fonts Used

```
Font: Permanent Marker
Usage: Headings (MY WORKS)
Style: Handwriting, playful
Class: .font-marker

Font: Patrick Hand  
Usage: Body text, descriptions
Style: Casual handwriting
Class: .font-hand

Font: Courier Prime
Usage: Code labels, tags, typewriter effect
Style: Monospace
Class: .font-typewriter
```

#### Colors Used

```
Primary:
- Dark Brown: #231f1d (text, borders)
- Forest Green: #3a5a40 (accent)
- Cream: #f7f5e6 (background)

Secondary:
- Yellow post-it: #fff9c4
- Light gray: #f0f0f0 (image background)
- Grid color: #e0ded5

Status colors:
- Active: Green
- In Development: Red
- Completed: Gray
```

#### Design Elements

1. **Grid Background** - Sketcher notebook aesthetic
2. **Handwritten Fonts** - Creative, friendly feel
3. **Post-it Notes** - Yellow cards with rotation, shadow
4. **Card Shadows** - Depth effect: `shadow-[4px_4px_10px]`
5. **Emoji Icons** - Project category indicators (📐🖊️📊💡)
6. **Technology Tags** - Small rectangles with tech names
7. **Rotation/Transform** - Cards slightly rotated for playful look
8. **Hover Effects** - Scale up, shadow intensify on hover

---

## 10. Hasil Desain Tampilan Website: Dashboard (Admin)

### Page 2: Admin Dashboard (/dashboard)

#### Layout Overview

```
┌──────────────────┬───────────────────────────────────────────┐
│                  │ DASHBOARD CONTENT                         │
│  SIDEBAR         │                                           │
│  (Black)         │ Projects List, Create Form, Edit Modal    │
│                  │                                           │
│  KIA STUDIO      │ [Projects Grid/Table]                    │
│  Control Room    │                                           │
│                  │ [Create Project Modal]                    │
│  📊 Dashboard    │ [Edit Project Modal]                      │
│  ➕ Add Project  │                                           │
│  👤 [User Info]  │                                           │
│  🚪 Sign Out     │                                           │
└──────────────────┴───────────────────────────────────────────┘
```

#### Sidebar Design

```blade
<!-- Sidebar: Dark background -->
<aside class="w-72 bg-carton text-gray-200 fixed h-screen">
    
    <!-- Logo Section -->
    <div class="p-8 pb-10">
        <div class="tape bg-yellow-200/50"></div>
        <!-- Tape effect on top -->
        
        <div class="flex flex-col items-center">
            <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center">
                <span class="font-marker text-5xl">K</span>
            </div>
            
            <h1 class="font-marker text-2xl text-white">KIA STUDIO</h1>
            <p class="font-typewriter text-xs text-yellow-500">Control Room</p>
        </div>
    </div>
    
    <!-- Navigation Menu -->
    <nav class="flex-1 px-4 space-y-6">
        <p class="text-xs font-bold uppercase tracking-widest">Main Menu</p>
        
        <a href="/dashboard" class="flex items-center gap-4 px-4 py-3">
            <svg>Dashboard Icon</svg>
            <span>DASHBOARD</span>
            <svg class="animate-pulse">Arrow</svg>
        </a>
    </nav>
    
    <!-- User Profile Section -->
    <div class="p-6 mt-auto">
        <div class="bg-[#2a2a2a] p-4 border border-gray-600 rotate-2">
            <div class="w-10 h-10 bg-gray-700 rounded-full">
                {{ substr(auth()->user()->name, 0, 1) }}
            </div>
            
            <p class="font-typewriter text-sm">{{ auth()->user()->name }}</p>
            <p class="text-xs uppercase">Admin</p>
            
            <!-- Logout Button -->
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="text-red-400 hover:text-red-300">
                    Sign Out
                </button>
            </form>
        </div>
    </div>
</aside>
```

#### Dashboard Content Area

```blade
<!-- Main content with projects -->
<div class="flex-1 bg-paper-grid">
    
    <!-- Success/Error messages -->
    @if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif
    
    <!-- Projects Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 p-6">
        @foreach ($projects as $project)
        <div class="bg-white p-6 border border-gray-300 shadow-lg">
            <h3 class="font-marker text-3xl">{{ $project->name }}</h3>
            <p class="font-hand">{{ $project->description }}</p>
            
            <!-- Action Buttons -->
            <div class="flex gap-4 mt-4">
                <button class="btn-edit" onclick="editProject({{ $project->id }})">
                    ✏️ Edit
                </button>
                <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" style="display:inline">
                    @csrf @method('DELETE')
                    <button class="btn-delete">
                        🗑️ Delete
                    </button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
    
    <!-- Create Project Form (Modal) -->
    <div id="createModal" class="modal">
        <form method="POST" action="{{ route('admin.projects.store') }}">
            @csrf
            
            <input type="text" name="name" placeholder="Project Name" required>
            <textarea name="description" placeholder="Description"></textarea>
            <input type="text" name="technologies" placeholder="Laravel, Vue, MySQL">
            <select name="status">
                <option>Active</option>
                <option>In Development</option>
                <option>Completed</option>
            </select>
            
            <button type="submit" class="btn-save">Save Project</button>
        </form>
    </div>
    
    <!-- Edit Project Form (Modal) -->
    <div id="editModal" class="modal">
        <form method="POST" action="{{ route('admin.projects.update', ':id') }}">
            @csrf @method('PUT')
            
            <input type="text" name="name" placeholder="Project Name">
            <textarea name="description" placeholder="Description"></textarea>
            <input type="text" name="technologies" placeholder="Technologies">
            <select name="status">
                <option>Active</option>
                <option>In Development</option>
                <option>Completed</option>
            </select>
            
            <button type="submit" class="btn-save">Update Project</button>
        </form>
    </div>
</div>
```

#### Sidebar Styling Features

```
Background texture:
- Color: #1a1818 (very dark)
- Pattern: Carton texture SVG
- Effect: Like cardboard material

Logo section:
- Washi tape: Yellow strip at top
- Circle: White background with K letter
- Rotated slightly: -rotate-1

Menu items:
- Background: Cream color on hover
- Style: Skewed, rotated containers
- Icon + Text layout
- Pulse animation on arrow

User profile:
- Box: Dark (#2a2a2a) with border
- Profile circle: 40px
- Rotated: 2 degrees
- Status line separator

Overall feel:
- Handmade/creative aesthetic
- Typography-focused
- Multiple texture layers
```

---

## 11. Blade Rendering Examples

### Example 1: Display Project Name

**Blade Code:**
```blade
{{ $projects[0]['name'] ?? 'Main Project' }}
```

**Process:**
```
1. $projects adalah array dari database
2. [0] akses project pertama
3. ['name'] akses field name
4. ?? 'Main Project' fallback jika kosong
5. Blade echo hasilnya
```

**Rendered HTML:**
```html
My Portfolio
```

### Example 2: Loop Projects with Status

**Blade Code:**
```blade
@foreach($projects as $project)
    <div class="project-card">
        <h4>{{ $project['name'] }}</h4>
        <span class="status status-{{ $project['status'] }}">
            {{ $project['status'] }}
        </span>
    </div>
@endforeach
```

**Process:**
```
1. @foreach start loop
2. Iteration 1: $project = Project1
   - Display: "Web Portfolio", "Active"
3. Iteration 2: $project = Project2
   - Display: "Mobile App", "In Development"
4. Iteration 3: $project = Project3
   - Display: "Dashboard", "Completed"
5. @endforeach end loop
```

**Rendered HTML:**
```html
<div class="project-card">
    <h4>Web Portfolio</h4>
    <span class="status status-Active">Active</span>
</div>

<div class="project-card">
    <h4>Mobile App</h4>
    <span class="status status-In Development">In Development</span>
</div>

<div class="project-card">
    <h4>Dashboard</h4>
    <span class="status status-Completed">Completed</span>
</div>
```

### Example 3: Nested Loop - Technologies

**Blade Code:**
```blade
@foreach($projects as $project)
    <h3>{{ $project->name }}</h3>
    
    @foreach($project->technologies as $tech)
        <span class="badge">{{ $tech }}</span>
    @endforeach
@endforeach
```

**Process:**
```
1. Outer loop: $projects
2. Inner loop: $project->technologies
   
Project 1 - Web Portfolio:
  ├─ Laravel
  ├─ Vue
  └─ MySQL

Project 2 - Mobile App:
  └─ React Native

Project 3 - Dashboard:
  ├─ PHP
  ├─ MySQL
  └─ Bootstrap
```

**Rendered HTML:**
```html
<h3>Web Portfolio</h3>
<span class="badge">Laravel</span>
<span class="badge">Vue</span>
<span class="badge">MySQL</span>

<h3>Mobile App</h3>
<span class="badge">React Native</span>

<h3>Dashboard</h3>
<span class="badge">PHP</span>
<span class="badge">MySQL</span>
<span class="badge">Bootstrap</span>
```

### Example 4: Conditional with Auth

**Blade Code:**
```blade
@if (auth()->check())
    <p>Welcome, {{ auth()->user()->name }}!</p>
    <a href="{{ route('logout') }}">Logout</a>
@else
    <a href="{{ route('login') }}">Login</a>
@endif
```

**Process:**
```
If user authenticated:
- Display: "Welcome, Zaskia!"
- Show logout link

If user not authenticated:
- Display: Login link
```

**Rendered (if logged in):**
```html
<p>Welcome, Zaskia!</p>
<a href="/logout">Logout</a>
```

**Rendered (if not logged in):**
```html
<a href="/login">Login</a>
```

---

## 12. Bukti Implementasi: Design Results

### Bukti 1: Blade Rendering Project Title

```blade
<!-- resources/views/project/index.blade.php -->
<h1 class="font-marker text-8xl">
    MY <br>
    <span class="text-[#3a5a40]">WORKS</span>
</h1>

<h2 class="font-hand text-3xl">
    {{ $nama }}
</h2>
```

**Bukti:** 
- ✓ Static title + dynamic $nama
- ✓ Multiple fonts (Permanent Marker, Patrick Hand)
- ✓ Colors applied via Tailwind classes

### Bukti 2: Blade Rendering Featured Project

```blade
<h3 class="font-marker text-5xl">
    {{ $projects[0]['name'] ?? 'Main Project' }}
</h3>

<p class="font-hand text-2xl">
    {{ $projects[0]['description'] ?? 'Deskripsi project utama.' }}
</p>
```

**Bukti:**
- ✓ Array access dengan null coalescing
- ✓ Dynamic content from controller
- ✓ Font styling via classes

### Bukti 3: Blade Loop Projects Grid

```blade
@forelse($projects as $project)
<div class="group relative">
    
    <div class="text-3xl opacity-80">
        @if($loop->index === 0) 📐
        @elseif($loop->index === 1) 🖊️
        @elseif($loop->index === 2) 📊
        @endif
    </div>
    
    <h4 class="font-typewriter">
        {{ $project['name'] }}
    </h4>
    
    <p class="font-hand">
        {{ $project['description'] }}
    </p>
    
    <!-- Nested loop -->
    @foreach($project['technologies'] as $tech)
    <span class="badge">{{ $tech }}</span>
    @endforeach
    
</div>
@empty
<div class="col-span-3 text-center">
    <p>Halaman masih kosong...</p>
</div>
@endforelse
```

**Bukti:**
- ✓ @forelse loop dengan fallback
- ✓ $loop->index untuk conditional emoji
- ✓ Nested foreach untuk technologies
- ✓ @empty untuk kosong data

### Bukti 4: Blade Rendering User Info

```blade
<!-- resources/views/dashboard.blade.php -->
<div class="w-10 h-10 bg-gray-700 rounded-full">
    {{ substr(auth()->user()->name, 0, 1) }}
</div>

<p class="font-typewriter">
    {{ auth()->user()->name }}
</p>
```

**Bukti:**
- ✓ auth()->user()->name - get logged-in user
- ✓ substr() - get first letter
- ✓ Dynamic user display

### Bukti 5: Blade Form with CSRF

```blade
<form method="POST" action="{{ route('admin.projects.store') }}">
    @csrf
    
    <input name="name" type="text" required>
    <textarea name="description"></textarea>
    <input name="technologies" type="text">
    <select name="status">
        <option>Active</option>
        <option>In Development</option>
        <option>Completed</option>
    </select>
    
    <button type="submit">Save</button>
</form>
```

**Bukti:**
- ✓ {{ route('admin.projects.store') }} - generate URL
- ✓ @csrf - security token
- ✓ Form fields untuk input

### Bukti 6: Blade Logout Form

```blade
<form action="{{ route('logout') }}" method="POST">
    @csrf
    
    <button type="submit" class="text-red-400">
        Sign Out
    </button>
</form>
```

**Bukti:**
- ✓ POST method untuk logout
- ✓ @csrf protection
- ✓ route() helper untuk URL

### Bukti 7: Blade Status Conditional

```blade
<span class="font-hand text-lg font-bold
    @if($project['status'] === 'Active') text-green-700
    @else text-red-700
    @endif">
    {{ $project['status'] }}
</span>
```

**Bukti:**
- ✓ @if conditional untuk styling
- ✓ Conditional CSS classes
- ✓ Dynamic color berdasarkan status

---

## 13. Visual Output Summary

### Public Page (/project)

**Visual Elements:**
- ✓ Grid notebook background (cream + gray lines)
- ✓ Large handwritten "MY WORKS" title
- ✓ Yellow post-it note with studio name
- ✓ Featured project card (2-column layout)
- ✓ 3-column project grid
- ✓ Project cards with emoji indicators
- ✓ Technology tags
- ✓ Dark footer with social links

**Typography:**
- Headings: Permanent Marker (playful, handwriting)
- Body: Patrick Hand (casual, friendly)
- Code/Labels: Courier Prime (technical)

**Colors:**
- Background: Cream (#f7f5e6)
- Text: Dark brown (#231f1d)
- Accents: Forest green (#3a5a40)
- Cards: White with shadows

### Admin Dashboard (/dashboard)

**Visual Elements:**
- ✓ Dark sidebar (cardboard texture)
- ✓ KIA STUDIO logo with yellow tape
- ✓ Navigation menu with icons
- ✓ User profile section (rotated box)
- ✓ Logout button
- ✓ Main content area (cream background)
- ✓ Projects grid/table
- ✓ Create/Edit modals
- ✓ Success/Error messages

**Interaction:**
- Hover effects on cards (scale, shadow)
- Pulse animation on menu arrow
- Rotating elements
- Smooth transitions
- Form validation

---

## 14. Penulisan Variabel di Blade: Fungsi, Keamanan & Keterbacaan

### 14.1 Tiga Cara Penulisan Variabel di Blade

#### Cara 1: Escaped Echo {{ }}
```blade
{{ $variable }}
```

**Fungsi:**
- Menampilkan data dari controller ke HTML
- Mengamankan dari XSS attacks dengan auto-escaping HTML entities
- Output aman untuk user input

**Contoh:**
```blade
{{ $nama }}
<!-- Output: KIA Studio -->

{{ $user->email }}
<!-- Output: user@example.com -->

{{ $project['name'] }}
<!-- Output: Web Portfolio -->
```

#### Cara 2: Raw Echo {!! !!}
```blade
{!! $html_content !!}
```

**Fungsi:**
- Menampilkan HTML/content tanpa escaping
- Digunakan untuk konten yang sudah dijamin aman
- RISIKO SECURITY tinggi jika dari user input

**Contoh:**
```blade
{!! $richTextContent !!}
<!-- Output: <b>Tebal</b> (HTML dirender) -->

{!! '<strong>Bold</strong>' !!}
<!-- Output: <strong>Bold</strong> -->
```

#### Cara 3: Conditional Echo dengan Operator
```blade
{{ $variable ?? 'default' }}
{{ $variable or 'default' }}
{{ $condition ? 'yes' : 'no' }}
```

**Fungsi:**
- Menampilkan data dengan fallback value
- Menghindari error jika variabel tidak ada
- Meningkatkan robustness kode

**Contoh:**
```blade
{{ $projects[0]['name'] ?? 'Main Project' }}
<!-- Jika $projects[0]['name'] kosong, tampilkan 'Main Project' -->

{{ $description or 'No description available' }}
<!-- Fallback jika $description tidak ada -->
```

---

### 14.2 Dampak Terhadap Keamanan (Security)

#### A. XSS Prevention dengan Auto-Escaping

**Problem: XSS Attack**
```php
// Controller
$user_input = '<script>alert("hack")</script>';
return view('page', compact('user_input'));
```

**Jika menggunakan Raw Echo (TIDAK AMAN):**
```blade
{!! $user_input !!}
<!-- Output: <script>alert("hack")</script> -->
<!-- Script DIJALANKAN! Bahaya! ❌ -->
```

**Jika menggunakan Escaped Echo (AMAN):**
```blade
{{ $user_input }}
<!-- Output: &lt;script&gt;alert("hack")&lt;/script&gt; -->
<!-- Script TIDAK DIJALANKAN. Aman! ✓ -->
```

#### B. Laravel Auto-Escaping untuk Keamanan

Blade secara otomatis mengamankan output:
```php
// Karakter berbahaya di-escape
'<' → '&lt;'
'>' → '&gt;'
'"' → '&quot;'
"'" → '&#039;'
'&' → '&amp;'
```

#### C. Kapan Menggunakan Raw Echo {!! !!}

Hanya gunakan untuk content yang sudah dijamin aman:
```blade
<!-- ✓ Aman: From database yang sudah divalidasi -->
{!! $post->richtext_content !!}

<!-- ✓ Aman: Dari helper Laravel yang terpercaya -->
{!! Markdown::parse($markdown) !!}

<!-- ❌ TIDAK AMAN: Dari user input langsung -->
{!! request('comment') !!}  <!-- JANGAN! -->
```

#### D. CSRF Protection

```blade
<form method="POST">
    @csrf
    <!-- Blade generate token otomatis -->
    <!-- <input type="hidden" name="_token" value="xyz..."> -->
</form>
```

---

### 14.3 Dampak Terhadap Keterbacaan Kode

#### A. Clarity: Jelas Mana Data Dinamis

```blade
<!-- Jelas: {{ }} menunjukkan data dinamis -->
<h1>{{ $title }}</h1>
<p>Static text</p>
<p>{{ $description }}</p>

<!-- Tidak jelas: Semua HTML biasa -->
<h1>My Title</h1>
<p>Static text</p>
<p>Another paragraph</p>
```

#### B. Intent: Menunjukkan Niat Programmer

```blade
<!-- Intent jelas: Ini bisa null -->
{{ $name ?? 'Guest' }}

<!-- Intent jelas: Ini pasti ada -->
{{ auth()->user()->name }}

<!-- Intent jelas: Ini conditional -->
{{ $status === 'Active' ? 'Online' : 'Offline' }}
```

#### C. Consistency: Pola yang Konsisten

Ketika semua variabel ditulis dengan {{ }}, mudah mencari dan trace:
```blade
<h1>{{ $title }}</h1>
<p>{{ $description }}</p>
<span>{{ $author }}</span>
<img src="{{ asset($image) }}" />
```

#### D. Searchability: Mudah di-Search

Dengan syntax yang jelas, mudah mencari semua data display:
```bash
# Cari semua tempat {{ $nama }} digunakan
grep -r "{{ \$nama }}" resources/views/

# Result: Ketemu 5 tempat
```

---

### 14.4 Best Practices untuk Variabel Blade

#### Practice 1: Selalu Gunakan Escaped Echo sebagai Default

```blade
<!-- ✓ Default: Escaped (aman) -->
{{ $variable }}

<!-- ❌ Hindari raw echo kecuali terpaksa -->
{!! $variable !!}
```

#### Practice 2: Validasi di Controller, Bukan di View

```php
// ✓ Controller: Validate & sanitize
$user_input = trim(strip_tags(request('name')));
return view('page', compact('user_input'));

// ✗ View: Jangan sanitize di sini
{{ sanitize($user_input) }}  // Kurang baik
```

#### Practice 3: Gunakan Null Coalescing untuk Robustness

```blade
<!-- ✓ Aman: Tidak error jika null -->
{{ $data['key'] ?? 'default' }}

<!-- ✗ Bisa error: key tidak ada -->
{{ $data['key'] }}  <!-- Error jika key missing -->
```

#### Practice 4: Gunakan Helper Functions

```blade
<!-- ✓ Readable dan aman -->
<img src="{{ asset('images/' . $image) }}" />
<a href="{{ route('project.show', $id) }}">

<!-- ✓ Limit string untuk readability -->
{{ Str::limit($description, 100) }}

<!-- ✓ Format tanggal -->
{{ $date->format('d M Y') }}
```

---

### 14.5 Bukti Implementasi: Variabel Blade di Project Anda

#### Bukti 1: Escaped Echo untuk User Input

```blade
<!-- resources/views/project/index.blade.php:49 -->
<h2 class="font-hand text-3xl font-bold text-[#231f1d]">
    {{ $nama }}
</h2>
```

**Fungsi:** Display nama dari controller dengan aman (escaped)
**Keamanan:** Jika $nama berisi HTML, akan di-escape otomatis
**Keterbacaan:** Jelas ini adalah variabel dinamis

---

#### Bukti 2: Null Coalescing untuk Safety

```blade
<!-- resources/views/project/index.blade.php:74 -->
<h3 class="font-marker text-5xl text-[#231f1d] mt-6">
    {{ $projects[0]['name'] ?? 'Main Project' }}
</h3>

<p class="font-hand text-2xl text-[#4e342e]">
    {{ $projects[0]['description'] ?? 'Deskripsi project utama.' }}
</p>
```

**Fungsi:** Tampilkan project pertama, atau fallback
**Keamanan:** Tidak error jika array kosong
**Keterbacaan:** Intent jelas: ini bisa kosong, ada fallback

---

#### Bukti 3: Array Access & Escaping

```blade
<!-- resources/views/dashboard.blade.php:247 -->
<h4 class="text-xl font-bold font-typewriter text-black">
    {{ $project->name }}
</h4>

<!-- resources/views/dashboard.blade.php:254 -->
<span class="text-xs font-bold uppercase tracking-widest">
    {{ $project->status }}
</span>

<!-- resources/views/dashboard.blade.php:264 -->
<span class="px-2 bg-yellow-100 border border-yellow-400">
    {{ $tech }}
</span>
```

**Fungsi:** Tampilkan object property dengan escape
**Keamanan:** Semua output di-escape otomatis
**Keterbacaan:** Clear syntax untuk data access

---

#### Bukti 4: Function Calls dalam Variables

```blade
<!-- resources/views/dashboard.blade.php:131 -->
<div class="font-marker text-white text-lg">
    {{ substr(auth()->user()->name, 0, 1) }}
</div>

<!-- resources/views/dashboard.blade.php:134 -->
<p class="font-typewriter font-bold text-sm text-gray-200">
    {{ auth()->user()->name }}
</p>
```

**Fungsi:** Combine function calls & variable output
**Keamanan:** Output dari auth()->user()->name di-escape
**Keterbacaan:** Jelas ambil user authenticated

---

#### Bukti 5: Conditional Escape

```blade
<!-- resources/views/dashboard.blade.php:259 -->
<p class="font-hand text-lg text-gray-600 leading-snug">
    {{ Str::limit($project->description, 100) }}
</p>
```

**Fungsi:** Limit string dan tampilkan dengan escape
**Keamanan:** Str::limit() & {{ }} = double safe
**Keterbacaan:** Intent jelas: truncate deskripsi panjang

---

#### Bukti 6: Status Conditional dengan Escape

```blade
<!-- resources/views/project/index.blade.php:117 -->
<span class="font-hand text-lg font-bold
    @if($project['status'] === 'Active') text-green-700
    @else text-red-700
    @endif">
    {{ $project['status'] }}
</span>
```

**Fungsi:** Show status dengan conditional styling
**Keamanan:** Status di-escape, css class aman
**Keterbacaan:** Clear: status determines color

---

#### Bukti 7: Array Loop & Nested Escape

```blade
<!-- resources/views/dashboard.blade.php:264 -->
@foreach ($project->technologies as $tech)
    <span class="px-2 bg-yellow-100 border border-yellow-400">
        {{ $tech }}
    </span>
@endforeach
```

**Fungsi:** Loop array & escape setiap element
**Keamanan:** Setiap $tech di-escape di dalam loop
**Keterbacaan:** Clear loop pattern dengan escaped output

---

#### Bukti 8: Safe URL Generation

```blade
<!-- resources/views/dashboard.blade.php:139 -->
<form action="{{ route('logout') }}" method="POST">
    @csrf
    <button type="submit">Sign Out</button>
</form>

<!-- resources/views/dashboard.blade.php:276 -->
<form action="{{ route('admin.projects.destroy', $project) }}" 
      method="POST">
    @csrf
    <button type="submit">Delete</button>
</form>
```

**Fungsi:** Generate URL dengan escaped attribute
**Keamanan:** route() helper mengamankan URL
**Keterbacaan:** Jelas ini URL generation helper

---

#### Bukti 9: Helper Function Escaping

```blade
<!-- resources/views/dashboard.blade.php:182 -->
<p class="font-hand text-2xl text-green-800 font-bold">
    {{ session('success') }}
</p>

<!-- resources/views/dashboard.blade.php:157 -->
<p class="font-hand text-yellow-900 font-bold text-lg">
    Tgl: {{ date('d M Y') }}
</p>
```

**Fungsi:** Display session message & formatted date
**Keamanan:** session() & date() output di-escape
**Keterbacaan:** Clear: ini session message & date

---

### 14.6 Comparison: Escaped vs Raw Echo

| Aspek | {{ }} Escaped | {!! !!} Raw |
|-------|---------------|-----------|
| **Security** | ✓ Safe (auto-escape) | ❌ Risky (no escape) |
| **XSS Protection** | ✓ Yes | ❌ No |
| **HTML Output** | Entity encoded | Rendered as HTML |
| **User Input** | ✓ Safe for display | ❌ Never use |
| **Database Content** | ✓ Safe if validated | ⚠ Only if trusted |
| **Readability** | Clear & explicit | Clear but risky |
| **Default** | ✓ Use by default | Avoid unless necessary |

---

### 14.7 Security Impact Summary

**Jika menggunakan {{ }} (Escaped):**
- ✓ XSS attacks dicegah otomatis
- ✓ HTML entities di-encode
- ✓ Safe untuk semua user input
- ✓ No security holes

**Jika menggunakan {!! !!} (Raw):**
- ❌ XSS attacks bisa terjadi
- ❌ Script bisa dijalankan
- ❌ Hanya untuk trusted content
- ❌ Bisa jadi security hole

---

### 14.8 Readability Impact Summary

**Escaped {{ }} Meningkatkan Readability:**
1. **Clear Intent:** Jelas ini adalah variabel
2. **Consistency:** Pola yang konsisten di seluruh view
3. **Searchability:** Mudah grep & find variabel
4. **Maintenance:** Developer baru langsung paham
5. **Type Clarity:** Jelas kapan nullable/required
6. **Function Clarity:** Helper functions jelas terbaca

**Contoh Improvement:**
```blade
<!-- Sebelum: Tidak jelas data dinamis mana -->
<h1>Title</h1>
<p>Description</p>
<span>Author</span>

<!-- Sesudah: Jelas semua yang dinamis -->
<h1>{{ $title }}</h1>
<p>{{ $description }}</p>
<span>{{ $author }}</span>
```

---

## Kesimpulan

**Blade Templating Results:**

1. ✓ **Dynamic Content** - Data dari controller langsung ditampilkan
2. ✓ **Responsive Design** - Layout adapts ke berbagai ukuran
3. ✓ **Reusable Components** - Layout inheritance menggunakan @extends
4. ✓ **Creative Styling** - Fonts, colors, textures, animations
5. ✓ **Security** - CSRF tokens, XSS escaping otomatis
6. ✓ **User Experience** - Intuitive interface, feedback messages
7. ✓ **Aesthetic Design** - Handwritten feel, creative elements

**Blade Features Used:**
- {{ }} - Echo variables (escaped, aman)
- {!! !!} - Raw echo (hati-hati, hanya trusted content)
- ?? operator - Null coalescing untuk robustness
- @foreach/@forelse - Looping dengan auto-escape
- @if/@else - Conditionals
- @extends/@section - Layout inheritance
- <x-component /> - Components
- @csrf - Security
- {{ route() }} - URL generation
- {{ auth()->user() }} - Authentication

**Variabel Penulisan Best Practices:**
1. Use {{ }} by default (safer)
2. Avoid {!! !!} unless necessary
3. Always validate input in controller, not view
4. Use null coalescing for robustness
5. Use helper functions (Str::limit, asset, route)
6. Keep variable names clear & descriptive
7. Escape adalah default security layer

**Final Result:**
Website yang menampilkan portfolio projects dengan desain unik, handwritten aesthetic, full CRUD functionality, dan security practices yang proper untuk XSS prevention!

