<?php

namespace App\Services;

use App\Models\Company;
use App\Models\User;
use Illuminate\Support\Str;

class CompanyService
{
    public function create(User $owner, array $data): Company
    {
        $company = new Company($data);
        $company->owner_id = $owner->id;
        $company->slug = Str::slug($data['name']).'-'.$owner->id;
        $company->verification_status = 'pending';
        $company->save();

        return $company;
    }

    public function update(Company $company, array $data): Company
    {
        $company->update($data);

        return $company;
    }

    public function delete(Company $company): void
    {
        abort_if($company->opportunities()->exists(), 409, 'This company still has jobs.');

        $company->delete();
    }
}