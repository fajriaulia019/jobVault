@php
    $isEdit = isset($jobListing);
    $currentStatus = old('status', $isEdit ? $jobListing->status : 'saved');
    $showDateApplied = in_array($currentStatus, ['applied', 'assessment', 'interview', 'offered', 'rejected'], true);
    $statusOptions = [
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

@if($errors->any())
    <div role="alert" class="mb-6 border border-alert-ink/40 bg-alert-bg px-4 py-3 text-sm text-alert-ink">
        <p class="font-medium">Periksa isian berikut:</p>
        <ul class="mt-1 list-disc space-y-0.5 pl-5">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ $isEdit ? route('job-listings.update', $jobListing) : route('job-listings.store') }}" class="sheet space-y-5 p-4 sm:space-y-6 sm:p-6">
    @csrf
    @if($isEdit)
        @method('PUT')
    @endif

    <fieldset class="space-y-4 border-b border-rule pb-6">
        <legend class="text-base font-semibold tracking-tight text-ink sm:text-lg">Informasi lowongan</legend>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="company_name" class="block text-sm font-medium text-ink">Nama perusahaan <span class="text-alert-ink">*</span></label>
                <input type="text" name="company_name" id="company_name" value="{{ old('company_name', $isEdit ? $jobListing->company_name : '') }}" required @error('company_name') aria-invalid="true" aria-describedby="company_name-error" @enderror class="field-input mt-1.5 @error('company_name') border-alert-ink @enderror">
                @error('company_name') <p id="company_name-error" class="mt-1 text-sm text-alert-ink">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="job_position" class="block text-sm font-medium text-ink">Posisi pekerjaan <span class="text-alert-ink">*</span></label>
                <input type="text" name="job_position" id="job_position" value="{{ old('job_position', $isEdit ? $jobListing->job_position : '') }}" required @error('job_position') aria-invalid="true" aria-describedby="job_position-error" @enderror class="field-input mt-1.5 @error('job_position') border-alert-ink @enderror">
                @error('job_position') <p id="job_position-error" class="mt-1 text-sm text-alert-ink">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="location" class="block text-sm font-medium text-ink">Lokasi</label>
                <input type="text" name="location" id="location" value="{{ old('location', $isEdit ? $jobListing->location : '') }}" placeholder="Contoh: Jakarta, Remote, Hybrid" @error('location') aria-invalid="true" aria-describedby="location-error" @enderror class="field-input mt-1.5 @error('location') border-alert-ink @enderror">
                @error('location') <p id="location-error" class="mt-1 text-sm text-alert-ink">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="date_discovered" class="block text-sm font-medium text-ink">Tanggal ditemukan <span class="text-alert-ink">*</span></label>
                <input type="date" name="date_discovered" id="date_discovered" value="{{ old('date_discovered', $isEdit ? $jobListing->date_discovered->format('Y-m-d') : now()->format('Y-m-d')) }}" required @error('date_discovered') aria-invalid="true" aria-describedby="date_discovered-error" @enderror class="field-input mt-1.5 @error('date_discovered') border-alert-ink @enderror">
                @error('date_discovered') <p id="date_discovered-error" class="mt-1 text-sm text-alert-ink">{{ $message }}</p> @enderror
            </div>
        </div>
    </fieldset>

    <fieldset class="space-y-4 border-b border-rule pb-6">
        <legend class="text-base font-semibold tracking-tight text-ink sm:text-lg">Isi arsip</legend>
        <p class="text-xs text-muted">Disimpan apa adanya di JobVault, tetap bisa dibaca meski lowongan di sumber asal sudah ditutup atau dihapus.</p>
        <div>
            <label for="job_description" class="block text-sm font-medium text-ink">Deskripsi pekerjaan <span class="text-alert-ink">*</span></label>
            <textarea name="job_description" id="job_description" rows="6" required @error('job_description') aria-invalid="true" aria-describedby="job_description-error" @enderror class="field-input mt-1.5 @error('job_description') border-alert-ink @enderror">{{ old('job_description', $isEdit ? $jobListing->job_description : '') }}</textarea>
            @error('job_description') <p id="job_description-error" class="mt-1 text-sm text-alert-ink">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="requirements" class="block text-sm font-medium text-ink">Persyaratan <span class="text-alert-ink">*</span></label>
            <textarea name="requirements" id="requirements" rows="6" required @error('requirements') aria-invalid="true" aria-describedby="requirements-error" @enderror class="field-input mt-1.5 @error('requirements') border-alert-ink @enderror">{{ old('requirements', $isEdit ? $jobListing->requirements : '') }}</textarea>
            @error('requirements') <p id="requirements-error" class="mt-1 text-sm text-alert-ink">{{ $message }}</p> @enderror
        </div>
    </fieldset>

    <fieldset class="space-y-4 border-b border-rule pb-6">
        <legend class="text-base font-semibold tracking-tight text-ink sm:text-lg">Sumber lowongan</legend>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="source_platform" class="block text-sm font-medium text-ink">Platform sumber</label>
                <input type="text" name="source_platform" id="source_platform" value="{{ old('source_platform', $isEdit ? $jobListing->source_platform : '') }}" placeholder="Contoh: LinkedIn, JobStreet, Glints" @error('source_platform') aria-invalid="true" aria-describedby="source_platform-error" @enderror class="field-input mt-1.5 @error('source_platform') border-alert-ink @enderror">
                @error('source_platform') <p id="source_platform-error" class="mt-1 text-sm text-alert-ink">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="source_url" class="block text-sm font-medium text-ink">URL sumber</label>
                <input type="url" name="source_url" id="source_url" value="{{ old('source_url', $isEdit ? $jobListing->source_url : '') }}" placeholder="https://..." @error('source_url') aria-invalid="true" aria-describedby="source_url-error" @enderror class="field-input mt-1.5 @error('source_url') border-alert-ink @enderror">
                @error('source_url') <p id="source_url-error" class="mt-1 text-sm text-alert-ink">{{ $message }}</p> @enderror
            </div>
        </div>
        <p class="text-xs text-muted">Sumber hanya referensi tambahan, bukan satu-satunya tempat penyimpanan informasi.</p>
    </fieldset>

    <fieldset class="space-y-4">
        <legend class="text-base font-semibold tracking-tight text-ink sm:text-lg">Status lamaran dan catatan</legend>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="status" class="block text-sm font-medium text-ink">Status lamaran</label>
                <select name="status" id="status" @error('status') aria-invalid="true" aria-describedby="status-error" @enderror class="field-input mt-1.5 @error('status') border-alert-ink @enderror">
                    @foreach($statusOptions as $value => $label)
                        <option value="{{ $value }}" {{ $currentStatus == $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @error('status') <p id="status-error" class="mt-1 text-sm text-alert-ink">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="application_deadline" class="block text-sm font-medium text-ink">Deadline lamaran</label>
                <input type="date" name="application_deadline" id="application_deadline" value="{{ old('application_deadline', $isEdit ? $jobListing->application_deadline?->format('Y-m-d') : '') }}" @error('application_deadline') aria-invalid="true" aria-describedby="application_deadline-error" @enderror class="field-input mt-1.5 @error('application_deadline') border-alert-ink @enderror">
                @error('application_deadline') <p id="application_deadline-error" class="mt-1 text-sm text-alert-ink">{{ $message }}</p> @enderror
            </div>
        </div>
        <div id="date-applied-wrapper" class="{{ $showDateApplied ? '' : 'hidden' }}">
            <label for="date_applied" class="block text-sm font-medium text-ink">Tanggal dilamar</label>
            <input type="date" name="date_applied" id="date_applied" value="{{ old('date_applied', $isEdit ? $jobListing->date_applied?->format('Y-m-d') : '') }}" @error('date_applied') aria-invalid="true" aria-describedby="date_applied-error" @enderror class="field-input mt-1.5 @error('date_applied') border-alert-ink @enderror">
            <p class="mt-1 text-xs text-muted">Kosongkan untuk mencatat tanggal hari ini saat lamaran ditandai Dilamar.</p>
            @error('date_applied') <p id="date_applied-error" class="mt-1 text-sm text-alert-ink">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="personal_notes" class="block text-sm font-medium text-ink">Catatan pribadi</label>
            <textarea name="personal_notes" id="personal_notes" rows="3" @error('personal_notes') aria-invalid="true" aria-describedby="personal_notes-error" @enderror class="field-input mt-1.5 @error('personal_notes') border-alert-ink @enderror">{{ old('personal_notes', $isEdit ? $jobListing->personal_notes : '') }}</textarea>
            @error('personal_notes') <p id="personal_notes-error" class="mt-1 text-sm text-alert-ink">{{ $message }}</p> @enderror
        </div>
    </fieldset>

    <div class="flex flex-col-reverse gap-2 border-t border-rule pt-5 sm:flex-row sm:justify-end sm:gap-3">
        <a href="{{ $isEdit ? route('job-listings.show', $jobListing) : route('job-listings.index') }}" class="btn btn-quiet w-full sm:w-auto">Batal</a>
        <button type="submit" class="btn btn-primary w-full sm:w-auto" data-loading-label="{{ $isEdit ? 'Memperbarui...' : 'Menyimpan...' }}">
            {{ $isEdit ? 'Perbarui Lowongan' : 'Simpan Lowongan' }}
        </button>
    </div>
</form>

<script>
    const statusSelect = document.getElementById('status');
    const dateAppliedWrapper = document.getElementById('date-applied-wrapper');
    statusSelect.addEventListener('change', function () {
        const appliedStatuses = ['applied', 'assessment', 'interview', 'offered', 'rejected'];
        dateAppliedWrapper.classList.toggle('hidden', !appliedStatuses.includes(this.value));
    });
</script>
