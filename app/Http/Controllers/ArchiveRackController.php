<?php

namespace App\Http\Controllers;

use App\Models\ArchiveRack;
use Illuminate\Http\Request;

class ArchiveRackController extends Controller
{
    public function index(Request $request)
    {
        if (!auth()->user()->can('rack.view')) {
            abort(403, 'Anda tidak memiliki hak akses untuk halaman ini.');
        }

        $query = ArchiveRack::withCount('archiveBoxes');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
        }

        $racks = $query->paginate(10);
        return view('racks.index', compact('racks'));
    }

    public function create()
    {
        if (!auth()->user()->can('rack.create')) {
            abort(403, 'Anda tidak memiliki hak akses untuk halaman ini.');
        }

        return view('racks.create');
    }

    public function store(Request $request)
    {
        if (!auth()->user()->can('rack.create')) {
            abort(403, 'Anda tidak memiliki hak akses untuk halaman ini.');
        }

        $request->validate([
            'code' => 'required|string|unique:archive_racks,code|max:50',
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1',
            'status' => 'required|string|max:50',
        ]);

        ArchiveRack::create($request->all());

        return redirect()->route('racks.index')->with('success', 'Rak arsip berhasil dibuat.');
    }

    public function edit(ArchiveRack $rack)
    {
        if (!auth()->user()->can('rack.update')) {
            abort(403, 'Anda tidak memiliki hak akses untuk halaman ini.');
        }

        return view('racks.edit', compact('rack'));
    }

    public function update(Request $request, ArchiveRack $rack)
    {
        if (!auth()->user()->can('rack.update')) {
            abort(403, 'Anda tidak memiliki hak akses untuk halaman ini.');
        }

        $request->validate([
            'code' => 'required|string|max:50|unique:archive_racks,code,' . $rack->id,
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1',
            'status' => 'required|string|max:50',
        ]);

        $rack->update($request->all());

        return redirect()->route('racks.index')->with('success', 'Rak arsip berhasil diperbarui.');
    }

    public function destroy(ArchiveRack $rack)
    {
        if (!auth()->user()->can('rack.delete')) {
            abort(403, 'Anda tidak memiliki hak akses untuk halaman ini.');
        }

        $rack->delete();
        return redirect()->route('racks.index')->with('success', 'Rak arsip berhasil dihapus.');
    }

    public function show(ArchiveRack $rack)
    {
        if (!auth()->user()->can('rack.view')) {
            abort(403, 'Anda tidak memiliki hak akses untuk halaman ini.');
        }

        $rack->load(['archiveBoxes' => function ($q) {
            $q->withCount('ordners');
        }]);

        $availableBoxes = \App\Models\ArchiveBox::whereNull('archive_rack_id')->get();

        return view('racks.show', compact('rack', 'availableBoxes'));
    }

    public function addBox(Request $request, ArchiveRack $rack)
    {
        if (!auth()->user()->can('rack.update')) {
            abort(403, 'Anda tidak memiliki hak akses untuk halaman ini.');
        }

        $request->validate([
            'archive_box_id' => 'required|exists:archive_boxes,id',
        ]);

        $box = \App\Models\ArchiveBox::findOrFail($request->archive_box_id);

        if ($rack->archiveBoxes()->count() >= $rack->capacity) {
            return redirect()->back()->with('error', 'Rak sudah penuh (Kapasitas maksimal ' . $rack->capacity . ' box).');
        }

        $box->update([
            'archive_rack_id' => $rack->id,
        ]);

        return redirect()->route('racks.show', $rack->id)->with('success', 'Box ' . $box->code . ' berhasil dimasukkan ke dalam Rak.');
    }

    public function removeBox(ArchiveRack $rack, \App\Models\ArchiveBox $box)
    {
        if (!auth()->user()->can('rack.update')) {
            abort(403, 'Anda tidak memiliki hak akses untuk halaman ini.');
        }

        $box->update([
            'archive_rack_id' => null,
        ]);

        return redirect()->route('racks.show', $rack->id)->with('success', 'Box ' . $box->code . ' berhasil dikeluarkan dari Rak.');
    }
}
