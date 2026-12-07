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

        abort_unless(
            $viewer &&
            $viewer->isFarmer() &&
            $viewer->is_active,
            403
        );

        $farmer->load('farmerProfile');

        abort_unless(
            $farmer->isFarmer() &&
            $farmer->is_active &&
            $farmer->farmerProfile?->is_public,
            404
        );

        $profile = $farmer->farmerProfile;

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

        $isFollowing = $viewer->followingFarmers()
            ->where('users.id', $farmer->id)
            ->exists();

        // Retrieve only the pond explicitly selected by this farmer.
        // The relationship ensures it belongs to the profile owner.
        $featuredPond = null;

        if ($profile->featured_pond_id) {
            $featuredPond = $farmer->ponds()
                ->whereKey($profile->featured_pond_id)
                ->first();
        }

        return view('farmers.public-profile', compact(
            'farmer',
            'profile',
            'followersCount',
            'followingCount',
            'isFollowing',
            'featuredPond'
        ));
    }
}