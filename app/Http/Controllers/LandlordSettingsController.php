<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class LandlordSettingsController extends Controller
{
    public function index()
    {
        return view('landlord.settings');
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name'   => 'required|string|max:255',
            'email'  => ['required','email','max:255', Rule::unique('users','email')->ignore($user->id)],
            'phone'  => 'nullable|string|max:30',
            'avatar' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('avatar')) {
            // Delete old avatar if exists (optional)
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $path = $request->file('avatar')->store('avatars', 'public');
            $validated['avatar'] = $path;
        }

        $user->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully.',
            'avatar_url' => $user->avatar ? asset('storage/' . $user->avatar) : null
        ]);
    }

    public function updateSecurity(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'current_password' => 'required',
            'password'         => 'required|string|min:8|confirmed',
        ]);

        if (! Hash::check($validated['current_password'], $user->password)) {
            return response()->json([
                'message' => 'The provided password does not match your current password.',
                'errors' => ['current_password' => ['Incorrect password']]
            ], 422);
        }

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Password updated successfully.'
        ]);
    }

    public function updateNotifications(Request $request)
    {
        $user = $request->user();

        $user->update([
            'notify_email'          => $request->boolean('notify_email'),
            'notify_payments'       => $request->boolean('notify_payments'),
            'notify_maintenance'    => $request->boolean('notify_maintenance'),
            'notify_weekly_reports' => $request->boolean('notify_weekly_reports'),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Notification preferences updated.'
        ]);
    }

    public function updateSystem(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'timezone'    => 'required|string|max:20',
            'date_format' => 'required|string|max:20',
            'currency'    => 'required|string|max:10',
        ]);

        $user->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'System settings updated.'
        ]);
    }
}