<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ApplicationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status,
            'applied_at' => $this->created_at?->toIso8601String(),
            'opportunity' => [
                'id' => $this->opportunity->id,
                'title' => $this->opportunity->title,
            ],
            'candidate_name' => $this->candidateProfile->user->name,
        ];
    }
}