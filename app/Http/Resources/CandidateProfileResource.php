<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CandidateProfileResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'headline' => $this->headline,
            'city' => $this->city,
            'experience_years' => (int) $this->experience_years,
            'skills' => $this->skills->map(fn ($s) => ['id' => $s->id, 'name' => $s->name]),
            'educations' => $this->educations->map->only('institution', 'degree', 'start_year', 'end_year'),
            'experiences' => $this->experiences->map(fn ($e) => [
                'company_name' => $e->company_name,
                'job_title' => $e->job_title,
                'start_date' => $e->start_date->toDateString(),
                'end_date' => $e->end_date?->toDateString(),
            ]),
        ];
    }
}