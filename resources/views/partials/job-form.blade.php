@php
    $isEdit = isset($jobListing);
    $currentStatus = old('status', $isEdit ? $jobListing->status : 'saved');
    $appliedStatuses = ['applied', 'assessment', 'interview', 'offered', 'rejected'];
    $showDateApplied = in_array($currentStatus, $appliedStatuses, true);
    $statusOptions = [
        'saved' => ['label' => 'Tersimpan', 'description' => 'Lowongan baru diarsipkan dan belum ditandai tertarik atau dilamar.'],
        'interested' => ['label' => 'Tertarik', 'description' => 'Kamu tertarik dan berencana melamar.'],
        'applied' => ['label' => 'Dilamar', 'description' => 'Lamaran sudah dikirim. Tanggal dilamar dicatat otomatis bila dikosongkan.'],
        'assessment' => ['label' => 'Assessment', 'description' => 'Sedang menjalani tahap tes atau assessment.'],
        'interview' => ['label' => 'Interview', 'description' => 'Sedang menjalani tahap wawancara.'],
        'offered' => ['label' => 'Ditawarkan', 'description' => 'Mendapatkan penawaran pekerjaan.'],
        'rejected' => ['label' => 'Ditolak', 'description' => 'Lamaran ditolak.'],
        'withdrawn' => ['label' => 'Dibatalkan', 'description' => 'Kamu membatalkan proses lamaran ini.'],
    ];
    $platforms = $platforms ?? collect();
    $jobDescriptionValue = old('job_description', $isEdit ? $jobListing->job_description : '');
    $requirementsValue = old('requirements', $isEdit ? $jobListing->requirements : '');
    $personalNotesValue = old('personal_notes', $isEdit ? $jobListing->personal_notes : '');
    $requiredMark = '<span class="text-alert-ink" aria-hidden="true">*</span><span class="sr-only"> wajib</span>';
@endphp

@if($errors->any())
    <div role="alert" class="mb-6 border border-alert-ink/40 bg-alert-bg px-4 py-3 text-sm text-alert-ink">
        <p class="font-medium">Ada {{ $errors->count() }} isian yang perlu diperbaiki:</p>
        <ul class="mt-1 list-disc space-y-0.5 pl-5">
            @foreach($errors->getMessages() as $field => $messages)
                @foreach($messages as $message)
                    <li><a href="#{{ $field }}" class="underline underline-offset-2 hover:no-underline">{{ $message }}</a></li>
                @endforeach
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ $isEdit ? route('job-listings.update', $jobListing) : route('job-listings.store') }}" class="sheet space-y-5 p-4 sm:space-y-6 sm:p-6" data-job-form>
    @csrf
    @if($isEdit)
        @method('PUT')
    @endif

    <p class="text-xs text-muted">Tanda {!! $requiredMark !!} berarti wajib diisi. Field lain boleh dikosongkan.</p>

    <fieldset class="space-y-4 border-b border-rule pb-6">
        <legend class="text-base font-semibold tracking-tight text-ink sm:text-lg">Informasi lowongan</legend>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="company_name" class="block text-sm font-medium text-ink">Nama perusahaan {!! $requiredMark !!}</label>
                <input type="text" name="company_name" id="company_name" value="{{ old('company_name', $isEdit ? $jobListing->company_name : '') }}" maxlength="255" required autocomplete="organization" data-required-field @error('company_name') aria-invalid="true" aria-describedby="company_name-error" @enderror class="field-input mt-1.5 @error('company_name') border-alert-ink @enderror">
                @error('company_name') <p id="company_name-error" class="mt-1 text-sm text-alert-ink">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="job_position" class="block text-sm font-medium text-ink">Posisi pekerjaan {!! $requiredMark !!}</label>
                <input type="text" name="job_position" id="job_position" value="{{ old('job_position', $isEdit ? $jobListing->job_position : '') }}" maxlength="255" required autocomplete="organization-title" data-required-field @error('job_position') aria-invalid="true" aria-describedby="job_position-error" @enderror class="field-input mt-1.5 @error('job_position') border-alert-ink @enderror">
                @error('job_position') <p id="job_position-error" class="mt-1 text-sm text-alert-ink">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="location" class="block text-sm font-medium text-ink">Lokasi <span class="font-normal text-muted">(opsional)</span></label>
                <input type="text" name="location" id="location" value="{{ old('location', $isEdit ? $jobListing->location : '') }}" maxlength="255" placeholder="Contoh: Jakarta, Remote, Hybrid" @error('location') aria-invalid="true" aria-describedby="location-error" @enderror class="field-input mt-1.5 @error('location') border-alert-ink @enderror">
                @error('location') <p id="location-error" class="mt-1 text-sm text-alert-ink">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="date_discovered" class="block text-sm font-medium text-ink">Tanggal ditemukan {!! $requiredMark !!}</label>
                <input type="date" name="date_discovered" id="date_discovered" value="{{ old('date_discovered', $isEdit ? $jobListing->date_discovered->format('Y-m-d') : now()->format('Y-m-d')) }}" required data-required-field @error('date_discovered') aria-invalid="true" aria-describedby="date_discovered-error" @enderror class="field-input mt-1.5 @error('date_discovered') border-alert-ink @enderror">
                @error('date_discovered') <p id="date_discovered-error" class="mt-1 text-sm text-alert-ink">{{ $message }}</p> @enderror
            </div>
        </div>
    </fieldset>

    <fieldset class="space-y-4 border-b border-rule pb-6">
        <legend class="text-base font-semibold tracking-tight text-ink sm:text-lg">Isi arsip</legend>
        <p class="text-xs text-muted">Disimpan apa adanya di JobVault, tetap bisa dibaca meski lowongan di sumber asal sudah ditutup atau dihapus.</p>
        <div>
            <label for="job_description" class="block text-sm font-medium text-ink">Deskripsi pekerjaan {!! $requiredMark !!}</label>
            <textarea name="job_description" id="job_description" rows="6" maxlength="15000" required data-required-field @error('job_description') aria-invalid="true" aria-describedby="job_description-error" @enderror class="field-input mt-1.5 @error('job_description') border-alert-ink @enderror">{{ $jobDescriptionValue }}</textarea>
            <p class="mt-1 text-right text-xs tabular-nums text-muted" data-char-count-for="job_description" aria-hidden="true">{{ number_format(mb_strlen($jobDescriptionValue), 0, ',', '.') }} karakter</p>
            @error('job_description') <p id="job_description-error" class="mt-1 text-sm text-alert-ink">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="requirements" class="block text-sm font-medium text-ink">Persyaratan {!! $requiredMark !!}</label>
            <textarea name="requirements" id="requirements" rows="6" maxlength="15000" required data-required-field @error('requirements') aria-invalid="true" aria-describedby="requirements-error" @enderror class="field-input mt-1.5 @error('requirements') border-alert-ink @enderror">{{ $requirementsValue }}</textarea>
            <p class="mt-1 text-right text-xs tabular-nums text-muted" data-char-count-for="requirements" aria-hidden="true">{{ number_format(mb_strlen($requirementsValue), 0, ',', '.') }} karakter</p>
            @error('requirements') <p id="requirements-error" class="mt-1 text-sm text-alert-ink">{{ $message }}</p> @enderror
        </div>
    </fieldset>

    <fieldset class="space-y-4 border-b border-rule pb-6">
        <legend class="text-base font-semibold tracking-tight text-ink sm:text-lg">Sumber lowongan</legend>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="source_platform" class="block text-sm font-medium text-ink">Platform sumber <span class="font-normal text-muted">(opsional)</span></label>
                <input type="text" name="source_platform" id="source_platform" value="{{ old('source_platform', $isEdit ? $jobListing->source_platform : '') }}" maxlength="255" placeholder="Contoh: LinkedIn, JobStreet, Glints" list="source-platform-options" @error('source_platform') aria-invalid="true" aria-describedby="source_platform-error" @enderror class="field-input mt-1.5 @error('source_platform') border-alert-ink @enderror">
                <datalist id="source-platform-options">
                    @foreach($platforms as $platform)
                        <option value="{{ $platform }}"></option>
                    @endforeach
                </datalist>
                @error('source_platform') <p id="source_platform-error" class="mt-1 text-sm text-alert-ink">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="source_url" class="block text-sm font-medium text-ink">URL sumber <span class="font-normal text-muted">(opsional)</span></label>
                <input type="url" name="source_url" id="source_url" value="{{ old('source_url', $isEdit ? $jobListing->source_url : '') }}" maxlength="255" placeholder="https://..." @error('source_url') aria-invalid="true" aria-describedby="source_url-error" @enderror class="field-input mt-1.5 @error('source_url') border-alert-ink @enderror">
                @error('source_url') <p id="source_url-error" class="mt-1 text-sm text-alert-ink">{{ $message }}</p> @enderror
            </div>
        </div>
        <p class="text-xs text-muted">Sumber hanya referensi tambahan, bukan satu-satunya tempat penyimpanan informasi. URL harus diawali http:// atau https://.</p>
    </fieldset>

    <fieldset class="space-y-4">
        <legend class="text-base font-semibold tracking-tight text-ink sm:text-lg">Status lamaran dan catatan</legend>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="status" class="block text-sm font-medium text-ink">Status lamaran</label>
                <select name="status" id="status" data-status-select aria-describedby="status-hint{{ $errors->has('status') ? ' status-error' : '' }}" @error('status') aria-invalid="true" @enderror class="field-input mt-1.5 @error('status') border-alert-ink @enderror">
                    @foreach($statusOptions as $value => $option)
                        <option value="{{ $value }}" data-description="{{ $option['description'] }}" {{ $currentStatus == $value ? 'selected' : '' }}>{{ $option['label'] }}</option>
                    @endforeach
                </select>
                <p id="status-hint" class="mt-1 text-xs text-muted" data-status-hint>{{ $statusOptions[$currentStatus]['description'] ?? '' }}</p>
                @error('status') <p id="status-error" class="mt-1 text-sm text-alert-ink">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="application_deadline" class="block text-sm font-medium text-ink">Deadline lamaran <span class="font-normal text-muted">(opsional)</span></label>
                <input type="date" name="application_deadline" id="application_deadline" value="{{ old('application_deadline', $isEdit ? $jobListing->application_deadline?->format('Y-m-d') : '') }}" data-deadline-input @error('application_deadline') aria-invalid="true" aria-describedby="deadline-hint{{ $errors->has('application_deadline') ? ' application_deadline-error' : '' }}" @enderror class="field-input mt-1.5 @error('application_deadline') border-alert-ink @enderror">
                <p id="deadline-hint" class="mt-1.5 text-xs text-muted" data-deadline-preview aria-live="polite">Kosongkan bila tidak ada batas waktu. Peringatan hanya muncul untuk lowongan yang belum dilamar.</p>
                @error('application_deadline') <p id="application_deadline-error" class="mt-1 text-sm text-alert-ink">{{ $message }}</p> @enderror
            </div>
        </div>
        <div id="date-applied-wrapper" class="{{ $showDateApplied ? '' : 'hidden' }}">
            <label for="date_applied" class="block text-sm font-medium text-ink">Tanggal dilamar <span class="font-normal text-muted">(opsional)</span></label>
            <input type="date" name="date_applied" id="date_applied" value="{{ old('date_applied', $isEdit ? $jobListing->date_applied?->format('Y-m-d') : '') }}" @disabled(! $showDateApplied) @error('date_applied') aria-invalid="true" aria-describedby="date_applied-error" @enderror class="field-input mt-1.5 @error('date_applied') border-alert-ink @enderror">
            <p class="mt-1 text-xs text-muted">Kosongkan untuk mencatat tanggal hari ini saat status menunjukkan lamaran sudah dikirim.</p>
            @error('date_applied') <p id="date_applied-error" class="mt-1 text-sm text-alert-ink">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="personal_notes" class="block text-sm font-medium text-ink">Catatan pribadi <span class="font-normal text-muted">(opsional)</span></label>
            <textarea name="personal_notes" id="personal_notes" rows="3" maxlength="5000" @error('personal_notes') aria-invalid="true" aria-describedby="personal_notes-error" @enderror class="field-input mt-1.5 @error('personal_notes') border-alert-ink @enderror">{{ $personalNotesValue }}</textarea>
            <p class="mt-1 text-right text-xs tabular-nums text-muted" data-char-count-for="personal_notes" aria-hidden="true">{{ number_format(mb_strlen($personalNotesValue), 0, ',', '.') }} karakter</p>
            @error('personal_notes') <p id="personal_notes-error" class="mt-1 text-sm text-alert-ink">{{ $message }}</p> @enderror
        </div>
    </fieldset>

    <div class="flex flex-col-reverse gap-2 border-t border-rule pt-5 sm:flex-row sm:justify-end sm:gap-3">
        <a href="{{ $isEdit ? route('job-listings.show', $jobListing) : route('job-listings.index') }}" class="btn btn-secondary w-full sm:w-auto">Batal</a>
        <button type="submit" class="btn btn-primary w-full sm:w-auto" data-loading-label="{{ $isEdit ? 'Memperbarui...' : 'Menyimpan...' }}">
            {{ $isEdit ? 'Perbarui Lowongan' : 'Simpan Lowongan' }}
        </button>
    </div>
</form>
