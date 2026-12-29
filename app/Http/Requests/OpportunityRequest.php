<?php

namespace App\Http\Requests;

use App\Models\Opportunity;
use Illuminate\Foundation\Http\FormRequest;

class OpportunityRequest extends FormRequest
{
    public function authorize(): bool
    {
        $job = $this->route('opportunity');

        return $job
            ? $this->user()->can('update', $job)
            : $this->user()->can('create', Opportunity::class);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'type' => ['required', 'in:job,internship'],
            'city' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:draft,active,closed'],
        ];
    }
}