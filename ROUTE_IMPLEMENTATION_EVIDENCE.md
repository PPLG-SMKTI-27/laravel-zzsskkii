# Bukti Implementasi di Project

Ini adalah bukti nyata bagaimana route Anda menghubungkan permintaan user ke aplikasi.

---

## 1. Route Definitions (routes/web.php)

Route yang melindungi semua operasi project:

```php
Route::middleware('auth')->group(function () {
    // GET /admin/projects → Tampilkan daftar project user
    Route::get('/admin/projects', [ProjectController::class, 'adminIndex']);
    
    // GET /admin/projects/{project}/edit → Tampilkan form edit
    Route::get('/admin/projects/{project}/edit', [ProjectController::class, 'edit']);
    
    // PUT /admin/projects/{project} → Update project
    Route::put('/admin/projects/{project}', [ProjectController::class, 'update']);
    
    // DELETE /admin/projects/{project} → Hapus project
    Route::delete('/admin/projects/{project}', [ProjectController::class, 'destroy']);
    
    // POST /admin/projects → Simpan project baru
    Route::post('/admin/projects', [ProjectController::class, 'store']);
});
```

**Penjelasan:**
- Semua route dilindungi `middleware('auth')` → Hanya user login yang bisa akses
- `{project}` = Laravel otomatis cari Project di database (Model Binding)
- Jika tidak login → Redirect ke /login

---

## 2. Controller Logic (app/Http/Controllers/ProjectController.php)

**Update Project:**
```php
public function update(Request $request, Project $project)
{
    // Cek: Apakah user pemilik project ini?
    $this->authorize('update', $project);
    
    // Validasi input
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'required|string',
        'technologies' => 'nullable|string',
        'status' => 'required|in:Active,In Development,Completed',
    ]);
    
    // Update di database
    $project->update($validated);
    
    return redirect('/dashboard')->with('success', 'Project berhasil diperbarui!');
}
```

**Alur kerja:**
1. Route parameter `{project}` = Model Binding otomatis ambil data dari DB
2. `$this->authorize()` cek: User ini pemilik project? (dari ProjectPolicy)
3. Validasi form data
4. Update database
5. Redirect dengan pesan sukses

**Create Project:**
```php
public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'required|string',
        'technologies' => 'nullable|string',
        'status' => 'required|in:Active,In Development,Completed',
    ]);
    
    // Tambah user_id (siapa yang membuat)
    $validated['user_id'] = Auth::id();
    
    // Simpan project baru
    Project::create($validated);
    
    return redirect('/dashboard')->with('success', 'Project berhasil ditambahkan!');
}
```

---

## 3. Model (app/Models/Project.php)

```php
class Project extends Model
{
    protected $fillable = [
        'name', 'description', 'category', 'image', 
        'technologies', 'status', 'user_id',
    ];

    protected $casts = [
        'technologies' => 'array',  // JSON otomatis jadi array
    ];

    public function user()
    {
        return $this->belongsTo(User::class);  // Project punya owner
    }
}
```

**Fungsi:**
- `$fillable` = Field mana saja yang boleh di-update
- `$casts` = Tipe data (JSON jadi array secara otomatis)
- `user()` = Relationship: Project milik User tertentu

---

## 4. Authorization Policy (app/Policies/ProjectPolicy.php)

```php
class ProjectPolicy
{
    public function update(User $user, Project $project): bool
    {
        // Hanya pemilik project yang boleh edit
        return $user->id === $project->user_id;
    }

    public function delete(User $user, Project $project): bool
    {
        // Hanya pemilik project yang boleh hapus
        return $user->id === $project->user_id;
    }
}
```

**Bagaimana bekerja:**
- `$this->authorize('update', $project)` di controller
- Laravel cek: Apakah user_id = project user_id?
- Jika YA → Lanjut  
- Jika TIDAK → Abort 403 Forbidden

---

## 5. Alur Lengkap: User Edit Project

Bagaimana request user dari browser sampai ke response:

```
1. USER ACTION
   Klik link: /admin/projects/1/edit
   Browser kirim: GET /admin/projects/1/edit

2. ROUTER MATCHING (routes/web.php)
   ✓ GET method match
   ✓ Path match: /admin/projects/{project}/edit
   ✓ Extract: {project} = 1

3. MODEL BINDING
   Query: Project::findOrFail(1)
   Result: $project = Project object dengan data dari DB

4. MIDDLEWARE AUTH CHECK
   ✓ Cek cookie session
   ✓ User login? YES
   ✓ Lanjut ke handler

5. CONTROLLER EXECUTION
   ProjectController::edit($project) dijalankan
   
6. AUTHORIZATION CHECK
   $this->authorize('update', $project)
   ✓ User_id = project user_id? YES
   ✓ Lanjut

7. RESPONSE
   return redirect()->back()
   Browser kirim: 302 Found, Location: ...
```

---

## ✓ Bukti Implementasi Singkat

| Konsep | File | Bukti |
|--------|------|-------|
| Route definition | routes/web.php | `Route::get('/admin/projects/{project}/edit', ...)` |
| HTTP Methods | routes/web.php | GET, POST, PUT, DELETE untuk CRUD |
| Handler | ProjectController.php | `public function update(Project $project)` |
| Middleware | routes/web.php | `middleware('auth')` protect routes |
| Authorization | ProjectPolicy.php | `return $user->id === $project->user_id;` |
| Model Binding | routes/web.php + Model | `{project}` auto-resolve jadi Project object |
| Database query | Project.php model | `Project::create()`, `update()`, `delete()` |
| Response | Controller | `redirect()`, `view()` |

---

---

## 6. Route Parameter: Fungsi & Manfaat

**Ya, project Anda menggunakan route parameter!** Contohnya:

```php
Route::get('/admin/projects/{project}/edit', [ProjectController::class, 'edit']);
Route::put('/admin/projects/{project}', [ProjectController::class, 'update']);
Route::delete('/admin/projects/{project}', [ProjectController::class, 'destroy']);
```

### Fungsi Route Parameter `{project}`

**Menerima nilai dinamis dari URL:**
```
User akses: /admin/projects/1/edit
            └─ {project} = 1

User akses: /admin/projects/5/edit
            └─ {project} = 5
```

### Manfaat dalam Aplikasi Anda

#### 1. **Tidak perlu route untuk setiap project**
```php
// ❌ TANPA PARAMETER (tidak efisien)
Route::get('/admin/projects/1/edit', [ProjectController::class, 'edit1']);
Route::get('/admin/projects/2/edit', [ProjectController::class, 'edit2']);
Route::get('/admin/projects/3/edit', [ProjectController::class, 'edit3']);
// ... dst untuk ribuan project!

// ✅ DENGAN PARAMETER (efisien)
Route::get('/admin/projects/{project}/edit', [ProjectController::class, 'edit']);
// 1 route untuk semua project!
```

#### 2. **Model Binding: Auto-fetch dari database**
```php
public function edit(Project $project)  // Parameter otomatis fetch dari DB
{
    // $project = Project::findOrFail(1)
    // Langsung siap pakai!
}
```

#### 3. **Keamanan: Ownership verification**
```php
public function update(Request $request, Project $project)
{
    $this->authorize('update', $project);  // Cek: user pemilik project?
    // Tanpa parameter, kita harus manual cek: apakah project ada? apakah user punya akses?
}
```

#### 4. **URL yang SEO-friendly & readable**
```
✅ /admin/projects/1/edit        // Jelas: edit project id 1
✅ /admin/projects/5/update      // Jelas: update project id 5
❌ /admin/projects?id=1&action=edit  // Kurang rapi
```

#### 5. **Dynamic routing untuk banyak resource**
```php
// Satu route pattern, berbagai data
/admin/projects/1/edit   → Edit project 1
/admin/projects/2/edit   → Edit project 2
/admin/projects/100/edit → Edit project 100
/admin/projects/999/edit → Edit project 999
```

### Contoh Nyata di Project Anda

**Route dengan parameter:**
```php
Route::put('/admin/projects/{project}', [ProjectController::class, 'update']);
```

**Ketika user submit form:**
```html
<form method="POST" action="/admin/projects/1">
    @method('PUT')
    <!-- Controller terima: $project = Project(id: 1) -->
</form>
```

**Controller langsung akses project:**
```php
public function update(Request $request, Project $project)
{
    // $project = Project id 1
    $project->update($validated);  // Update project 1
}
```

---

## Kesimpulan

Semua dokumentasi yang dijelaskan sebelumnya punya bukti code di project Anda:

✓ **Route → HTTP Method** (routes/web.php)  
✓ **HTTP Method → Handler** (ProjectController)  
✓ **Handler → Authorization** (ProjectPolicy)  
✓ **Authorization → Database** (Model)  
✓ **Database → Response** (View/Redirect)  
✓ **Route Parameter** (untuk dynamic routing & model binding)