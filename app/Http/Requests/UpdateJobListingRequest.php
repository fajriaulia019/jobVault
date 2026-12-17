<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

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
            'job_description' => ['required', 'string'],
            'requirements' => ['required', 'string'],
            'location' => ['nullable', 'string', 'max:255'],
            'source_platform' => ['nullable', 'string', 'max:255'],
            'source_url' => ['nullable', 'url', 'max:255'],
            'date_discovered' => ['required', 'date'],
            'application_deadline' => ['nullable', 'date', 'after_or_equal:date_discovered'],
            'personal_notes' => ['nullable', 'string'],
            'status' => ['required', 'in:saved,interested,applied,assessment,interview,offered,rejected,withdrawn'],
            'date_applied' => ['nullable', 'date', 'after_or_equal:date_discovered'],
        ];
    }
}
