<?php

namespace App\Policies;

use App\Models\Company;
use App\Models\User;

class CompanyPolicy
{
    // An employer can create only one company.
    public function create(User $user): bool
    {
        return $user->role === 'employer' && ! $user->company()->exists();
    }

    // Only the owner can change or delete it.
    public function update(User $user, Company $company): bool
    {
        return $user->role === 'employer'
            && (int) $company->owner_id === (int) $user->id;
    }

    public function delete(User $user, Company $company): bool
    {
        return $this->update($user, $company);
    }
}