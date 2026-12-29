<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreJobListingRequest;
use App\Http\Requests\UpdateJobListingRequest;
use App\Models\JobListing;
use Illuminate\Http\Request;

class JobListingController extends Controller
{
    public function index(Request $request)
    {
        $query = JobListing::query();

        if ($request->filled('search')) {
            $query->search($request->search);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('source_platform')) {
            $query->where('source_platform', $request->source_platform);
        }

        $perPage = preg_match('/Mobile|Android|iPhone|iPad|iPod/i', (string) $request->userAgent()) ? 10 : 15;

        $jobListings = $query
            ->select([
                'id',
                'company_name',
                'job_position',
                'location',
                'source_platform',
                'date_discovered',
                'application_deadline',
                'status',
            ])
            ->latest('date_discovered')
            ->paginate($perPage)
            ->withQueryString();

        $platforms = JobListing::select('source_platform')
            ->whereNotNull('source_platform')
            ->distinct()
            ->orderBy('source_platform')
            ->pluck('source_platform');

        return view('job-listings.index', compact('jobListings', 'platforms'));
    }

    public function create()
    {
        return view('job-listings.create');
    }

    public function store(StoreJobListingRequest $request)
    {
        $data = $request->validated();
        
        if (!isset($data['status'])) {
            $data['status'] = 'saved';
        }

        if (isset($data['status']) && $data['status'] === 'applied' && !isset($data['date_applied'])) {
            $data['date_applied'] = now();
        }

        JobListing::create($data);

        return redirect()->route('job-listings.index')
            ->with('success', 'Job listing berhasil ditambahkan.');
    }

    public function show(JobListing $jobListing)
    {
        return view('job-listings.show', compact('jobListing'));
    }

    public function edit(JobListing $jobListing)
    {
        return view('job-listings.edit', compact('jobListing'));
    }

    public function update(UpdateJobListingRequest $request, JobListing $jobListing)
    {
        $data = $request->validated();

        $oldStatus = $jobListing->status;
        $newStatus = $data['status'];

        if ($oldStatus !== 'applied' && $newStatus === 'applied' && !isset($data['date_applied'])) {
            $data['date_applied'] = now();
        }

        $jobListing->update($data);

        return redirect()->route('job-listings.show', $jobListing)
            ->with('success', 'Job listing berhasil diperbarui.');
    }

    public function destroy(JobListing $jobListing)
    {
        $jobListing->delete();

        return redirect()->route('job-listings.index')
            ->with('success', 'Job listing berhasil dihapus.');
    }
}
