<?php

namespace App\Http\Controllers;

use App\Models\JobListing;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalJobs = JobListing::count();
        $appliedJobs = JobListing::whereIn('status', ['applied', 'assessment', 'interview', 'offered'])->count();
        $inProgressJobs = JobListing::whereIn('status', ['applied', 'assessment', 'interview'])->count();
        
        $statusSummary = JobListing::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $upcomingDeadlines = JobListing::withDeadline()
            ->notApplied()
            ->whereDate('application_deadline', '>=', now())
            ->orderBy('application_deadline', 'asc')
            ->limit(10)
            ->get();

        $recentJobs = JobListing::latest('date_discovered')
            ->limit(10)
            ->get();

        return view('dashboard', compact(
            'totalJobs',
            'appliedJobs',
            'inProgressJobs',
            'statusSummary',
            'upcomingDeadlines',
            'recentJobs'
        ));
    }
}
