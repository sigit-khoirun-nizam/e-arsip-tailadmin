<?php

namespace App\Http\Controllers;

use App\Models\ArchiveLoan;
use App\Models\Archive;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ArchiveLoanController extends Controller
{
    public function index(Request $request)
    {
        if (!auth()->user()->can('loan.view')) {
            abort(403, 'Anda tidak memiliki hak akses untuk halaman ini.');
        }

        $query = ArchiveLoan::with(['archive.unit', 'borrower', 'approvedBy']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $loans = $query->latest('loan_date')->paginate(10);
        return view('loans.index', compact('loans'));
    }

    public function store(Request $request)
    {
        if (!auth()->user()->can('loan.create')) {
            abort(403, 'Anda tidak memiliki hak akses untuk halaman ini.');
        }

        $request->validate([
            'archive_id' => 'required|exists:archives,id',
            'loan_date' => 'required|date',
        ]);

        ArchiveLoan::create([
            'archive_id' => $request->archive_id,
            'borrower_id' => Auth::id(),
            'loan_date' => $request->loan_date,
            'status' => 'requested',
        ]);

        return redirect()->back()->with('success', 'Archive loan requested successfully.');
    }

    public function approve(ArchiveLoan $archiveLoan)
    {
        $user = Auth::user();
        $archiveLoan->load('archive.unit');
        
        $isAuthorized = $user->hasAnyRole(['Super Admin', 'Admin']) || 
                        ($archiveLoan->archive && $archiveLoan->archive->unit && $archiveLoan->archive->unit->kepala_unit_id === $user->id) ||
                        ($user->hasRole('Kepala Unit') && $archiveLoan->archive && $user->unit_id === $archiveLoan->archive->unit_id);

        if (!$isAuthorized) {
            abort(403, 'Anda tidak memiliki hak akses untuk halaman ini.');
        }

        $archiveLoan->update([
            'status' => 'approved',
            'approved_by' => Auth::id(),
        ]);

        return redirect()->route('loans.index')->with('success', 'Archive loan approved.');
    }

    public function returnArchive(Request $request, ArchiveLoan $archiveLoan)
    {
        $user = Auth::user();
        $archiveLoan->load('archive.unit');
        
        $isAuthorized = $user->hasAnyRole(['Super Admin', 'Admin']) || 
                        ($archiveLoan->archive && $archiveLoan->archive->unit && $archiveLoan->archive->unit->kepala_unit_id === $user->id) ||
                        ($user->hasRole('Kepala Unit') && $archiveLoan->archive && $user->unit_id === $archiveLoan->archive->unit_id);

        if (!$isAuthorized) {
            abort(403, 'Anda tidak memiliki hak akses untuk halaman ini.');
        }

        $archiveLoan->update([
            'status' => 'returned',
            'return_date' => now(),
        ]);

        return redirect()->route('loans.index')->with('success', 'Archive returned successfully.');
    }
}
