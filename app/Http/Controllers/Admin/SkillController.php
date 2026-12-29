<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Skill;
use Illuminate\Http\Request;

class SkillController extends Controller
{
    public const CATEGORIES = ['Frontend', 'Backend', 'Data', 'Outils & DevOps'];

    public function index()
    {
        return view('admin.skills.index', ['skills' => Skill::orderBy('category')->orderBy('name')->get()]);
    }

    public function create()
    {
        return view('admin.skills.form', ['skill' => new Skill(['category' => 'Frontend', 'proficiency' => 70]), 'categories' => self::CATEGORIES]);
    }

    public function store(Request $request)
    {
        Skill::create($this->validated($request));

        return redirect()->route('admin.skills.index')->with('success', 'Compétence ajoutée.');
    }

    public function edit(Skill $skill)
    {
        return view('admin.skills.form', ['skill' => $skill, 'categories' => self::CATEGORIES]);
    }

    public function update(Request $request, Skill $skill)
    {
        $skill->update($this->validated($request));

        return redirect()->route('admin.skills.index')->with('success', 'Compétence modifiée.');
    }

    public function destroy(Skill $skill)
    {
        $skill->delete();

        return redirect()->route('admin.skills.index')->with('success', 'Compétence supprimée.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|in:'.implode(',', self::CATEGORIES),
            'proficiency' => 'nullable|integer|min:0|max:100',
            'icon' => ['nullable', 'string', 'max:100', 'regex:/^[a-z0-9\- ]+$/i'],
        ]);
    }
}
