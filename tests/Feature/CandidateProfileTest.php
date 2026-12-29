<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CandidateProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_a_candidate_can_save_a_profile(): void
    {
        $candidate = User::factory()->create(['role' => 'candidate']);
        $employer = User::factory()->create(['role' => 'employer']);

        $this->actingAs($candidate)
            ->putJson('/candidate-profile', ['headline' => 'Developer'])
            ->assertSuccessful();

        $this->actingAs($employer)
            ->putJson('/candidate-profile', ['headline' => 'Developer'])
            ->assertForbidden();
    }
}