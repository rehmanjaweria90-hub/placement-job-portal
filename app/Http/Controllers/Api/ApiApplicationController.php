<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ApplicationResource;
use App\Models\Application;
use App\Models\ApplicationStatusHistory;
use App\Models\Opportunity;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class ApiApplicationController extends Controller
{
    // Candidates see their own; employers see those for their jobs.
    public function index(Request $request)
    {
        $user = $request->user();
        abort_unless(in_array($user->role, ['candidate', 'employer']), 403);

        $query = Application::with('opportunity', 'candidateProfile.user')->latest();

        $user->role === 'candidate'
            ? $query->whereRelation('candidateProfile', 'user_id', $user->id)
            : $query->whereRelation('opportunity.company', 'owner_id', $user->id);

        return ApplicationResource::collection($query->paginate(10));
    }

    public function store(Request $request, Opportunity $opportunity)
    {
        Gate::authorize('create', Application::class);
        abort_unless($opportunity->status === 'active', 404, 'Opportunity not found.');

        $profile = $request->user()->candidateProfile;
        abort_unless($profile, 422, 'Create your candidate profile first.');

        try {
            $application = DB::transaction(function () use ($request, $opportunity, $profile) {
                $application = new Application;
                $application->candidate_profile_id = $profile->id;
                $application->opportunity_id = $opportunity->id;
                $application->status = 'submitted';
                $application->save();

                $history = new ApplicationStatusHistory;
                $history->application_id = $application->id;
                $history->changed_by = $request->user()->id;
                $history->to_status = 'submitted';
                $history->save();

                return $application;
            });
        } catch (UniqueConstraintViolationException) {
            return response()->json(['message' => 'You have already applied.'], 409);
        }

        return new ApplicationResource($application);
    }
}