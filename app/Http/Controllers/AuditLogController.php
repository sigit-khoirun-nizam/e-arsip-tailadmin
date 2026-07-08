<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\LoginHistory;
use App\Models\ImportHistory;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $activities = ActivityLog::with('user')->latest()->paginate(10, ['*'], 'activities_page')->withQueryString();
        $logins = LoginHistory::with('user')->latest()->paginate(10, ['*'], 'logins_page')->withQueryString();
        $imports = ImportHistory::with('uploader')->latest()->paginate(10, ['*'], 'imports_page')->withQueryString();

        return view('audit.index', compact('activities', 'logins', 'imports'));
    }
}
