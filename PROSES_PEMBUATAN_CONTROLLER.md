# Proses Pembuatan Controller & Hubungannya dengan Route dan View

## 1. Struktur Pembuatan Controller

### Langkah 1: Inisialisasi Controller
```php
<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    // Methods akan diisi di sini
}
```

**Penjelasan:**
- `namespace` → Folder lokasi: `app/Http/Controllers/`
- `use` statements → Import dependencies (Model, Request, Auth)
- `class ProjectController extends Controller` → Inherit dari base Controller

### Langkah 2: Definisi Methods (CRUD Operations)

```php
class ProjectController extends Controller
{
    // ✓ CREATE - Tampilkan form
    public function create() { ... }
    
    // ✓ CREATE - Simpan ke database
    public function store(Request $request) { ... }
    
    // ✓ READ - Tampilkan list
    public function index() { ... }
    public function adminIndex() { ... }
    
    // ✓ UPDATE - Tampilkan form edit
    public function edit(Project $project) { ... }
    
    // ✓ UPDATE - Simpan perubahan
    public function update(Request $request, Project $project) { ... }
    
    // ✓ DELETE - Hapus data
    public function destroy(Project $project) { ... }
}
```

---

## 2. Proses Pembuatan Method Controller

### Contoh: Store Method (CREATE)

```php
public function store(Request $request)
{
    // 1️⃣ VALIDASI INPUT
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'required|string',
        'category' => 'required|string|max:255',
        'technologies' => 'nullable|string',
        'status' => 'required|in:Active,In Development,Completed',
    ]);

    // 2️⃣ TRANSFORMASI DATA
    if ($validated['technologies']) {
        $validated['technologies'] = array_map('trim', explode(',', $validated['technologies']));
    } else {
        $validated['technologies'] = [];
    }

    // 3️⃣ TAMBAH CONTEXT
    $validated['user_id'] = Auth::id();

    // 4️⃣ SIMPAN KE DATABASE
    Project::create($validated);

    // 5️⃣ RESPONSE
    return redirect('/dashboard')->with('success', 'Project berhasil ditambahkan!');
}
```

**Alur 5 Tahap:**
1. **Validasi** → Pastikan input valid
2. **Transform** → Ubah format data (string → array)
3. **Context** → Tambah info user
4. **Database** → Simpan via Model
5. **Response** → Balik ke user dengan message

### Contoh: Update Method (UPDATE)

```php
public function update(Request $request, Project $project)
{
    // 1️⃣ AUTHORIZATION
    $this->authorize('update', $project);

    // 2️⃣ VALIDASI
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'required|string',
        'technologies' => 'nullable|string',
        'status' => 'required|in:Active,In Development,Completed',
    ]);

    // 3️⃣ TRANSFORMASI
    if ($validated['technologies']) {
        $validated['technologies'] = array_map('trim', explode(',', $validated['technologies']));
    } else {
        $validated['technologies'] = [];
    }

    // 4️⃣ UPDATE
    $project->update($validated);

    // 5️⃣ RESPONSE
    return redirect('/dashboard')->with('success', 'Project berhasil diperbarui!');
}
```

**Perbedaan dari Store:**
- ✓ Ada step Authorization (cek owner)
- ✓ Parameter `Project $project` (dari route binding)
- ✓ Update existing (bukan create baru)

### Contoh: Index Method (READ)

```php
public function index()
{
    // 1️⃣ QUERY DATABASE
    $projects = Project::where('status', 'Active')->get();
    
    // 2️⃣ TAMBAH DATA TAMBAHAN
    $nama = 'KIA Studio';
    
    // 3️⃣ PASS KE VIEW
    return view('project.index', compact('projects', 'nama'));
}
```

**Penjelasan:**
- Query dengan filter: hanya project Active
- Tambah variable `$nama` untuk display
- `compact('projects', 'nama')` → pass ke view

---

## 3. Hubungan Controller ↔ Route

### Route mendefinisikan endpoint, Controller adalah handler:

```php
// routes/web.php
Route::get('/project', [ProjectController::class, 'index']);
        ↓
        Ketika user akses /project
        ↓
        Jalankan ProjectController::index() method
```

### Mapping Lengkap di Project Anda:

| HTTP Method | URL | Controller Method | View |
|-------------|-----|------------------|------|
| GET | `/project` | `index()` | `project.index` |
| GET | `/admin/projects` | `adminIndex()` | `admin.projects.index` |
| GET | `/admin/projects/create` | `create()` | redirect |
| POST | `/admin/projects` | `store()` | redirect |
| GET | `/admin/projects/{project}/edit` | `edit()` | redirect |
| PUT | `/admin/projects/{project}` | `update()` | redirect |
| DELETE | `/admin/projects/{project}` | `destroy()` | redirect |

---

## 4. Hubungan Controller ↔ View

### Controller pass data ke View:

```php
public function index()
{
    // Step 1: Query data
    $projects = Project::where('status', 'Active')->get();
    $nama = 'KIA Studio';
    
    // Step 2: Pass ke view
    return view('project.index', compact('projects', 'nama'));
    //                  ↓                      ↓
    //           View file path         Data yang dikirim
}
```

### View menerima data dari Controller:

```blade
<!-- resources/views/project/index.blade.php -->

<h1>{{ $nama }}</h1>
    ↑
    Data dari controller

@foreach($projects as $project)
    <h3>{{ $project->name }}</h3>
    <p>{{ $project->description }}</p>
@endforeach
    ↑
    Data dari controller
```

### Data Flow:

```
Controller index()
    ↓
$projects = Project::where('status', 'Active')->get()
    ↓
return view('project.index', compact('projects', 'nama'))
    ↓
View: project/index.blade.php
    ↓
@foreach($projects as $project)
    Display: {{ $project->name }}
@endforeach
```

---

## 5. Contoh Alur Lengkap: User Akses `/project`

### Step 1: User Request
```
Browser: GET /project
```

### Step 2: Route Matching
```php
// routes/web.php
Route::get('/project', [ProjectController::class, 'index']);
```
✓ Match! Jalankan `ProjectController::index()`

### Step 3: Controller Execution
```php
public function index()
{
    // Query: Ambil semua project dengan status Active
    $projects = Project::where('status', 'Active')->get();
    // Result: Collection dari Project model
    
    // Tambah data
    $nama = 'KIA Studio';
    
    // Pass ke view
    return view('project.index', compact('projects', 'nama'));
}
```

### Step 4: Data Transfer
```
Controller mengumpulkan:
- $projects = [...collection dari database...]
- $nama = 'KIA Studio'

Package dengan compact():
['projects' => [...], 'nama' => 'KIA Studio']

Kirim ke View: resources/views/project/index.blade.php
```

### Step 5: View Rendering
```blade
<!-- resources/views/project/index.blade.php -->

<h1>{{ $nama }}</h1>  <!-- Output: KIA Studio -->

@foreach($projects as $project)
    <div>
        <h3>{{ $project->name }}</h3>
        <p>{{ $project->description }}</p>
    </div>
@endforeach
<!-- Output: List semua project Active dari database -->
```

### Step 6: Response
```
Browser receive HTML:
<h1>KIA Studio</h1>
<div>
    <h3>Project 1 Name</h3>
    <p>Project 1 Description</p>
</div>
...
```

---

## 6. Contoh Alur Lengkap: User Submit Form Create Project

### Step 1: User Submit Form
```html
<!-- resources/views/dashboard.blade.php -->
<form method="POST" action="/admin/projects">
    <input name="name" value="My Project">
    <textarea name="description">...</textarea>
    <input name="technologies" value="Laravel, Vue, MySQL">
    <button type="submit">Create</button>
</form>
```

### Step 2: Route Matching
```php
// routes/web.php
Route::post('/admin/projects', [ProjectController::class, 'store']);
```
✓ POST method match! Jalankan `ProjectController::store()`

### Step 3: Controller Execution
```php
public function store(Request $request)
{
    // 1️⃣ Validasi
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'required|string',
        'technologies' => 'nullable|string',
        'status' => 'required|in:Active,In Development,Completed',
    ]);
    // $request->validate(['name' => 'required'])
    // Result: $validated['name'] = 'My Project'

    // 2️⃣ Transform
    if ($validated['technologies']) {
        $validated['technologies'] = array_map('trim', explode(',', $validated['technologies']));
    }
    // 'Laravel, Vue, MySQL' → ['Laravel', 'Vue', 'MySQL']

    // 3️⃣ Add context
    $validated['user_id'] = Auth::id();
    // Add: who created this project

    // 4️⃣ Save
    Project::create($validated);
    // INSERT INTO projects (name, description, technologies, user_id, ...)
    // VALUES ('My Project', '...', ['Laravel', 'Vue', 'MySQL'], 1)

    // 5️⃣ Response
    return redirect('/dashboard')
        ->with('success', 'Project berhasil ditambahkan!');
    // Redirect user ke dashboard
    // Show success message
}
```

### Step 4: Response Sent
```
HTTP/1.1 302 Found
Location: /dashboard
Set-Cookie: ...
```

### Step 5: Browser Follow Redirect
```
GET /dashboard
```

### Step 6: Dashboard Controller
```php
// routes/web.php
Route::get('/dashboard', function () {
    $projects = Project::where('user_id', auth()->id())->get();
    return view('dashboard', compact('projects'));
});
```

### Step 7: View Display
```blade
<!-- resources/views/dashboard.blade.php -->
<div class="success">Project berhasil ditambahkan!</div>

@foreach($projects as $project)
    <div>{{ $project->name }}</div>
@endforeach
<!-- Display: My Project (yang baru dibuat) -->
```

---

## 7. Hubungan Diagram: Route → Controller → View

```
┌─────────────────────────────────────────────────────────────────┐
│ USER ACTION                                                      │
│ Browser: GET /project                                           │
└──────────────────────────┬──────────────────────────────────────┘
                           ↓
┌──────────────────────────────────────────────────────────────────┐
│ ROUTE MATCHING (routes/web.php)                                 │
│ Route::get('/project', [ProjectController::class, 'index'])     │
│ ✓ Match! Call ProjectController::index()                        │
└──────────────────────────┬──────────────────────────────────────┘
                           ↓
┌──────────────────────────────────────────────────────────────────┐
│ CONTROLLER LOGIC (ProjectController)                            │
│ public function index() {                                       │
│     $projects = Project::where('status', 'Active')->get();      │
│     $nama = 'KIA Studio';                                       │
│     return view('project.index', compact('projects', 'nama'));  │
│ }                                                               │
└──────────────────────────┬──────────────────────────────────────┘
                           ↓
┌──────────────────────────────────────────────────────────────────┐
│ DATA PREPARATION                                                │
│ Gather:                                                         │
│ - $projects = [...collection dari DB...]                       │
│ - $nama = 'KIA Studio'                                         │
└──────────────────────────┬──────────────────────────────────────┘
                           ↓
┌──────────────────────────────────────────────────────────────────┐
│ VIEW RENDERING (resources/views/project/index.blade.php)       │
│ Receive $projects, $nama                                        │
│ <h1>{{ $nama }}</h1>                                           │
│ @foreach($projects as $project)                               │
│     <h3>{{ $project->name }}</h3>                              │
│ @endforeach                                                     │
└──────────────────────────┬──────────────────────────────────────┘
                           ↓
┌──────────────────────────────────────────────────────────────────┐
│ RESPONSE                                                         │
│ Browser receive HTML dengan data dari DB                        │
└──────────────────────────────────────────────────────────────────┘
```

---

## 8. Bukti Implementasi di Project Anda

### Bukti 1: Import Dependencies
```php
// app/Http/Controllers/ProjectController.php
use App\Models\Project;           // ✓ Import Model
use Illuminate\Http\Request;      // ✓ Import Request
use Illuminate\Support\Facades\Auth;  // ✓ Import Auth
```

### Bukti 2: CRUD Methods
```php
public function index()       // ✓ READ - public
public function adminIndex()  // ✓ READ - admin
public function create()      // ✓ CREATE form
public function store()       // ✓ CREATE save
public function edit()        // ✓ UPDATE form
public function update()      // ✓ UPDATE save
public function destroy()     // ✓ DELETE
```

### Bukti 3: Route Definition
```php
// routes/web.php
Route::get('/project', [ProjectController::class, 'index']);
                       └─ ProjectController class
                                    └─ index method

Route::post('/admin/projects', [ProjectController::class, 'store']);
                               └─ ProjectController class
                                          └─ store method
```

### Bukti 4: Data to View
```php
// ProjectController::index()
return view('project.index', compact('projects', 'nama'));
       └─ View file       └─ Data passed

// dashboard.blade.php
@foreach($projects as $project)
    {{ $project->name }}
@endforeach
└─ Data dari controller
```

### Bukti 5: Database Operation
```php
// ProjectController::store()
$projects = Project::where('status', 'Active')->get();
            └─ Using Model untuk query

Project::create($validated);
└─ Using Model untuk insert

// ProjectController::update()
$project->update($validated);
└─ Using Model untuk update
```

### Bukti 6: Authorization Check
```php
// ProjectController::update()
$this->authorize('update', $project);
└─ Check user permissions

// ProjectPolicy::update()
return $user->id === $project->user_id;
└─ Verify ownership
```

---

---

## 10. Data Processing Pipeline di Controller

### Tahap 1: Receive Request

User submit form dari browser:
```html
<form method="POST" action="/admin/projects">
    <input name="name" value="My Portfolio">
    <textarea name="description">Amazing portfolio</textarea>
    <input name="technologies" value="Laravel, Vue, MySQL">
    <input name="status" value="Active">
    <button type="submit">Create</button>
</form>
```

**Data masuk:**
```php
$request->all() = [
    'name' => 'My Portfolio',
    'description' => 'Amazing portfolio',
    'technologies' => 'Laravel, Vue, MySQL',  // ← STRING
    'status' => 'Active',
    '_token' => 'xyz...'
]
```

### Tahap 2: Input Validation

```php
$validated = $request->validate([
    'name' => 'required|string|max:255',
    'description' => 'required|string',
    'category' => 'required|string|max:255',
    'technologies' => 'nullable|string',
    'status' => 'required|in:Active,In Development,Completed',
]);
```

**Proses validasi:**
```
Input: name = 'My Portfolio'
Rule: required|string|max:255
Check:
  ✓ Ada value? YES (required)
  ✓ String? YES (string)
  ✓ Length ≤ 255? YES (max:255)
Result: ✓ VALID

Input: status = 'Active'
Rule: required|in:Active,In Development,Completed
Check:
  ✓ Ada value? YES (required)
  ✓ Salah satu dari list? YES (in)
Result: ✓ VALID

Input: technologies = 'Laravel, Vue, MySQL'
Rule: nullable|string
Check:
  ✓ Boleh kosong? YES (nullable)
  ✓ String? YES (string)
Result: ✓ VALID

Final: Jika semua valid → return $validated
       Jika ada error → return error response
```

**Output validasi:**
```php
$validated = [
    'name' => 'My Portfolio',
    'description' => 'Amazing portfolio',
    'technologies' => 'Laravel, Vue, MySQL',  // ← Still STRING
    'status' => 'Active'
]
```

### Tahap 3: Data Transformation

```php
// ✓ Convert technologies from STRING → ARRAY
if ($validated['technologies']) {
    $validated['technologies'] = array_map('trim', explode(',', $validated['technologies']));
} else {
    $validated['technologies'] = [];
}
```

**Proses transformation:**

**Input:**
```
'technologies' => 'Laravel, Vue, MySQL'
```

**Step 1: explode() - split by comma**
```php
explode(',', 'Laravel, Vue, MySQL')
Result: ['Laravel', ' Vue', ' MySQL']
```

**Step 2: array_map('trim') - remove spaces**
```php
array_map('trim', ['Laravel', ' Vue', ' MySQL'])
Result: ['Laravel', 'Vue', 'MySQL']
```

**Output:**
```php
$validated['technologies'] = ['Laravel', 'Vue', 'MySQL']
// ← Now ARRAY, ready untuk JSON storage
```

### Tahap 4: Add Context/Metadata

```php
$validated['user_id'] = Auth::id();
```

**Proses:**
```
Cek: Siapa user yang login?
Get: auth()->user()->id = 1
Add: $validated['user_id'] = 1

Result:
$validated = [
    'name' => 'My Portfolio',
    'description' => 'Amazing portfolio',
    'technologies' => ['Laravel', 'Vue', 'MySQL'],
    'status' => 'Active',
    'user_id' => 1  // ← Added: ownership
]
```

### Tahap 5: Save to Database

```php
Project::create($validated);
```

**Proses:**

**Step 1: Model Mass Assignment Protection**
```php
// Model memastikan hanya field di $fillable yang bisa di-assign
protected $fillable = [
    'name', 'description', 'category', 'image',
    'technologies', 'status', 'user_id'
];

// Check: Semua key di $validated ada di $fillable?
✓ name → ada ✓
✓ description → ada ✓
✓ technologies → ada ✓
✓ status → ada ✓
✓ user_id → ada ✓
Result: ✓ Safe untuk create
```

**Step 2: Type Casting**
```php
// Model otomatis convert tipe data
protected $casts = [
    'technologies' => 'array'
];

// Convert ke JSON untuk database
['Laravel', 'Vue', 'MySQL'] → JSON: '["Laravel","Vue","MySQL"]'
```

**Step 3: Database Insert**
```sql
INSERT INTO projects 
(name, description, technologies, status, user_id, created_at, updated_at)
VALUES
('My Portfolio', 'Amazing portfolio', '["Laravel","Vue","MySQL"]', 'Active', 1, NOW(), NOW())
```

**Step 4: Return Model Instance**
```php
$project = Project::create($validated);
// Result: Project model instance dengan:
// - id = 1 (auto-generated)
// - name = 'My Portfolio'
// - description = 'Amazing portfolio'
// - technologies = ['Laravel', 'Vue', 'MySQL']
// - status = 'Active'
// - user_id = 1
// - created_at = 2026-01-29 10:00:00
// - updated_at = 2026-01-29 10:00:00
```

### Tahap 6: Response Generation

```php
return redirect('/dashboard')->with('success', 'Project berhasil ditambahkan!');
```

**Proses:**
```
1. Create redirect response to /dashboard
2. Add flash message to session: 'success' => 'Project berhasil ditambahkan!'
3. Send to browser:
   
   HTTP/1.1 302 Found
   Location: /dashboard
   Set-Cookie: LARAVEL_SESSION=...
   
4. Browser automatically follow redirect:
   GET /dashboard
```

---

## 11. Data Processing untuk Display (READ)

### Scenario: Display Project List

#### Tahap 1: Retrieve Data from Database

```php
public function index()
{
    $projects = Project::where('status', 'Active')->get();
```

**Proses query:**
```sql
SELECT * FROM projects WHERE status = 'Active'
```

**Result dari database:**
```
Raw data (JSON dari database):
[
    {
        id: 1,
        name: 'My Portfolio',
        description: 'Amazing portfolio',
        technologies: '["Laravel","Vue","MySQL"]',  ← JSON STRING
        status: 'Active',
        user_id: 1,
        created_at: '2026-01-29 10:00:00'
    },
    { ... }
]
```

#### Tahap 2: Model Transformation

Model otomatis process data:

```php
// Model cast technologies ke array
protected $casts = [
    'technologies' => 'array'
];

// Result setelah model processing:
[
    {
        id: 1,
        name: 'My Portfolio',
        description: 'Amazing portfolio',
        technologies: ['Laravel', 'Vue', 'MySQL'],  ← ARRAY (auto-converted)
        status: 'Active',
        user_id: 1,
        created_at: '2026-01-29 10:00:00'
    }
]
```

**Result:**
```php
$projects = Collection([
    Project {
        id: 1,
        name: 'My Portfolio',
        technologies: ['Laravel', 'Vue', 'MySQL']  // ← Usable array
    },
    Project { ... }
])
```

#### Tahap 3: Prepare Additional Data

```php
$nama = 'KIA Studio';
```

#### Tahap 4: Package Data for View

```php
return view('project.index', compact('projects', 'nama'));
```

**Process:**
```
$projects = [Project, Project, ...]  // dari database
$nama = 'KIA Studio'                 // dari hardcode

compact('projects', 'nama')
Result:
[
    'projects' => [Project, Project, ...],
    'nama' => 'KIA Studio'
]

Pass to view: resources/views/project/index.blade.php
```

#### Tahap 5: View Rendering

```blade
<!-- resources/views/project/index.blade.php -->

<h1>{{ $nama }}</h1>
<!-- Output: KIA Studio -->

<div class="projects-grid">
    @foreach($projects as $project)
        <div class="project-card">
            <h3>{{ $project->name }}</h3>
            <!-- Output: My Portfolio -->
            
            <p>{{ $project->description }}</p>
            <!-- Output: Amazing portfolio -->
            
            <div class="technologies">
                @foreach($project->technologies as $tech)
                    <span>{{ $tech }}</span>
                @endforeach
            </div>
            <!-- Output: <span>Laravel</span><span>Vue</span><span>MySQL</span> -->
        </div>
    @endforeach
</div>
```

#### Tahap 6: Browser Response

```html
<!-- Final HTML dikirim ke browser -->
<h1>KIA Studio</h1>
<div class="projects-grid">
    <div class="project-card">
        <h3>My Portfolio</h3>
        <p>Amazing portfolio</p>
        <div class="technologies">
            <span>Laravel</span>
            <span>Vue</span>
            <span>MySQL</span>
        </div>
    </div>
</div>
```

---

## 12. Complete Data Flow: Store & Display

### Full Pipeline:

```
┌─────────────────────────────────────────────────────────┐
│ 1. USER INPUT (Browser)                                 │
│ Form submit: name, description, technologies, status   │
└─────────────┬───────────────────────────────────────────┘
              ↓
┌─────────────────────────────────────────────────────────┐
│ 2. ROUTE MATCHING (routes/web.php)                      │
│ POST /admin/projects → ProjectController::store()       │
└─────────────┬───────────────────────────────────────────┘
              ↓
┌─────────────────────────────────────────────────────────┐
│ 3. CONTROLLER: VALIDATION                              │
│ $request->validate([...])                              │
│ Check: Semua field valid?                              │
│ Result: $validated array                               │
└─────────────┬───────────────────────────────────────────┘
              ↓
┌─────────────────────────────────────────────────────────┐
│ 4. CONTROLLER: TRANSFORMATION                          │
│ Convert: 'Laravel, Vue' → ['Laravel', 'Vue']          │
│ Result: $validated dengan technologies array           │
└─────────────┬───────────────────────────────────────────┘
              ↓
┌─────────────────────────────────────────────────────────┐
│ 5. CONTROLLER: ADD CONTEXT                             │
│ Add: $validated['user_id'] = Auth::id()               │
│ Result: $validated lengkap dengan ownership            │
└─────────────┬───────────────────────────────────────────┘
              ↓
┌─────────────────────────────────────────────────────────┐
│ 6. MODEL: MASS ASSIGNMENT PROTECTION                   │
│ Check: Fields ada di $fillable?                        │
│ Result: ✓ Safe untuk create                           │
└─────────────┬───────────────────────────────────────────┘
              ↓
┌─────────────────────────────────────────────────────────┐
│ 7. MODEL: TYPE CASTING                                 │
│ Convert: ['Laravel', 'Vue'] → JSON '["Laravel","Vue"]'│
│ Result: Ready untuk database storage                   │
└─────────────┬───────────────────────────────────────────┘
              ↓
┌─────────────────────────────────────────────────────────┐
│ 8. DATABASE: INSERT                                    │
│ INSERT INTO projects (name, description, ...)          │
│ Result: Data saved dengan id = 1                       │
└─────────────┬───────────────────────────────────────────┘
              ↓
┌─────────────────────────────────────────────────────────┐
│ 9. RESPONSE: REDIRECT                                  │
│ return redirect('/dashboard')                          │
│ HTTP 302: Location: /dashboard                         │
└─────────────┬───────────────────────────────────────────┘
              ↓
         [Browser follow redirect]
              ↓
┌─────────────────────────────────────────────────────────┐
│ 10. ROUTE: DASHBOARD                                   │
│ GET /dashboard → Dashboard logic                       │
└─────────────┬───────────────────────────────────────────┘
              ↓
┌─────────────────────────────────────────────────────────┐
│ 11. DATABASE: RETRIEVE                                 │
│ SELECT * FROM projects WHERE user_id = 1              │
│ Result: [$project with id=1, ...]                     │
└─────────────┬───────────────────────────────────────────┘
              ↓
┌─────────────────────────────────────────────────────────┐
│ 12. MODEL: TYPE CASTING (AUTO)                         │
│ Convert: JSON '["Laravel","Vue"]' → ['Laravel', 'Vue']│
│ Result: Ready untuk display                            │
└─────────────┬───────────────────────────────────────────┘
              ↓
┌─────────────────────────────────────────────────────────┐
│ 13. CONTROLLER: PREPARE DATA                           │
│ $projects = [...], $nama = 'KIA Studio'               │
│ compact('projects', 'nama')                            │
└─────────────┬───────────────────────────────────────────┘
              ↓
┌─────────────────────────────────────────────────────────┐
│ 14. VIEW: RENDER HTML                                  │
│ @foreach($projects as $project)                        │
│   {{ $project->name }}, {{ $project->technologies }}   │
│ @endforeach                                            │
└─────────────┬───────────────────────────────────────────┘
              ↓
┌─────────────────────────────────────────────────────────┐
│ 15. BROWSER: DISPLAY                                   │
│ User lihat: My Portfolio                               │
│           Technologies: Laravel, Vue, MySQL            │
└─────────────────────────────────────────────────────────┘
```

---

## 13. Bukti Implementasi: Data Processing

### Bukti 1: Input Validation
```php
// app/Http/Controllers/ProjectController.php - store()
$validated = $request->validate([
    'name' => 'required|string|max:255',
    'description' => 'required|string',
    'category' => 'required|string|max:255',
    'technologies' => 'nullable|string',
    'status' => 'required|in:Active,In Development,Completed',
]);
// ✓ Bukti: Validasi input sebelum process
```

### Bukti 2: Data Transformation
```php
// app/Http/Controllers/ProjectController.php - store()
if ($validated['technologies']) {
    $validated['technologies'] = array_map('trim', explode(',', $validated['technologies']));
} else {
    $validated['technologies'] = [];
}
// ✓ Bukti: Convert string ke array
```

### Bukti 3: Add Context
```php
// app/Http/Controllers/ProjectController.php - store()
$validated['user_id'] = Auth::id();
// ✓ Bukti: Add ownership/metadata
```

### Bukti 4: Database Save
```php
// app/Http/Controllers/ProjectController.php - store()
Project::create($validated);
// ✓ Bukti: Save ke database via Model
```

### Bukti 5: Mass Assignment Protection
```php
// app/Models/Project.php
protected $fillable = [
    'name', 'description', 'category', 'image',
    'technologies', 'status', 'user_id',
];
// ✓ Bukti: Only safe fields dapat di-assign
```

### Bukti 6: Type Casting
```php
// app/Models/Project.php
protected $casts = [
    'technologies' => 'array',
];
// ✓ Bukti: JSON auto-convert ke array
```

### Bukti 7: Query Data
```php
// app/Http/Controllers/ProjectController.php - index()
$projects = Project::where('status', 'Active')->get();
// ✓ Bukti: Retrieve dan filter dari database
```

### Bukti 8: Prepare for View
```php
// app/Http/Controllers/ProjectController.php - index()
$nama = 'KIA Studio';
return view('project.index', compact('projects', 'nama'));
// ✓ Bukti: Package data untuk view
```

### Bukti 9: View Display
```blade
<!-- resources/views/project/index.blade.php -->
<h1>{{ $nama }}</h1>

@foreach($projects as $project)
    <h3>{{ $project->name }}</h3>
    <p>{{ $project->description }}</p>
    
    @foreach($project->technologies as $tech)
        <span>{{ $tech }}</span>
    @endforeach
@endforeach
// ✓ Bukti: Render HTML dengan data dari controller
```

---

## 14. Kesimpulan

**Data Processing Pipeline:**

1. **Input Validation** → Pastikan data valid
2. **Transformation** → Ubah format (string → array)
3. **Add Context** → Tambah metadata (user_id, timestamp)
4. **Mass Assignment** → Model check field validity
5. **Type Casting** → Model auto-convert tipe (JSON ↔ array)
6. **Database Save** → INSERT/UPDATE
7. **Retrieve** → Query dari database
8. **Auto-convert** → Model auto-cast ke tipe yang sesuai
9. **Prepare** → Package data untuk view
10. **Render** → View tampilkan dengan Blade syntax

**Alur Lengkap:**
```
Browser Form Input 
  ↓
Route Matching 
  ↓
Controller Validation 
  ↓
Data Transformation 
  ↓
Add Context 
  ↓
Model: Mass Assignment & Type Casting 
  ↓
Database: INSERT/UPDATE 
  ↓
Database: RETRIEVE (with auto-casting) 
  ↓
Controller: Prepare Data 
  ↓
View: Render HTML 
  ↓
Browser: Display to User
```

**Key Principles:**
- ✓ **Validation first** → Jangan save data yang tidak valid
- ✓ **Transform data** → Ubah ke format yang sesuai
- ✓ **Add metadata** → Ownership, timestamps
- ✓ **Type safety** → Model handle type conversion
- ✓ **Display ready** → Data sudah dalam format yang siap tampil

