<?php

namespace App\Http\Controllers;

use App\Models\OutgoingLetter;
use App\Models\Unit;
use App\Models\DocumentType;
use App\Models\NumberingSequence;
use App\Models\LetterAttachment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class OutgoingLetterController extends Controller
{
    public function index(Request $request)
    {
        $query = OutgoingLetter::with(['unit', 'documentType', 'letterAttachments']);

        $user = auth()->user();
        if (!$user->hasRole('Super Admin')) {
            $query->where('unit_id', $user->unit_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nomor_surat', 'like', "%{$search}%")
                  ->orWhere('perihal', 'like', "%{$search}%")
                  ->orWhere('kepada', 'like', "%{$search}%");
            });
        }

        $letters = $query->latest()->paginate(10);
        return view('outgoing_letters.index', compact('letters'));
    }

    public function create()
    {
        $user = auth()->user();
        if ($user->hasRole('Super Admin')) {
            $units = Unit::all();
        } else {
            $units = Unit::where('id', $user->unit_id)->get();
        }
        if ($user->hasRole('Super Admin')) {
            $documentTypes = DocumentType::all();
        } else {
            $documentTypes = DocumentType::where('unit_id', $user->unit_id)->orWhereNull('unit_id')->get();
        }
        
        // Ambil surat keluar terakhir untuk diperiksa apakah sudah mengunggah berkas
        $lastLetter = OutgoingLetter::withCount('letterAttachments')->latest('id')->first();
        $previousLetterNumber = null;
        
        if ($lastLetter && $lastLetter->letter_attachments_count === 0) {
            $previousLetterNumber = $lastLetter->nomor_surat;
        }

        // Calculate next sequence number for current year to preview
        $currentYear = date('Y');
        $lastLetterNumber = OutgoingLetter::whereYear('tanggal', $currentYear)
            ->get(['nomor_surat'])
            ->map(function($letter) {
                $parts = explode('.', $letter->nomor_surat);
                return is_numeric($parts[0]) ? (int)$parts[0] : 0;
            })
            ->max();

        $nextNumber = $lastLetterNumber ? $lastLetterNumber + 1 : 1;
        $nextNumberFormatted = sprintf('%03d', $nextNumber);

        return view('outgoing_letters.create', compact('units', 'documentTypes', 'previousLetterNumber', 'nextNumberFormatted'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'tanggal_pengiriman' => 'nullable|date',
            'tanggal_penerimaan' => 'nullable|date',
            'unit_id' => 'required|exists:units,id',
            'document_type_id' => 'required|exists:document_types,id',
            'kepada' => 'required|string|max:255',
            'perihal' => 'required|string|max:255',
            'referensi' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
            'attachment' => 'nullable|file|max:10240',
        ]);

        DB::transaction(function () use ($request) {
            $unit = Unit::findOrFail($request->unit_id);
            $documentType = DocumentType::findOrFail($request->document_type_id);

            // Generate Outgoing Letter Number
            $date = new \DateTime($request->tanggal);
            $year = $date->format('Y');
            $month = (int)$date->format('m');
            $romanMonth = $this->getRomanNumeral($month);

            // Get max number from the database for the given year
            $lastLetterNumber = OutgoingLetter::whereYear('tanggal', $year)
                ->get(['nomor_surat'])
                ->map(function($letter) {
                    $parts = explode('.', $letter->nomor_surat);
                    return is_numeric($parts[0]) ? (int)$parts[0] : 0;
                })
                ->max();

            $nextNumber = $lastLetterNumber ? $lastLetterNumber + 1 : 1;

            $monthStr = sprintf('%02d', $month);
            $nomorSurat = sprintf('%03d', $nextNumber) . '.' . $unit->code . '/' . ($documentType->code ?? 'GEN') . '/' . $monthStr . '.' . $year;

            $letter = OutgoingLetter::create([
                'tanggal' => $request->tanggal,
                'tanggal_pengiriman' => $request->tanggal_pengiriman,
                'tanggal_penerimaan' => $request->tanggal_penerimaan,
                'nomor_surat' => $nomorSurat,
                'unit_id' => $request->unit_id,
                'document_type_id' => $request->document_type_id,
                'kepada' => $request->kepada,
                'perihal' => $request->perihal,
                'referensi' => $request->referensi,
                'keterangan' => $request->keterangan,
            ]);

            if ($request->hasFile('attachment')) {
                $file = $request->file('attachment');
                $path = $file->store('attachments/outgoing', 'public');
                $checksum = hash_file('sha256', $file->getRealPath());

                $letter->letterAttachments()->create([
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                    'file_size' => $file->getSize(),
                    'mime_type' => $file->getClientMimeType(),
                    'checksum_sha256' => $checksum,
                    'uploaded_by' => Auth::id(),
                ]);
            }
        });

        return redirect()->route('outgoing-letters.index')->with('success', 'Outgoing letter created successfully.');
    }

    public function edit(OutgoingLetter $outgoingLetter)
    {
        $user = auth()->user();
        if ($user->hasRole('Super Admin')) {
            $units = Unit::all();
        } else {
            $units = Unit::where('id', $user->unit_id)->get();
        }
        if ($user->hasRole('Super Admin')) {
            $documentTypes = DocumentType::all();
        } else {
            $documentTypes = DocumentType::where('unit_id', $user->unit_id)->orWhereNull('unit_id')->get();
        }
        return view('outgoing_letters.edit', compact('outgoingLetter', 'units', 'documentTypes'));
    }

    public function update(Request $request, OutgoingLetter $outgoingLetter)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'tanggal_pengiriman' => 'nullable|date',
            'tanggal_penerimaan' => 'nullable|date',
            'unit_id' => 'required|exists:units,id',
            'document_type_id' => 'required|exists:document_types,id',
            'kepada' => 'required|string|max:255',
            'perihal' => 'required|string|max:255',
            'referensi' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
            'attachment' => 'nullable|file|max:10240',
        ]);

        DB::transaction(function () use ($request, $outgoingLetter) {
            // Update fields except number
            $outgoingLetter->update($request->only([
                'tanggal', 'tanggal_pengiriman', 'tanggal_penerimaan', 'unit_id', 'document_type_id', 'kepada', 'perihal', 'referensi', 'keterangan'
            ]));

            if ($request->hasFile('attachment')) {
                // Delete old attachment if any
                $oldAttachment = $outgoingLetter->letterAttachments()->first();
                if ($oldAttachment) {
                    Storage::disk('public')->delete($oldAttachment->file_path);
                    $oldAttachment->delete();
                }

                $file = $request->file('attachment');
                $path = $file->store('attachments/outgoing', 'public');
                $checksum = hash_file('sha256', $file->getRealPath());

                $outgoingLetter->letterAttachments()->create([
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                    'file_size' => $file->getSize(),
                    'mime_type' => $file->getClientMimeType(),
                    'checksum_sha256' => $checksum,
                    'uploaded_by' => Auth::id(),
                ]);
            }
        });

        return redirect()->route('outgoing-letters.index')->with('success', 'Outgoing letter updated successfully.');
    }

    public function destroy(OutgoingLetter $outgoingLetter)
    {
        $outgoingLetter->delete();
        return redirect()->route('outgoing-letters.index')->with('success', 'Outgoing letter deleted successfully.');
    }

    private function getRomanNumeral($month)
    {
        $romans = [
            1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI',
            7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII'
        ];
        return $romans[$month] ?? '';
    }
}
