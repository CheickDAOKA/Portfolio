<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Journey;
use Illuminate\Http\Request;

class JourneyController extends Controller
{
    public const COLORS = ['blue', 'indigo', 'teal', 'gray'];
    public const ICONS = ['briefcase', 'bolt', 'academic'];

    public function index()
    {
        return view('admin.journeys.index', [
            'journeys' => Journey::orderBy('sort_order', 'asc')->orderBy('created_at', 'asc')->get()
        ]);
    }

    public function create()
    {
        return view('admin.journeys.form', [
            'journey' => new Journey(['color' => 'blue', 'icon' => 'briefcase', 'sort_order' => 0]),
            'colors' => self::COLORS,
            'icons' => self::ICONS,
        ]);
    }

    public function store(Request $request)
    {
        Journey::create($this->validated($request));

        return redirect()->route('admin.journeys.index')->with('success', 'Étape de parcours ajoutée.');
    }

    public function edit(Journey $journey)
    {
        return view('admin.journeys.form', [
            'journey' => $journey,
            'colors' => self::COLORS,
            'icons' => self::ICONS,
        ]);
    }

    public function update(Request $request, Journey $journey)
    {
        $journey->update($this->validated($request));

        return redirect()->route('admin.journeys.index')->with('success', 'Étape de parcours modifiée.');
    }

    public function destroy(Journey $journey)
    {
        $journey->delete();

        return redirect()->route('admin.journeys.index')->with('success', 'Étape de parcours supprimée.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'period' => 'required|string|max:100',
            'organization' => 'nullable|string|max:255',
            'description' => 'required|string|max:3000',
            'color' => 'required|in:' . implode(',', self::COLORS),
            'icon' => 'required|in:' . implode(',', self::ICONS),
            'sort_order' => 'nullable|integer|min:0|max:9999',
        ]);
    }
}
