<?php

namespace App\Http\Controllers;

use App\Models\Archive;
use App\Models\Category;
use App\Models\DocumentType;
use App\Models\Unit;
use App\Models\User;
use App\Models\ArchiveFile;
use App\Models\ArchiveVersion;
use App\Models\ArchiveApproval;
use App\Models\ArchivePermission;
use App\Models\Ordner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ArchiveController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Archive::with(['category', 'documentType', 'unit', 'uploader', 'pic', 'ordner', 'archiveFiles']);

        // Limit to own unit if not Super Admin
        if (!$user->hasRole('Super Admin')) {
            $query->where('unit_id', $user->unit_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('unit_id') && $user->hasRole('Super Admin')) {
            $query->where('unit_id', $request->unit_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('ordner_id')) {
            $query->where('ordner_id', $request->ordner_id);
        }

        $archives = $query->paginate(10);
        
        if ($user->hasRole('Super Admin')) {
            $categories = Category::all();
            $units = Unit::all();
            $ordners = Ordner::all();
        } else {
            $categories = Category::where('unit_id', $user->unit_id)->get();
            $units = Unit::where('id', $user->unit_id)->get();
            $ordners = Ordner::where('unit_id', $user->unit_id)->get();
        }

        return view('archives.index', compact('archives', 'categories', 'units', 'ordners'));
    }

    public function pendingApprovals(Request $request)
    {
        $user = Auth::user();
        
        // Find units where this user is the configured head
        $managedUnitIds = \App\Models\Unit::where('kepala_unit_id', $user->id)->pluck('id')->toArray();
        
        // Only Super Admin, Admin, Kepala Unit, or explicitly set Unit Heads can access
        $isAuthorized = $user->hasAnyRole(['Super Admin', 'Admin', 'Kepala Unit']) || !empty($managedUnitIds);
        
        if (!$isAuthorized) {
            abort(403, 'Anda tidak memiliki hak akses untuk halaman ini.');
        }

        $query = Archive::with(['category', 'documentType', 'unit', 'uploader', 'pic', 'ordner'])
                        ->where('status', '19');

        if (!$user->hasAnyRole(['Super Admin', 'Admin'])) {
            if (!empty($managedUnitIds)) {
                $query->whereIn('unit_id', $managedUnitIds);
            } else {
                $query->where('unit_id', $user->unit_id);
            }
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        $archives = $query->paginate(10);
        return view('archives.approvals', compact('archives'));
    }

    public function create()
    {
        $user = auth()->user();
        if ($user->hasRole('Super Admin')) {
            $categories = Category::all();
            $units = Unit::all();
            $ordners = Ordner::all();
        } else {
            $categories = Category::where('unit_id', $user->unit_id)->get();
            $units = Unit::where('id', $user->unit_id)->get();
            $ordners = Ordner::where('unit_id', $user->unit_id)->get();
        }
        $documentTypes = DocumentType::all();
        $users = User::all();
        return view('archives.create', compact('categories', 'documentTypes', 'units', 'users', 'ordners'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'unit_id' => 'required|exists:units,id',
            'shelf_code' => 'nullable|string|max:255',
            'ordner_id' => 'required|exists:ordners,id',
            'items' => 'required|array|min:1',
            'items.*.code' => 'required|string|unique:archives,code|max:255',
            'items.*.title' => 'required|string|max:255',
            'items.*.file' => 'required|file|max:20480', // 20MB max
        ], [
            'items.*.code.unique' => 'Kode arsip sudah ada.',
            'items.*.code.required' => 'Kode arsip wajib diisi.',
            'items.*.title.required' => 'Judul/nama dokumen wajib diisi.',
            'items.*.file.required' => 'Berkas dokumen wajib diunggah.',
        ]);

        DB::transaction(function () use ($request) {
            $firstDocType = \App\Models\DocumentType::firstOrCreate(
                ['name' => 'Umum'],
                ['description' => 'Kategori umum dokumen arsip']
            );

            foreach ($request->input('items') as $index => $itemData) {
                $file = $request->file("items.{$index}.file");
                
                $archive = Archive::create([
                    'code' => $itemData['code'],
                    'title' => $itemData['title'],
                    'description' => null,
                    'category_id' => $request->category_id,
                    'document_type_id' => $firstDocType->id,
                    'unit_id' => $request->unit_id,
                    'uploaded_by' => Auth::id(),
                    'pic_id' => null,
                    'status' => '12', // defaults to draft (12)
                    'shelf_code' => $request->shelf_code,
                    'ordner_id' => $request->ordner_id,
                    'qr_code' => '', // Will be updated below
                ]);

                // Update QR code using the created ID
                $archive->update([
                    'qr_code' => route('archives.show', $archive->id)
                ]);

                if ($file) {
                    $path = $file->store('archives/' . $archive->uuid, 'public');
                    $checksum = hash_file('sha256', $file->getRealPath());

                    $archiveFile = ArchiveFile::create([
                        'archive_id' => $archive->id,
                        'original_name' => $file->getClientOriginalName(),
                        'file_path' => $path,
                        'extension' => $file->getClientOriginalExtension(),
                        'mime_type' => $file->getClientMimeType(),
                        'file_size' => $file->getSize(),
                        'checksum_sha256' => $checksum,
                        'uploaded_by' => Auth::id(),
                    ]);

                    ArchiveVersion::create([
                        'archive_id' => $archive->id,
                        'archive_file_id' => $archiveFile->id,
                        'version' => 'V1',
                        'notes' => 'Original Upload',
                        'created_by' => Auth::id(),
                    ]);
                }
            }
        });

        return redirect()->route('archives.index')->with('success', 'Arsip digital berhasil diunggah dan diajukan untuk persetujuan.');
    }
    public function edit(Archive $archive)
    {
        $user = auth()->user();
        
        // Authorization check: User must be Super Admin, or belong to the archive's unit
        if (!$user->hasRole('Super Admin') && $user->unit_id !== $archive->unit_id) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengedit arsip ini.');
        }

        if ($user->hasRole('Super Admin')) {
            $categories = Category::all();
            $units = Unit::all();
            $ordners = Ordner::all();
        } else {
            $categories = Category::where('unit_id', $user->unit_id)->get();
            $units = Unit::where('id', $user->unit_id)->get();
            $ordners = Ordner::where('unit_id', $user->unit_id)->get();
        }
        $documentTypes = DocumentType::all();
        
        return view('archives.edit', compact('archive', 'categories', 'documentTypes', 'units', 'ordners'));
    }

    public function update(Request $request, Archive $archive)
    {
        $user = auth()->user();
        
        // Authorization check
        if (!$user->hasRole('Super Admin') && $user->unit_id !== $archive->unit_id) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengedit arsip ini.');
        }

        $request->validate([
            'code' => 'required|string|max:255|unique:archives,code,' . $archive->id,
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'unit_id' => 'required|exists:units,id',
            'shelf_code' => 'nullable|string|max:255',
            'ordner_id' => 'required|exists:ordners,id',
            'file' => 'nullable|file|max:20480',
        ], [
            'code.unique' => 'Kode arsip sudah digunakan.',
            'code.required' => 'Kode arsip wajib diisi.',
            'title.required' => 'Judul arsip wajib diisi.',
            'file.max' => 'Ukuran file tidak boleh lebih dari 20MB.',
        ]);

        DB::transaction(function () use ($request, $archive) {
            $archive->update([
                'code' => $request->code,
                'title' => $request->title,
                'description' => $request->description,
                'category_id' => $request->category_id,
                'unit_id' => $request->unit_id,
                'shelf_code' => $request->shelf_code,
                'ordner_id' => $request->ordner_id,
            ]);

            if ($request->hasFile('file')) {
                $lastVersion = \App\Models\ArchiveVersion::where('archive_id', $archive->id)->latest()->first();
                $nextVersionNumber = $lastVersion ? ((int) str_replace('V', '', $lastVersion->version)) + 1 : 1;
                $versionName = 'V' . $nextVersionNumber;

                $file = $request->file('file');
                $path = $file->store('archives/' . $archive->uuid, 'public');
                $checksum = hash_file('sha256', $file->getRealPath());

                $archiveFile = \App\Models\ArchiveFile::create([
                    'archive_id' => $archive->id,
                    'original_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                    'extension' => $file->getClientOriginalExtension(),
                    'mime_type' => $file->getClientMimeType(),
                    'file_size' => $file->getSize(),
                    'checksum_sha256' => $checksum,
                    'uploaded_by' => auth()->id(),
                ]);

                \App\Models\ArchiveVersion::create([
                    'archive_id' => $archive->id,
                    'archive_file_id' => $archiveFile->id,
                    'version' => $versionName,
                    'notes' => 'Diperbarui melalui form edit',
                    'created_by' => auth()->id(),
                ]);
            }
        });

        return redirect()->route('archives.index')->with('success', 'Arsip berhasil diperbarui.');
    }

    public function show(Archive $archive)
    {
        $archive->load(['category', 'documentType', 'unit', 'uploader', 'pic', 'ordner', 'archiveFiles.archiveVersions', 'archiveApprovals.approver', 'archivePermissions']);
        $users = User::all();
        $units = Unit::all();
        return view('archives.show', compact('archive', 'users', 'units'));
    }

    public function addVersion(Request $request, Archive $archive)
    {
        $request->validate([
            'file' => 'required|file|max:20480',
            'notes' => 'required|string',
        ]);

        DB::transaction(function () use ($request, $archive) {
            $lastVersion = ArchiveVersion::where('archive_id', $archive->id)->latest()->first();
            $nextVersionNumber = $lastVersion ? ((int) str_replace('V', '', $lastVersion->version)) + 1 : 1;
            $versionName = 'V' . $nextVersionNumber;

            $file = $request->file('file');
            $path = $file->store('archives/' . $archive->uuid, 'public');
            $checksum = hash_file('sha256', $file->getRealPath());

            $archiveFile = ArchiveFile::create([
                'archive_id' => $archive->id,
                'original_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'extension' => $file->getClientOriginalExtension(),
                'mime_type' => $file->getClientMimeType(),
                'file_size' => $file->getSize(),
                'checksum_sha256' => $checksum,
                'uploaded_by' => Auth::id(),
            ]);

            ArchiveVersion::create([
                'archive_id' => $archive->id,
                'archive_file_id' => $archiveFile->id,
                'version' => $versionName,
                'notes' => $request->notes,
                'created_by' => Auth::id(),
            ]);
        });

        return redirect()->route('archives.show', $archive->id)->with('success', 'New archive version uploaded.');
    }

    public function submitApproval(Request $request, Archive $archive)
    {
        $archive->update(['status' => '19']);
        return redirect()->route('archives.show', $archive->id)->with('success', 'Arsip berhasil diajukan untuk persetujuan.');
    }

    public function storeApproval(Request $request, Archive $archive)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
            'note' => 'nullable|string',
        ]);

        $user = Auth::user();
        
        if (!$archive->relationLoaded('unit')) {
            $archive->load('unit');
        }

        $isAuthorized = $user->hasAnyRole(['Super Admin', 'Admin']) || 
                        ($archive->unit && $archive->unit->kepala_unit_id === $user->id) ||
                        ($user->hasRole('Kepala Unit') && $user->unit_id === $archive->unit_id);

        if (!$isAuthorized) {
            abort(403, 'Anda tidak memiliki wewenang untuk menyetujui arsip unit ini.');
        }

        DB::transaction(function () use ($request, $archive) {
            $mappedStatus = $request->status === 'approved' ? '29' : '30';
            
            $archive->update([
                'status' => $mappedStatus,
            ]);

            ArchiveApproval::create([
                'archive_id' => $archive->id,
                'approver_id' => Auth::id(),
                'status' => $request->status,
                'note' => $request->note,
                'approved_at' => now(),
            ]);
        });

        $message = $request->status === 'approved' ? 'Arsip berhasil disetujui.' : 'Arsip telah ditolak.';
        return redirect()->route('archives.show', $archive->id)->with('success', $message);
    }

    public function storePermission(Request $request, Archive $archive)
    {
        $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'unit_id' => 'nullable|exists:units,id',
            'can_view' => 'boolean',
            'can_download' => 'boolean',
            'can_print' => 'boolean',
        ]);

        ArchivePermission::updateOrCreate(
            [
                'archive_id' => $archive->id,
                'user_id' => $request->user_id,
                'unit_id' => $request->unit_id,
            ],
            [
                'can_view' => $request->boolean('can_view'),
                'can_download' => $request->boolean('can_download'),
                'can_print' => $request->boolean('can_print'),
            ]
        );

        return redirect()->route('archives.show', $archive->id)->with('success', 'Archive permissions updated.');
    }

    public function destroy(Archive $archive)
    {
        $archive->delete();
        return redirect()->route('archives.index')->with('success', 'Archive moved to trash (soft deleted).');
    }
}
