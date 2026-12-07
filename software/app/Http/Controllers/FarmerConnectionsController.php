<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FarmerConnectionsController extends Controller
{
    /**
     * Display farmers who follow the authenticated farmer.
     */
    public function followers(Request $request): View
    {
        $viewer = $this->getActiveFarmer($request);

        $farmers = $this->getConnections($viewer, 'farmerFollowers');

        return view('farmers.connections.index', [
            'farmers' => $farmers,
            'connectionType' => 'followers',
        ]);
    }

    /**
     * Display farmers followed by the authenticated farmer.
     */
    public function following(Request $request): View
    {
        $viewer = $this->getActiveFarmer($request);

        $farmers = $this->getConnections($viewer, 'followingFarmers');

        return view('farmers.connections.index', [
            'farmers' => $farmers,
            'connectionType' => 'following',
        ]);
    }

    /**
     * Ensure only active farmer accounts can access these pages.
     */
    private function getActiveFarmer(Request $request): User
    {
        $user = $request->user();

        abort_unless(
            $user &&
            $user->isFarmer() &&
            $user->is_active,
            403
        );

        return $user;
    }

    /**
     * Retrieve visible farmer connections.
     *
     * Private profiles and inactive accounts are excluded.
     */
    private function getConnections(User $viewer, string $relationship)
    {
        $visibleFarmerFilter = function ($query) {
            $query->where('users.role', 'farmer')
                ->where('users.is_active', true)
                ->whereHas('farmerProfile', function ($profileQuery) {
                    $profileQuery->where('is_public', true);
                });
        };

        return $viewer->{$relationship}()
            ->where('users.role', 'farmer')
            ->where('users.is_active', true)

            ->whereHas('farmerProfile', function ($query) {
                $query->where('is_public', true);
            })

            ->with('farmerProfile')

            ->withCount([
                'farmerFollowers as followers_count' => $visibleFarmerFilter,
                'followingFarmers as following_count' => $visibleFarmerFilter,
            ])

            ->withExists([
                'farmerFollowers as is_followed_by_viewer' => function ($query) use ($viewer) {
                    $query->where('users.id', $viewer->id);
                },
            ])

            ->orderBy('users.name')

            ->paginate(12)
            ->withQueryString();
    }
}
