<?php

namespace App\Http\Controllers;

use App\Models\Korin;
use App\Models\Unit;
use App\Models\User;
use App\Models\KorinTujuan;
use App\Models\KorinDisposisi;
use App\Models\KorinHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KorinController extends Controller
{
    public function index(Request $request)
    {
        $query = Korin::with(['unitPengirim', 'pembuat', 'korinTujuans.unitTujuan']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nomor_surat', 'like', "%{$search}%")
                  ->orWhere('perihal', 'like', "%{$search}%");
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $korins = $query->latest('tanggal_surat')->paginate(10);
        return view('korins.index', compact('korins'));
    }

    public function create()
    {
        $units = Unit::all();
        return view('korins.create', compact('units'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nomor_surat' => 'required|string|max:255',
            'tanggal_surat' => 'required|date',
            'perihal' => 'required|string|max:255',
            'isi' => 'required|string',
            'unit_pengirim_id' => 'required|exists:units,id',
            'tujuan_unit_ids' => 'required|array',
            'tujuan_unit_ids.*' => 'exists:units,id',
        ]);

        DB::transaction(function () use ($request) {
            $korin = Korin::create([
                'nomor_surat' => $request->nomor_surat,
                'tanggal_surat' => $request->tanggal_surat,
                'perihal' => $request->perihal,
                'isi' => $request->isi,
                'unit_pengirim_id' => $request->unit_pengirim_id,
                'dibuat_oleh' => Auth::id(),
                'status' => 'Baru',
            ]);

            foreach ($request->tujuan_unit_ids as $unitId) {
                KorinTujuan::create([
                    'korin_id' => $korin->id,
                    'unit_tujuan_id' => $unitId,
                    'status_baca' => 'belum_dibaca',
                ]);
            }

            KorinHistory::create([
                'korin_id' => $korin->id,
                'user_id' => Auth::id(),
                'action' => 'Created',
                'notes' => 'Internal correspondence created as Baru.',
            ]);
        });

        return redirect()->route('korins.index')->with('success', 'Korin correspondence created.');
    }

    public function show(Korin $korin)
    {
        $korin->load(['unitPengirim', 'pembuat', 'korinTujuans.unitTujuan', 'korinDisposisis.dariUser', 'korinDisposisis.keUser', 'korinHistories.user']);
        $users = User::all();
        
        $hasTujuanPengurus = $korin->korinTujuans->contains(function($tujuan) {
            $name = strtolower($tujuan->unitTujuan->name ?? '');
            $code = strtolower($tujuan->unitTujuan->code ?? '');
            return str_contains($name, 'pengurus') || str_contains($code, 'pengurus') || str_contains($code, 'pgr');
        });

        return view('korins.show', compact('korin', 'users', 'hasTujuanPengurus'));
    }

    public function edit(Korin $korin)
    {
        $units = Unit::all();
        $tujuanUnitIds = $korin->korinTujuans->pluck('unit_tujuan_id')->toArray();
        return view('korins.edit', compact('korin', 'units', 'tujuanUnitIds'));
    }

    public function update(Request $request, Korin $korin)
    {
        $request->validate([
            'nomor_surat' => 'required|string|max:255',
            'tanggal_surat' => 'required|date',
            'perihal' => 'required|string|max:255',
            'isi' => 'required|string',
            'unit_pengirim_id' => 'required|exists:units,id',
            'tujuan_unit_ids' => 'required|array',
            'tujuan_unit_ids.*' => 'exists:units,id',
        ]);

        DB::transaction(function () use ($request, $korin) {
            $korin->update([
                'nomor_surat' => $request->nomor_surat,
                'tanggal_surat' => $request->tanggal_surat,
                'perihal' => $request->perihal,
                'isi' => $request->isi,
                'unit_pengirim_id' => $request->unit_pengirim_id,
            ]);

            // Sync targets
            $korin->korinTujuans()->delete();
            foreach ($request->tujuan_unit_ids as $unitId) {
                KorinTujuan::create([
                    'korin_id' => $korin->id,
                    'unit_tujuan_id' => $unitId,
                    'status_baca' => 'belum_dibaca',
                ]);
            }

            KorinHistory::create([
                'korin_id' => $korin->id,
                'user_id' => Auth::id(),
                'action' => 'Updated',
                'notes' => 'Internal correspondence details updated.',
            ]);
        });

        return redirect()->route('korins.index')->with('success', 'Korin updated successfully.');
    }

    public function review(Korin $korin)
    {
        $hasTujuanPengurus = $korin->korinTujuans->contains(function($tujuan) {
            $name = strtolower($tujuan->unitTujuan->name ?? '');
            $code = strtolower($tujuan->unitTujuan->code ?? '');
            return str_contains($name, 'pengurus') || str_contains($code, 'pengurus') || str_contains($code, 'pgr');
        });

        DB::transaction(function () use ($korin, $hasTujuanPengurus) {
            $newStatus = $hasTujuanPengurus ? 'Pending' : 'Selesai';
            
            $korin->update(['status' => $newStatus]);

            KorinHistory::create([
                'korin_id' => $korin->id,
                'user_id' => Auth::id(),
                'action' => $hasTujuanPengurus ? 'Reviewed' : 'Completed',
                'notes' => $hasTujuanPengurus 
                    ? 'Reviewed by Head of Unit, status set to Pending.' 
                    : 'Reviewed and finalized (no board approval required).',
            ]);
        });

        $message = $hasTujuanPengurus 
            ? 'Korin reviewed and submitted to Pengurus.' 
            : 'Korin reviewed and finalized.';

        return redirect()->route('korins.show', $korin->id)->with('success', $message);
    }

    public function approve(Request $request, Korin $korin)
    {
        $request->validate([
            'action' => 'required|in:approve,reject',
            'notes' => 'nullable|string',
        ]);

        DB::transaction(function () use ($request, $korin) {
            $isApprove = $request->action === 'approve';
            
            $korin->update([
                'status' => $isApprove ? 'Selesai' : 'Ditolak',
                'is_esign' => $isApprove,
                'file_path' => $isApprove ? 'esign/korin_' . $korin->uuid . '.pdf' : null,
            ]);

            // Simpan atau perbarui catatan disposisi pengurus ke tabel korin_disposisis
            KorinDisposisi::updateOrCreate(
                [
                    'korin_id' => $korin->id,
                    'dari_user_id' => Auth::id(),
                ],
                [
                    'ke_user_id' => Auth::id(),
                    'catatan' => $request->notes,
                    'status' => $isApprove ? 'Setuju' : 'Ditolak',
                    'tanggal_disposisi' => now(),
                ]
            );

            KorinHistory::create([
                'korin_id' => $korin->id,
                'user_id' => Auth::id(),
                'action' => $isApprove ? 'Approved' : 'Rejected',
                'notes' => $request->notes ?? ($isApprove ? 'Approved by Board. E-Sign generated.' : 'Rejected by Board.'),
            ]);
        });

        return redirect()->route('korins.show', $korin->id)->with('success', 'Korin workflow action updated.');
    }

    public function storeDisposisi(Request $request, Korin $korin)
    {
        $request->validate([
            'ke_user_id' => 'required|exists:users,id',
            'catatan' => 'nullable|string',
            'status' => 'required|string',
        ]);

        DB::transaction(function () use ($request, $korin) {
            KorinDisposisi::create([
                'korin_id' => $korin->id,
                'dari_user_id' => Auth::id(),
                'ke_user_id' => $request->ke_user_id,
                'catatan' => $request->catatan,
                'status' => $request->status,
                'tanggal_disposisi' => now(),
            ]);

            KorinHistory::create([
                'korin_id' => $korin->id,
                'user_id' => Auth::id(),
                'action' => 'Disposed',
                'notes' => 'Disposed to user ID: ' . $request->ke_user_id,
            ]);
        });

        return redirect()->route('korins.show', $korin->id)->with('success', 'Korin correspondence disposed successfully.');
    }

    public function downloadPdf(Korin $korin)
    {
        $korin->load(['unitPengirim', 'pembuat', 'korinDisposisis.dariUser', 'korinTujuans.unitTujuan']);

        // Load configured Pengurus user IDs from settings
        $ketuaId = \App\Models\SystemSetting::where('key', 'ketua_pengurus_id')->value('value');
        $bendaharaId = \App\Models\SystemSetting::where('key', 'bendahara_pengurus_id')->value('value');
        $sekretarisId = \App\Models\SystemSetting::where('key', 'sekretaris_pengurus_id')->value('value');

        $disposisiKetuaRecord = $korin->korinDisposisis->sortByDesc('tanggal_disposisi')->first(function($d) use ($ketuaId) {
            if ($ketuaId) return $d->dari_user_id == $ketuaId;
            $name = strtolower($d->dariUser?->name ?? '');
            $role = strtolower($d->dariUser?->roles->first()?->name ?? '');
            return str_contains($name, 'ketua') || str_contains($role, 'ketua');
        });
        $disposisiKetua = '-';
        if ($disposisiKetuaRecord) {
            $statusLabel = in_array($disposisiKetuaRecord->status, ['Setuju', 'Ditolak']) ? '[' . $disposisiKetuaRecord->status . ']' : '';
            $catatanText = $disposisiKetuaRecord->catatan ? ' - ' . $disposisiKetuaRecord->catatan : '';
            $disposisiKetua = trim($statusLabel . $catatanText) ?: ($disposisiKetuaRecord->status === 'Ditolak' ? 'Ditolak' : 'Setuju');
        }

        $disposisiBendaharaRecord = $korin->korinDisposisis->sortByDesc('tanggal_disposisi')->first(function($d) use ($bendaharaId) {
            if ($bendaharaId) return $d->dari_user_id == $bendaharaId;
            $name = strtolower($d->dariUser?->name ?? '');
            $role = strtolower($d->dariUser?->roles->first()?->name ?? '');
            return str_contains($name, 'bendahara') || str_contains($role, 'bendahara');
        });
        $disposisiBendahara = '-';
        if ($disposisiBendaharaRecord) {
            $statusLabel = in_array($disposisiBendaharaRecord->status, ['Setuju', 'Ditolak']) ? '[' . $disposisiBendaharaRecord->status . ']' : '';
            $catatanText = $disposisiBendaharaRecord->catatan ? ' - ' . $disposisiBendaharaRecord->catatan : '';
            $disposisiBendahara = trim($statusLabel . $catatanText) ?: ($disposisiBendaharaRecord->status === 'Ditolak' ? 'Ditolak' : 'Setuju');
        }

        $disposisiSekretarisRecord = $korin->korinDisposisis->sortByDesc('tanggal_disposisi')->first(function($d) use ($sekretarisId) {
            if ($sekretarisId) return $d->dari_user_id == $sekretarisId;
            $name = strtolower($d->dariUser?->name ?? '');
            $role = strtolower($d->dariUser?->roles->first()?->name ?? '');
            return str_contains($name, 'sekretaris') || str_contains($name, 'sekertaris') || str_contains($role, 'sekretaris') || str_contains($role, 'sekertaris');
        });
        $disposisiSekretaris = '-';
        if ($disposisiSekretarisRecord) {
            $statusLabel = in_array($disposisiSekretarisRecord->status, ['Setuju', 'Ditolak']) ? '[' . $disposisiSekretarisRecord->status . ']' : '';
            $catatanText = $disposisiSekretarisRecord->catatan ? ' - ' . $disposisiSekretarisRecord->catatan : '';
            $disposisiSekretaris = trim($statusLabel . $catatanText) ?: ($disposisiSekretarisRecord->status === 'Ditolak' ? 'Ditolak' : 'Setuju');
        }

        // Check if recipient includes "Pengurus"
        $hasTujuanPengurus = $korin->korinTujuans->contains(function($tujuan) {
            $name = strtolower($tujuan->unitTujuan->name ?? '');
            $code = strtolower($tujuan->unitTujuan->code ?? '');
            return str_contains($name, 'pengurus') || str_contains($code, 'pengurus') || str_contains($code, 'pgr');
        });

        $pdf = new \TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
        $pdf->SetCreator('KKUSB E-Arsip');
        $pdf->SetTitle('Print Korin');
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->SetMargins(20, 20, 20);
        $pdf->AddPage();

        $html = view('korins.pdf', compact('korin', 'disposisiKetua', 'disposisiBendahara', 'disposisiSekretaris', 'hasTujuanPengurus'))->render();

        $pdf->writeHTML($html, true, false, true, false, '');

        return response($pdf->Output('korin_' . $korin->nomor_surat . '.pdf', 'S'))
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="korin_' . $korin->nomor_surat . '.pdf"');
    }

    public function destroy(Korin $korin)
    {
        $korin->delete();
        return redirect()->route('korins.index')->with('success', 'Korin deleted successfully.');
    }
}
