<?php

namespace App\Policies;

use App\Models\Opportunity;
use App\Models\User;

class OpportunityPolicy
{
    // Only an employer with a verified company can post a job.
    public function create(User $user): bool
    {
        return $user->role === 'employer'
            && $user->company?->verification_status === 'verified';
    }

    // Only the owner of the job's company can change it.
    public function update(User $user, Opportunity $opportunity): bool
    {
        return $user->role === 'employer'
            && (int) $opportunity->company->owner_id === (int) $user->id;
    }

    // Deleting follows the same ownership rule.
    public function delete(User $user, Opportunity $opportunity): bool
    {
        return $this->update($user, $opportunity);
    }
}