<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class FarmerProfileController extends Controller
{
    /**
     * Display the authenticated farmer's public profile settings.
     */
    public function edit(Request $request): View
    {
        $user = $request->user();

        $profile = $user->farmerProfile()->firstOrCreate(
            [],
            [
                'display_name' => $user->name,
                'is_public' => false,
            ]
        );

        // Only retrieve ponds belonging to the authenticated farmer.
        $ponds = $user->ponds()
            ->orderBy('pond_name')
            ->get();

        return view('farmer-profile.edit', compact('profile', 'ponds'));
    }

    /**
     * Update the farmer's public profile and upload images.
     */
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $profile = $user->farmerProfile()->firstOrCreate(
            [],
            [
                'display_name' => $user->name,
                'is_public' => false,
            ]
        );

        $request->merge([
            'is_public' => $request->boolean('is_public'),
        ]);

        $validated = $request->validate([
            'display_name' => [
                'required',
                'string',
                'max:255',
            ],

            'farm_name' => [
                'nullable',
                'string',
                'max:255',
            ],

            'bio' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'general_location' => [
                'nullable',
                'string',
                'max:255',
            ],

            'experience_years' => [
                'nullable',
                'integer',
                'min:0',
                'max:100',
            ],

            'is_public' => [
                'required',
                'boolean',
            ],

            // A farmer can only feature a pond that they own.
            'featured_pond_id' => [
                'nullable',
                'integer',
                Rule::exists('ponds', 'id')->where(
                    fn ($query) => $query->where('farmer_id', $user->id)
                ),
            ],

            'profile_photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'cover_photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);

        $profileData = [
            'display_name' => $validated['display_name'],
            'farm_name' => $validated['farm_name'] ?? null,
            'bio' => $validated['bio'] ?? null,
            'general_location' => $validated['general_location'] ?? null,
            'experience_years' => $validated['experience_years'] ?? null,
            'is_public' => $validated['is_public'],
        ];

        $newPhotos = [];
        $oldPhotos = [];

        try {
            $photoFields = [
                'profile_photo' => 'profile_photo_path',
                'cover_photo' => 'cover_photo_path',
            ];

            foreach ($photoFields as $input => $column) {
                if (!$request->hasFile($input)) {
                    continue;
                }

                $file = $request->file($input);

                $path = $file->storePublicly(
                    "farmer-profiles/{$user->id}",
                    'public'
                );

                if (!$path) {
                    throw new \RuntimeException(
                        "Failed to store {$input}."
                    );
                }

                $newPhotos[] = $path;

                if ($profile->{$column}) {
                    $oldPhotos[] = $profile->{$column};
                }

                $profileData[$column] = $path;
            }

            $profile->fill($profileData);

            // Assign directly so the new field does not depend on the
            // FarmerProfile model's existing $fillable configuration.
            $profile->featured_pond_id =
                $validated['featured_pond_id'] ?? null;

            $profile->save();

        } catch (Throwable $exception) {

            foreach ($newPhotos as $path) {
                Storage::disk('public')->delete($path);
            }

            report($exception);

            return back()
                ->withInput()
                ->withErrors([
                    'profile' => 'Your profile could not be saved. Please try again.',
                ]);
        }

        foreach ($oldPhotos as $path) {
            if ($path && !in_array($path, array_values($newPhotos), true)) {
                Storage::disk('public')->delete($path);
            }
        }

        return redirect()
            ->route('farmer-profile.edit')
            ->with(
                'success',
                'Your public farmer profile has been updated successfully.'
            );
    }
}