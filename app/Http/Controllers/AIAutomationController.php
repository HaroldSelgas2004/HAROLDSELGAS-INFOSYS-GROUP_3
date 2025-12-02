<?php

namespace App\Http\Controllers;

use App\Models\AiAutomationLog;
use App\Models\AiSetting;
use App\Models\Tenant;
use App\Models\User;
use App\Services\AIService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AIAutomationController extends Controller
{
    protected AIService $aiService;

    public function __construct(AIService $aiService)
    {
        $this->middleware(['auth', 'landlord']);
        $this->aiService = $aiService;
    }

    /**
     * Show the AI automation settings page.
     */
    public function settings()
    {
        $settings = AiSetting::firstOrCreate(
            ['user_id' => Auth::id()],
            [
                'auto_reply_enabled'        => false,
                'rent_reminders_enabled'    => true,
                'payment_followups_enabled' => true,
                'maintenance_auto_response' => true,
                'reminder_days_before'      => 3,
                'preferred_reminder_time'   => '09:00:00',
            ]
        );

        // Optional: metrics for the dashboard cards
        $automationFlags = [
            'auto_reply_enabled'        => (bool) $settings->auto_reply_enabled,
            'rent_reminders_enabled'    => (bool) $settings->rent_reminders_enabled,
            'payment_followups_enabled' => (bool) $settings->payment_followups_enabled,
            'maintenance_auto_response' => (bool) $settings->maintenance_auto_response,
        ];

        $metrics = [
            'active_automations' => collect($automationFlags)->filter()->count(),
            'total_automations'  => count($automationFlags),
            // You can later calculate these from real data
            'time_saved_per_month_hours' => 45,
            'cost_savings_per_year'      => 3200,
            'ai_accuracy_percent'        => 94,
        ];

        return view('landlord.ai-automation.settings', compact('settings', 'metrics'));
    }

    /**
     * Update automation settings.
     */
    public function updateSettings(Request $request)
    {
        $request->validate([
            'auto_reply_enabled'        => 'nullable|boolean',
            'rent_reminders_enabled'    => 'nullable|boolean',
            'payment_followups_enabled' => 'nullable|boolean',
            'maintenance_auto_response' => 'nullable|boolean',
            'reminder_days_before'      => 'nullable|integer|min:1|max:30',
            'preferred_reminder_time'   => 'nullable|date_format:H:i',
        ]);

        $data = $request->only([
            'reminder_days_before',
            'preferred_reminder_time',
        ]);

        // Normalize checkboxes: present => true, missing => false
        foreach ([
            'auto_reply_enabled',
            'rent_reminders_enabled',
            'payment_followups_enabled',
            'maintenance_auto_response',
        ] as $key) {
            $data[$key] = (bool) $request->input($key, false);
        }

        // If time not provided, keep previous value or default
        if (! isset($data['preferred_reminder_time']) || $data['preferred_reminder_time'] === null) {
            $settings = AiSetting::where('user_id', Auth::id())->first();
            $data['preferred_reminder_time'] = $settings->preferred_reminder_time ?? '09:00:00';
        }

        AiSetting::updateOrCreate(
            ['user_id' => Auth::id()],
            $data
        );

        return back()->with('success', 'AI automation settings updated successfully!');
    }

    /**
     * Show AI automation logs.
     */
    public function logs()
    {
        $logs = AiAutomationLog::where(function ($q) {
                $q->where('user_id', Auth::id())
                  ->orWhere('triggered_by', Auth::id());
            })
            ->with(['user', 'triggeredBy'])
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('landlord.ai-automation.logs', compact('logs'));
    }

    /**
     * Generate a single AI response for a given message/context.
     */
    public function generateResponse(Request $request)
    {
        $request->validate([
            'message' => 'required|string',
            'context' => 'required|string|in:general,rent_reminder,payment_followup,maintenance',
        ]);

        $aiResponse = $this->aiService->generateResponse(
            $request->string('message'),
            $request->string('context')
        );

        $automationType = match ($request->context) {
            'general'     => 'general_inquiry',
            'maintenance' => 'maintenance_response',
            default       => $request->context, // rent_reminder, payment_followup
        };

        AiAutomationLog::create([
            'automation_type' => $automationType,
            'user_id'         => Auth::id(),
            'triggered_by'    => Auth::id(),
            'input_data'      => $request->message,
            'ai_response'     => $aiResponse,
            'status'          => 'completed',
            'executed_at'     => now(),
        ]);

        return response()->json([
            'success'  => true,
            'response' => $aiResponse,
        ]);
    }

    /**
     * Send bulk rent reminders or payment follow-ups.
     */
    public function sendBulkReminders(Request $request)
    {
        $request->validate([
            'message_type' => 'required|in:rent_reminder,payment_followup',
            'tenant_ids'   => 'required|array',
            'tenant_ids.*' => 'exists:users,id',
        ]);

        $sender       = Auth::user();
        $messagesSent = 0;

        foreach ($request->tenant_ids as $userId) {
            $tenantUser = User::find($userId);

            if (! $tenantUser || $tenantUser->role !== 'tenant') {
                continue;
            }

            $tenantProfile = Tenant::with('room')
                ->where('user_id', $tenantUser->id)
                ->first();

            $amount = $tenantProfile->monthly_rent
                ?? optional($tenantProfile->room)->rent
                ?? 0;

            if ($request->message_type === 'rent_reminder') {
                $payload = [
                    'days_until_due' => 3, // could pull from AiSetting later
                    'amount'         => $amount,
                    'due_date'       => now()->addDays(3)->format('F d, Y'),
                ];

                $message        = $this->aiService->generateRentReminder($tenantUser, $payload);
                $automationType = 'rent_reminder';
            } else {
                $payload = [
                    'days_overdue' => 1,
                    'amount'       => $amount,
                ];

                $message        = $this->aiService->generatePaymentFollowup($tenantUser, $payload);
                $automationType = 'payment_followup';
            }

            // Your existing messaging implementation
            $this->aiService->sendAutomatedMessage($sender, $tenantUser, $message, $automationType);
            $messagesSent++;

            AiAutomationLog::create([
                'automation_type' => $automationType,
                'user_id'         => $tenantUser->id,
                'triggered_by'    => $sender->id,
                'input_data'      => json_encode($payload),
                'ai_response'     => $message,
                'status'          => 'completed',
                'executed_at'     => now(),
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => "Successfully sent {$messagesSent} automated messages.",
        ]);
    }
}
