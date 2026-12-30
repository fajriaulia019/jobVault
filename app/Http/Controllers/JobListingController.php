<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreJobListingRequest;
use App\Http\Requests\UpdateJobListingRequest;
use App\Models\JobListing;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class JobListingController extends Controller
{
    public function index(Request $request): View
    {
        $query = JobListing::query();

        if ($request->filled('search')) {
            $query->search($request->string('search')->toString());
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        if ($request->filled('source_platform')) {
            $query->where('source_platform', $request->string('source_platform')->toString());
        }

        $perPage = preg_match('/Mobile|Android|iPhone|iPad|iPod/i', (string) $request->userAgent()) ? 10 : 15;

        $jobListings = $query
            ->select([
                'id',
                'slug',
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

        $platforms = $this->sourcePlatforms();

        return view('job-listings.index', compact('jobListings', 'platforms'));
    }

    public function create(): View
    {
        return view('job-listings.create', [
            'platforms' => $this->sourcePlatforms(),
        ]);
    }

    public function store(StoreJobListingRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['status'] ??= 'saved';

        $appliedStatuses = ['applied', 'assessment', 'interview', 'offered', 'rejected'];

        if (in_array($data['status'], $appliedStatuses, true)) {
            $data['date_applied'] ??= now()->toDateString();
        } else {
            $data['date_applied'] = null;
        }

        JobListing::create($data);

        return redirect()->route('job-listings.index')
            ->with('success', 'Job listing berhasil ditambahkan.');
    }

    public function show(JobListing $jobListing): View
    {
        return view('job-listings.show', compact('jobListing'));
    }

    public function edit(JobListing $jobListing): View
    {
        return view('job-listings.edit', [
            'jobListing' => $jobListing,
            'platforms' => $this->sourcePlatforms(),
        ]);
    }

    public function update(UpdateJobListingRequest $request, JobListing $jobListing): RedirectResponse
    {
        $data = $request->validated();

        $oldStatus = $jobListing->status;
        $newStatus = $data['status'];

        if ($oldStatus !== 'applied' && $newStatus === 'applied' && ! isset($data['date_applied'])) {
            $data['date_applied'] = now();
        }

        $jobListing->update($data);

        return redirect()->route('job-listings.show', $jobListing)
            ->with('success', 'Job listing berhasil diperbarui.');
    }

    public function destroy(JobListing $jobListing): RedirectResponse
    {
        $jobListing->delete();

        return redirect()->route('job-listings.index')
            ->with('success', 'Job listing berhasil dihapus.');
    }

    /**
     * Get distinct source platforms for suggestions and filters.
     *
     * @return Collection<int, string>
     */
    private function sourcePlatforms(): Collection
    {
        return JobListing::query()
            ->whereNotNull('source_platform')
            ->where('source_platform', '!=', '')
            ->distinct()
            ->orderBy('source_platform')
            ->pluck('source_platform');
    }
}
