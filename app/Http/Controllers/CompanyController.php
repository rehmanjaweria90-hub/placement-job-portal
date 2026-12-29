<?php

namespace App\Http\Controllers;

use App\Http\Requests\CompanyRequest;
use App\Models\Company;
use App\Services\CompanyService;
use Illuminate\Support\Facades\Gate;

class CompanyController extends Controller
{
    public function __construct(private CompanyService $service) {}

    public function store(CompanyRequest $request)
    {
        $company = $this->service->create($request->user(), $request->validated());

        return response()->json($company, 201);
    }

    public function show(Company $company)
    {
        Gate::authorize('update', $company);

        return $company;
    }

    public function update(CompanyRequest $request, Company $company)
    {
        return $this->service->update($company, $request->validated());
    }

    public function destroy(Company $company)
    {
        Gate::authorize('delete', $company);
        $this->service->delete($company);

        return response()->noContent();
    }
}