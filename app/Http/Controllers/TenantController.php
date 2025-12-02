<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Models\Payment;
use App\Models\PaymentSetting;
use App\Models\MaintenanceRequest;
use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class TenantController extends Controller
{
    /**
     * Show tenant dashboard
     */
    public function dashboard()
    {
        $userId = Auth::id();

        $tenant = Tenant::where('user_id', $userId)
            ->with('room')
            ->first();

        if (!$tenant) {
            return redirect()
                ->route('login')
                ->with('error', 'Tenant profile not found.');
        }

        $recentPayments = Payment::where('tenant_id', $tenant->id)
            ->latest()
            ->take(5)
            ->get();

        $maintenanceRequests = MaintenanceRequest::where('tenant_id', $tenant->id)
            ->with('room')
            ->latest()
            ->take(3)
            ->get();

        $maintenanceCount = MaintenanceRequest::where('tenant_id', $tenant->id)
            ->whereIn('status', ['Pending', 'In Progress'])
            ->count();

        $announcements = Announcement::where('is_active', true)
            ->latest('date')
            ->take(3)
            ->get();

        return view('tenant.dashboard', compact(
            'tenant',
            'recentPayments',
            'maintenanceRequests',
            'maintenanceCount',
            'announcements'
        ));
    }

    /**
     * Tenant payments page
     */
    public function payments(Request $request)
    {
        $userId = Auth::id();

        $tenant = Tenant::where('user_id', $userId)
            ->with(['room', 'landlord'])
            ->firstOrFail();

        $landlordUserId = $tenant->landlord_id ?? null;

        $paymentSettings = null;

        if (!empty($landlordUserId)) {
            $paymentSettings = PaymentSetting::where('landlord_id', $landlordUserId)->first();
        }

        // Fallback for single-landlord setups
        if (!$paymentSettings) {
            $paymentSettings = PaymentSetting::first();
        }

        $paymentsQuery = Payment::forTenant($tenant->id);

        // Optional filters
        if ($request->filled('status') && in_array($request->status, ['Paid', 'Pending', 'Overdue'])) {
            $paymentsQuery->where('status', $request->status);
        }

        if ($request->filled('month')) {
            [$year, $month] = explode('-', $request->month);
            $paymentsQuery->whereYear('due_date', $year)
                          ->whereMonth('due_date', $month);
        }

        $payments = $paymentsQuery
            ->orderBy('due_date', 'desc')
            ->paginate(15)
            ->withQueryString();

        $totalPaid    = (clone $paymentsQuery)->paid()->sum('amount');
        $totalPending = (clone $paymentsQuery)->pending()->sum('amount');
        $totalOverdue = (clone $paymentsQuery)->overdue()->sum('amount');

        $nextDuePayment = (clone $paymentsQuery)
            ->whereIn('status', ['Pending', 'Overdue'])
            ->orderBy('due_date', 'asc')
            ->first();

        $nextDueAmount = $nextDuePayment ? $nextDuePayment->amount : 0;
        $nextDueDate   = $nextDuePayment && $nextDuePayment->due_date
            ? $nextDuePayment->due_date->format('F d, Y')
            : null;

        return view('tenant.payments', compact(
            'payments',
            'totalPaid',
            'totalPending',
            'totalOverdue',
            'tenant',
            'nextDuePayment',
            'nextDueAmount',
            'nextDueDate',
            'paymentSettings'
        ));
    }

    /**
     * Handle "Make Payment" / "Pay Now" from the modal
     * - Tenant can create a new payment history row
     * - Or update an existing invoice (payment_id)
     * - Status is set to "Pending" for landlord verification
     */
    public function makePayment(Request $request)
    {
        $tenant = Tenant::where('user_id', Auth::id())->firstOrFail();

        $request->validate([
            'payment_id'     => 'nullable|exists:payments,id',
            'amount'         => 'required|numeric|min:0.01',
            'payment_method' => 'required|string|max:50',
            'mobile_number'  => 'nullable|string|max:20',
            'month_year'     => 'nullable|string',               // "YYYY-MM" from <input type="month">
            'paid_date'      => 'nullable|date',
            'receipt'        => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:2048',
        ]);

        // Paid date (when tenant says they paid)
        $paidDate = $request->filled('paid_date')
            ? Carbon::parse($request->paid_date)
            : now();

        // Month/Year label used in history table
        if ($request->filled('month_year')) {
            try {
                $monthCarbon = Carbon::createFromFormat('Y-m', $request->month_year)->startOfMonth();
            } catch (\Exception $e) {
                $monthCarbon = $paidDate->copy()->startOfMonth();
            }
        } else {
            $monthCarbon = $paidDate->copy()->startOfMonth();
        }

        $monthYearLabel = $monthCarbon->format('F Y'); // e.g. "December 2025"

        // Handle receipt upload
        $receiptPath = null;
        if ($request->hasFile('receipt')) {
            $receiptPath = $request->file('receipt')->store('payments/receipts', 'public');
        }

        // If a payment_id is provided, update existing record (invoice)
        if ($request->filled('payment_id')) {
            $payment = Payment::where('id', $request->payment_id)
                ->where('tenant_id', $tenant->id)
                ->firstOrFail();

            // Replace old receipt if new one is uploaded
            if ($request->hasFile('receipt') && $payment->receipt_path) {
                Storage::disk('public')->delete($payment->receipt_path);
            }

            $payment->update([
                'amount'         => $request->amount,
                'month_year'     => $monthYearLabel,
                'due_date'       => $payment->due_date ?? $paidDate,
                'paid_date'      => $paidDate,
                'status'         => 'Pending', // waiting for landlord to verify
                'payment_method' => $request->payment_method,
                'receipt_path'   => $receiptPath ?? $payment->receipt_path,
                'notes'          => trim(($payment->notes ?? '') . "\nSubmitted by tenant (" . ($request->mobile_number ?? 'no mobile') . ")"),
            ]);
        } else {
            // No existing invoice: create a new payment history row
            Payment::create([
                'tenant_id'      => $tenant->id,
                'amount'         => $request->amount,
                'month_year'     => $monthYearLabel,
                'due_date'       => $paidDate,  // or a fixed due date rule if you change it
                'paid_date'      => $paidDate,
                'status'         => 'Pending',  // landlord will later mark as Paid
                'payment_method' => $request->payment_method,
                'receipt_path'   => $receiptPath,
                'notes'          => $request->mobile_number
                    ? 'Paid from mobile: ' . $request->mobile_number
                    : null,
            ]);
        }

        return redirect()
            ->route('tenant.payments')
            ->with('success', 'Payment submitted. Waiting for landlord verification.');
    }

    /**
     * Show maintenance requests page
     */
    public function maintenance()
    {
        $tenant = Tenant::where('user_id', Auth::id())->firstOrFail();

        $requests = MaintenanceRequest::where('tenant_id', $tenant->id)
            ->with('room')
            ->latest()
            ->paginate(10);

        $pendingCount = MaintenanceRequest::where('tenant_id', $tenant->id)
            ->where('status', 'Pending')
            ->count();

        $inProgressCount = MaintenanceRequest::where('tenant_id', $tenant->id)
            ->where('status', 'In Progress')
            ->count();

        $completedCount = MaintenanceRequest::where('tenant_id', $tenant->id)
            ->where('status', 'Completed')
            ->count();

        return view('tenant.maintenance', compact(
            'requests',
            'tenant',
            'pendingCount',
            'inProgressCount',
            'completedCount'
        ));
    }

    public function storeMaintenance(Request $request)
    {
        $tenant = Tenant::where('user_id', Auth::id())->firstOrFail();

        $request->validate([
            'issue'       => 'required|string|max:255',
            'description' => 'required|string',
            'priority'    => 'required|in:High,Medium,Low',
        ]);

        MaintenanceRequest::create([
            'tenant_id'      => $tenant->id,
            'room_id'        => $tenant->room_id,
            'issue'          => $request->issue,
            'description'    => $request->description,
            'priority'       => $request->priority,
            'status'         => 'Pending',
            'date_submitted' => now(),
        ]);

        return back()->with('success', 'Maintenance request submitted successfully.');
    }

    public function announcements()
    {
        $announcements = Announcement::where('is_active', true)
            ->latest('date')
            ->paginate(10);

        return view('tenant.announcements', compact('announcements'));
    }

    public function settings()
    {
        $tenant = Tenant::where('user_id', Auth::id())
            ->with('room')
            ->firstOrFail();

        return view('tenant.settings', compact('tenant'));
    }

// ... inside TenantController

public function updateProfile(Request $request)
{
    $user = auth()->user();

    $validated = $request->validate([
        'name'    => 'required|string|max:255',
        'email'   => 'required|email|unique:users,email,' . $user->id,
        'phone'   => 'nullable|string|max:20',
        'address' => 'nullable|string|max:255',
        'avatar'  => 'nullable|image|max:2048', // Add validation for avatar
    ]);

    // Handle Avatar Upload
    if ($request->hasFile('avatar')) {
        // Delete old avatar if exists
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
        // Return the new URL so JS can update the preview
        'avatar_url' => $user->avatar ? asset('storage/' . $user->avatar) : null
    ]);
}

public function updateNotifications(Request $request)
{
    // Update the user's notification preferences
    // Assuming standard columns exist on the users table
    $request->user()->update([
        'notify_email'       => $request->boolean('notify_email'),
        'notify_payments'    => $request->boolean('notify_payments'),
        'notify_maintenance' => $request->boolean('notify_maintenance'),
        // Assuming you might have a column for announcements, 
        // otherwise we can omit this or map it to notify_email
        'notify_announcements' => $request->boolean('notify_announcements'), 
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Notification preferences updated.'
    ]);
}

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password'     => 'required|min:8|confirmed',
        ]);

        if (!Hash::check($request->current_password, Auth::user()->password)) {
            return response()->json([
                'message' => 'Current password is incorrect.',
                'errors' => ['current_password' => ['Incorrect password']]
            ], 422);
        }

        Auth::user()->update([
            'password' => Hash::make($request->new_password),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Password updated successfully.'
        ]);
    }
}
