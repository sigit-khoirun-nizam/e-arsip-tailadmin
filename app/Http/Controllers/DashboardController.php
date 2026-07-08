<?php

namespace App\Http\Controllers;

use App\Models\Archive;
use App\Models\IncomingLetter;
use App\Models\OutgoingLetter;
use App\Models\Korin;
use App\Models\Unit;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Total stats
        $totalArchive = Archive::count();
        $totalIncoming = IncomingLetter::count();
        $totalOutgoing = OutgoingLetter::count();
        $totalKorin = Korin::count();

        // Pending Approval count
        $pendingApproval = Archive::where('status', '19')->count();

        // Expired Retention count
        $archives = Archive::with('category')->whereIn('status', ['29', 'permanent'])->get();
        $expiredRetention = $archives->filter(function($archive) {
            $retentionYears = $archive->category->retention_years ?? 5;
            return $archive->created_at->addYears($retentionYears)->isPast();
        })->count();

        // Chart 1: Archive by Unit
        $archiveByUnit = Unit::withCount('archives')
            ->get()
            ->map(fn($unit) => [
                'name' => $unit->name,
                'count' => $unit->archives_count
            ]);

        // Chart 2: Archive by Category
        $archiveByCategory = Category::withCount('archives')
            ->get()
            ->map(fn($cat) => [
                'name' => $cat->name,
                'count' => $cat->archives_count
            ]);

        // Chart 3: Monthly Letter (Incoming vs Outgoing in the current year)
        $currentYear = date('Y');
        
        $incomingMonthly = IncomingLetter::select(
            DB::raw('MONTH(tanggal) as month'),
            DB::raw('count(*) as count')
        )
        ->whereYear('tanggal', $currentYear)
        ->groupBy('month')
        ->pluck('count', 'month')
        ->toArray();

        $outgoingMonthly = OutgoingLetter::select(
            DB::raw('MONTH(tanggal) as month'),
            DB::raw('count(*) as count')
        )
        ->whereYear('tanggal', $currentYear)
        ->groupBy('month')
        ->pluck('count', 'month')
        ->toArray();

        $monthlyLetters = [];
        for ($m = 1; $m <= 12; $m++) {
            $monthName = date('F', mktime(0, 0, 0, $m, 1));
            $monthlyLetters[] = [
                'month' => $monthName,
                'incoming' => $incomingMonthly[$m] ?? 0,
                'outgoing' => $outgoingMonthly[$m] ?? 0,
            ];
        }

        return view('pages.dashboard', compact(
            'totalArchive',
            'totalIncoming',
            'totalOutgoing',
            'totalKorin',
            'pendingApproval',
            'expiredRetention',
            'archiveByUnit',
            'archiveByCategory',
            'monthlyLetters'
        ));
    }
}
