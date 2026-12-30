@extends('layouts.app')

@section('title'){{ $jobListing->job_position }} - {{ $jobListing->company_name }}@endsection

@section('content')
@php
    $statusDescriptions = [
        'saved' => 'Lowongan baru diarsipkan dan belum ditandai tertarik atau dilamar.',
        'interested' => 'Kamu tertarik dan berencana melamar.',
        'applied' => 'Lamaran sudah dikirim.',
        'assessment' => 'Sedang menjalani tahap tes atau assessment.',
        'interview' => 'Sedang menjalani tahap wawancara.',
        'offered' => 'Mendapatkan penawaran pekerjaan.',
        'rejected' => 'Lamaran ditolak.',
        'withdrawn' => 'Kamu membatalkan proses lamaran ini.',
    ];
    $descriptionWords = count(preg_split('/\s+/u', trim($jobListing->job_description), -1, PREG_SPLIT_NO_EMPTY));
    $requirementWords = count(preg_split('/\s+/u', trim($jobListing->requirements), -1, PREG_SPLIT_NO_EMPTY));
@endphp

<div class="mx-auto max-w-5xl space-y-5 sm:space-y-7">
    <a href="{{ route('job-listings.index') }}" class="btn btn-secondary w-full sm:w-auto">Kembali ke Arsip Lowongan</a>

    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div class="min-w-0">
            <h1 class="break-words text-2xl font-semibold tracking-tight text-ink sm:text-3xl">{{ $jobListing->job_position }}</h1>
            <p class="mt-1 break-words text-base text-muted sm:text-lg">{{ $jobListing->company_name }}</p>
            <div class="mt-3 flex flex-wrap items-center gap-2">
                @include('partials.status-tag', ['status' => $jobListing->status])
                @if($jobListing->deadline_urgency)
                    @include('partials.deadline-tag', ['urgency' => $jobListing->deadline_urgency])
                @endif
            </div>
        </div>
        <div class="flex flex-col gap-2 sm:flex-row sm:shrink-0">
            <a href="{{ route('job-listings.edit', $jobListing) }}" class="btn btn-info w-full sm:w-auto">Ubah Arsip</a>
            <form method="POST" action="{{ route('job-listings.destroy', $jobListing) }}" onsubmit="return confirm('Yakin ingin menghapus lowongan ini?');" class="w-full sm:w-auto">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger w-full sm:w-auto" data-loading-label="Menghapus...">Hapus</button>
            </form>
        </div>
    </div>

    <section aria-label="Ringkasan lamaran" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <article class="archive-card p-4 sm:p-5">
            <p class="text-xs font-medium text-muted">Status lamaran</p>
            <div class="mt-2">
                @include('partials.status-tag', ['status' => $jobListing->status])
            </div>
            <p class="mt-2 text-sm leading-6 text-muted">{{ $statusDescriptions[$jobListing->status] ?? 'Status lamaran tersimpan di arsip.' }}</p>
            <a href="{{ route('job-listings.edit', $jobListing) }}" class="mt-2 inline-flex min-h-11 items-center text-sm font-medium text-forest underline-offset-2 hover:underline">Perbarui status</a>
        </article>

        <article class="archive-card p-4 sm:p-5">
            <p class="text-xs font-medium text-muted">Deadline lamaran</p>
            @if($jobListing->application_deadline)
                <p class="mt-1 tabular-nums text-lg font-semibold text-ink">{{ $jobListing->application_deadline->format('d M Y') }}</p>
                @if($jobListing->deadline_urgency)
                    <div class="mt-1.5">
                        @include('partials.deadline-tag', ['urgency' => $jobListing->deadline_urgency])
                    </div>
                    <p class="mt-2 text-sm leading-6 text-muted">Muncul sebagai peringatan deadline di dashboard selama lowongan belum dilamar.</p>
                @else
                    <p class="mt-2 text-sm leading-6 text-muted">Lowongan sudah dilamar, jadi deadline tidak lagi ditampilkan sebagai peringatan.</p>
                @endif
            @else
                <p class="mt-1 text-sm font-medium text-ink">Tidak ditentukan</p>
                <p class="mt-2 text-sm leading-6 text-muted">Lowongan tanpa deadline tidak menghasilkan peringatan.</p>
            @endif
        </article>

        <article class="archive-card p-4 sm:p-5">
            <p class="text-xs font-medium text-muted">Tanggal ditemukan</p>
            <p class="mt-1 tabular-nums text-lg font-semibold text-ink">{{ $jobListing->date_discovered->format('d M Y') }}</p>
            <p class="mt-2 text-sm leading-6 text-muted">Diarsipkan ke JobVault pada {{ $jobListing->created_at->format('d M Y') }}.</p>
        </article>

        <article class="archive-card p-4 sm:p-5">
            <p class="text-xs font-medium text-muted">Tanggal dilamar</p>
            <p class="mt-1 tabular-nums text-lg font-semibold text-ink">{{ $jobListing->date_applied?->format('d M Y') ?? 'Belum dilamar' }}</p>
            <p class="mt-2 text-sm leading-6 text-muted">{{ $jobListing->date_applied ? 'Tercatat saat lamaran dikirim.' : 'Terisi otomatis saat status menunjukkan lamaran sudah dikirim.' }}</p>
        </article>
    </section>

    <div class="grid gap-4 sm:gap-5 lg:grid-cols-2">
        <section class="archive-card p-4 sm:p-6" aria-labelledby="description-title">
            <div class="flex flex-wrap items-baseline justify-between gap-2">
                <h2 id="description-title" class="text-lg font-semibold tracking-tight text-ink sm:text-xl">Deskripsi pekerjaan</h2>
                <span class="text-xs tabular-nums text-muted">{{ number_format($descriptionWords, 0, ',', '.') }} kata</span>
            </div>
            <div class="mt-3 whitespace-pre-wrap break-words text-sm leading-7 text-ink">{{ $jobListing->job_description }}</div>
        </section>

        <section class="archive-card p-4 sm:p-6" aria-labelledby="requirements-title">
            <div class="flex flex-wrap items-baseline justify-between gap-2">
                <h2 id="requirements-title" class="text-lg font-semibold tracking-tight text-ink sm:text-xl">Persyaratan</h2>
                <span class="text-xs tabular-nums text-muted">{{ number_format($requirementWords, 0, ',', '.') }} kata</span>
            </div>
            <div class="mt-3 whitespace-pre-wrap break-words text-sm leading-7 text-ink">{{ $jobListing->requirements }}</div>
        </section>
    </div>

    <section aria-label="Lokasi dan sumber lowongan" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <article class="archive-card min-w-0 p-4 sm:p-5">
            <h2 class="text-sm font-semibold tracking-tight text-ink">Lokasi</h2>
            <p class="mt-2 break-words text-sm leading-6 text-muted">{{ $jobListing->location ?? 'Tidak disebutkan' }}</p>
        </article>

        <article class="archive-card min-w-0 p-4 sm:p-5">
            <h2 class="text-sm font-semibold tracking-tight text-ink">Platform sumber</h2>
            <p class="mt-2 break-words text-sm leading-6 text-muted">{{ $jobListing->source_platform ?? 'Tidak dicatat' }}</p>
        </article>

        <article class="archive-card p-4 sm:col-span-2 sm:p-5 lg:col-span-1">
            <h2 class="text-sm font-semibold tracking-tight text-ink">URL sumber</h2>
            @if($jobListing->source_url)
                <a href="{{ $jobListing->source_url }}" target="_blank" rel="noopener noreferrer" class="mt-2 block break-all text-sm font-medium text-forest underline underline-offset-2 hover:no-underline">{{ $jobListing->source_url }}</a>
                <p class="mt-2 text-xs leading-5 text-muted">Tautan hanya referensi dan bisa sudah tidak aktif. Isi arsip tetap tersimpan di JobVault.</p>
            @else
                <p class="mt-2 text-sm leading-6 text-muted">Tidak ada tautan sumber.</p>
            @endif
        </article>
    </section>

    @if($jobListing->personal_notes)
        <section class="archive-card border-note-ink/40 bg-note-bg p-4 sm:p-6" aria-labelledby="notes-title">
            <h2 id="notes-title" class="text-lg font-semibold tracking-tight text-note-ink sm:text-xl">Catatan pribadi</h2>
            <div class="mt-3 whitespace-pre-wrap break-words text-sm leading-7 text-ink">{{ $jobListing->personal_notes }}</div>
        </section>
    @endif
</div>
@endsection
