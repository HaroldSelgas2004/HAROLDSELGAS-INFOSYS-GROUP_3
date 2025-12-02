<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Financial Report</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }
        h1, h2 {
            margin: 0 0 10px 0;
        }
        .mb-2 { margin-bottom: 8px; }
        .mb-4 { margin-bottom: 16px; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 6px 8px;
            text-align: left;
        }
        th {
            background: #f3f3f3;
            font-weight: bold;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .small {
            font-size: 10px;
            color: #666;
        }
        .nowrap {
            white-space: nowrap;
        }
    </style>
</head>
<body>
    <h1>Financial Report</h1>
    <p class="small mb-4">Generated: {{ now()->format('Y-m-d H:i:s') }}</p>

    {{-- Summary --}}
    <h2 class="mb-2">Summary</h2>
    <table class="mb-4">
        <tbody>
            <tr>
                <th>Total Revenue</th>
                <td class="text-right">${{ number_format($totalRevenue, 2) }}</td>
            </tr>
            <tr>
                <th>Collected Revenue</th>
                <td class="text-right">${{ number_format($collectedRevenue, 2) }}</td>
            </tr>
            <tr>
                <th>Pending Revenue</th>
                <td class="text-right">${{ number_format($pendingRevenue, 2) }}</td>
            </tr>
            <tr>
                <th>Paid Count</th>
                <td class="text-right">{{ $paidCount }}</td>
            </tr>
            <tr>
                <th>Pending Count</th>
                <td class="text-right">{{ $pendingCount }}</td>
            </tr>
            <tr>
                <th>Overdue Count</th>
                <td class="text-right">{{ $overdueCount }}</td>
            </tr>
        </tbody>
    </table>

    {{-- Recent Transactions --}}
    <h2 class="mb-2">Recent Transactions</h2>
    <table>
        <thead>
            <tr>
                <th class="nowrap">Date</th>
                <th>Tenant</th>
                <th>Description</th>
                <th class="text-right">Amount</th>
                <th>Status</th>
                <th>Method</th>
                <th>Receipt</th>
            </tr>
        </thead>
        <tbody>
        @forelse($recentTransactions as $t)
            @php
                $tenantName = optional(optional($t->tenant)->user)->name;
                $desc       = 'Rent Payment' . ($t->month_year ? ' - '.$t->month_year : '');
            @endphp
            <tr>
                <td class="nowrap">
                    {{ $t->paid_date ? $t->paid_date->format('Y-m-d') : '' }}
                </td>
                <td>{{ $tenantName }}</td>
                <td>{{ $desc }}</td>
                <td class="text-right">
                    ${{ number_format($t->amount, 2) }}
                </td>
                <td>{{ $t->status }}</td>
                <td>{{ $t->payment_method ?? '' }}</td>
                <td class="small">
                    @if($t->receipt_url)
                        {{-- Most PDF viewers make this clickable --}}
                        {{ $t->receipt_url }}
                    @else
                        No receipt
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="text-center small">
                    No transactions found.
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
</body>
</html>
