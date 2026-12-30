@php
    $isEditSidebar = isset($jobListing);
    $requiredFields = [
        'company_name' => [
            'label' => 'Nama perusahaan',
            'value' => old('company_name', $isEditSidebar ? $jobListing->company_name : ''),
        ],
        'job_position' => [
            'label' => 'Posisi pekerjaan',
            'value' => old('job_position', $isEditSidebar ? $jobListing->job_position : ''),
        ],
        'date_discovered' => [
            'label' => 'Tanggal ditemukan',
            'value' => old('date_discovered', $isEditSidebar ? $jobListing->date_discovered->format('Y-m-d') : now()->format('Y-m-d')),
        ],
        'job_description' => [
            'label' => 'Deskripsi pekerjaan',
            'value' => old('job_description', $isEditSidebar ? $jobListing->job_description : ''),
        ],
        'requirements' => [
            'label' => 'Persyaratan',
            'value' => old('requirements', $isEditSidebar ? $jobListing->requirements : ''),
        ],
    ];
    $filledRequired = collect($requiredFields)
        ->filter(fn (array $field): bool => trim((string) $field['value']) !== '')
        ->count();
    $totalRequired = count($requiredFields);
    $completenessPercent = $totalRequired > 0 ? ($filledRequired / $totalRequired) * 100 : 0;
@endphp

<aside class="min-w-0 space-y-4 lg:sticky lg:top-24" aria-label="Ringkasan pengisian arsip">
    <section class="sheet p-4 sm:p-5" aria-labelledby="completeness-title">
        <div class="flex items-baseline justify-between gap-2">
            <h2 id="completeness-title" class="text-base font-semibold tracking-tight text-ink">Kelengkapan wajib</h2>
            <p class="text-xs tabular-nums text-muted" data-completeness-count>{{ $filledRequired }} dari {{ $totalRequired }} terisi</p>
        </div>
        <div class="mt-3 h-2 overflow-hidden rounded-full bg-gray-200" role="progressbar" aria-label="Kelengkapan isian wajib" aria-valuemin="0" aria-valuemax="{{ $totalRequired }}" aria-valuenow="{{ $filledRequired }}" data-completeness-bar>
            <div class="h-full rounded-full bg-forest transition-[width] duration-200" style="width: {{ $completenessPercent }}%" data-completeness-fill></div>
        </div>
        <ul class="mt-4 space-y-2 text-sm">
            @foreach($requiredFields as $field => $data)
                @php
                    $isFilled = trim((string) $data['value']) !== '';
                @endphp
                <li>
                    <a href="#{{ $field }}" class="-mx-2 flex min-h-11 items-center justify-between gap-3 rounded-md px-2 py-1.5 text-ink transition-colors hover:bg-paper" data-required-item="{{ $field }}">
                        <span>{{ $data['label'] }}</span>
                        <span class="shrink-0 text-xs font-medium {{ $isFilled ? 'text-ok-ink' : 'text-muted' }}" data-required-state>{{ $isFilled ? 'Terisi' : 'Belum' }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
        <p class="mt-3 text-xs text-muted">
            @if($isEditSidebar)
                Perbarui field yang perlu diubah. Tanggal ditemukan bisa disesuaikan bila lowongan tercatat di tanggal lain.
            @else
                Tanggal ditemukan terisi otomatis dengan tanggal hari ini. Ubah bila lowongan ditemukan di tanggal lain.
            @endif
        </p>
    </section>

    <section class="rounded-xl border border-rule bg-paper p-4 sm:p-5" aria-labelledby="archive-note-title">
        <h2 id="archive-note-title" class="text-base font-semibold tracking-tight text-ink">Yang disimpan</h2>
        <p class="mt-2 text-sm leading-6 text-muted">Deskripsi dan persyaratan disimpan utuh di JobVault. Tautan sumber hanya pelengkap, jadi arsip tetap terbaca meski lowongan aslinya sudah ditutup.</p>
    </section>
</aside>
