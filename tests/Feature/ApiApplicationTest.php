<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiApplicationTest extends TestCase
{
    use RefreshDatabase;

    public function test_second_application_returns_409(): void
    {
        $employer = User::factory()->create(['role' => 'employer']);
        $candidate = User::factory()->create(['role' => 'candidate']);
        $candidate->candidateProfile()->create([]);

        $company = new Company(['name' => 'Demo', 'slug' => 'demo']);
        $company->owner_id = $employer->id;
        $company->save();

        $job = $company->opportunities()->create([
            'title' => 'Intern', 'description' => 'Demo', 'type' => 'internship', 'status' => 'active',
        ]);

        $url = "/api/v1/opportunities/{$job->id}/apply";

        $this->actingAs($candidate, 'sanctum')->postJson($url)->assertCreated();
        $this->actingAs($candidate, 'sanctum')->postJson($url)->assertStatus(409);
    }
}