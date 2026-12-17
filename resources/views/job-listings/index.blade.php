@extends('layouts.app')

@section('title', 'Arsip Lowongan - JobVault')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Arsip Lowongan</h1>
            <p class="mt-1 text-sm text-gray-500">Kelola dan cari riwayat lowongan kerja Anda</p>
        </div>
        <a href="{{ route('job-listings.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700">
            Tambah Lowongan
        </a>
    </div>

    <!-- Search & Filter -->
    <div class="bg-white shadow rounded-lg p-4">
        <form method="GET" action="{{ route('job-listings.index') }}" class="space-y-4">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div>
                    <label for="search" class="block text-sm font-medium text-gray-700">Cari Perusahaan atau Posisi</label>
                    <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Nama perusahaan atau posisi..." class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                </div>
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                    <select name="status" id="status" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        <option value="">Semua Status</option>
                        @foreach(['saved' => 'Tersimpan', 'interested' => 'Tertarik', 'applied' => 'Dilamar', 'assessment' => 'Assessment', 'interview' => 'Interview', 'offered' => 'Ditawarkan', 'rejected' => 'Ditolak', 'withdrawn' => 'Dibatalkan'] as $value => $label)
                            <option value="{{ $value }}" {{ request('status') == $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="source_platform" class="block text-sm font-medium text-gray-700">Sumber</label>
                    <select name="source_platform" id="source_platform" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        <option value="">Semua Sumber</option>
                        @foreach($platforms as $platform)
                            <option value="{{ $platform }}" {{ request('source_platform') == $platform ? 'selected' : '' }}>{{ $platform }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="flex justify-end space-x-3">
                <a href="{{ route('job-listings.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                    Reset
                </a>
                <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700">
                    Cari
                </button>
            </div>
        </form>
    </div>

    <!-- Job Listings -->
    @if($jobListings->count() > 0)
        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
            <ul class="divide-y divide-gray-200">
                @foreach($jobListings as $job)
                    <li class="hover:bg-gray-50">
                        <a href="{{ route('job-listings.show', $job) }}" class="block px-4 py-4 sm:px-6">
                            <div class="flex items-center justify-between">
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center space-x-3">
                                        <h3 class="text-lg font-medium text-gray-900 truncate">{{ $job->job_position }}</h3>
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
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusColors[$job->status] ?? 'bg-gray-100 text-gray-800' }}">
                                            {{ $statusLabels[$job->status] ?? ucfirst($job->status) }}
                                        </span>
                                        @if($job->deadline_urgency && in_array($job->deadline_urgency, ['critical', 'high', 'medium']))
                                            @php
                                                $urgencyColors = [
                                                    'critical' => 'bg-red-100 text-red-800',
                                                    'high' => 'bg-orange-100 text-orange-800',
                                                    'medium' => 'bg-yellow-100 text-yellow-800',
                                                ];
                                            @endphp
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $urgencyColors[$job->deadline_urgency] }}">
                                                Deadline: {{ $job->application_deadline->format('d M') }}
                                            </span>
                                        @endif
                                    </div>
                                    <p class="mt-1 text-sm text-gray-900">{{ $job->company_name }}</p>
                                    <div class="mt-2 flex items-center text-sm text-gray-500 space-x-4">
                                        @if($job->location)
                                            <span class="flex items-center">
                                                <svg class="flex-shrink-0 mr-1.5 h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                                </svg>
                                                {{ $job->location }}
                                            </span>
                                        @endif
                                        @if($job->source_platform)
                                            <span class="flex items-center">
                                                <svg class="flex-shrink-0 mr-1.5 h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
                                                </svg>
                                                {{ $job->source_platform }}
                                            </span>
                                        @endif
                                        <span class="flex items-center">
                                            <svg class="flex-shrink-0 mr-1.5 h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                            {{ $job->date_discovered->format('d M Y') }}
                                        </span>
                                    </div>
                                </div>
                                <div class="ml-5 flex-shrink-0">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </div>
                            </div>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        <!-- Pagination -->
        <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6 rounded-lg shadow">
            {{ $jobListings->links() }}
        </div>
    @else
        <div class="bg-white shadow rounded-lg p-6 text-center">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900">Tidak ada lowongan</h3>
            <p class="mt-1 text-sm text-gray-500">Mulai dengan menambahkan lowongan kerja pertama Anda.</p>
            <div class="mt-6">
                <a href="{{ route('job-listings.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">
                    Tambah Lowongan
                </a>
            </div>
        </div>
    @endif
</div>
@endsection
