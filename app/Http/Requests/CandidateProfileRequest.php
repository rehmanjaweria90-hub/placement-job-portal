<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CandidateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->role === 'candidate';
    }

    public function rules(): array
    {
        return [
            'headline' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
            'experience_years' => ['sometimes', 'integer', 'between:0,50'],
            'skills' => ['sometimes', 'array'],
            'skills.*' => ['integer', 'distinct', 'exists:skills,id'],
            'educations' => ['sometimes', 'array'],
            'educations.*.institution' => ['required', 'string', 'max:255'],
            'educations.*.degree' => ['required', 'string', 'max:255'],
            'educations.*.start_year' => ['required', 'integer', 'between:1950,2100'],
            'educations.*.end_year' => ['nullable', 'integer', 'between:1950,2100'],
            'experiences' => ['sometimes', 'array'],
            'experiences.*.company_name' => ['required', 'string', 'max:255'],
            'experiences.*.job_title' => ['required', 'string', 'max:255'],
            'experiences.*.start_date' => ['required', 'date'],
            'experiences.*.end_date' => ['nullable', 'date'],
        ];
    }
}