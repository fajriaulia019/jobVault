@extends('layouts.app')

@section('title', 'Edit Lowongan - JobVault')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Edit Lowongan</h1>
        <p class="mt-1 text-sm text-gray-500">Perbarui informasi lowongan kerja</p>
    </div>

    <div class="bg-white shadow rounded-lg">
        <form method="POST" action="{{ route('job-listings.update', $jobListing) }}" class="space-y-6 p-6">
            @csrf
            @method('PUT')

            <!-- Company Name -->
            <div>
                <label for="company_name" class="block text-sm font-medium text-gray-700">
                    Nama Perusahaan <span class="text-red-500">*</span>
                </label>
                <input type="text" name="company_name" id="company_name" value="{{ old('company_name', $jobListing->company_name) }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm @error('company_name') border-red-500 @enderror">
                @error('company_name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Job Position -->
            <div>
                <label for="job_position" class="block text-sm font-medium text-gray-700">
                    Posisi Pekerjaan <span class="text-red-500">*</span>
                </label>
                <input type="text" name="job_position" id="job_position" value="{{ old('job_position', $jobListing->job_position) }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm @error('job_position') border-red-500 @enderror">
                @error('job_position')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Job Description -->
            <div>
                <label for="job_description" class="block text-sm font-medium text-gray-700">
                    Deskripsi Pekerjaan <span class="text-red-500">*</span>
                </label>
                <textarea name="job_description" id="job_description" rows="6" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm @error('job_description') border-red-500 @enderror">{{ old('job_description', $jobListing->job_description) }}</textarea>
                @error('job_description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Requirements -->
            <div>
                <label for="requirements" class="block text-sm font-medium text-gray-700">
                    Persyaratan <span class="text-red-500">*</span>
                </label>
                <textarea name="requirements" id="requirements" rows="6" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm @error('requirements') border-red-500 @enderror">{{ old('requirements', $jobListing->requirements) }}</textarea>
                @error('requirements')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Location -->
            <div>
                <label for="location" class="block text-sm font-medium text-gray-700">
                    Lokasi
                </label>
                <input type="text" name="location" id="location" value="{{ old('location', $jobListing->location) }}" placeholder="Contoh: Jakarta, Remote, Hybrid" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm @error('location') border-red-500 @enderror">
                @error('location')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Source Platform -->
            <div>
                <label for="source_platform" class="block text-sm font-medium text-gray-700">
                    Platform Sumber
                </label>
                <input type="text" name="source_platform" id="source_platform" value="{{ old('source_platform', $jobListing->source_platform) }}" placeholder="Contoh: LinkedIn, JobStreet, Glints" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm @error('source_platform') border-red-500 @enderror">
                @error('source_platform')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Source URL -->
            <div>
                <label for="source_url" class="block text-sm font-medium text-gray-700">
                    URL Sumber
                </label>
                <input type="url" name="source_url" id="source_url" value="{{ old('source_url', $jobListing->source_url) }}" placeholder="https://..." class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm @error('source_url') border-red-500 @enderror">
                @error('source_url')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Date Discovered -->
            <div>
                <label for="date_discovered" class="block text-sm font-medium text-gray-700">
                    Tanggal Ditemukan <span class="text-red-500">*</span>
                </label>
                <input type="date" name="date_discovered" id="date_discovered" value="{{ old('date_discovered', $jobListing->date_discovered->format('Y-m-d')) }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm @error('date_discovered') border-red-500 @enderror">
                @error('date_discovered')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Application Deadline -->
            <div>
                <label for="application_deadline" class="block text-sm font-medium text-gray-700">
                    Deadline Lamaran
                </label>
                <input type="date" name="application_deadline" id="application_deadline" value="{{ old('application_deadline', $jobListing->application_deadline?->format('Y-m-d')) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm @error('application_deadline') border-red-500 @enderror">
                @error('application_deadline')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Personal Notes -->
            <div>
                <label for="personal_notes" class="block text-sm font-medium text-gray-700">
                    Catatan Pribadi
                </label>
                <textarea name="personal_notes" id="personal_notes" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm @error('personal_notes') border-red-500 @enderror">{{ old('personal_notes', $jobListing->personal_notes) }}</textarea>
                @error('personal_notes')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Status -->
            <div>
                <label for="status" class="block text-sm font-medium text-gray-700">
                    Status <span class="text-red-500">*</span>
                </label>
                <select name="status" id="status" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm @error('status') border-red-500 @enderror">
                    <option value="saved" {{ old('status', $jobListing->status) == 'saved' ? 'selected' : '' }}>Tersimpan</option>
                    <option value="interested" {{ old('status', $jobListing->status) == 'interested' ? 'selected' : '' }}>Tertarik</option>
                    <option value="applied" {{ old('status', $jobListing->status) == 'applied' ? 'selected' : '' }}>Dilamar</option>
                    <option value="assessment" {{ old('status', $jobListing->status) == 'assessment' ? 'selected' : '' }}>Assessment</option>
                    <option value="interview" {{ old('status', $jobListing->status) == 'interview' ? 'selected' : '' }}>Interview</option>
                    <option value="offered" {{ old('status', $jobListing->status) == 'offered' ? 'selected' : '' }}>Ditawarkan</option>
                    <option value="rejected" {{ old('status', $jobListing->status) == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                    <option value="withdrawn" {{ old('status', $jobListing->status) == 'withdrawn' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
                @error('status')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Date Applied (conditional) -->
            <div id="date-applied-wrapper" style="display: {{ in_array(old('status', $jobListing->status), ['applied', 'assessment', 'interview', 'offered', 'rejected']) ? 'block' : 'none' }}">
                <label for="date_applied" class="block text-sm font-medium text-gray-700">
                    Tanggal Dilamar
                </label>
                <input type="date" name="date_applied" id="date_applied" value="{{ old('date_applied', $jobListing->date_applied?->format('Y-m-d')) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm @error('date_applied') border-red-500 @enderror">
                @error('date_applied')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Actions -->
            <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200">
                <a href="{{ route('job-listings.show', $jobListing) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                    Batal
                </a>
                <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700">
                    Perbarui Lowongan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const statusSelect = document.getElementById('status');
    const dateAppliedWrapper = document.getElementById('date-applied-wrapper');
    
    statusSelect.addEventListener('change', function() {
        const appliedStatuses = ['applied', 'assessment', 'interview', 'offered', 'rejected'];
        if (appliedStatuses.includes(this.value)) {
            dateAppliedWrapper.style.display = 'block';
        } else {
            dateAppliedWrapper.style.display = 'none';
        }
    });
});
</script>
@endsection
