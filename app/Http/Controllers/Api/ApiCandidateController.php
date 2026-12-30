<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CandidateProfileRequest;
use App\Http\Resources\CandidateProfileResource;
use App\Services\CandidateProfileService;
use Illuminate\Http\Request;

class ApiCandidateController extends Controller
{
    public function show(Request $request)
    {
        abort_unless($request->user()->role === 'candidate', 403);
        $profile = $request->user()->candidateProfile;
        abort_unless($profile, 404, 'Profile not found.');

        return new CandidateProfileResource($profile);
    }

    public function update(CandidateProfileRequest $request, CandidateProfileService $service)
    {
        return new CandidateProfileResource(
            $service->save($request->user(), $request->validated())
        );
    }
}