<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    use ApiResponseTrait;

    /**
     * Display the authenticated user's profile.
     */
    public function show(Request $request)
    {
        $profile = $request->user()->profile;

        if (! $profile) {
            return $this->notFoundResponse('Profile not found.');
        }

        return $this->successResponse($profile->load('user'), 'Profile retrieved successfully.');
    }

    /**
     * Create or update the authenticated user's profile.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:255',
            'gender' => 'nullable|in:male,female,other',
            'bio' => 'nullable|string|max:500',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $existingProfile = $request->user()->profile;

        if ($request->hasFile('avatar')) {
            if ($existingProfile?->avatar && Storage::disk('public')->exists($existingProfile->avatar)) {
                Storage::disk('public')->delete($existingProfile->avatar);
            }
            $validated['avatar'] = $request->file('avatar')->store('profiles', 'public');
        }

        $profile = Profile::updateOrCreate(
            ['user_id' => $request->user()->id],
            $validated
        );

        return $this->successResponse($profile->load('user'), 'Profile saved successfully.');
    }

    /**
     * Update the authenticated user's profile.
     */
    public function update(Request $request)
    {
        return $this->store($request);
    }

    /**
     * Remove the authenticated user's profile.
     */
    public function destroy(Request $request)
    {
        $profile = $request->user()->profile;

        if (! $profile) {
            return $this->notFoundResponse('Profile not found.');
        }

        if ($profile->avatar && Storage::disk('public')->exists($profile->avatar)) {
            Storage::disk('public')->delete($profile->avatar);
        }

        $profile->delete();

        return $this->successResponse(null, 'Profile deleted successfully.');
    }
}
