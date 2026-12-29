
<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Opportunity;

class OpportunityService
{
    public function create(Company $company, array $data): Opportunity
    {
        if ($data['status'] === 'active') {
            $data['published_at'] = now();
        }

        return $company->opportunities()->create($data);
    }

    public function update(Opportunity $job, array $data): Opportunity
    {
        if ($data['status'] === 'active' && ! $job->published_at) {
            $data['published_at'] = now();
        }

        $job->update($data);

        return $job;
    }

    // A job with applications is closed, so their records are kept.
    public function delete(Opportunity $job): void
    {
        if ($job->applications()->exists()) {
            $job->update(['status' => 'closed']);

            return;
        }

        $job->delete();
    }
}