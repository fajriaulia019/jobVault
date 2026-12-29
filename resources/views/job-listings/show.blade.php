@extends('layouts.app')

@section('title', $jobListing->job_position . ' - ' . $jobListing->company_name)

@section('content')
<div class="mx-auto max-w-4xl space-y-4 sm:space-y-6">
    <a href="{{ route('job-listings.index') }}" class="text-sm font-medium text-forest underline-offset-2 hover:underline">Kembali ke Arsip Lowongan</a>

    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div class="min-w-0">
            <h1 class="text-2xl font-semibold tracking-tight text-ink sm:text-3xl">{{ $jobListing->job_position }}</h1>
            <p class="mt-1 text-base text-muted sm:text-lg">{{ $jobListing->company_name }}</p>
            <div class="mt-3 flex flex-wrap items-center gap-2">
                @include('partials.status-tag', ['status' => $jobListing->status])
                @if($jobListing->deadline_urgency)
                    @include('partials.deadline-tag', ['urgency' => $jobListing->deadline_urgency])
                @endif
            </div>
        </div>
        <div class="flex flex-col gap-2 sm:flex-row sm:shrink-0">
            <a href="{{ route('job-listings.edit', $jobListing) }}" class="btn btn-quiet w-full sm:w-auto">Ubah Arsip</a>
            <form method="POST" action="{{ route('job-listings.destroy', $jobListing) }}" onsubmit="return confirm('Yakin ingin menghapus lowongan ini?');" class="w-full sm:w-auto">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger w-full sm:w-auto" data-loading-label="Menghapus...">Hapus</button>
            </form>
        </div>
    </div>

    <section class="sheet p-4 sm:p-5" aria-label="Informasi arsip">
        <dl class="grid gap-x-6 gap-y-4 sm:grid-cols-2">
            <div>
                <dt class="text-xs text-muted">Lokasi</dt>
                <dd class="mt-1 text-sm font-medium text-ink">{{ $jobListing->location ?? 'Tidak disebutkan' }}</dd>
            </div>
            <div>
                <dt class="text-xs text-muted">Tanggal ditemukan</dt>
                <dd class="mt-1 tabular-nums text-sm font-medium text-ink">{{ $jobListing->date_discovered->format('d M Y') }}</dd>
            </div>
            <div>
                <dt class="text-xs text-muted">Deadline lamaran</dt>
                <dd class="mt-1 tabular-nums text-sm font-medium text-ink">
                    @if($jobListing->application_deadline)
                        {{ $jobListing->application_deadline->format('d M Y') }}
                        @if($jobListing->deadline_urgency === 'expired')
                            <span class="text-alert-ink">(Terlewat)</span>
                        @endif
                    @else
                        Tidak ditentukan
                    @endif
                </dd>
            </div>
            <div>
                <dt class="text-xs text-muted">Tanggal dilamar</dt>
                <dd class="mt-1 tabular-nums text-sm font-medium text-ink">{{ $jobListing->date_applied?->format('d M Y') ?? 'Belum dilamar' }}</dd>
            </div>
            <div>
                <dt class="text-xs text-muted">Status lamaran</dt>
                <dd class="mt-1 flex flex-wrap items-center gap-3">
                    @include('partials.status-tag', ['status' => $jobListing->status])
                    <a href="{{ route('job-listings.edit', $jobListing) }}" class="text-sm text-forest underline-offset-2 hover:underline">Perbarui status</a>
                </dd>
            </div>
            @if($jobListing->source_platform)
                <div>
                    <dt class="text-xs text-muted">Platform sumber</dt>
                    <dd class="mt-1 text-sm font-medium text-ink">{{ $jobListing->source_platform }}</dd>
                </div>
            @endif
            @if($jobListing->source_url)
                <div class="sm:col-span-2">
                    <dt class="text-xs text-muted">URL sumber</dt>
                    <dd class="mt-1 text-sm">
                        <a href="{{ $jobListing->source_url }}" target="_blank" rel="noopener noreferrer" class="break-all font-medium text-forest underline-offset-2 hover:underline">{{ $jobListing->source_url }}</a>
                        <p class="mt-1 text-xs text-muted">Tautan hanya referensi, bisa sudah tidak aktif. Isi arsip di bawah tetap tersimpan di sini.</p>
                    </dd>
                </div>
            @endif
        </dl>
    </section>

    <section class="sheet p-4 sm:p-6" aria-labelledby="description-title">
        <h2 id="description-title" class="text-lg font-semibold tracking-tight text-ink sm:text-xl">Deskripsi pekerjaan</h2>
        <div class="mt-3 whitespace-pre-wrap text-sm leading-7 text-ink">{{ $jobListing->job_description }}</div>
    </section>

    <section class="sheet p-4 sm:p-6" aria-labelledby="requirements-title">
        <h2 id="requirements-title" class="text-lg font-semibold tracking-tight text-ink sm:text-xl">Persyaratan</h2>
        <div class="mt-3 whitespace-pre-wrap text-sm leading-7 text-ink">{{ $jobListing->requirements }}</div>
    </section>

    @if($jobListing->personal_notes)
        <section class="rounded-xl border border-note-ink/40 bg-note-bg p-4 sm:p-6" aria-labelledby="notes-title">
            <h2 id="notes-title" class="text-lg font-semibold tracking-tight text-note-ink sm:text-xl">Catatan pribadi</h2>
            <div class="mt-3 whitespace-pre-wrap text-sm leading-7 text-ink">{{ $jobListing->personal_notes }}</div>
        </section>
    @endif
</div>
@endsection
