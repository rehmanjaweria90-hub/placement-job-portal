<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\OpportunityRequest;
use App\Http\Resources\OpportunityResource;
use App\Models\Opportunity;
use App\Services\OpportunityService;
use Illuminate\Support\Facades\Gate;

class OpportunityController extends Controller
{
    public function __construct(private OpportunityService $service) {}

    // Public list: active jobs only.
    public function index()
    {
        return OpportunityResource::collection(
            Opportunity::active()->with('company')->latest()->paginate(10)
        );
    }

    public function show(Opportunity $opportunity)
    {
        abort_unless($opportunity->status === 'active', 404);

        return new OpportunityResource($opportunity->load('company'));
    }

    public function store(OpportunityRequest $request)
    {
        $job = $this->service->create($request->user()->company, $request->validated());

        return new OpportunityResource($job); // sends 201
    }

    public function update(OpportunityRequest $request, Opportunity $opportunity)
    {
        return new OpportunityResource(
            $this->service->update($opportunity, $request->validated())
        );
    }

    public function destroy(Opportunity $opportunity)
    {
        Gate::authorize('delete', $opportunity);
        $this->service->delete($opportunity);

        return response()->json(['message' => 'Opportunity removed or closed.']);
    }
}