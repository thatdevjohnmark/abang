<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\UpdateProfileRequest;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Show the form for editing the user's profile.
     */
    public function edit()
    {
        $user = Auth::user()->load(['roles.permissions', 'permissions']);
        
        return view('profile.edit', compact('user'));
    }

    /**
     * Update the user's profile information.
     */
    public function update(UpdateProfileRequest $request)
    {
        $user = Auth::user();

        // Step 1: Update all validated data EXCEPT the profile image
        $user->update($request->safe()->except('profile_image'));

        // Step 2: Handle the profile image upload separately
        if ($request->hasFile('profile_image')) {
            // Delete the old image if it exists
            if ($user->profile_image) {
                Storage::disk('public')->delete($user->profile_image);
            }
            // Store the new image and get its path
            $path = $request->file('profile_image')->store('profile_images', 'public');

            // Save the new path to the user model in a separate, dedicated query
            $user->profile_image = $path;
            $user->save();
        }

        // Check if this was a modal request
        if ($request->ajax() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
            // Return JSON response for AJAX requests (modal)
            return response()->json([
                'success' => true,
                'message' => 'Profile updated successfully!',
                'reload' => false,
                'html' => view('profile.edit', ['user' => $user->load(['roles.permissions', 'permissions'])])->render(),
                'showDialog' => [
                    'type' => 'success',
                    'title' => 'Profile Updated',
                    'message' => 'Your profile has been updated successfully!',
                    'autoClose' => true,
                    'autoCloseDelay' => 2000
                ]
            ]);
        }

        // Check if the original request was a modal request
        $isModalRequest = $request->has('modal') || $request->header('Referer') && str_contains($request->header('Referer'), 'modal=1');
        
        if ($isModalRequest) {
            return redirect()->route('profile.edit', ['modal' => 1])->with('success', 'Profile updated successfully!');
        }

        return redirect()->route('profile.edit')->with('success', 'Profile updated successfully!');
    }
}
