# Laporan Tugas CRUD Project (Dashboard Admin)

## 1) Feature CRUD Project di Dashboard Admin

Feature CRUD `Project` sudah tersedia dan berjalan pada dashboard admin:

- `Create`:
  - Form modal di halaman `/dashboard`.
  - Endpoint simpan: `POST /admin/projects`.
- `Read`:
  - List project user login di `/dashboard`.
  - List project paginated di `/admin/projects`.
- `Update`:
  - Form modal edit di `/dashboard`.
  - Endpoint update: `PUT /admin/projects/{project}`.
- `Delete`:
  - Tombol hapus pada list project.
  - Endpoint delete: `DELETE /admin/projects/{project}`.

Perbaikan yang ditambahkan:

- `ProjectController::create()` sekarang return view `admin.projects.create`.
- `ProjectController::edit()` sekarang return view `admin.projects.edit`.
- Ditambahkan automated feature test CRUD: `tests/Feature/AdminProjectCrudTest.php`.

## 2) Alur Program dari Route sampai Return

### A. Create Project

1. Route menerima request:
   - `POST /admin/projects` (`admin.projects.store`) di `routes/web.php`.
2. Controller:
   - Method: `ProjectController::store(Request $request)`.
3. Proses:
   - Validasi input (`name/title`, `description`, `category`, `technologies`, `status`).
   - Normalisasi nama project ke `title` dan `name`.
   - Cek duplikasi nama project per user login.
   - Simpan data (`Project::create(...)`).
4. Return:
   - `redirect('/dashboard')->with('success', 'Project berhasil ditambahkan!')`.

### B. Read Project

1. Route:
   - `GET /dashboard` (closure route) untuk daftar project milik user login.
   - `GET /admin/projects` (`admin.projects.index`) untuk list paginated.
2. Controller/Route handler:
   - `/dashboard`: query `Project::where('user_id', auth()->id())->get()`.
   - `/admin/projects`: `ProjectController::adminIndex()`.
3. Return:
   - `/dashboard` -> `view('dashboard', compact('projects'))`.
   - `/admin/projects` -> `view('admin.projects.index', compact('projects'))`.

### C. Update Project

1. Route:
   - `PUT /admin/projects/{project}` (`admin.projects.update`).
2. Controller:
   - Method: `ProjectController::update(Request $request, Project $project)`.
3. Proses:
   - Authorize pemilik data (`$this->authorize('update', $project)`).
   - Validasi input.
   - Normalisasi dan cek duplikasi nama (kecuali project saat ini).
   - Simpan perubahan (`$project->update(...)`).
4. Return:
   - `redirect('/dashboard')->with('success', 'Project berhasil diperbarui!')`.

### D. Delete Project

1. Route:
   - `DELETE /admin/projects/{project}` (`admin.projects.destroy`).
2. Controller:
   - Method: `ProjectController::destroy(Project $project)`.
3. Proses:
   - Authorize pemilik data (`$this->authorize('delete', $project)`).
   - Hapus data (`$project->delete()`).
4. Return:
   - `redirect('/dashboard')->with('success', 'Project berhasil dihapus!')`.

## 3) Screenshot Bukti CRUD Berhasil

Automated proof dijalankan dengan test:

```bash
php artisan test tests/Feature/AdminProjectCrudTest.php
```

Hasil test:

- `2 passed (22 assertions)` -> skenario create, read, update, delete lulus.

Screenshot bukti:

![Bukti CRUD Test Lulus](docs/evidence/crud_test_result.png)

File bukti tersimpan di:

- `docs/evidence/crud_test_result.txt`
- `docs/evidence/crud_test_result.png`
