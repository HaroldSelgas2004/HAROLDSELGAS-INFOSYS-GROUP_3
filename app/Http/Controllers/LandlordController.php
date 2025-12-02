<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Tenant;
use App\Models\Payment;
use App\Models\MaintenanceRequest;
use App\Models\Announcement;
use App\Models\User;
use App\Models\SystemNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class LandlordController extends Controller
{
    /**
     * Dashboard
     */
    public function dashboard()
    {
        $totalRooms      = Room::count();
        $occupiedRooms   = Room::where('status', 'Occupied')->count();
        $vacantRooms     = Room::where('status', 'Available')->count();
        $monthlyRevenue  = Room::where('status', 'Occupied')->sum('rent');

        $rooms = Room::with('tenants.user')->latest()->take(6)->get();

        $maintenanceRequests = MaintenanceRequest::with(['tenant.user', 'room'])
            ->where('status', '!=', 'Completed')
            ->latest()
            ->take(3)
            ->get();

        return view('landlord.dashboard', compact(
            'totalRooms',
            'occupiedRooms',
            'vacantRooms',
            'monthlyRevenue',
            'rooms',
            'maintenanceRequests'
        ));
    }

    /**
     * Rooms Page
     */
    public function rooms()
    {
        $rooms = Room::with('tenants.user')->paginate(12);

        return view('landlord.rooms', [
            'rooms'            => $rooms,
            'totalRooms'       => Room::count(),
            'occupiedRooms'    => Room::where('status', 'Occupied')->count(),
            'availableRooms'   => Room::where('status', 'Available')->count(),
            'maintenanceRooms' => Room::where('status', 'Maintenance')->count(),
        ]);
    }

    /**
     * Store Room
     */
    public function storeRoom(Request $request)
    {
        $request->validate([
            'room_number' => 'required|string|unique:rooms',
            'type'        => 'required|in:Solo,Duo,Squad',
            'floor'       => 'required|integer',
            'capacity'    => 'required|integer|min:1',
            'rent'        => 'required|numeric',
            'status'      => 'required|in:Available,Occupied,Maintenance',
            'description' => 'nullable|string',
        ]);

        $room = Room::create([
            'room_number' => $request->room_number,
            'type'        => $request->type,
            'floor'       => $request->floor,
            'capacity'    => $request->capacity,
            'occupied'    => 0,
            'rent'        => $request->rent,
            'status'      => $request->status,
            'description' => $request->description,
        ]);

        SystemNotification::create([
            'user_id'    => auth()->id(),
            'event_type' => 'room_created',
            'icon'       => 'home',
            'title'      => 'New room created',
            'details'    => 'Room ' . $room->room_number . ' has been added.',
            'url'        => route('landlord.rooms'),
        ]);

        return back()->with('success', 'Room created successfully.');
    }

    /**
     * Tenants Page
     */
    public function tenants()
    {
        $tenants = Tenant::with(['user', 'room'])
            ->latest()
            ->paginate(15);

        $totalTenants   = Tenant::count();
        $paidTenants    = Tenant::where('payment_status', 'Paid')->count();
        $pendingTenants = Tenant::where('payment_status', 'Pending')->count();

        $totalRevenue = Tenant::where('payment_status', 'Paid')->sum('monthly_rent');

        return view('landlord.tenants', compact(
            'tenants',
            'totalTenants',
            'paidTenants',
            'pendingTenants',
            'totalRevenue'
        ));
    }

    /**
     * Store Tenant
     */
    public function storeTenant(Request $request)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|unique:users,email',
            'phone'        => 'required|string|max:20',
            'room_number'  => 'required|string|exists:rooms,room_number',
            'monthly_rent' => 'required|numeric|min:0',
            'move_in_date' => 'required|date',
            'notes'        => 'nullable|string',
        ]);

        $room = Room::where('room_number', $validated['room_number'])->firstOrFail();

        if ($room->occupied >= $room->capacity) {
            return back()->withErrors([
                'room_number' => 'Room is already full.',
            ])->withInput();
        }

        $password = Str::random(10);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'phone'    => $validated['phone'],
            'password' => Hash::make($password),
            'role'     => 'tenant',
        ]);

        $tenant = Tenant::create([
            'user_id'       => $user->id,
            'room_id'       => $room->id,
            'landlord_id'   => auth()->id(),      // link to this landlord
            'monthly_rent'  => $room->rent,
            'move_in_date'  => $validated['move_in_date'],
            'notes'         => $validated['notes'] ?? null,
            'payment_status'=> 'Pending',
        ]);

        $room->increment('occupied');

        if ($room->occupied >= $room->capacity) {
            $room->update(['status' => 'Occupied']);
        }

        SystemNotification::create([
            'user_id'    => auth()->id(),
            'event_type' => 'tenant_created',
            'icon'       => 'user',
            'title'      => 'New tenant added',
            'details'    => $user->name . ' assigned to room ' . $room->room_number,
            'url'        => route('landlord.tenants'),
        ]);

        return back()->with(
            'success',
            'Tenant added successfully! Login email: ' . $user->email .
            ' | Temporary password: ' . $password
        );
    }

    /**
     * Edit Tenant
     */
    public function editTenant(Tenant $tenant)
    {
        $rooms = Room::all();

        return view('landlord.tenants_edit', [
            'tenant' => $tenant->load('user', 'room'),
            'rooms'  => $rooms,
        ]);
    }

    /**
     * Update Tenant
     */
    public function updateTenant(Request $request, Tenant $tenant)
    {
        $request->validate([
            'name'           => 'required|string|max:255',
            'email'          => 'required|email|unique:users,email,' . $tenant->user_id,
            'phone'          => 'required|string|max:20',
            'room_id'        => 'required|exists:rooms,id',
            'monthly_rent'   => 'required|numeric|min:0',
            'move_in_date'   => 'required|date',
            'notes'          => 'nullable|string',
            'payment_status' => 'required|in:Paid,Pending,Overdue',
        ]);

        $tenant->user->update([
            'name'  => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
        ]);

        if ($tenant->room_id != $request->room_id) {
            if ($tenant->room) {
                $oldRoom = $tenant->room;
                $oldRoom->decrement('occupied');

                if ($oldRoom->occupied < $oldRoom->capacity && $oldRoom->status === 'Occupied') {
                    $oldRoom->update(['status' => 'Available']);
                }
            }

            $newRoom = Room::findOrFail($request->room_id);
            if ($newRoom->occupied >= $newRoom->capacity) {
                return back()->withErrors([
                    'room_id' => 'Selected room is already full.',
                ])->withInput();
            }

            $newRoom->increment('occupied');
            if ($newRoom->occupied >= $newRoom->capacity) {
                $newRoom->update(['status' => 'Occupied']);
            }

            $tenant->room_id      = $request->room_id;
            $tenant->monthly_rent = $newRoom->rent;
        }

        $tenant->move_in_date   = $request->move_in_date;
        $tenant->notes          = $request->notes;
        $tenant->payment_status = $request->payment_status;
        $tenant->monthly_rent   = $request->monthly_rent;
        $tenant->save();

        return redirect()
            ->route('landlord.tenants')
            ->with('success', 'Tenant updated successfully.');
    }

    /**
     * Delete Tenant
     */
    public function destroyTenant(Tenant $tenant)
    {
        if ($tenant->room) {
            $room = $tenant->room;
            $room->decrement('occupied');

            if ($room->occupied < $room->capacity && $room->status === 'Occupied') {
                $room->update(['status' => 'Available']);
            }
        }

        $user = $tenant->user;
        $tenant->delete();

        if ($user && $user->role === 'tenant') {
            $user->delete();
        }

        return back()->with('success', 'Tenant deleted successfully.');
    }

    /**
     * Reports (landlord scoped)
     * Uses the same payments that tenant creates / updates.
     */
    public function reports(Request $request)
    {
        $landlordId = Auth::id();

        // Base query: ALL payments for this landlord (no filters yet)
        $baseQuery = Payment::with(['tenant.user'])
            ->whereHas('tenant', function ($q) use ($landlordId) {
                $q->where('landlord_id', $landlordId);
            });

        // Filtered query for summary metrics + chart
        $paymentsQuery = clone $baseQuery;

        if ($request->filled('status') && in_array($request->status, ['Paid', 'Pending', 'Overdue'])) {
            $paymentsQuery->where('status', $request->status);
        }

        if ($request->filled('month')) {
            [$year, $month] = explode('-', $request->month);
            $paymentsQuery->whereYear('due_date', $year)
                          ->whereMonth('due_date', $month);
        }

        // Summary metrics (based on FILTERED data)
        $totalRevenue     = (float) (clone $paymentsQuery)->sum('amount');
        $collectedRevenue = (float) (clone $paymentsQuery)->where('status', 'Paid')->sum('amount');
        $pendingRevenue   = (float) (clone $paymentsQuery)->where('status', 'Pending')->sum('amount');

        $totalExpenses = class_exists(\App\Models\Expense::class)
            ? (float) \App\Models\Expense::sum('amount')
            : 0;

        $totalPayments = (clone $paymentsQuery)->count();
        $paidCount     = (clone $paymentsQuery)->where('status', 'Paid')->count();
        $pendingCount  = (clone $paymentsQuery)->where('status', 'Pending')->count();
        $overdueCount  = (clone $paymentsQuery)->where('status', 'Overdue')->count();

        $collectionRate    = $totalRevenue > 0 ? round(($collectedRevenue / $totalRevenue) * 100) : 0;
        $paidPercentage    = $totalPayments > 0 ? round(($paidCount / $totalPayments) * 100) : 0;
        $pendingPercentage = $totalPayments > 0 ? round(($pendingCount / $totalPayments) * 100) : 0;
        $overduePercentage = $totalPayments > 0 ? round(($overdueCount / $totalPayments) * 100) : 0;

        // Monthly chart data (based on FILTERED data)
        $monthlyData = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);

            $monthlyData[] = [
                'month'   => $date->format('M'),
                'revenue' => (float) (clone $paymentsQuery)
                    ->where('status', 'Paid')
                    ->whereYear('paid_date', $date->year)
                    ->whereMonth('paid_date', $date->month)
                    ->sum('amount'),
            ];
        }

        // Recent Transactions: ALWAYS from baseQuery (no filters),
        // so all tenant payments for this landlord appear here.
        $recentTransactions = (clone $baseQuery)
            ->orderByDesc('paid_date')
            ->orderByDesc('created_at')
            ->limit(50)
            ->get();

        return view('landlord.reports', compact(
            'totalRevenue',
            'collectedRevenue',
            'pendingRevenue',
            'totalExpenses',
            'collectionRate',
            'paidCount',
            'pendingCount',
            'overdueCount',
            'paidPercentage',
            'pendingPercentage',
            'overduePercentage',
            'monthlyData',
            'recentTransactions'
        ));
    }

    /**
     * Export reports (CSV / PDF)
     */
    public function exportReports(Request $request)
    {
        $request->validate([
            'format' => 'required|in:csv,pdf',
        ]);

        $landlordId = Auth::id();
        $format     = $request->input('format', 'csv');

        $paymentsQuery = Payment::with(['tenant.user'])
            ->whereHas('tenant', function ($q) use ($landlordId) {
                $q->where('landlord_id', $landlordId);
            });

        if ($request->filled('status') && in_array($request->status, ['Paid', 'Pending', 'Overdue'])) {
            $paymentsQuery->where('status', $request->status);
        }

        if ($request->filled('month')) {
            [$year, $month] = explode('-', $request->month);
            $paymentsQuery->whereYear('due_date', $year)
                          ->whereMonth('due_date', $month);
        }

        $totalRevenue     = (float) (clone $paymentsQuery)->sum('amount');
        $collectedRevenue = (float) (clone $paymentsQuery)->where('status', 'Paid')->sum('amount');
        $pendingRevenue   = (float) (clone $paymentsQuery)->where('status', 'Pending')->sum('amount');
        $paidCount        = (clone $paymentsQuery)->where('status', 'Paid')->count();
        $pendingCount     = (clone $paymentsQuery)->where('status', 'Pending')->count();
        $overdueCount     = (clone $paymentsQuery)->where('status', 'Overdue')->count();

        $recentTransactions = (clone $paymentsQuery)
            ->orderByDesc('paid_date')
            ->orderByDesc('created_at')
            ->limit(200)
            ->get();

        if ($format === 'csv') {
            $filename = 'reports-' . now()->format('Y-m-d_His') . '.csv';

            $headers = [
                'Content-Type'        => 'text/csv',
                'Content-Disposition' => "attachment; filename=\"$filename\"",
            ];

            $callback = function () use (
                $recentTransactions,
                $totalRevenue,
                $collectedRevenue,
                $pendingRevenue,
                $paidCount,
                $pendingCount,
                $overdueCount
            ) {
                $file = fopen('php://output', 'w');

                fputcsv($file, ['Generated', now()->toDateTimeString()]);
                fputcsv($file, []);
                fputcsv($file, ['Metric', 'Value']);
                fputcsv($file, ['Total Revenue', $totalRevenue]);
                fputcsv($file, ['Collected Revenue', $collectedRevenue]);
                fputcsv($file, ['Pending Revenue', $pendingRevenue]);
                fputcsv($file, ['Paid Count', $paidCount]);
                fputcsv($file, ['Pending Count', $pendingCount]);
                fputcsv($file, ['Overdue Count', $overdueCount]);
                fputcsv($file, []);
                fputcsv($file, ['Recent Transactions']);
                fputcsv($file, ['Date', 'Tenant', 'Description', 'Amount', 'Status', 'Method']);

                foreach ($recentTransactions as $t) {
                    $tenantName = optional(optional($t->tenant)->user)->name;
                    $desc       = 'Rent Payment' . ($t->month_year ? ' - '.$t->month_year : '');

                    fputcsv($file, [
                        $t->paid_date ? $t->paid_date->format('Y-m-d') : '',
                        $tenantName,
                        $desc,
                        $t->amount,
                        $t->status,
                        $t->payment_method ?? '',
                    ]);
                }

                fclose($file);
            };

            return Response::stream($callback, 200, $headers);
        }

        if ($format === 'pdf') {
            if (!class_exists(Pdf::class)) {
                return back()->with('error', 'PDF export unavailable - missing barryvdh/laravel-dompdf.');
            }

            $pdf = Pdf::loadView('landlord.exports.reports_pdf', [
                'totalRevenue'       => $totalRevenue,
                'collectedRevenue'   => $collectedRevenue,
                'pendingRevenue'     => $pendingRevenue,
                'paidCount'          => $paidCount,
                'pendingCount'       => $pendingCount,
                'overdueCount'       => $overdueCount,
                'recentTransactions' => $recentTransactions,
            ]);

            return $pdf->download('reports-' . now()->format('Y-m-d_His') . '.pdf');
        }

        return back()->with('error', 'Invalid format selected.');
    }

    /**
     * Maintenance Page
     */
    public function maintenance()
    {
        $maintenanceRequests = MaintenanceRequest::with(['tenant.user', 'room'])
            ->latest()
            ->paginate(15);

        return view('landlord.maintenance', [
            'maintenanceRequests' => $maintenanceRequests,
            'totalRequests'       => MaintenanceRequest::count(),
            'pendingRequests'     => MaintenanceRequest::where('status', 'Pending')->count(),
            'inProgressRequests'  => MaintenanceRequest::where('status', 'In Progress')->count(),
            'completedRequests'   => MaintenanceRequest::where('status', 'Completed')->count(),
        ]);
    }

    public function updateMaintenanceStatus(Request $request, MaintenanceRequest $maintenanceRequest)
    {
        $request->validate([
            'status' => 'required|in:Pending,In Progress,Completed',
        ]);

        $maintenanceRequest->update([
            'status'         => $request->status,
            'date_completed' => $request->status === 'Completed' ? now() : null,
        ]);

        $status = $request->status;
        $maintenanceRequest->loadMissing('room', 'tenant.user');

        $title = match ($status) {
            'Completed'   => 'Maintenance completed',
            'In Progress' => 'Maintenance in progress',
            default       => 'Maintenance updated',
        };

        $roomNumber = $maintenanceRequest->room?->room_number ?? 'N/A';
        $tenantName = optional(optional($maintenanceRequest->tenant)->user)->name;

        $details = trim(
            'Request for room ' . $roomNumber .
            ($tenantName ? (' (tenant: ' . $tenantName . ')') : '') .
            ' marked as ' . $status . '.'
        );

        SystemNotification::create([
            'user_id'    => auth()->id(),
            'event_type' => 'maintenance_updated',
            'icon'       => 'wrench',
            'title'      => $title,
            'details'    => $details,
            'url'        => route('landlord.maintenance'),
        ]);

        return back()->with('success', 'Status updated successfully.');
    }

    /**
     * Announcements
     */
    public function announcements()
    {
        $announcements = Announcement::latest()->paginate(10);
        return view('landlord.announcements', compact('announcements'));
    }

    public function storeAnnouncement(Request $request)
    {
        $request->validate([
            'title'    => 'required|string|max:255',
            'message'  => 'required|string',
            'priority' => 'required|in:Normal,Important,Urgent',
            'sent_to'  => 'required|in:All,Specific',
        ]);

        $announcement = Announcement::create([
            'title'     => $request->title,
            'message'   => $request->message,
            'priority'  => $request->priority,
            'sent_to'   => $request->sent_to,
            'date'      => now(),
            'is_active' => true,
        ]);

        SystemNotification::create([
            'user_id'    => auth()->id(),
            'event_type' => 'announcement_created',
            'icon'       => 'megaphone',
            'title'      => 'Announcement posted',
            'details'    => $announcement->title,
            'url'        => route('landlord.announcements'),
        ]);

        return back()->with('success', 'Announcement created.');
    }

    public function deleteAnnouncement(Announcement $announcement)
    {
        $announcement->delete();
        return back()->with('success', 'Announcement deleted.');
    }

    /**
     * Settings Page
     */
    public function settings()
    {
        return view('landlord.settings');
    }

    public function editRoom(Room $room)
    {
        return view('landlord.rooms.edit', compact('room'));
    }

    public function updateRoom(Request $request, Room $room)
    {
        $request->validate([
            'room_number' => 'required|string|unique:rooms,room_number,' . $room->id,
            'rent'        => 'required|numeric',
            'description' => 'nullable|string',
        ]);

        $room->update([
            'room_number' => $request->room_number,
            'rent'        => $request->rent,
            'description' => $request->description,
        ]);

        return redirect()
            ->route('landlord.rooms')
            ->with('success', 'Room updated successfully.');
    }

    public function destroyRoom(Room $room)
    {
        if ($room->tenants()->exists()) {
            return back()->with('error', 'Cannot delete a room that has active tenants.');
        }

        $room->delete();

        return redirect()
            ->route('landlord.rooms')
            ->with('success', 'Room deleted successfully.');
    }

    /**
     * Landlord updates payment status (verify tenant payments)
     */
    public function updatePaymentStatus(Request $request, Payment $payment)
    {
        $request->validate([
            'status' => 'required|in:Paid,Pending,Overdue',
        ]);

        $landlordId = Auth::id();

        // Only the landlord who owns this tenant can update this payment
        if (!$payment->tenant || $payment->tenant->landlord_id !== $landlordId) {
            abort(403, 'Unauthorized to update this payment.');
        }

        $payment->status = $request->status;

        if ($request->status === 'Paid' && !$payment->paid_date) {
            $payment->paid_date = now();
        }

        $payment->save();

        return back()->with('success', 'Payment status updated.');
    }

    /**
     * Mark all landlord notifications as read
     */
    public function markAllNotificationsRead()
    {
        SystemNotification::where('user_id', auth()->id())
            ->where('is_read', false)
            ->update([
                'is_read'  => true,
                'read_at'  => now(),
            ]);

        return back();
    }
}
