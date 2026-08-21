<?php

namespace App\Http\Requests;

use App\Enums\ApplicationStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateJobApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'company_name' => ['required', 'string', 'max:255'],

            'job_title' => ['required', 'string', 'max:255'],

            'location' => ['nullable', 'string', 'max:255'],

            'job_type' => [
                'nullable',
                'string',
                Rule::in([
                    'full-time',
                    'part-time',
                    'contract',
                    'internship',
                    'freelance',
                ]),
            ],

            'status' => [
                'required',
                Rule::enum(ApplicationStatus::class),
            ],

            'salary' => ['nullable', 'string', 'max:255'],

            'job_url' => ['nullable', 'url', 'max:255'],

            'applied_date' => ['nullable', 'date'],

            'notes' => ['nullable', 'string'],
        ];
    }
}
