<?php

namespace App\Services;

use App\Models\CandidateProfile;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class CandidateProfileService
{
    // Creates the profile the first time, updates it after that.
    public function save(User $user, array $data): CandidateProfile
    {
        return DB::transaction(function () use ($user, $data) {
            $profile = $user->candidateProfile()->firstOrNew();
            $profile->fill(Arr::only($data, ['headline', 'city', 'experience_years']));
            $profile->save();

            if (array_key_exists('skills', $data)) {
                $profile->skills()->sync($data['skills']);
            }

            foreach (['educations', 'experiences'] as $list) {
                if (array_key_exists($list, $data)) {
                    $profile->$list()->delete();
                    $profile->$list()->createMany($data[$list]);
                }
            }

            return $profile->load('skills', 'educations', 'experiences');
        });
    }

    public function delete(CandidateProfile $profile): void
    {
        abort_if($profile->applications()->exists(), 409, 'This profile has applications.');

        $profile->delete();
    }
}