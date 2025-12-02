<?php

namespace App\Http\Controllers\Landlord;

use App\Http\Controllers\Controller;
use App\Models\PaymentSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PaymentSettingsController extends Controller
{
    /**
     * Show the payment settings form for the logged-in landlord.
     */
    public function edit()
    {
        $landlord = Auth::user();

        // Make sure only landlords can access this
        if (!$landlord || $landlord->role !== 'landlord') {
            abort(403, 'Unauthorized');
        }

        // Find or create settings row for this landlord
        $settings = PaymentSetting::firstOrCreate(
            ['landlord_id' => $landlord->id],
            []
        );

        return view('landlord.payment-settings', compact('settings'));
    }

    /**
     * Update payment settings.
     */
    public function update(Request $request)
    {
        $landlord = Auth::user();

        if (!$landlord || $landlord->role !== 'landlord') {
            abort(403, 'Unauthorized');
        }

        $settings = PaymentSetting::firstOrCreate(
            ['landlord_id' => $landlord->id],
            []
        );

        $validated = $request->validate([
            'gcash_number'    => ['nullable', 'string', 'max:50'],
            'maya_number'     => ['nullable', 'string', 'max:50'],
            'gcash_qr'        => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
            'maya_qr'         => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
            'remove_gcash_qr' => ['nullable'],
            'remove_maya_qr'  => ['nullable'],
        ]);

        // ===== GCash QR: upload OR delete =====

        // If a new file is uploaded, it overrides whatever was there
        if ($request->hasFile('gcash_qr')) {
            // Delete old if exists
            if ($settings->gcash_qr_path) {
                Storage::disk('public')->delete($settings->gcash_qr_path);
            }

            $path = $request->file('gcash_qr')->store('payment_qr/gcash', 'public');
            $settings->gcash_qr_path = $path;

        // If user checked "remove" and did NOT upload a new one
        } elseif ($request->boolean('remove_gcash_qr')) {
            if ($settings->gcash_qr_path) {
                Storage::disk('public')->delete($settings->gcash_qr_path);
            }
            $settings->gcash_qr_path = null;
        }

        // ===== Maya QR: upload OR delete =====

        if ($request->hasFile('maya_qr')) {
            if ($settings->maya_qr_path) {
                Storage::disk('public')->delete($settings->maya_qr_path);
            }

            $path = $request->file('maya_qr')->store('payment_qr/maya', 'public');
            $settings->maya_qr_path = $path;

        } elseif ($request->boolean('remove_maya_qr')) {
            if ($settings->maya_qr_path) {
                Storage::disk('public')->delete($settings->maya_qr_path);
            }
            $settings->maya_qr_path = null;
        }

        // Numbers
        $settings->gcash_number = $validated['gcash_number'] ?? null;
        $settings->maya_number  = $validated['maya_number'] ?? null;

        $settings->save();

        return redirect()
            ->route('landlord.payment-settings.edit')
            ->with('success', 'Payment details updated successfully.');
    }
}
