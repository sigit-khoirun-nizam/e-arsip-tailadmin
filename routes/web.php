<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DocumentTypeController;
use App\Http\Controllers\PengirimController;
use App\Http\Controllers\SystemSettingController;
use App\Http\Controllers\IncomingLetterController;
use App\Http\Controllers\OutgoingLetterController;
use App\Http\Controllers\KorinController;
use App\Http\Controllers\ArchiveController;
use App\Http\Controllers\ArchiveLoanController;
use App\Http\Controllers\RetentionController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\ImportExportController;
use App\Http\Controllers\ProfileController;

// Authentication routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Authenticated routes
Route::middleware('auth')->group(function () {
    
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Users
    Route::resource('users', UserController::class);
    Route::resource('roles', \App\Http\Controllers\RoleController::class);

    // Units
    Route::resource('units', UnitController::class);

    // Categories
    Route::resource('categories', CategoryController::class);

    // Document Types
    Route::resource('document-types', DocumentTypeController::class);

    // Senders (Pengirim)
    Route::resource('pengirims', PengirimController::class);

    // Racks (Rak Arsip)
    Route::post('racks/{rack}/add-box', [App\Http\Controllers\ArchiveRackController::class, 'addBox'])->name('racks.add-box');
    Route::post('racks/{rack}/remove-box/{box}', [App\Http\Controllers\ArchiveRackController::class, 'removeBox'])->name('racks.remove-box');
    Route::resource('racks', App\Http\Controllers\ArchiveRackController::class);

    // Boxes (Box Arsip)
    Route::get('boxes/next-code', [App\Http\Controllers\ArchiveBoxController::class, 'getNextCode'])->name('boxes.next-code');
    Route::post('boxes/{box}/add-ordner', [App\Http\Controllers\ArchiveBoxController::class, 'addOrdner'])->name('boxes.add-ordner');
    Route::post('boxes/{box}/remove-ordner/{ordner}', [App\Http\Controllers\ArchiveBoxController::class, 'removeOrdner'])->name('boxes.remove-ordner');
    Route::get('boxes/{box}/print', [App\Http\Controllers\ArchiveBoxController::class, 'printLabel'])->name('boxes.print');
    Route::resource('boxes', App\Http\Controllers\ArchiveBoxController::class);

    // Ordners (Ordner)
    Route::get('ordners/next-code', [App\Http\Controllers\OrdnerController::class, 'getNextCode'])->name('ordners.next-code');
    Route::post('ordners/{ordner}/move-box', [App\Http\Controllers\OrdnerController::class, 'moveBox'])->name('ordners.move-box');
    Route::get('ordners/{ordner}/print', [App\Http\Controllers\OrdnerController::class, 'printLabel'])->name('ordners.print');
    Route::resource('ordners', App\Http\Controllers\OrdnerController::class);

    // Settings
    Route::get('settings', [SystemSettingController::class, 'index'])->name('settings.index');
    Route::post('settings', [SystemSettingController::class, 'update'])->name('settings.update');

    // Incoming Letters
    Route::resource('incoming-letters', IncomingLetterController::class);

    // Outgoing Letters
    Route::resource('outgoing-letters', OutgoingLetterController::class);

    // Korin (Korespondensi Internal)
    Route::get('korins/{korin}/pdf', [KorinController::class, 'downloadPdf'])->name('korins.pdf');
    Route::resource('korins', KorinController::class);
    Route::post('korins/{korin}/review', [KorinController::class, 'review'])->name('korins.review');
    Route::post('korins/{korin}/approve', [KorinController::class, 'approve'])->name('korins.approve');
    Route::post('korins/{korin}/disposisi', [KorinController::class, 'storeDisposisi'])->name('korins.disposisi');

    // Archives
    Route::get('archives/pending-approvals', [ArchiveController::class, 'pendingApprovals'])->name('archives.pending-approvals');
    Route::resource('archives', ArchiveController::class);
    Route::post('archives/{archive}/version', [ArchiveController::class, 'addVersion'])->name('archives.add-version');
    Route::post('archives/{archive}/submit-approval', [ArchiveController::class, 'submitApproval'])->name('archives.submit-approval');
    Route::post('archives/{archive}/approve', [ArchiveController::class, 'storeApproval'])->name('archives.approve');
    Route::post('archives/{archive}/permission', [ArchiveController::class, 'storePermission'])->name('archives.permission');

    // Archive Loans
    Route::get('loans', [ArchiveLoanController::class, 'index'])->name('loans.index');
    Route::post('loans', [ArchiveLoanController::class, 'store'])->name('loans.store');
    Route::post('loans/{archiveLoan}/approve', [ArchiveLoanController::class, 'approve'])->name('loans.approve');
    Route::post('loans/{archiveLoan}/return', [ArchiveLoanController::class, 'returnArchive'])->name('loans.return');

    // Retention Management
    Route::get('retention', [RetentionController::class, 'index'])->name('retention.index');
    Route::post('retention', [RetentionController::class, 'store'])->name('retention.store');
    Route::put('retention/{retentionRule}', [RetentionController::class, 'update'])->name('retention.update');
    Route::get('retention/expired', [RetentionController::class, 'checkExpired'])->name('retention.expired');
    Route::post('retention/archives/{archive}/action', [RetentionController::class, 'executeAction'])->name('retention.action');

    // Audit logs
    Route::get('audit-logs', [AuditLogController::class, 'index'])->name('audit.index');

    // Import / Export
    Route::get('excel/import-export', [ImportExportController::class, 'showExcelForm'])->name('excel.form');
    Route::get('excel/export', [ImportExportController::class, 'exportExcel'])->name('excel.export');
    Route::post('excel/import', [ImportExportController::class, 'importExcel'])->name('excel.import');
    Route::get('pdf/report/{type}', [ImportExportController::class, 'exportPdf'])->name('pdf.report');

    // Profile Management
    Route::get('profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::post('profile', [ProfileController::class, 'update'])->name('profile.update');

});

// Static calendar & profile legacy routes
Route::get('/calendar', function () {
    return view('pages.calender', ['title' => 'Calendar']);
})->name('calendar');
