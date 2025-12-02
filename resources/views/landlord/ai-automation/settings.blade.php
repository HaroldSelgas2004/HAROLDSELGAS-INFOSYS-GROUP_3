@extends('layouts.landlord')

@section('title', 'AI Automation & Intelligence')

@section('content')
<div class="container mx-auto px-4 py-8">

    {{-- Back link --}}
    <div class="mb-6">
        <a href="{{ route('landlord.messages.index') }}" class="text-blue-600 hover:text-blue-700 inline-flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Back to Messages
        </a>
    </div>

    {{-- Page header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-3">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900 flex items-center">
                <svg class="w-8 h-8 mr-3 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                </svg>
                AI Automation &amp; Intelligence
            </h1>
            <p class="text-gray-600">
                Configure AI-powered features to streamline your property management.
            </p>
        </div>
    </div>

    {{-- Top metrics row (fake numbers for now – replace with real stats if you want) --}}
    <div class="grid gap-4 md:grid-cols-4 mb-8">
        <div class="rounded-2xl bg-gradient-to-r from-purple-600 to-purple-500 text-white p-4 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs uppercase tracking-wide opacity-80">Active Automations</span>
                <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-white/15">
                    ⚡
                </span>
            </div>
            <div class="mt-4">
                <div class="text-2xl font-semibold">
                    {{-- Replace with real number if you calculate it --}}
                    3 / 4
                </div>
                <p class="text-xs opacity-80 mt-1">Currently enabled</p>
            </div>
        </div>

        <div class="rounded-2xl bg-blue-600 text-white p-4 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs uppercase tracking-wide opacity-80">Time Saved</span>
                <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-white/15">
                    ⏱
                </span>
            </div>
            <div class="mt-4">
                <div class="text-2xl font-semibold">
                    45 hours/month
                </div>
                <p class="text-xs opacity-80 mt-1">Estimated team time saved</p>
            </div>
        </div>

        <div class="rounded-2xl bg-green-600 text-white p-4 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs uppercase tracking-wide opacity-80">Cost Savings</span>
                <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-white/15">
                    $
                </span>
            </div>
            <div class="mt-4">
                <div class="text-2xl font-semibold">
                    $3,200/year
                </div>
                <p class="text-xs opacity-80 mt-1">Based on automation usage</p>
            </div>
        </div>

        <div class="rounded-2xl bg-orange-500 text-white p-4 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs uppercase tracking-wide opacity-80">AI Accuracy</span>
                <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-white/15">
                    ⚙️
                </span>
            </div>
            <div class="mt-4">
                <div class="text-2xl font-semibold">
                    94%
                </div>
                <p class="text-xs opacity-80 mt-1">Tenant query match rate</p>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('landlord.ai-automation.update-settings') }}" method="POST">
        @csrf

        {{-- Communication Automations --}}
        <div class="mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M8 10h.01M12 10h.01M16 10h.01M9 16h6m2 5H7a2 2 0 01-2-2V6a2 2 0 012-2h5l2 2h3a2 2 0 012 2v11a2 2 0 01-2 2z"/>
            </svg>
            <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-wide">
                Communication Automations
            </h2>
        </div>

        <div class="grid gap-5 md:grid-cols-2">

            {{-- Smart Rent Reminders --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 flex flex-col justify-between">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center">
                            <span class="text-xl">🔔</span>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900">Smart Rent Reminders</h3>
                            <p class="text-sm text-gray-600">
                                Automatically send personalized rent reminders
                                {{ $settings->reminder_days_before ?? 3 }} days before due date.
                            </p>
                            <span class="inline-flex items-center mt-3 px-2.5 py-0.5 rounded-full bg-blue-50 text-blue-700 text-xs font-medium">
                                95% on-time payment rate
                            </span>
                        </div>
                    </div>

                    {{-- Toggle --}}
                    <label class="inline-flex items-center cursor-pointer">
                        <input type="checkbox"
                               name="rent_reminders_enabled"
                               value="1"
                               class="sr-only peer"
                               {{ $settings->rent_reminders_enabled ? 'checked' : '' }}>
                        <div class="w-11 h-6 bg-gray-200 rounded-full peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-blue-500
                                    peer-checked:bg-blue-600 relative transition">
                            <div class="absolute top-[3px] left-[3px] w-5 h-5 bg-white rounded-full shadow-sm transition-transform
                                        peer-checked:translate-x-5"></div>
                        </div>
                    </label>
                </div>

                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="reminder_days_before" class="block text-xs font-medium text-gray-700 mb-1">
                            Days before due date
                        </label>
                        <input type="number"
                               min="1"
                               max="30"
                               name="reminder_days_before"
                               id="reminder_days_before"
                               value="{{ $settings->reminder_days_before }}"
                               class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="preferred_reminder_time" class="block text-xs font-medium text-gray-700 mb-1">
                            Send at
                        </label>
                        <input type="time"
                               name="preferred_reminder_time"
                               id="preferred_reminder_time"
                               value="{{ substr($settings->preferred_reminder_time, 0, 5) }}"
                               class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
            </div>

            {{-- Smart Auto-Responses --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 flex flex-col justify-between">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-xl bg-purple-50 flex items-center justify-center">
                            <span class="text-xl">💬</span>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900">Smart Auto-Responses</h3>
                            <p class="text-sm text-gray-600">
                                AI-generated responses to common tenant questions and general inquiries.
                            </p>
                            <span class="inline-flex items-center mt-3 px-2.5 py-0.5 rounded-full bg-purple-50 text-purple-700 text-xs font-medium">
                                80% of queries answered instantly
                            </span>
                        </div>
                    </div>

                    {{-- Toggle --}}
                    <label class="inline-flex items-center cursor-pointer">
                        <input type="checkbox"
                               name="auto_reply_enabled"
                               value="1"
                               class="sr-only peer"
                               {{ $settings->auto_reply_enabled ? 'checked' : '' }}>
                        <div class="w-11 h-6 bg-gray-200 rounded-full peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-purple-500
                                    peer-checked:bg-purple-600 relative transition">
                            <div class="absolute top-[3px] left-[3px] w-5 h-5 bg-white rounded-full shadow-sm transition-transform
                                        peer-checked:translate-x-5"></div>
                        </div>
                    </label>
                </div>
            </div>

            {{-- Payment Follow-ups --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 flex flex-col justify-between">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center">
                            <span class="text-xl">📩</span>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900">Payment Follow-ups</h3>
                            <p class="text-sm text-gray-600">
                                Automatically follow up on overdue payments with gentle, personalized nudges.
                            </p>
                            <span class="inline-flex items-center mt-3 px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-700 text-xs font-medium">
                                Reduces late payments by 40%
                            </span>
                        </div>
                    </div>

                    {{-- Toggle --}}
                    <label class="inline-flex items-center cursor-pointer">
                        <input type="checkbox"
                               name="payment_followups_enabled"
                               value="1"
                               class="sr-only peer"
                               {{ $settings->payment_followups_enabled ? 'checked' : '' }}>
                        <div class="w-11 h-6 bg-gray-200 rounded-full peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-amber-500
                                    peer-checked:bg-amber-500 relative transition">
                            <div class="absolute top-[3px] left-[3px] w-5 h-5 bg-white rounded-full shadow-sm transition-transform
                                        peer-checked:translate-x-5"></div>
                        </div>
                    </label>
                </div>
            </div>

            {{-- Maintenance Auto-Response --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 flex flex-col justify-between">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-xl bg-teal-50 flex items-center justify-center">
                            <span class="text-xl">🛠</span>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900">Maintenance Auto-Response</h3>
                            <p class="text-sm text-gray-600">
                                Instantly acknowledge maintenance requests and set expectations for next steps.
                            </p>
                            <span class="inline-flex items-center mt-3 px-2.5 py-0.5 rounded-full bg-teal-50 text-teal-700 text-xs font-medium">
                                2x faster tenant reassurance
                            </span>
                        </div>
                    </div>

                    {{-- Toggle --}}
                    <label class="inline-flex items-center cursor-pointer">
                        <input type="checkbox"
                               name="maintenance_auto_response"
                               value="1"
                               class="sr-only peer"
                               {{ $settings->maintenance_auto_response ? 'checked' : '' }}>
                        <div class="w-11 h-6 bg-gray-200 rounded-full peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-teal-500
                                    peer-checked:bg-teal-500 relative transition">
                            <div class="absolute top-[3px] left-[3px] w-5 h-5 bg-white rounded-full shadow-sm transition-transform
                                        peer-checked:translate-x-5"></div>
                        </div>
                    </label>
                </div>
            </div>

        </div>

        {{-- Footer buttons --}}
        <div class="mt-8 flex flex-wrap gap-4 items-center">
            <button type="submit" class="btn btn-primary">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                Save Settings
            </button>

            <a href="{{ route('landlord.ai-automation.logs') }}" class="btn btn-outline">
                View Automation Logs
            </a>
        </div>
    </form>

    {{-- Info box --}}
    <div class="bg-purple-50 border border-purple-200 rounded-2xl p-6 mt-8">
        <div class="flex items-start">
            <svg class="w-6 h-6 text-purple-600 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <div>
                <h3 class="text-purple-900 font-semibold mb-1">About AI Automation</h3>
                <p class="text-purple-800 text-sm">
                    AI automation helps you manage your boarding house more efficiently by automatically handling routine
                    communications. All AI-generated messages can be reviewed and customized to match your communication style.
                </p>
            </div>
        </div>
    </div>
</div>

<style>
    .btn {
        @apply px-4 py-2 rounded-lg transition inline-flex items-center justify-center text-sm font-medium;
    }

    .btn-primary {
        @apply bg-purple-600 text-white hover:bg-purple-700 shadow-sm;
    }

    .btn-outline {
        @apply border border-gray-300 text-gray-700 hover:bg-gray-50;
    }
</style>
@endsection
