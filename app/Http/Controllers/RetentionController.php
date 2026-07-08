<?php

namespace App\Http\Controllers;

use App\Models\RetentionRule;
use App\Models\Category;
use App\Models\Archive;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RetentionController extends Controller
{
    public function index()
    {
        $rules = RetentionRule::with('category')->paginate(10);
        $categories = Category::all();
        return view('retention.index', compact('rules', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id|unique:retention_rules,category_id',
            'active_years' => 'required|integer|min:0',
            'inactive_years' => 'required|integer|min:0',
            'final_action' => 'required|in:destroy,permanent,review',
        ]);

        RetentionRule::create($request->all());

        return redirect()->route('retention.index')->with('success', 'Retention rule created.');
    }

    public function update(Request $request, RetentionRule $retentionRule)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id|unique:retention_rules,category_id,' . $retentionRule->id,
            'active_years' => 'required|integer|min:0',
            'inactive_years' => 'required|integer|min:0',
            'final_action' => 'required|in:destroy,permanent,review',
        ]);

        $retentionRule->update($request->all());

        return redirect()->route('retention.index')->with('success', 'Retention rule updated.');
    }

    public function checkExpired()
    {
        // Fetch all active archives that have expired based on their category retention rule
        $archives = Archive::with(['category.retentionRule', 'unit'])
            ->whereIn('status', ['29', 'permanent'])
            ->get();

        $expiredArchives = $archives->filter(function($archive) {
            $retentionYears = $archive->category->retention_years ?? 5; // fallback to 5
            return $archive->created_at->addYears($retentionYears)->isPast();
        });

        $currentPage = \Illuminate\Pagination\LengthAwarePaginator::resolveCurrentPage();
        $perPage = 10;
        $currentPageSearchResults = $expiredArchives->slice(($currentPage - 1) * $perPage, $perPage)->all();
        $expiredArchivesPaginated = new \Illuminate\Pagination\LengthAwarePaginator(
            $currentPageSearchResults,
            $expiredArchives->count(),
            $perPage,
            $currentPage,
            ['path' => \Illuminate\Pagination\LengthAwarePaginator::resolveCurrentPath()]
        );

        return view('retention.expired', [
            'expiredArchives' => $expiredArchivesPaginated
        ]);
    }

    public function executeAction(Request $request, Archive $archive)
    {
        $request->validate([
            'action' => 'required|in:destroy,permanent,review',
        ]);

        if ($request->action === 'destroy') {
            $archive->update(['status' => 'inactive']); // set inactive or hard delete depending on rule, but we never hard delete archive metadata
            $archive->delete(); // Soft delete it
        } elseif ($request->action === 'permanent') {
            $archive->update(['status' => 'permanent']);
        } elseif ($request->action === 'review') {
            // Keep in review / approved status to be evaluated again
            $archive->update(['status' => '12']);
        }

        return redirect()->back()->with('success', 'Retention final action executed: ' . $request->action);
    }
}
