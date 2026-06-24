<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Throwable;

class ProfileController extends Controller
{
    public function show()
    {
        return view('profile');
    }

    public function updatePicture(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'profile_picture' => ['required', 'image', 'max:4096'],
        ]);

        try {
            $path = $request->file('profile_picture')->store('profiles', 'public');
            $request->user()->update(['profile_picture' => $path]);
        } catch (Throwable $throwable) {
            return back()->with('error', 'Unable to upload profile picture.');
        }

        return back()->with('success', 'Profile picture updated.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'new_password' => ['required', 'confirmed', Password::defaults()],
        ]);

        try {
            $request->user()->update(['password' => Hash::make($data['new_password'])]);
        } catch (Throwable $throwable) {
            return back()->with('error', 'Unable to update password.');
        }

        return back()->with('success', 'Password updated successfully.');
    }
}
