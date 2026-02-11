<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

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
        // Form ditampilkan via modal di dashboard
        return redirect()->back();
    }

    /**
     * Store project in database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|string|max:255',
            'technologies' => 'nullable|string',
            'status' => 'required|in:Active,In Development,Completed',
        ]);

        // Convert technologies string to array
        if ($validated['technologies']) {
            $validated['technologies'] = array_map('trim', explode(',', $validated['technologies']));
        } else {
            $validated['technologies'] = [];
        }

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
        
        // Form ditampilkan via modal di dashboard
        return redirect()->back();
    }

    /**
     * Update project in database.
     */
    public function update(Request $request, Project $project)
    {
        $this->authorize('update', $project);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|string|max:255',
            'technologies' => 'nullable|string',
            'status' => 'required|in:Active,In Development,Completed',
        ]);

        // Convert technologies string to array
        if ($validated['technologies']) {
            $validated['technologies'] = array_map('trim', explode(',', $validated['technologies']));
        } else {
            $validated['technologies'] = [];
        }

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
}
