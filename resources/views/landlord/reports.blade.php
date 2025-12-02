@extends('layouts.landlord')

@section('title', 'Financial Reports')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex items-center justify-between gap-4 flex-wrap">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Financial Reports</h1>
            <p class="text-gray-600 mt-1">Overview of revenue and expenses</p>
        </div>

        <div class="flex items-center gap-2 flex-wrap">
            {{-- Filter form (affects summary + chart, not recent transactions) --}}
            <form method="GET" action="{{ route('landlord.reports') }}" class="flex items-center gap-2 flex-wrap">
                <input
                    type="month"
                    name="month"
                    value="{{ request('month') }}"
                    class="border rounded-lg px-3 py-2 text-sm"
                >

                <select
                    name="status"
                    class="border rounded-lg px-3 py-2 text-sm"
                >
                    <option value="">All Status</option>
                    @foreach (['Paid', 'Pending', 'Overdue'] as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>
                            {{ $status }}
                        </option>
                    @endforeach
                </select>

                <button
                    type="submit"
                    class="px-3 py-2 bg-gray-100 text-gray-800 rounded-lg text-sm hover:bg-gray-200"
                >
                    Filter
                </button>

                @if(request()->has('month') || request()->has('status'))
                    <a href="{{ route('landlord.reports') }}"
                       class="text-xs text-gray-500 underline">
                        Clear
                    </a>
                @endif
            </form>

            {{-- Payment details (QR) --}}
            <a href="{{ route('landlord.payment-settings.edit') }}"
               class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 4v16m8-8H4" />
                </svg>
                Payment Details
            </a>

            <!-- Export buttons -->
            <form method="GET" action="{{ route('landlord.reports.export') }}" class="flex gap-2" id="export-form">
                <input type="hidden" name="format" id="export-format" value="csv">
                {{-- keep current filters when exporting --}}
                <input type="hidden" name="month" value="{{ request('month') }}">
                <input type="hidden" name="status" value="{{ request('status') }}">

                <button
                    type="button"
                    onclick="document.getElementById('export-format').value='csv'; document.getElementById('export-form').submit();"
                    class="px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-gray-900 transition-colors flex items-center gap-2"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Export CSV
                </button>

                <button
                    type="button"
                    onclick="document.getElementById('export-format').value='pdf'; document.getElementById('export-form').submit();"
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors flex items-center gap-2"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 7V5a2 2 0 012-2h6l6 6v8a2 2 0 01-2 2H6a2 2 0 01-2-2V7z" />
                    </svg>
                    Export PDF
                </button>
            </form>
        </div>
    </div>

    {{-- flash messages --}}
    @if (session('success'))
        <div class="p-4 bg-green-50 border border-green-200 text-green-800 rounded-lg text-sm">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">
            {{ session('error') }}
        </div>
    @endif

    {{-- SUMMARY CARDS --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <p class="text-xs text-gray-500">Total Revenue</p>
            <p class="mt-1 text-2xl font-bold text-gray-900">
                ${{ number_format($totalRevenue, 2) }}
            </p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <p class="text-xs text-gray-500">Collected</p>
            <p class="mt-1 text-2xl font-bold text-green-600">
                ${{ number_format($collectedRevenue, 2) }}
            </p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <p class="text-xs text-gray-500">Pending</p>
            <p class="mt-1 text-2xl font-bold text-yellow-600">
                ${{ number_format($pendingRevenue, 2) }}
            </p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <p class="text-xs text-gray-500">Collection Rate</p>
            <p class="mt-1 text-2xl font-bold text-indigo-600">
                {{ $collectionRate }}%
            </p>
        </div>
    </div>

    <!-- Recent Transactions -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-200 flex items-center justify-between">
            <h2 class="text-xl font-bold text-gray-900">Recent Transactions</h2>
            <p class="text-xs text-gray-500">
                Showing latest {{ $recentTransactions->count() }} records (all months & statuses)
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-max">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Tenant</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Amount</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Method</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Receipt</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($recentTransactions as $transaction)
                        @php
                            $tenantUser = optional(optional($transaction->tenant)->user);
                        @endphp
                        <tr class="hover:bg-gray-50 transition-colors">
                            {{-- Date --}}
                            <td class="px-6 py-4 text-gray-700">
                                {{ $transaction->paid_date ? $transaction->paid_date->format('M d, Y') : '-' }}
                            </td>

                            {{-- Tenant --}}
                            <td class="px-6 py-4">
                                <p class="font-medium text-gray-900">{{ $tenantUser->name ?? '-' }}</p>
                            </td>

                            {{-- Amount --}}
                            <td class="px-6 py-4">
                                <span class="font-semibold text-gray-900">
                                    ${{ number_format($transaction->amount, 2) }}
                                </span>
                            </td>

                            {{-- Status + inline update form --}}
                            <td class="px-6 py-4">
                                @if($transaction->status === 'Paid')
                                    <span class="inline-flex items-center gap-1 px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-medium">
                                        Paid
                                    </span>
                                @elseif($transaction->status === 'Overdue')
                                    <span class="inline-flex items-center gap-1 px-3 py-1 bg-red-100 text-red-800 rounded-full text-sm font-medium">
                                        Overdue
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-3 py-1 bg-orange-100 text-orange-800 rounded-full text-sm font-medium">
                                        Pending
                                    </span>
                                @endif

                                <form method="POST"
                                      action="{{ route('landlord.payments.update-status', $transaction) }}"
                                      class="mt-2 flex items-center gap-2 text-xs">
                                    @csrf
                                    @method('PATCH')

                                    <select name="status" class="border rounded px-2 py-1 text-xs">
                                        <option value="Paid" @selected($transaction->status === 'Paid')>Paid</option>
                                        <option value="Pending" @selected($transaction->status === 'Pending')>Pending</option>
                                    </select>

                                    <button type="submit"
                                            class="px-3 py-1 bg-gray-900 text-white rounded text-xs hover:bg-black">
                                        Update
                                    </button>
                                </form>
                            </td>

                            {{-- Method --}}
                            <td class="px-6 py-4 text-gray-700">
                                {{ $transaction->payment_method ?? '-' }}
                            </td>

                            {{-- Receipt (screenshot / PDF from tenant) --}}
                            <td class="px-6 py-4">
                                @if($transaction->receipt_url)
                                    <a href="{{ $transaction->receipt_url }}"
                                       target="_blank"
                                       class="text-blue-600 hover:text-blue-800 text-sm underline">
                                        View Receipt
                                    </a>
                                @else
                                    <span class="text-xs text-gray-400">No receipt</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                No transactions found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
