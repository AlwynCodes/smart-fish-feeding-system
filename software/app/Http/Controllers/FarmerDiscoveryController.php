<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FarmerDiscoveryController extends Controller
{
    /**
     * Display public, active farmer profiles.
     */
    public function index(Request $request): View
    {
        $viewer = $request->user();

        // Only active farmer accounts can access discovery.
        abort_unless(
            $viewer &&
            $viewer->isFarmer() &&
            $viewer->is_active,
            403
        );

        $search = trim((string) $request->query('search', ''));

        $farmers = User::query()
            ->where('role', 'farmer')
            ->where('is_active', true)
            ->where('id', '!=', $viewer->id)

            // Only farmers with public profiles are discoverable.
            ->whereHas('farmerProfile', function ($query) use ($search) {
                $query->where('is_public', true);

                if ($search !== '') {
                    $query->where(function ($profileQuery) use ($search) {
                        $profileQuery
                            ->where('display_name', 'like', "%{$search}%")
                            ->orWhere('farm_name', 'like', "%{$search}%")
                            ->orWhere('general_location', 'like', "%{$search}%")
                            ->orWhere('bio', 'like', "%{$search}%");
                    });
                }
            })

            ->with('farmerProfile')

            // Display follower and following counts.
            ->withCount([
                'farmerFollowers as followers_count',
                'followingFarmers as following_count',
            ])

            // Determine whether the current farmer follows each result.
            ->withExists([
                'farmerFollowers as is_followed_by_viewer' => function ($query) use ($viewer) {
                    $query->where('users.id', $viewer->id);
                },
            ])

            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('farmers.discover', compact(
            'farmers',
            'search'
        ));
    }
}
