<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Technology;
use Illuminate\Http\Request;

class TechnologyController extends Controller
{
    public function index()
    {
        $technologies = Technology::withCount('projects')->latest()->get();
        return view('admin.technologies.index', compact('technologies'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:technologies,name'],
        ]);

        Technology::create($data);

        return back()->with('success', 'Teknologi berhasil ditambahkan.');
    }

    public function update(Request $request, Technology $technology)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:technologies,name,' . $technology->id],
        ]);

        $technology->update($data);

        return back()->with('success', 'Teknologi berhasil diperbarui.');
    }

    public function destroy(Technology $technology)
    {
        $technology->projects()->detach();
        $technology->delete();

        return back()->with('success', 'Teknologi berhasil dihapus.');
    }
}