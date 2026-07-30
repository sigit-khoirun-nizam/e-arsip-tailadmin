<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Category::with(['unit', 'creator']);

        // Saring berdasarkan unit kerja masing-masing, kecuali Super Admin
        if (!auth()->user()->hasRole('Super Admin')) {
            $query->where('unit_id', auth()->user()->unit_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        $categories = $query->paginate(10);
        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        $user = auth()->user();
        if ($user->hasRole('Super Admin')) {
            $units = Unit::all();
        } else {
            $units = Unit::where('id', $user->unit_id)->get();
        }
        return view('categories.create', compact('units'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|unique:categories,code|max:50',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'retention_years' => 'required|integer|min:0',
            'unit_id' => 'nullable|exists:units,id',
        ]);

        $data = $request->all();
        $data['created_by'] = Auth::id();

        Category::create($data);

        return redirect()->route('categories.index')->with('success', 'Category created successfully.');
    }

    public function edit(Category $category)
    {
        $user = auth()->user();
        if ($user->hasRole('Super Admin')) {
            $units = Unit::all();
        } else {
            $units = Unit::where('id', $user->unit_id)->get();
        }
        return view('categories.edit', compact('category', 'units'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'code' => 'required|string|max:50|unique:categories,code,' . $category->id,
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'retention_years' => 'required|integer|min:0',
            'unit_id' => 'nullable|exists:units,id',
        ]);

        $category->update($request->all());

        return redirect()->route('categories.index')->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category)
    {
        try {
            $category->delete();
            return redirect()->route('categories.index')->with('success', 'Category deleted successfully.');
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() == 23000) {
                return redirect()->route('categories.index')->with('error', 'Kategori tidak dapat dihapus karena masih digunakan pada data arsip.');
            }
            return redirect()->route('categories.index')->with('error', 'Terjadi kesalahan saat menghapus kategori.');
        }
    }
}
