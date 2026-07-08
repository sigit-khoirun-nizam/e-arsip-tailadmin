<?php

namespace App\Http\Controllers;

use App\Models\Pengirim;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengirimController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengirim::with('creator');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nama', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('telepon', 'like', "%{$search}%");
        }

        $pengirims = $query->paginate(10);
        return view('pengirims.index', compact('pengirims'));
    }

    public function create()
    {
        return view('pengirims.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'nullable|string',
            'telepon' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
        ]);

        $data = $request->all();
        $data['created_by'] = Auth::id();

        Pengirim::create($data);

        return redirect()->route('pengirims.index')->with('success', 'Sender created successfully.');
    }

    public function edit(Pengirim $pengirim)
    {
        return view('pengirims.edit', compact('pengirim'));
    }

    public function update(Request $request, Pengirim $pengirim)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'nullable|string',
            'telepon' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
        ]);

        $pengirim->update($request->all());

        return redirect()->route('pengirims.index')->with('success', 'Sender updated successfully.');
    }

    public function destroy(Pengirim $pengirim)
    {
        $pengirim->delete();
        return redirect()->route('pengirims.index')->with('success', 'Sender deleted successfully.');
    }
}
