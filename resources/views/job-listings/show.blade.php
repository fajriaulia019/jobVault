@extends('layouts.app')

@section('title', $jobListing->job_position . ' - ' . $jobListing->company_name)

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6 flex justify-between items-start">
        <div>
            <div class="flex items-center space-x-3 mb-2">
                <h1 class="text-3xl font-bold text-gray-900">{{ $jobListing->job_position }}</h1>
                @php
                    $statusColors = [
                        'saved' => 'bg-gray-100 text-gray-800',
                        'interested' => 'bg-blue-100 text-blue-800',
                        'applied' => 'bg-green-100 text-green-800',
                        'assessment' => 'bg-yellow-100 text-yellow-800',
                        'interview' => 'bg-purple-100 text-purple-800',
                        'offered' => 'bg-green-100 text-green-800',
                        'rejected' => 'bg-red-100 text-red-800',
                        'withdrawn' => 'bg-gray-100 text-gray-800',
                    ];
                    $statusLabels = [
                        'saved' => 'Tersimpan',
                        'interested' => 'Tertarik',
                        'applied' => 'Dilamar',
                        'assessment' => 'Assessment',
                        'interview' => 'Interview',
                        'offered' => 'Ditawarkan',
                        'rejected' => 'Ditolak',
                        'withdrawn' => 'Dibatalkan',
                    ];
                @endphp
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $statusColors[$jobListing->status] ?? 'bg-gray-100 text-gray-800' }}">
                    {{ $statusLabels[$jobListing->status] ?? ucfirst($jobListing->status) }}
                </span>
            </div>
            <p class="text-xl text-gray-600">{{ $jobListing->company_name }}</p>
        </div>
        <div class="flex space-x-2">
            <a href="{{ route('job-listings.edit', $jobListing) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                Edit
            </a>
            <form method="POST" action="{{ route('job-listings.destroy', $jobListing) }}" onsubmit="return confirm('Yakin ingin menghapus lowongan ini?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center px-4 py-2 border border-red-300 text-sm font-medium rounded-md text-red-700 bg-white hover:bg-red-50">
                    Hapus
                </button>
            </form>
        </div>
    </div>

    <!-- Info Cards -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 mb-6">
        <div class="bg-white shadow rounded-lg p-4">
            <div class="flex items-center">
                <svg class="h-5 w-5 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <div>
                    <p class="text-sm text-gray-500">Lokasi</p>
                    <p class="text-sm font-medium text-gray-900">{{ $jobListing->location ?? 'Tidak disebutkan' }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white shadow rounded-lg p-4">
            <div class="flex items-center">
                <svg class="h-5 w-5 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <div>
                    <p class="text-sm text-gray-500">Tanggal Ditemukan</p>
                    <p class="text-sm font-medium text-gray-900">{{ $jobListing->date_discovered->format('d M Y') }}</p>
                </div>
            </div>
        </div>

        @if($jobListing->application_deadline)
            <div class="bg-white shadow rounded-lg p-4">
                <div class="flex items-center">
                    <svg class="h-5 w-5 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div>
                        <p class="text-sm text-gray-500">Deadline Lamaran</p>
                        <p class="text-sm font-medium text-gray-900">
                            {{ $jobListing->application_deadline->format('d M Y') }}
                            @if($jobListing->deadline_urgency && $jobListing->deadline_urgency !== 'expired')
                                <span class="text-xs text-gray-500">({{ $jobListing->application_deadline->diffForHumans() }})</span>
                            @elseif($jobListing->deadline_urgency === 'expired')
                                <span class="text-xs text-red-600">(Terlewat)</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        @endif

        @if($jobListing->date_applied)
            <div class="bg-white shadow rounded-lg p-4">
                <div class="flex items-center">
                    <svg class="h-5 w-5 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div>
                        <p class="text-sm text-gray-500">Tanggal Dilamar</p>
                        <p class="text-sm font-medium text-gray-900">{{ $jobListing->date_applied->format('d M Y') }}</p>
                    </div>
                </div>
            </div>
        @endif

        @if($jobListing->source_platform)
            <div class="bg-white shadow rounded-lg p-4">
                <div class="flex items-center">
                    <svg class="h-5 w-5 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
                    </svg>
                    <div>
                        <p class="text-sm text-gray-500">Platform Sumber</p>
                        <p class="text-sm font-medium text-gray-900">{{ $jobListing->source_platform }}</p>
                    </div>
                </div>
            </div>
        @endif

        @if($jobListing->source_url)
            <div class="bg-white shadow rounded-lg p-4">
                <div class="flex items-center">
                    <svg class="h-5 w-5 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                    </svg>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm text-gray-500">URL Sumber</p>
                        <a href="{{ $jobListing->source_url }}" target="_blank" class="text-sm font-medium text-indigo-600 hover:text-indigo-800 truncate block">
                            Buka Link
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Job Description -->
    <div class="bg-white shadow rounded-lg p-6 mb-6">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">Deskripsi Pekerjaan</h2>
        <div class="prose prose-sm max-w-none text-gray-700 whitespace-pre-wrap">{{ $jobListing->job_description }}</div>
    </div>

    <!-- Requirements -->
    <div class="bg-white shadow rounded-lg p-6 mb-6">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">Persyaratan</h2>
        <div class="prose prose-sm max-w-none text-gray-700 whitespace-pre-wrap">{{ $jobListing->requirements }}</div>
    </div>

    <!-- Personal Notes -->
    @if($jobListing->personal_notes)
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6 mb-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Catatan Pribadi</h2>
            <div class="prose prose-sm max-w-none text-gray-700 whitespace-pre-wrap">{{ $jobListing->personal_notes }}</div>
        </div>
    @endif

    <!-- Back Button -->
    <div class="mt-6">
        <a href="{{ route('job-listings.index') }}" class="inline-flex items-center text-sm text-indigo-600 hover:text-indigo-800">
            <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Daftar Lowongan
        </a>
    </div>
</div>
@endsection
