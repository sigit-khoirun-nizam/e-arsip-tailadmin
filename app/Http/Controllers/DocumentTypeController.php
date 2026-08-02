<?php

namespace App\Http\Controllers;

use App\Models\DocumentType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DocumentTypeController extends Controller
{
    public function index(Request $request)
    {
        if (!auth()->user()->can('document_type.view')) {
            abort(403, 'Anda tidak memiliki hak akses untuk halaman ini.');
        }

        $query = DocumentType::with(['creator', 'unit']);

        if (!auth()->user()->hasRole('Super Admin')) {
            $query->where(function($q) {
                $q->where('unit_id', auth()->user()->unit_id)
                  ->orWhereNull('unit_id');
            });
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
        }

        $documentTypes = $query->paginate(10);
        return view('document_types.index', compact('documentTypes'));
    }

    public function create()
    {
        if (!auth()->user()->can('document_type.create')) {
            abort(403, 'Anda tidak memiliki hak akses untuk halaman ini.');
        }

        $user = auth()->user();
        if ($user->hasRole('Super Admin')) {
            $units = \App\Models\Unit::all();
        } else {
            $units = \App\Models\Unit::where('id', $user->unit_id)->get();
        }
        return view('document_types.create', compact('units'));
    }

    public function store(Request $request)
    {
        if (!auth()->user()->can('document_type.create')) {
            abort(403, 'Anda tidak memiliki hak akses untuk halaman ini.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50',
            'unit_id' => 'nullable|exists:units,id',
            'description' => 'nullable|string',
        ]);

        DocumentType::create([
            'name' => $request->name,
            'code' => $request->code,
            'unit_id' => $request->unit_id,
            'description' => $request->description,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('document-types.index')->with('success', 'Jenis dokumen berhasil ditambahkan.');
    }

    public function edit(DocumentType $documentType)
    {
        if (!auth()->user()->can('document_type.update')) {
            abort(403, 'Anda tidak memiliki hak akses untuk halaman ini.');
        }

        $user = auth()->user();
        if ($user->hasRole('Super Admin')) {
            $units = \App\Models\Unit::all();
        } else {
            $units = \App\Models\Unit::where('id', $user->unit_id)->get();
        }
        return view('document_types.edit', compact('documentType', 'units'));
    }

    public function update(Request $request, DocumentType $documentType)
    {
        if (!auth()->user()->can('document_type.update')) {
            abort(403, 'Anda tidak memiliki hak akses untuk halaman ini.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50',
            'unit_id' => 'nullable|exists:units,id',
            'description' => 'nullable|string',
        ]);

        $documentType->update($request->all());

        return redirect()->route('document-types.index')->with('success', 'Jenis dokumen berhasil diperbarui.');
    }

    public function destroy(DocumentType $documentType)
    {
        if (!auth()->user()->can('document_type.delete')) {
            abort(403, 'Anda tidak memiliki hak akses untuk halaman ini.');
        }

        $documentType->delete();
        return redirect()->route('document-types.index')->with('success', 'Document type deleted successfully.');
    }
}
