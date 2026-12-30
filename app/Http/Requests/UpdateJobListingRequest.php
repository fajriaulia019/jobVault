<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateJobListingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'company_name' => ['required', 'string', 'max:255'],
            'job_position' => ['required', 'string', 'max:255'],
            'job_description' => ['required', 'string', 'max:15000'],
            'requirements' => ['required', 'string', 'max:15000'],
            'location' => ['nullable', 'string', 'max:255'],
            'source_platform' => ['nullable', 'string', 'max:255'],
            'source_url' => ['nullable', 'url:http,https', 'max:255'],
            'date_discovered' => ['required', 'date'],
            'application_deadline' => ['nullable', 'date', 'after_or_equal:date_discovered'],
            'personal_notes' => ['nullable', 'string', 'max:5000'],
            'status' => [
                'required',
                Rule::in(['saved', 'interested', 'applied', 'assessment', 'interview', 'offered', 'rejected', 'withdrawn']),
            ],
            'date_applied' => ['nullable', 'date', 'after_or_equal:date_discovered'],
        ];
    }

    /**
     * Get custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => ':Attribute wajib diisi.',
            'string' => ':Attribute harus berupa teks.',
            'max' => ':Attribute maksimal :max karakter.',
            'date' => ':Attribute harus berupa tanggal yang valid.',
            'after_or_equal' => ':Attribute tidak boleh lebih awal dari :date.',
            'url' => ':Attribute harus berupa URL yang diawali http:// atau https://.',
            'status.in' => 'Status lamaran tidak dikenali.',
        ];
    }

    /**
     * Get custom attribute names for validation messages.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'company_name' => 'nama perusahaan',
            'job_position' => 'posisi pekerjaan',
            'job_description' => 'deskripsi pekerjaan',
            'requirements' => 'persyaratan',
            'location' => 'lokasi',
            'source_platform' => 'platform sumber',
            'source_url' => 'URL sumber',
            'date_discovered' => 'tanggal ditemukan',
            'application_deadline' => 'deadline lamaran',
            'personal_notes' => 'catatan pribadi',
            'status' => 'status lamaran',
            'date_applied' => 'tanggal dilamar',
        ];
    }
}
