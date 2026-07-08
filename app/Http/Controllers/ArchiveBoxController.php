<?php

namespace App\Http\Controllers;

use App\Models\ArchiveBox;
use App\Models\ArchiveRack;
use Illuminate\Http\Request;

class ArchiveBoxController extends Controller
{
    public function index(Request $request)
    {
        if (!auth()->user()->can('box.view')) {
            abort(403, 'Anda tidak memiliki hak akses untuk halaman ini.');
        }

        $query = ArchiveBox::with('archiveRack')->withCount('ordners');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
        }

        $boxes = $query->paginate(10);
        return view('boxes.index', compact('boxes'));
    }

    public function create()
    {
        if (!auth()->user()->can('box.create')) {
            abort(403, 'Anda tidak memiliki hak akses untuk halaman ini.');
        }

        $user = auth()->user();
        if ($user->hasRole('Super Admin')) {
            $units = \App\Models\Unit::all();
        } else {
            $units = \App\Models\Unit::where('id', $user->unit_id)->get();
        }
        $racks = ArchiveRack::all();
        return view('boxes.create', compact('racks', 'units'));
    }

    public function store(Request $request)
    {
        if (!auth()->user()->can('box.create')) {
            abort(403, 'Anda tidak memiliki hak akses untuk halaman ini.');
        }

        $request->validate([
            'unit_id' => 'required|exists:units,id',
            'name' => 'required|string|max:255',
            'archive_rack_id' => 'nullable|exists:archive_racks,id',
            'status' => 'required|string|max:50',
        ]);

        $unit = \App\Models\Unit::findOrFail($request->unit_id);
        $shortName = strtoupper($unit->short_name);

        $sequence = \App\Models\NumberingSequence::firstOrCreate(
            [
                'module' => 'BOX_' . $shortName,
                'year' => date('Y'),
            ],
            [
                'prefix' => 'BOX',
                'last_number' => 0,
            ]
        );

        $nextNumber = $sequence->last_number + 1;
        $sequence->update(['last_number' => $nextNumber]);

        $generatedCode = 'BOX-' . $shortName . '-' . sprintf('%03d', $nextNumber);

        $data = $request->all();
        $data['code'] = $generatedCode;

        ArchiveBox::create($data);

        return redirect()->route('boxes.index')->with('success', 'Box arsip berhasil dibuat dengan kode: ' . $generatedCode);
    }

    public function getNextCode(Request $request)
    {
        if (!auth()->user()->can('box.create')) {
            abort(403, 'Anda tidak memiliki hak akses untuk halaman ini.');
        }

        $request->validate([
            'unit_id' => 'required|exists:units,id',
        ]);

        $unit = \App\Models\Unit::findOrFail($request->unit_id);
        $shortName = strtoupper($unit->short_name);

        $sequence = \App\Models\NumberingSequence::where('module', 'BOX_' . $shortName)
            ->where('year', date('Y'))
            ->first();

        $nextNumber = $sequence ? $sequence->last_number + 1 : 1;
        $generatedCode = 'BOX-' . $shortName . '-' . sprintf('%03d', $nextNumber);

        return response()->json([
            'code' => $generatedCode,
        ]);
    }

    public function edit(ArchiveBox $box)
    {
        if (!auth()->user()->can('box.update')) {
            abort(403, 'Anda tidak memiliki hak akses untuk halaman ini.');
        }

        $user = auth()->user();
        if ($user->hasRole('Super Admin')) {
            $units = \App\Models\Unit::all();
        } else {
            $units = \App\Models\Unit::where('id', $user->unit_id)->get();
        }
        $racks = ArchiveRack::all();
        return view('boxes.edit', compact('box', 'racks', 'units'));
    }

    public function update(Request $request, ArchiveBox $box)
    {
        if (!auth()->user()->can('box.update')) {
            abort(403, 'Anda tidak memiliki hak akses untuk halaman ini.');
        }

        $request->validate([
            'unit_id' => 'required|exists:units,id',
            'name' => 'required|string|max:255',
            'archive_rack_id' => 'nullable|exists:archive_racks,id',
            'status' => 'required|string|max:50',
        ]);

        $box->update($request->only(['unit_id', 'name', 'archive_rack_id', 'status']));

        return redirect()->route('boxes.index')->with('success', 'Box arsip berhasil diperbarui.');
    }

    public function destroy(ArchiveBox $box)
    {
        if (!auth()->user()->can('box.delete')) {
            abort(403, 'Anda tidak memiliki hak akses untuk halaman ini.');
        }

        $box->delete();
        return redirect()->route('boxes.index')->with('success', 'Box arsip berhasil dihapus.');
    }

    public function show(ArchiveBox $box)
    {
        if (!auth()->user()->can('box.view')) {
            abort(403, 'Anda tidak memiliki hak akses untuk halaman ini.');
        }

        $box->load(['ordners' => function ($q) {
            $q->withCount(['archives' => function ($aq) {
                $aq->where('status', '29');
            }]);
        }, 'ordners.unit', 'ordners.category']);
        
        // Ambil ordner yang belum dimasukkan ke box mana pun dan satu unit dengan box ini untuk opsi Tambah Ordner
        $query = \App\Models\Ordner::whereNull('archive_box_id');
        if ($box->unit_id) {
            $query->where('unit_id', $box->unit_id);
        }
        $availableOrdners = $query->with(['unit', 'category'])->get();
        
        return view('boxes.show', compact('box', 'availableOrdners'));
    }

    public function addOrdner(Request $request, ArchiveBox $box)
    {
        if (!auth()->user()->can('box.update')) {
            abort(403, 'Anda tidak memiliki hak akses untuk halaman ini.');
        }

        $request->validate([
            'ordner_id' => 'required|exists:ordners,id',
        ]);

        $ordner = \App\Models\Ordner::findOrFail($request->ordner_id);
        $ordner->update([
            'archive_box_id' => $box->id,
        ]);

        return redirect()->route('boxes.show', $box->id)->with('success', 'Ordner ' . $ordner->code . ' berhasil ditambahkan ke Box.');
    }

    public function removeOrdner(ArchiveBox $box, \App\Models\Ordner $ordner)
    {
        if (!auth()->user()->can('box.update')) {
            abort(403, 'Anda tidak memiliki hak akses untuk halaman ini.');
        }

        $ordner->update([
            'archive_box_id' => null,
        ]);

        return redirect()->route('boxes.show', $box->id)->with('success', 'Ordner ' . $ordner->code . ' berhasil dikeluarkan dari Box.');
    }

    public function printLabel(ArchiveBox $box, Request $request)
    {
        if (!auth()->user()->can('box.view')) {
            abort(403, 'Anda tidak memiliki hak akses untuk halaman ini.');
        }

        $box->load(['unit']);

        $withArchives = $request->query('with_archives') == '1';
        $archives = [];
        if ($withArchives) {
            $archives = \App\Models\Archive::whereHas('ordner', function($q) use ($box) {
                $q->where('archive_box_id', $box->id);
            })->get();
        }

        $hexColor = $box->unit?->color ?? '#4f46e5';
        list($r, $g, $b) = $this->hexToRgb($hexColor);

        // Inisialisasi TCPDF dengan ukuran khusus: lebar 80mm, tinggi 260mm
        $pdf = new \TCPDF('P', 'mm', array(80, 260), true, 'UTF-8', false);
        $pdf->SetCreator('KKUSB E-Arsip');
        $pdf->SetTitle('Label Box - ' . $box->code);
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        
        // Atur margin menjadi nol
        $pdf->SetMargins(0, 0, 0);
        
        $pdf->SetAutoPageBreak(false, 0);
        
        $pdf->AddPage();

        // 1. Gambar Sidebar (x=0, y=0, w=16mm, h=260mm) dengan warna unit
        $pdf->SetFillColor($r, $g, $b);
        $pdf->Rect(0, 0, 16, 260, 'F');

        // 2. Tulis Nama Unit Kerja secara Vertikal di dalam Sidebar (Bottom-to-Top)
        $pdf->SetTextColor(255, 255, 255);
        $pdf->SetFont('helvetica', 'B', 20);
        
        $pdf->StartTransform();
        $pdf->Rotate(270, 8, 130);
        
        $unitName = strtoupper($box->unit?->short_name ?? 'UNIT');
        $pdf->SetXY(-130, 122); 
        $pdf->Cell(260, 16, $unitName, 0, 0, 'C', false, '', 0, false, 'T', 'M');
        $pdf->StopTransform();

        // 3. Render bagian kanan isi label menggunakan HTML
        $pdf->SetTextColor(0, 0, 0);
        
        // Bagian atas (Logo, Judul, Unit, plus daftar arsip)
        $htmlMain = view('boxes.pdf_main', compact('box', 'hexColor', 'withArchives', 'archives'))->render();
        $pdf->writeHTMLCell(64, 210, 16, 0, $htmlMain, 0, 0, false, true, 'C', true);

        // Bagian bawah (Kode Box)
        $htmlFooter = view('boxes.pdf_footer', compact('box', 'hexColor'))->render();
        $pdf->writeHTMLCell(64, 40, 16, 215, $htmlFooter, 0, 0, false, true, 'C', true);

        return response($pdf->Output('label_box_' . $box->id . '.pdf', 'S'))
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="label_box_' . $box->id . '.pdf"');
    }

    private function hexToRgb($hex) {
        $hex = str_replace('#', '', $hex);
        if (strlen($hex) == 3) {
            $r = hexdec(substr($hex, 0, 1) . substr($hex, 0, 1));
            $g = hexdec(substr($hex, 1, 1) . substr($hex, 1, 1));
            $b = hexdec(substr($hex, 2, 1) . substr($hex, 2, 1));
        } else {
            $r = hexdec(substr($hex, 0, 2));
            $g = hexdec(substr($hex, 2, 2));
            $b = hexdec(substr($hex, 4, 2));
        }
        return [$r, $g, $b];
    }
}
