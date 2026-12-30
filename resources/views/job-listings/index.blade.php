@extends('layouts.app')

@section('title', 'Arsip Lowongan - JobVault')

@section('content')
<div class="space-y-4 sm:space-y-6">
    <div>
        <h1 class="text-2xl font-semibold tracking-tight text-ink sm:text-3xl">Arsip Lowongan</h1>
        <p class="mt-1 text-sm text-muted">Cari kembali perusahaan, posisi, dan riwayat lamaran yang tersimpan</p>
    </div>

    <section class="sheet p-4 shadow-sm sm:p-5" aria-label="Pencarian dan filter arsip">
        <form method="GET" action="{{ route('job-listings.index') }}" class="space-y-4">
            <div class="grid gap-4 sm:grid-cols-3">
                <div>
                    <label for="search" class="block text-sm font-medium text-ink">Perusahaan atau posisi</label>
                    <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Cari nama perusahaan atau posisi..." class="field-input mt-1.5">
                </div>
                <div>
                    <label for="status" class="block text-sm font-medium text-ink">Status lamaran</label>
                    <select name="status" id="status" class="field-input mt-1.5">
                        <option value="">Semua status</option>
                        @foreach(['saved' => 'Tersimpan', 'interested' => 'Tertarik', 'applied' => 'Dilamar', 'assessment' => 'Assessment', 'interview' => 'Interview', 'offered' => 'Ditawarkan', 'rejected' => 'Ditolak', 'withdrawn' => 'Dibatalkan'] as $value => $label)
                            <option value="{{ $value }}" {{ request('status') == $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="source_platform" class="block text-sm font-medium text-ink">Platform sumber</label>
                    <select name="source_platform" id="source_platform" class="field-input mt-1.5">
                        <option value="">Semua sumber</option>
                        @foreach($platforms as $platform)
                            <option value="{{ $platform }}" {{ request('source_platform') == $platform ? 'selected' : '' }}>{{ $platform }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="flex flex-col gap-2 sm:flex-row sm:justify-end sm:gap-3">
                <a href="{{ route('job-listings.index') }}" class="btn btn-secondary w-full sm:w-auto">Hapus filter</a>
                <button type="submit" class="btn btn-primary w-full sm:w-auto" data-loading-label="Mencari...">Cari Arsip</button>
            </div>
        </form>
    </section>

    @php
        $hasFilter = request()->filled('search') || request()->filled('status') || request()->filled('source_platform');
        $rowTints = [
            'saved' => 'bg-sheet',
            'interested' => 'bg-info-bg/40',
            'applied' => 'bg-ok-bg/40',
            'assessment' => 'bg-warn-bg/40',
            'interview' => 'bg-info-bg/40',
            'offered' => 'bg-ok-bg/40',
            'rejected' => 'bg-alert-bg/40',
            'withdrawn' => 'bg-gray-200/40',
        ];
    @endphp

    @if($jobListings->count() > 0)
        <p class="text-sm text-muted">Menampilkan {{ $jobListings->total() }} arsip, {{ $jobListings->perPage() }} per halaman</p>

        <div class="sheet overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <caption class="sr-only">Daftar arsip lowongan kerja</caption>
                    <thead class="bg-paper">
                        <tr class="border-b border-rule">
                            <th scope="col" class="px-3 py-3 text-xs font-medium text-muted md:px-5">Lowongan</th>
                            <th scope="col" class="hidden px-5 py-3 text-xs font-medium text-muted md:table-cell">Perusahaan</th>
                            <th scope="col" class="px-3 py-3 text-xs font-medium text-muted md:px-5">Status</th>
                            <th scope="col" class="hidden px-5 py-3 text-xs font-medium text-muted md:table-cell">Deadline</th>
                            <th scope="col" class="hidden px-5 py-3 text-xs font-medium text-muted md:table-cell">Ditemukan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-rule">
                        @foreach($jobListings as $job)
                            <tr class="transition-colors hover:bg-paper {{ $rowTints[$job->status] ?? 'bg-sheet' }}">
                                <td class="px-3 py-3.5 md:px-5">
                                    <a href="{{ route('job-listings.show', $job) }}" class="font-medium text-ink underline-offset-2 hover:text-forest hover:underline">{{ $job->job_position }}</a>
                                    <p class="mt-0.5 text-sm font-medium text-ink md:hidden">{{ $job->company_name }}</p>
                                    <p class="mt-1 text-xs text-muted md:hidden">
                                        {{ $job->date_discovered->format('d M Y') }}
                                        @if($job->application_deadline)
                                            <span class="whitespace-nowrap">&middot; Deadline {{ $job->application_deadline->format('d M Y') }}</span>
                                        @endif
                                    </p>
                                    @if($job->deadline_urgency && in_array($job->deadline_urgency, ['critical', 'high', 'medium', 'expired']))
                                        <div class="mt-1.5 md:hidden">
                                            @include('partials.deadline-tag', ['urgency' => $job->deadline_urgency])
                                        </div>
                                    @endif
                                    @if($job->location)
                                        <p class="mt-0.5 hidden text-xs text-muted md:block">{{ $job->location }}</p>
                                    @endif
                                </td>
                                <td class="hidden px-5 py-3.5 md:table-cell">
                                    <p class="font-medium text-ink">{{ $job->company_name }}</p>
                                    @if($job->source_platform)
                                        <p class="mt-0.5 text-xs text-muted">{{ $job->source_platform }}</p>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-3 py-3.5 md:px-5">
                                    @include('partials.status-tag', ['status' => $job->status])
                                </td>
                                <td class="hidden px-5 py-3.5 md:table-cell">
                                    @if($job->application_deadline)
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <span class="tabular-nums text-ink">{{ $job->application_deadline->format('d M Y') }}</span>
                                            @if($job->deadline_urgency)
                                                @include('partials.deadline-tag', ['urgency' => $job->deadline_urgency])
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-muted">Tidak ada</span>
                                    @endif
                                </td>
                                <td class="hidden whitespace-nowrap px-5 py-3.5 tabular-nums text-muted md:table-cell">{{ $job->date_discovered->format('d M Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="pagination pt-1">
            {{ $jobListings->links('partials.pagination') }}
        </div>
    @elseif($hasFilter)
        <div class="sheet px-4 py-6 sm:px-5 sm:py-8">
            <h2 class="text-lg font-semibold tracking-tight text-ink">Belum ada arsip yang cocok</h2>
            <p class="mt-2 max-w-2xl text-sm text-muted">Coba kata kunci atau filter lain. Tidak menemukan catatan di sini bukan bukti bahwa kamu tidak pernah melamar, atau bahwa pesan dari perusahaan itu palsu.</p>
            <a href="{{ route('job-listings.index') }}" class="btn btn-secondary mt-5 w-full sm:w-auto">Hapus filter</a>
        </div>
    @else
        <div class="sheet px-4 py-6 sm:px-5 sm:py-8">
            <h2 class="text-lg font-semibold tracking-tight text-ink">Belum ada lowongan yang diarsipkan</h2>
            <p class="mt-2 text-sm text-muted">Simpan lowongan beserta deskripsi dan persyaratannya agar tetap bisa dibaca kapan saja.</p>
            <a href="{{ route('job-listings.create') }}" class="btn btn-primary mt-5 w-full sm:w-auto">Tambah Lowongan Pertama</a>
        </div>
    @endif
</div>
@endsection
