<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FarmerFollowController extends Controller
{
    /**
     * Follow another farmer.
     */
    public function store(Request $request, User $farmer): RedirectResponse
    {
        $follower = $request->user();

        abort_unless(
            $follower &&
            $follower->isFarmer() &&
            $follower->is_active,
            403
        );

        if ($follower->is($farmer)) {
            return back()->with('error', 'You cannot follow your own account.');
        }

        $farmer->loadMissing('farmerProfile');

        abort_unless(
            $farmer->isFarmer() &&
            $farmer->is_active &&
            $farmer->farmerProfile?->is_public,
            404
        );

        $alreadyFollowing = $follower->followingFarmers()
            ->whereKey($farmer->id)
            ->exists();

        if (!$alreadyFollowing) {
            $follower->followingFarmers()->syncWithoutDetaching([
                $farmer->id,
            ]);
        }

        return back()->with(
            'success',
            $alreadyFollowing
                ? 'You are already following this farmer.'
                : 'You are now following ' . $farmer->farmerProfile->display_name . '.'
        );
    }

    /**
     * Unfollow a farmer.
     */
    public function destroy(Request $request, User $farmer): RedirectResponse
    {
        $follower = $request->user();

        abort_unless(
            $follower &&
            $follower->isFarmer() &&
            $follower->is_active,
            403
        );

        abort_unless($farmer->isFarmer(), 404);

        $follower->followingFarmers()->detach($farmer->id);

        return back()->with(
            'success',
            'You have unfollowed this farmer.'
        );
    }
}
