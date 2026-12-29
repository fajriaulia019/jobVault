@extends('layouts.app')

@section('title', 'Ubah Lowongan - JobVault')

@section('content')
<div class="mx-auto max-w-3xl space-y-4 sm:space-y-6">
    <div>
        <a href="{{ route('job-listings.show', $jobListing) }}" class="text-sm font-medium text-forest underline-offset-2 hover:underline">Kembali ke Detail Lowongan</a>
        <h1 class="mt-2 text-2xl font-semibold tracking-tight text-ink sm:text-3xl">Ubah Lowongan</h1>
        <p class="mt-1 text-sm text-muted">Perbarui isi arsip atau status lamaran untuk {{ $jobListing->company_name }}</p>
    </div>

    @include('partials.job-form', ['jobListing' => $jobListing])
</div>
@endsection
