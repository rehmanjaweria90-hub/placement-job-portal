<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\ApplicationStatusHistory;
use App\Models\CandidateProfile;
use App\Models\Company;
use App\Models\Opportunity;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Same seed gives the same "random" data every time.
        fake()->seed(1234);

        $skills = collect(['PHP', 'Laravel', 'Vue', 'MySQL', 'Git', 'CSS'])
            ->map(fn ($name) => Skill::create(['name' => $name]));

        // Two employers, so we can test that A cannot edit B's job.
        $jobs = collect();

        foreach (['a', 'b'] as $letter) {
            $owner = User::factory()->create([
                'email' => "employer{$letter}@example.test",
                'role' => 'employer',
            ]);

            $company = Company::create([
                'owner_id' => $owner->id,
                'name' => 'Demo Company '.strtoupper($letter),
                'slug' => "demo-company-{$letter}",
                'city' => 'Lahore',
                'verification_status' => 'verified',
            ]);

            for ($i = 1; $i <= 3; $i++) {
                $job = Opportunity::create([
                    'company_id' => $company->id,
                    'title' => fake()->jobTitle(),
                    'description' => fake()->paragraph(),
                    'type' => $i === 3 ? 'internship' : 'job',
                    'city' => 'Lahore',
                    'status' => 'active',
                    'published_at' => now(),
                ]);

                $job->skills()->attach($skills->random(2)->pluck('id'));
                $jobs->push($job);
            }
        }

        for ($i = 1; $i <= 10; $i++) {
            $user = User::factory()->create([
                'email' => "candidate{$i}@example.test",
                'role' => 'candidate',
            ]);

            $profile = CandidateProfile::create([
                'user_id' => $user->id,
                'headline' => 'Junior Developer',
                'city' => 'Abbottabad',
                'experience_years' => fake()->numberBetween(0, 3),
            ]);

            $profile->skills()->attach($skills->random(3)->pluck('id'));

            $profile->educations()->create([
                'institution' => 'Demo University',
                'degree' => 'BS Computer Science',
                'start_year' => 2022,
                'end_year' => 2026,
            ]);

            $profile->experiences()->create([
                'company_name' => 'Sample Studio',
                'job_title' => 'Intern',
                'start_date' => '2025-06-01',
                'end_date' => '2025-08-31',
            ]);

            // random(2) picks two different jobs, so there are no duplicates.
            foreach ($jobs->random(2) as $job) {
                $application = Application::create([
                    'candidate_profile_id' => $profile->id,
                    'opportunity_id' => $job->id,
                    'status' => 'submitted',
                ]);

                ApplicationStatusHistory::create([
                    'application_id' => $application->id,
                    'changed_by' => $user->id,
                    'to_status' => 'submitted',
                ]);
            }
        }
    }
}