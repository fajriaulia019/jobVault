@extends('layouts.app')

@section('title', 'Ubah Lowongan - JobVault')

@section('content')
<div class="mx-auto max-w-5xl space-y-4 sm:space-y-6">
    <div>
        <a href="{{ route('job-listings.show', $jobListing) }}" class="btn btn-secondary w-full sm:w-auto">Kembali ke Detail Lowongan</a>
        <h1 class="mt-3 break-words text-2xl font-semibold tracking-tight text-ink sm:text-3xl">Ubah Lowongan</h1>
        <p class="mt-1 max-w-2xl break-words text-sm text-muted">Perbarui isi arsip atau status lamaran untuk {{ $jobListing->company_name }}</p>
    </div>

    <div class="grid gap-5 lg:grid-cols-[minmax(0,1fr)_18rem] lg:items-start">
        <div class="min-w-0">
            @include('partials.job-form', ['jobListing' => $jobListing, 'platforms' => $platforms])
        </div>

        @include('partials.job-sidebar')
    </div>
</div>
@endsection
