<?php

namespace App\Http\Controllers;

use App\Http\Requests\OpportunityRequest;
use App\Models\Opportunity;
use App\Services\OpportunityService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class OpportunityController extends Controller
{
    public function __construct(private OpportunityService $service) {}

    public function index(Request $request)
    {
        $company = $request->user()->company;
        abort_unless($company, 403);

        return Opportunity::forCompany($company->id)->latest()->paginate(10);
    }

    public function show(Opportunity $opportunity)
    {
        Gate::authorize('update', $opportunity);

        return $opportunity;
    }

    public function store(OpportunityRequest $request)
    {
        $job = $this->service->create($request->user()->company, $request->validated());

        return response()->json($job, 201);
    }

    public function update(OpportunityRequest $request, Opportunity $opportunity)
    {
        return $this->service->update($opportunity, $request->validated());
    }

    public function destroy(Opportunity $opportunity)
    {
        Gate::authorize('delete', $opportunity);
        $this->service->delete($opportunity);

        return response()->noContent();
    }
}