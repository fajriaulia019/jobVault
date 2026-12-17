@extends('layouts.app')

@section('title', 'Dashboard - JobVault')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
        <p class="mt-1 text-sm text-gray-500">Ringkasan aktivitas pencarian kerja Anda</p>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <svg class="h-6 w-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Total Lowongan</dt>
                            <dd class="text-3xl font-semibold text-gray-900">{{ $totalJobs }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <svg class="h-6 w-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Sudah Dilamar</dt>
                            <dd class="text-3xl font-semibold text-blue-600">{{ $appliedJobs }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <svg class="h-6 w-6 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Dalam Proses</dt>
                            <dd class="text-3xl font-semibold text-yellow-600">{{ $inProgressJobs }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Status Summary -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Ringkasan Status</h3>
            <div class="mt-5 grid grid-cols-2 gap-5 sm:grid-cols-4">
                @php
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
                @foreach($statusLabels as $status => $label)
                    <div class="border-l-4 border-indigo-500 pl-3">
                        <div class="text-sm font-medium text-gray-500">{{ $label }}</div>
                        <div class="text-2xl font-semibold text-gray-900">
                            {{ $statusSummary[$status] ?? 0 }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
        <!-- Upcoming Deadlines -->
        <div class="bg-white shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Deadline Mendekati</h3>
                @if($upcomingDeadlines->count() > 0)
                    <div class="space-y-3">
                        @foreach($upcomingDeadlines as $job)
                            @php
                                $urgency = $job->deadline_urgency;
                                $urgencyColors = [
                                    'critical' => 'bg-red-100 border-red-500 text-red-800',
                                    'high' => 'bg-orange-100 border-orange-500 text-orange-800',
                                    'medium' => 'bg-yellow-100 border-yellow-500 text-yellow-800',
                                    'normal' => 'bg-green-100 border-green-500 text-green-800',
                                ];
                                $colorClass = $urgencyColors[$urgency] ?? 'bg-gray-100 border-gray-500 text-gray-800';
                            @endphp
                            <div class="border-l-4 {{ $colorClass }} pl-3 py-2">
                                <div class="flex justify-between items-start">
                                    <div class="flex-1">
                                        <a href="{{ route('job-listings.show', $job) }}" class="text-sm font-medium text-gray-900 hover:text-indigo-600">
                                            {{ $job->job_position }}
                                        </a>
                                        <p class="text-xs text-gray-500">{{ $job->company_name }}</p>
                                    </div>
                                    <span class="text-xs font-medium">
                                        {{ $job->application_deadline->format('d M Y') }}
                                    </span>
                                </div>
                                <p class="text-xs mt-1">
                                    {{ $job->application_deadline->diffForHumans() }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-gray-500">Tidak ada deadline yang perlu diperhatikan.</p>
                @endif
            </div>
        </div>

        <!-- Recent Jobs -->
        <div class="bg-white shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Lowongan Terbaru</h3>
                @if($recentJobs->count() > 0)
                    <div class="space-y-3">
                        @foreach($recentJobs as $job)
                            <div class="border-l-4 border-indigo-500 pl-3 py-2">
                                <div class="flex justify-between items-start">
                                    <div class="flex-1">
                                        <a href="{{ route('job-listings.show', $job) }}" class="text-sm font-medium text-gray-900 hover:text-indigo-600">
                                            {{ $job->job_position }}
                                        </a>
                                        <p class="text-xs text-gray-500">{{ $job->company_name }}</p>
                                    </div>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                        {{ ucfirst($job->status) }}
                                    </span>
                                </div>
                                <p class="text-xs text-gray-500 mt-1">
                                    {{ $job->date_discovered->format('d M Y') }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-gray-500">Belum ada lowongan yang diarsipkan.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
