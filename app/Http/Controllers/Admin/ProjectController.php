<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public const CATEGORIES = ['Mobile', 'Frontend', 'Full-Stack', 'Web3'];

    public function index()
    {
        return view('admin.projects.index', ['projects' => Project::latest()->get()]);
    }

    public function create()
    {
        return view('admin.projects.form', ['project' => new Project(['category' => 'Full-Stack']), 'categories' => self::CATEGORIES]);
    }

    public function store(Request $request)
    {
        Project::create($this->validated($request));

        return redirect()->route('admin.projects.index')->with('success', 'Projet ajouté.');
    }

    public function edit(Project $project)
    {
        return view('admin.projects.form', ['project' => $project, 'categories' => self::CATEGORIES]);
    }

    public function update(Request $request, Project $project)
    {
        $project->update($this->validated($request));

        return redirect()->route('admin.projects.index')->with('success', 'Projet modifié.');
    }

    public function destroy(Project $project)
    {
        $project->delete();

        return redirect()->route('admin.projects.index')->with('success', 'Projet supprimé.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'category' => 'required|in:'.implode(',', self::CATEGORIES),
            'image_url' => ['nullable', 'string', 'max:2048', 'regex:#^(https?://|/images/)#'],
            'image_file' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:4096',
            'project_url' => 'nullable|url:http,https|max:2048',
            'github_url' => 'nullable|url:http,https|max:2048',
        ]);

        // Un fichier envoyé est copié dans public/images/projects et prend le pas sur l'URL.
        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $name = uniqid('project_').'.'.$file->extension();
            $file->move(public_path('images/projects'), $name);
            $data['image_url'] = '/images/projects/'.$name;
        }
        unset($data['image_file']);

        $data['is_featured'] = $request->boolean('is_featured');

        return $data;
    }
}
