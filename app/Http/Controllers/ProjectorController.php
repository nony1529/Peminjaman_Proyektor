<?php

namespace App\Http\Controllers;

use App\Models\Projector;
use Illuminate\Http\Request;

class ProjectorController extends Controller
{
    public function index()
    {
        $projectors = Projector::all();
        return view('admin.projectors.index', compact('projectors'));
    }

    public function create()
    {
        return view('admin.projectors.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'total_quantity' => 'required|integer|min:1',
            'description' => 'nullable|string',
        ]);

        $validated['available_quantity'] = $validated['total_quantity'];

        Projector::create($validated);

        return redirect()->route('admin.projectors.index')->with('success', 'Proyektor berhasil ditambahkan.');
    }

    public function show(Projector $projector)
    {
        $projector->load('loans.user');
        return view('admin.projectors.show', compact('projector'));
    }

    public function edit(Projector $projector)
    {
        return view('admin.projectors.edit', compact('projector'));
    }

    public function update(Request $request, Projector $projector)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'total_quantity' => 'required|integer|min:1',
            'description' => 'nullable|string',
        ]);

        $validated['available_quantity'] = $validated['total_quantity'];
        $projector->update($validated);

        return redirect()->route('admin.projectors.index')->with('success', 'Proyektor berhasil diperbarui.');
    }

    public function destroy(Projector $projector)
    {
        $projector->delete();
        return redirect()->route('admin.projectors.index')->with('success', 'Proyektor berhasil dihapus.');
    }
}