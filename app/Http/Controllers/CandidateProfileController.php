<?php

namespace App\Http\Controllers;

use App\Http\Requests\CandidateProfileRequest;
use App\Services\CandidateProfileService;
use Illuminate\Http\Request;

class CandidateProfileController extends Controller
{
    public function __construct(private CandidateProfileService $service) {}

    // Only the logged-in user's own profile is ever loaded.
    public function show(Request $request)
    {
        $profile = $request->user()->candidateProfile;
        abort_unless($profile, 404);

        return $profile->load('skills', 'educations', 'experiences');
    }

    public function update(CandidateProfileRequest $request)
    {
        return $this->service->save($request->user(), $request->validated());
    }

    public function destroy(Request $request)
    {
        $profile = $request->user()->candidateProfile;
        abort_unless($profile, 404);
        $this->service->delete($profile);

        return response()->noContent();
    }
}