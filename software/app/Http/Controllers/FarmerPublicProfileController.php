<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FarmerPublicProfileController extends Controller
{
    /**
     * Display another farmer's public profile.
     */
    public function show(Request $request, User $farmer): View
    {
        $viewer = $request->user();

        // Only active farmers can access the farmer community.
        abort_unless(
            $viewer &&
            $viewer->isFarmer() &&
            $viewer->is_active,
            403
        );

        $farmer->load('farmerProfile');

        // Only active farmers with public profiles are accessible.
        abort_unless(
            $farmer->isFarmer() &&
            $farmer->is_active &&
            $farmer->farmerProfile?->is_public,
            404
        );

        $profile = $farmer->farmerProfile;

        // Count only active farmers with public profiles.
        $followersCount = $farmer->farmerFollowers()
            ->where('users.role', 'farmer')
            ->where('users.is_active', true)
            ->whereHas('farmerProfile', function ($query) {
                $query->where('is_public', true);
            })
            ->count();

        $followingCount = $farmer->followingFarmers()
            ->where('users.role', 'farmer')
            ->where('users.is_active', true)
            ->whereHas('farmerProfile', function ($query) {
                $query->where('is_public', true);
            })
            ->count();

        // Determine whether the logged-in farmer follows this farmer.
        $isFollowing = $viewer->followingFarmers()
            ->where('users.id', $farmer->id)
            ->exists();

        return view('farmers.public-profile', compact(
            'farmer',
            'profile',
            'followersCount',
            'followingCount',
            'isFollowing'
        ));
    }
}
