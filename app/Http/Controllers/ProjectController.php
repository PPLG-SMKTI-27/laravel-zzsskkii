<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Validation\ValidationException;

class ProjectController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display all projects (public view).
     */
    public function index()
    {
        $projects = Project::where('status', 'Active')->get();
        $nama = 'KIA Studio';
        
        return view('project.index', compact('projects', 'nama'));
    }

    /**
     * Show all projects in dashboard (admin).
     */
    public function adminIndex()
    {
        $projects = Project::where('user_id', Auth::id())
                          ->orderBy('created_at', 'desc')
                          ->paginate(10);
        
        return view('admin.projects.index', compact('projects'));
    }

    /**
     * Show create form.
     */
    public function create()
    {
        return view('admin.projects.create');
    }

    /**
     * Store project in database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255|required_without:name',
            'name' => 'nullable|string|max:255|required_without:title',
            'description' => 'required|string',
            'category' => 'required|string|max:255',
            'technologies' => 'nullable|string',
            'status' => 'required|in:Active,In Development,Completed',
        ]);

        $projectName = trim((string) ($validated['title'] ?? $validated['name'] ?? ''));

        if ($projectName === '') {
            throw ValidationException::withMessages([
                'name' => 'Nama proyek wajib diisi.',
            ]);
        }

        if ($this->isDuplicateProjectName($projectName, Auth::id())) {
            throw ValidationException::withMessages([
                'name' => 'Nama proyek sudah digunakan. Gunakan nama lain.',
            ]);
        }

        $validated['title'] = $projectName;
        $validated['name'] = $projectName;
        $validated['technologies'] = $this->normalizeTechnologies($validated['technologies'] ?? null);
        $validated['user_id'] = Auth::id();

        Project::create($validated);

        return redirect('/dashboard')->with('success', 'Project berhasil ditambahkan!');
    }

    /**
     * Show edit form.
     */
    public function edit(Project $project)
    {
        $this->authorize('update', $project);

        return view('admin.projects.edit', compact('project'));
    }

    /**
     * Update project in database.
     */
    public function update(Request $request, Project $project)
    {
        $this->authorize('update', $project);

        $validated = $request->validate([
            'title' => 'nullable|string|max:255|required_without:name',
            'name' => 'nullable|string|max:255|required_without:title',
            'description' => 'required|string',
            'category' => 'required|string|max:255',
            'technologies' => 'nullable|string',
            'status' => 'required|in:Active,In Development,Completed',
        ]);

        $projectName = trim((string) ($validated['title'] ?? $validated['name'] ?? ''));

        if ($projectName === '') {
            throw ValidationException::withMessages([
                'name' => 'Nama proyek wajib diisi.',
            ]);
        }

        if ($this->isDuplicateProjectName($projectName, Auth::id(), $project->id)) {
            throw ValidationException::withMessages([
                'name' => 'Nama proyek sudah digunakan. Gunakan nama lain.',
            ]);
        }

        $validated['title'] = $projectName;
        $validated['name'] = $projectName;
        $validated['technologies'] = $this->normalizeTechnologies($validated['technologies'] ?? null);

        $project->update($validated);

        return redirect('/dashboard')->with('success', 'Project berhasil diperbarui!');
    }

    /**
     * Delete project.
     */
    public function destroy(Project $project)
    {
        $this->authorize('delete', $project);

        $project->delete();

        return redirect('/dashboard')->with('success', 'Project berhasil dihapus!');
    }

    private function normalizeTechnologies(?string $technologies): array
    {
        if (empty($technologies)) {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode(',', $technologies))));
    }

    private function isDuplicateProjectName(string $projectName, ?int $userId, ?int $ignoreProjectId = null): bool
    {
        if (!$userId) {
            return false;
        }

        $query = Project::where('user_id', $userId)
            ->where(function ($q) use ($projectName) {
                $q->whereRaw('LOWER(title) = ?', [mb_strtolower($projectName)])
                    ->orWhereRaw('LOWER(name) = ?', [mb_strtolower($projectName)]);
            });

        if ($ignoreProjectId) {
            $query->where('id', '!=', $ignoreProjectId);
        }

        return $query->exists();
    }
}
