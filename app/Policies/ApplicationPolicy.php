<?php

namespace App\Policies;

use App\Models\Application;
use App\Models\User;

class ApplicationPolicy
{
    public function create(User $user): bool
    {
        return $user->role === 'candidate';
    }

    // The candidate who applied, or the employer who owns the job.
    public function view(User $user, Application $application): bool
    {
        if ($user->role === 'candidate') {
            return (int) $application->candidateProfile->user_id === (int) $user->id;
        }

        return $this->update($user, $application);
    }

    // Only the job's employer can change the status.
    public function update(User $user, Application $application): bool
    {
        return $user->role === 'employer'
            && (int) $application->opportunity->company->owner_id === (int) $user->id;
    }
}