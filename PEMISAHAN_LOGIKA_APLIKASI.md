# Pemisahan Logika Aplikasi: MVC Pattern

## Identifikasi Logika di Controller & Alasan Pemisahan

Project Anda menggunakan **MVC Pattern** (Model-View-Controller) untuk memisahkan tanggung jawab. Berikut logika di setiap layer:

---

## 1. LOGIKA DI CONTROLLER (ProjectController)

### Logika yang ada di Controller:

```php
public function store(Request $request)
{
    // ✓ LOGIKA 1: Input Validation
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'required|string',
        'category' => 'required|string|max:255',
        'technologies' => 'nullable|string',
        'status' => 'required|in:Active,In Development,Completed',
    ]);

    // ✓ LOGIKA 2: Data Transformation
    if ($validated['technologies']) {
        $validated['technologies'] = array_map('trim', explode(',', $validated['technologies']));
    } else {
        $validated['technologies'] = [];
    }

    // ✓ LOGIKA 3: Authentication Context
    $validated['user_id'] = Auth::id();

    // ✓ LOGIKA 4: Database Operation (delegated to Model)
    Project::create($validated);

    // ✓ LOGIKA 5: Response Handling
    return redirect('/dashboard')->with('success', 'Project berhasil ditambahkan!');
}
```

### 5 Tipe Logika di Controller:

#### 1️⃣ **Request Handling**
```php
public function update(Request $request, Project $project)
{
    // Menerima request dari user
    // Mengekstrak data dari request
}
```

#### 2️⃣ **Validation Logic**
```php
$validated = $request->validate([
    'name' => 'required|string|max:255',
    'description' => 'required|string',
]);
// Memastikan data valid sebelum simpan
```

#### 3️⃣ **Authorization Check**
```php
$this->authorize('update', $project);
// Cek: Apakah user punya akses ke resource ini?
```

#### 4️⃣ **Data Processing/Transformation**
```php
// Convert string ke array
$validated['technologies'] = array_map('trim', explode(',', $validated['technologies']));
```

#### 5️⃣ **Response Formatting**
```php
return redirect('/dashboard')->with('success', 'Project berhasil ditambahkan!');
// Format response ke user
```

---

## 2. LOGIKA DI MODEL (Project)

### Logika yang ada di Model:

```php
class Project extends Model
{
    // ✓ LOGIKA 1: Data Definition (field mana boleh di-update)
    protected $fillable = [
        'name', 'description', 'category', 'image', 
        'technologies', 'status', 'user_id',
    ];

    // ✓ LOGIKA 2: Type Casting (konversi tipe data)
    protected $casts = [
        'technologies' => 'array',  // JSON → Array otomatis
    ];

    // ✓ LOGIKA 3: Relationship (hubungan dengan table lain)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
```

### 3 Tipe Logika di Model:

#### 1️⃣ **Database Schema Mapping**
```php
protected $fillable = ['name', 'description', 'category', ...];
// Menentukan field di table `projects` mana saja yang bisa di-assign
```

#### 2️⃣ **Data Type Handling**
```php
protected $casts = [
    'technologies' => 'array',
];
// JSON di database otomatis convert ke array saat ambil data
```

#### 3️⃣ **Relationship Management**
```php
public function user()
{
    return $this->belongsTo(User::class);
}
// Menghubungkan Project dengan User (siapa owner-nya)
```

---

## 3. LOGIKA DI POLICY (ProjectPolicy)

### Logika yang ada di Policy:

```php
class ProjectPolicy
{
    public function update(User $user, Project $project): bool
    {
        // ✓ LOGIKA: Authorization Rules
        return $user->id === $project->user_id;
    }

    public function delete(User $user, Project $project): bool
    {
        // Hanya owner yang bisa delete
        return $user->id === $project->user_id;
    }
}
```

### Logika:

#### 1️⃣ **Authorization Logic**
```php
return $user->id === $project->user_id;
// Aturan: User hanya bisa edit project miliknya sendiri
```

---

## 4. LOGIKA DI ROUTE (routes/web.php)

### Logika yang ada di Route:

```php
Route::middleware('auth')->group(function () {
    // ✓ LOGIKA 1: Request Routing (hubungkan URL ke handler)
    Route::get('/admin/projects/{project}/edit', [ProjectController::class, 'edit']);
    
    // ✓ LOGIKA 2: Middleware Protection (auth check)
    Route::put('/admin/projects/{project}', [ProjectController::class, 'update']);
    
    // ✓ LOGIKA 3: Model Binding ({project} parameter resolve)
    Route::delete('/admin/projects/{project}', [ProjectController::class, 'destroy']);
});
```

### Logika:

#### 1️⃣ **Route Matching**
```php
Route::get('/admin/projects/{project}/edit', [ProjectController::class, 'edit']);
// URL /admin/projects/1/edit → ProjectController::edit() dengan {project} = 1
```

#### 2️⃣ **Middleware Protection**
```php
Route::middleware('auth')->group(...);
// Hanya authenticated user yang bisa akses
```

#### 3️⃣ **Parameter Binding**
```php
Route::get('/admin/projects/{project}/edit', ...);
// {project} otomatis bind ke Project model instance
```

---

## 5. LOGIKA DI VIEW (resources/views/)

### Logika yang ada di View:

```blade
@foreach($projects as $project)
    <h3>{{ $project->name }}</h3>
    <p>{{ $project->description }}</p>
    
    @if(auth()->user()->id === $project->user_id)
        <a href="{{ route('admin.projects.edit', $project) }}">Edit</a>
    @endif
@endforeach
```

### Logika:

#### 1️⃣ **Conditional Rendering**
```blade
@if(auth()->user()->id === $project->user_id)
    // Hanya tampilkan edit button kalau user pemilik
@endif
```

#### 2️⃣ **Data Display**
```blade
{{ $project->name }}
// Tampilkan data dari variable yang dikirim controller
```

#### 3️⃣ **Dynamic URL Generation**
```blade
route('admin.projects.edit', $project)
// Generate URL: /admin/projects/1/edit
```

---

## ALASAN PEMISAHAN LOGIKA (MVC Pattern)

### ❌ TANPA PEMISAHAN (Monolithic - BAD)

```php
// Semua logika di satu file
public function edit() {
    // Cek auth
    if (!auth()->check()) {
        return redirect('/login');
    }
    
    // Ambil dari DB
    $project = DB::table('projects')->where('id', 1)->first();
    
    // Cek ownership
    if (auth()->id() !== $project->user_id) {
        abort(403);
    }
    
    // Format response
    echo "Project: " . $project->name;
}

// ❌ Masalahnya:
// - Sulit ditest
// - Sulit di-maintain
// - Sulit di-reuse
// - Logika tercampur
```

### ✅ DENGAN PEMISAHAN (MVC - GOOD)

```
Route Layer:
└─ Tentukan URL pattern
└─ Tentukan middleware protection
└─ Tentukan parameter binding

Controller Layer:
└─ Terima request
└─ Validasi input
└─ Atur alur bisnis
└─ Ambil data dari Model
└─ Pass ke View

Model Layer:
└─ Definisi database schema
└─ Query database
└─ Define relationships

Policy Layer:
└─ Definisi authorization rules

View Layer:
└─ Tampilkan data
└─ Render HTML
└─ Interaksi user
```

---

## BUKTI IMPLEMENTASI: Trace Satu Request

### Scenario: User Update Project

```
1. USER ACTION (View)
   Klik button "Edit Project"
   └─ HTML link: /admin/projects/1/edit

2. ROUTE MATCHING (routes/web.php)
   GET /admin/projects/1/edit
   └─ Match: Route::get('/admin/projects/{project}/edit', ...)
   └─ Extract: {project} = 1
   └─ Handler: ProjectController::edit()

3. MIDDLEWARE CHECK (routes/web.php)
   middleware('auth') execute
   └─ Is user logged in? YES
   └─ Continue

4. MODEL BINDING (routes/web.php)
   Resolve {project} parameter
   └─ Query: Project::findOrFail(1)
   └─ Result: $project = Project instance

5. CONTROLLER LOGIC (ProjectController)
   edit($project) method execute
   └─ $this->authorize('update', $project)
   └─ Trigger: ProjectPolicy::update()

6. POLICY CHECK (ProjectPolicy)
   Verify authorization
   └─ Is $user->id === $project->user_id?
   └─ YES → Authorization passed

7. RESPONSE (Controller)
   return redirect()->back()
   └─ Send response to browser

8. VIEW RENDERING (resources/views/)
   Browser render HTML
   └─ Show edit form
   └─ User submit form
```

---

## CONTOH NYATA: Store Method Breakdown

### Alur step-by-step:

```
1️⃣ REQUEST MASUK
   POST /admin/projects
   Data: name, description, category, technologies, status

2️⃣ ROUTE (routes/web.php)
   Route::post('/admin/projects', [ProjectController::class, 'store'])
   └─ Matches request
   └─ Call: ProjectController::store()

3️⃣ MIDDLEWARE (routes/web.php)
   middleware('auth')
   └─ Check session
   └─ User authenticated? YES

4️⃣ VALIDATION (ProjectController)
   $request->validate([...])
   └─ Check: semua field valid?
   └─ If invalid → Return error
   └─ If valid → Continue

5️⃣ DATA PROCESSING (ProjectController)
   Convert technologies string to array
   └─ Input: "Laravel, Vue, MySQL"
   └─ Output: ["Laravel", "Vue", "MySQL"]

6️⃣ CONTEXT SETTING (ProjectController)
   $validated['user_id'] = Auth::id()
   └─ Set siapa yang membuat project

7️⃣ DATABASE SAVE (Model)
   Project::create($validated)
   └─ Insert ke database
   └─ Model handle: tipe konversi, mass assignment

8️⃣ RESPONSE (Controller)
   return redirect('/dashboard')->with('success', '...')
   └─ Redirect user
   └─ Show success message
```

---

## KEUNTUNGAN PEMISAHAN DI PROJECT ANDA

| Layer | Keuntungan | Contoh di Project |
|-------|-----------|------------------|
| **Route** | Central hub, clear URL pattern | `/admin/projects/{project}/edit` |
| **Controller** | Orchestrate flow, handle requests | `store()` validate & create |
| **Model** | Reusable queries, type safety | `Project::where('status', 'Active')` |
| **Policy** | Centralized auth rules | `ProjectPolicy::update()` |
| **View** | Display logic only | `@if($user->id === $project->user_id)` |

---

## Kesimpulan

Project Anda menggunakan **MVC Pattern** untuk memisahkan:

✓ **Route** → Request routing & middleware  
✓ **Controller** → Business logic & orchestration  
✓ **Model** → Database operation & relationships  
✓ **Policy** → Authorization rules  
✓ **View** → Display & user interaction  

**Alasan pemisahan:**
- Mudah ditest (bisa test masing-masing layer)
- Mudah di-maintain (perubahan di satu layer tidak affect layer lain)
- Mudah di-reuse (model bisa dipakai di controller berbeda)
- Clear responsibility (tiap layer punya job jelas)
- Scalable (bisa tambah feature tanpa ngubah existing code)
