<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use Illuminate\Http\Request;

class UnitController extends Controller
{
    public function index(Request $request)
    {
        $query = Unit::with('kepalaUnit');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('short_name', 'like', "%{$search}%");
        }

        $units = $query->paginate(10);
        return view('units.index', compact('units'));
    }

    public function create()
    {
        $users = \App\Models\User::orderBy('name')->get();
        return view('units.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|unique:units,code|max:50',
            'name' => 'required|string|max:255',
            'short_name' => 'required|string|max:50',
            'color' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'kepala_unit_id' => 'nullable|exists:users,id',
        ]);

        Unit::create($request->all());

        return redirect()->route('units.index')->with('success', 'Unit created successfully.');
    }

    public function edit(Unit $unit)
    {
        $users = \App\Models\User::orderBy('name')->get();
        return view('units.edit', compact('unit', 'users'));
    }

    public function update(Request $request, Unit $unit)
    {
        $request->validate([
            'code' => 'required|string|max:50|unique:units,code,' . $unit->id,
            'name' => 'required|string|max:255',
            'short_name' => 'required|string|max:50',
            'color' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'kepala_unit_id' => 'nullable|exists:users,id',
        ]);

        $unit->update($request->all());

        return redirect()->route('units.index')->with('success', 'Unit updated successfully.');
    }

    public function destroy(Unit $unit)
    {
        $unit->delete();
        return redirect()->route('units.index')->with('success', 'Unit deleted successfully.');
    }
}
