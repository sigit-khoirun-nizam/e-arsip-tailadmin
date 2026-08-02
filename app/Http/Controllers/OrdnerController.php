<?php

namespace App\Http\Controllers;

use App\Models\Ordner;
use App\Models\Unit;
use App\Models\Category;
use App\Models\ArchiveBox;
use Illuminate\Http\Request;

class OrdnerController extends Controller
{
    public function index(Request $request)
    {
        $query = Ordner::with(['unit', 'category', 'archiveBox'])
            ->withCount(['archives' => function ($q) {
                $q->where('status', '29');
            }]);

        // Saring berdasarkan unit kerja masing-masing, kecuali Super Admin
        if (!auth()->user()->hasRole('Super Admin')) {
            $query->where('unit_id', auth()->user()->unit_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('period', 'like', "%{$search}%");
            });
        }

        $ordners = $query->paginate(10);
        $boxes = ArchiveBox::all();
        return view('ordners.index', compact('ordners', 'boxes'));
    }

    public function create()
    {
        $user = auth()->user();
        if ($user->hasRole('Super Admin')) {
            $units = Unit::all();
            $categories = Category::all();
        } else {
            $units = Unit::where('id', $user->unit_id)->get();
            $categories = Category::where('unit_id', $user->unit_id)->get();
        }
        $boxes = ArchiveBox::all();
        return view('ordners.create', compact('units', 'categories', 'boxes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'unit_id' => 'required|exists:units,id',
            'category_id' => 'required|exists:categories,id',
            'period' => 'required|string|max:50',
            'archive_box_id' => 'nullable|exists:archive_boxes,id',
            'status' => 'required|string|max:50',
            'retention_expires_at' => 'nullable|date',
        ]);

        $category = Category::findOrFail($request->category_id);
        $categoryCode = $category->code;
        $year = preg_match('/^\d{4}$/', $request->period) ? (int)$request->period : date('Y');

        $lastOrdner = Ordner::where('category_id', $category->id)
            ->where('period', $request->period)
            ->get(['code'])
            ->map(function($ordner) {
                $parts = explode('/', $ordner->code);
                return isset($parts[1]) && is_numeric($parts[1]) ? (int)$parts[1] : 0;
            })
            ->max();

        $nextNumber = $lastOrdner ? $lastOrdner + 1 : 1;

        $generatedCode = $categoryCode . '/' . sprintf('%03d', $nextNumber) . '/' . $request->period;

        $data = $request->all();
        $data['code'] = $generatedCode;

        Ordner::create($data);

        return redirect()->route('ordners.index')->with('success', 'Ordner berhasil dibuat dengan kode: ' . $generatedCode);
    }

    public function getNextCode(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'period' => 'required|string',
        ]);

        $category = Category::findOrFail($request->category_id);
        $categoryCode = $category->code;
        $year = preg_match('/^\d{4}$/', $request->period) ? (int)$request->period : date('Y');

        $lastOrdner = Ordner::where('category_id', $category->id)
            ->where('period', $request->period)
            ->get(['code'])
            ->map(function($ordner) {
                $parts = explode('/', $ordner->code);
                return isset($parts[1]) && is_numeric($parts[1]) ? (int)$parts[1] : 0;
            })
            ->max();

        $nextNumber = $lastOrdner ? $lastOrdner + 1 : 1;
        $generatedCode = $categoryCode . '/' . sprintf('%03d', $nextNumber) . '/' . $request->period;

        return response()->json([
            'code' => $generatedCode,
        ]);
    }

    public function edit(Ordner $ordner)
    {
        $user = auth()->user();
        if ($user->hasRole('Super Admin')) {
            $units = Unit::all();
            $categories = Category::all();
        } else {
            $units = Unit::where('id', $user->unit_id)->get();
            $categories = Category::where('unit_id', $user->unit_id)->get();
        }
        $boxes = ArchiveBox::all();
        return view('ordners.edit', compact('ordner', 'units', 'categories', 'boxes'));
    }

    public function update(Request $request, Ordner $ordner)
    {
        $request->validate([
            'code' => 'required|string|max:50|unique:ordners,code,' . $ordner->id,
            'unit_id' => 'required|exists:units,id',
            'category_id' => 'required|exists:categories,id',
            'period' => 'required|string|max:50',
            'archive_box_id' => 'nullable|exists:archive_boxes,id',
            'status' => 'required|string|max:50',
            'retention_expires_at' => 'nullable|date',
        ]);

        $ordner->update($request->all());

        return redirect()->route('ordners.index')->with('success', 'Ordner berhasil diperbarui.');
    }

    public function destroy(Ordner $ordner)
    {
        $ordner->delete();
        return redirect()->route('ordners.index')->with('success', 'Ordner berhasil dihapus.');
    }

    public function moveBox(Request $request, Ordner $ordner)
    {
        $request->validate([
            'archive_box_id' => 'required|exists:archive_boxes,id',
        ]);

        $ordner->update([
            'archive_box_id' => $request->archive_box_id,
        ]);

        return redirect()->route('ordners.index')->with('success', 'Ordner ' . $ordner->code . ' berhasil dipindahkan ke box baru.');
    }

    public function show(Ordner $ordner)
    {
        $ordner->load(['unit', 'category', 'archiveBox', 'archives' => function ($q) {
            $q->where('status', '29');
        }]);
        return view('ordners.show', compact('ordner'));
    }

    public function printLabel(Ordner $ordner)
    {
        $ordner->load(['unit', 'category']);

        $hexColor = $ordner->unit?->color ?? '#10b981';
        list($r, $g, $b) = $this->hexToRgb($hexColor);

        // Inisialisasi TCPDF dengan ukuran khusus: lebar 80mm, tinggi 260mm
        $pdf = new \TCPDF('P', 'mm', array(80, 260), true, 'UTF-8', false);
        $pdf->SetCreator('KKUSB E-Arsip');
        $pdf->SetTitle('Label Ordner - ' . $ordner->code);
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        
        // Atur margin menjadi nol
        $pdf->SetMargins(0, 0, 0);
        $pdf->SetAutoPageBreak(false, 0);
        $pdf->AddPage();

        // 1. Gambar Sidebar (x=0, y=0, w=16mm, h=260mm) dengan warna unit
        $pdf->SetFillColor($r, $g, $b);
        $pdf->Rect(0, 0, 16, 260, 'F');

        // 2. Tulis Nama Unit Kerja secara Vertikal di dalam Sidebar Hijau (Bottom-to-Top)
        $pdf->SetTextColor(255, 255, 255);
        $pdf->SetFont('helvetica', 'B', 20);
        
        $pdf->StartTransform();
        // Rotasi 270 derajat (membaca dari bawah ke atas) dengan pusat rotasi x=8, y=130
        $pdf->Rotate(270, 8, 130);
        
        $unitName = strtoupper($ordner->unit?->short_name ?? 'UNIT');
        // Letakkan cell di tengah tinggi halaman (lebar cell = 260mm) agar teks secara vertikal & horisontal pas di tengah
        $pdf->SetXY(-130, 122); 
        $pdf->Cell(260, 16, $unitName, 0, 0, 'C', false, '', 0, false, 'T', 'M');
        $pdf->StopTransform();

        // 3. Render bagian kanan isi label menggunakan HTML
        $pdf->SetTextColor(0, 0, 0);
        
        // Bagian atas (Logo, Kategori, Periode)
        $htmlMain = view('ordners.pdf_main', compact('ordner', 'hexColor'))->render();
        $pdf->writeHTMLCell(64, 200, 16, 0, $htmlMain, 0, 0, false, true, 'C', true);

        // Bagian bawah (Kode Ordner diletakkan di posisi y=215 agar selalu berada di paling bawah)
        $htmlFooter = view('ordners.pdf_footer', compact('ordner', 'hexColor'))->render();
        $pdf->writeHTMLCell(64, 40, 16, 215, $htmlFooter, 0, 0, false, true, 'C', true);

        return response($pdf->Output('label_ordner_' . $ordner->id . '.pdf', 'S'))
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="label_ordner_' . $ordner->id . '.pdf"');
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
