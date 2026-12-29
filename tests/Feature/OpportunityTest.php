<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OpportunityTest extends TestCase
{
    use RefreshDatabase;

    public function test_employer_cannot_change_another_employers_job(): void
    {
        $a = User::factory()->create(['role' => 'employer']);
        $b = User::factory()->create(['role' => 'employer']);

        $company = new Company(['name' => 'B Co', 'slug' => 'b-co']);
        $company->owner_id = $b->id;
        $company->save();

        $job = $company->opportunities()->create([
            'title' => 'Intern',
            'description' => 'Demo',
            'type' => 'internship',
            'status' => 'active',
        ]);

        $data = ['title' => 'Hacked', 'description' => 'x', 'type' => 'job', 'status' => 'active'];

        $this->actingAs($a)->patchJson("/opportunities/{$job->id}", $data)->assertForbidden();
        $this->actingAs($a)->deleteJson("/opportunities/{$job->id}")->assertForbidden();
    }
}