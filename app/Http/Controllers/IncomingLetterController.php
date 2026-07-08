<?php

namespace App\Http\Controllers;

use App\Models\IncomingLetter;
use App\Models\Pengirim;
use App\Models\LetterAttachment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class IncomingLetterController extends Controller
{
    public function index(Request $request)
    {
        $query = IncomingLetter::with(['pengirim', 'letterAttachments']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('no_surat', 'like', "%{$search}%")
                  ->orWhere('tentang', 'like', "%{$search}%");
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        $letters = $query->latest('tanggal')->paginate(10);
        return view('incoming_letters.index', compact('letters'));
    }

    public function create()
    {
        $senders = Pengirim::all();
        return view('incoming_letters.create', compact('senders'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'no_surat' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'pengirim_id' => 'required|exists:pengirims,id',
            'referensi' => 'nullable|string|max:255',
            'tentang' => 'required|string',
            'status' => 'required|in:baru,diproses,selesai',
            'disposisi' => 'nullable|string',
            'attachment' => 'nullable|file|max:10240', // 10MB max
        ]);

        DB::transaction(function () use ($request) {
            $letter = IncomingLetter::create($request->only([
                'no_surat', 'tanggal', 'pengirim_id', 'referensi', 'tentang', 'status', 'disposisi'
            ]));

            if ($request->hasFile('attachment')) {
                $file = $request->file('attachment');
                $path = $file->store('attachments/incoming', 'public');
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

        return redirect()->route('incoming-letters.index')->with('success', 'Incoming letter recorded successfully.');
    }

    public function edit(IncomingLetter $incomingLetter)
    {
        $senders = Pengirim::all();
        return view('incoming_letters.edit', compact('incomingLetter', 'senders'));
    }

    public function update(Request $request, IncomingLetter $incomingLetter)
    {
        $request->validate([
            'no_surat' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'pengirim_id' => 'required|exists:pengirims,id',
            'referensi' => 'nullable|string|max:255',
            'tentang' => 'required|string',
            'status' => 'required|in:baru,diproses,selesai',
            'disposisi' => 'nullable|string',
            'attachment' => 'nullable|file|max:10240',
        ]);

        DB::transaction(function () use ($request, $incomingLetter) {
            $incomingLetter->update($request->only([
                'no_surat', 'tanggal', 'pengirim_id', 'referensi', 'tentang', 'status', 'disposisi'
            ]));

            if ($request->hasFile('attachment')) {
                // Delete old attachment if any
                $oldAttachment = $incomingLetter->letterAttachments()->first();
                if ($oldAttachment) {
                    Storage::disk('public')->delete($oldAttachment->file_path);
                    $oldAttachment->delete();
                }

                $file = $request->file('attachment');
                $path = $file->store('attachments/incoming', 'public');
                $checksum = hash_file('sha256', $file->getRealPath());

                $incomingLetter->letterAttachments()->create([
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                    'file_size' => $file->getSize(),
                    'mime_type' => $file->getClientMimeType(),
                    'checksum_sha256' => $checksum,
                    'uploaded_by' => Auth::id(),
                ]);
            }
        });

        return redirect()->route('incoming-letters.index')->with('success', 'Incoming letter updated successfully.');
    }

    public function destroy(IncomingLetter $incomingLetter)
    {
        DB::transaction(function () use ($incomingLetter) {
            // Delete attachments physically or keep because of soft delete?
            // The requirement says soft deletes for incoming letters. We keep attachments in storage.
            $incomingLetter->delete();
        });

        return redirect()->route('incoming-letters.index')->with('success', 'Incoming letter deleted successfully.');
    }
}
