@extends('layouts.app')

@section('title', 'Dashboard - JobVault')

@section('content')
<div class="space-y-5 sm:space-y-8">
    <div>
        <h1 class="text-2xl font-semibold tracking-tight text-ink sm:text-3xl">Dashboard</h1>
        <p class="mt-1 text-sm text-muted">Ringkasan arsip lowongan dan proses lamaran kamu</p>
    </div>

    <section aria-label="Ringkasan jumlah lowongan" class="grid gap-4 sm:grid-cols-3 sm:gap-5">
        <article class="card-lift rounded-xl border border-ok-ink/25 bg-ok-bg p-4 shadow-sm sm:p-5">
            <p class="text-sm font-medium text-ok-ink">Total lowongan diarsipkan</p>
            <p class="mt-2 text-3xl font-semibold tracking-tight tabular-nums text-ok-ink sm:text-4xl">{{ $totalJobs }}</p>
            <p class="mt-1 text-xs text-ok-ink">Semua arsip yang tersimpan</p>
        </article>
        <article class="card-lift rounded-xl border border-info-ink/25 bg-info-bg p-4 shadow-sm sm:p-5">
            <p class="text-sm font-medium text-info-ink">Sudah dilamar</p>
            <p class="mt-2 text-3xl font-semibold tracking-tight tabular-nums text-info-ink sm:text-4xl">{{ $appliedJobs }}</p>
            <p class="mt-1 text-xs text-info-ink">Lamaran yang sudah dikirim</p>
        </article>
        <article class="card-lift rounded-xl border border-warn-ink/25 bg-warn-bg p-4 shadow-sm sm:p-5">
            <p class="text-sm font-medium text-warn-ink">Masih dalam proses</p>
            <p class="mt-2 text-3xl font-semibold tracking-tight tabular-nums text-warn-ink sm:text-4xl">{{ $inProgressJobs }}</p>
            <p class="mt-1 text-xs text-warn-ink">Lamaran yang sedang berjalan</p>
        </article>
    </section>

    <div class="grid gap-4 sm:gap-5 lg:grid-cols-5">
        <section class="sheet overflow-hidden lg:col-span-2" aria-labelledby="status-summary-title">
            <div class="border-b border-rule px-4 py-3.5 sm:px-5 sm:py-4">
                <h2 id="status-summary-title" class="text-lg font-semibold tracking-tight text-ink">Ringkasan status</h2>
                <p class="mt-1 text-xs text-muted">Jumlah arsip untuk setiap status lamaran</p>
            </div>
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
            <div class="overflow-x-auto px-4 sm:px-5">
                <table class="w-full text-sm">
                    <caption class="sr-only">Jumlah lowongan untuk setiap status lamaran</caption>
                    <thead>
                        <tr class="border-b border-rule">
                            <th scope="col" class="py-2.5 pr-4 text-left text-xs font-medium text-muted">Status</th>
                            <th scope="col" class="py-2.5 pl-4 text-right text-xs font-medium text-muted">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-rule">
                        @foreach($statusLabels as $status => $label)
                            <tr class="transition-colors hover:bg-paper">
                                <th scope="row" class="py-2.5 pr-4 text-left font-normal">
                                    @include('partials.status-tag', ['status' => $status])
                                </th>
                                <td class="py-2.5 pl-4 text-right font-semibold tabular-nums text-ink">{{ $statusSummary[$status] ?? 0 }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <section class="sheet overflow-hidden transition-shadow duration-200 hover:shadow-sm lg:col-span-3" aria-labelledby="deadlines-title">
            <div class="border-b border-rule bg-warn-bg px-4 py-3.5 sm:px-5 sm:py-4">
                <h2 id="deadlines-title" class="text-lg font-semibold tracking-tight text-warn-ink">Deadline mendekati</h2>
                <p class="mt-1 text-xs text-warn-ink">Hanya lowongan yang belum dilamar</p>
            </div>
            @if($upcomingDeadlines->count() > 0)
                <ul class="divide-y divide-rule">
                    @foreach($upcomingDeadlines as $job)
                        <li class="px-4 py-3.5 transition-colors hover:bg-paper/70 sm:px-5 sm:py-4">
                            <div class="flex flex-wrap items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <a href="{{ route('job-listings.show', $job) }}" class="font-medium text-ink underline-offset-2 hover:text-forest hover:underline">
                                        {{ $job->job_position }}
                                    </a>
                                    <p class="mt-0.5 text-sm text-muted">{{ $job->company_name }}</p>
                                </div>
                                <span class="tabular-nums text-sm font-medium text-ink">{{ $job->application_deadline->format('d M Y') }}</span>
                            </div>
                            <div class="mt-2">
                                @include('partials.deadline-tag', ['urgency' => $job->deadline_urgency])
                            </div>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="px-4 py-6 text-sm text-muted sm:px-5">Belum ada deadline yang perlu ditindaklanjuti. Lowongan tanpa deadline tidak memunculkan peringatan.</p>
            @endif
        </section>
    </div>

    <section class="sheet overflow-hidden transition-shadow duration-200 hover:shadow-sm" aria-labelledby="recent-title">
        <div class="border-b border-rule bg-paper px-4 py-3.5 sm:px-5 sm:py-4">
            <h2 id="recent-title" class="text-lg font-semibold tracking-tight text-ink">Lowongan terbaru</h2>
            <p class="mt-1 text-xs text-muted">Diurutkan dari tanggal ditemukan</p>
        </div>
        @if($recentJobs->count() > 0)
            <ul class="divide-y divide-rule">
                @foreach($recentJobs as $job)
                    <li class="flex flex-wrap items-start justify-between gap-2 px-4 py-3.5 transition-colors hover:bg-paper/70 sm:px-5 sm:py-4">
                        <div class="min-w-0">
                            <a href="{{ route('job-listings.show', $job) }}" class="font-medium text-ink underline-offset-2 hover:text-forest hover:underline">
                                {{ $job->job_position }}
                            </a>
                            <p class="mt-0.5 text-sm text-muted">{{ $job->company_name }} &middot; {{ $job->date_discovered->format('d M Y') }}</p>
                        </div>
                        @include('partials.status-tag', ['status' => $job->status])
                    </li>
                @endforeach
            </ul>
        @else
            <div class="px-4 py-6 sm:px-5">
                <p class="text-sm text-muted">Belum ada lowongan yang diarsipkan.</p>
                <a href="{{ route('job-listings.create') }}" class="btn btn-primary mt-4">Tambah Lowongan Pertama</a>
            </div>
        @endif
    </section>
</div>
@endsection
