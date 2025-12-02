@extends('layouts.tenant')

@section('title', 'Payments')

@section('content')
<div class="space-y-6">

    {{-- Top Right Make Payment Button --}}
    <div class="flex justify-end">
        <button
            type="button"
            data-open-payment
            data-amount="{{ $nextDueAmount ?? 0 }}"
            data-due="{{ $nextDueDate ?? '' }}"
            data-payment-id="{{ $nextDuePayment->id ?? '' }}"
            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
            Make Payment
        </button>
    </div>

    {{-- Summary Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Total Paid</p>
                    <p class="text-2xl font-bold text-green-600">
                        ${{ number_format($totalPaid, 2) }}
                    </p>
                </div>
                <div class="bg-green-100 rounded-full p-3">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Pending Amount</p>
                    <p class="text-2xl font-bold text-yellow-600">
                        ${{ number_format($totalPending, 2) }}
                    </p>
                </div>
                <div class="bg-yellow-100 rounded-full p-3">
                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Overdue Amount</p>
                    <p class="text-2xl font-bold text-red-600">
                        ${{ number_format($totalOverdue, 2) }}
                    </p>
                </div>
                <div class="bg-red-100 rounded-full p-3">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    {{-- Payment History --}}
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h2 class="text-lg font-semibold text-gray-900">Payment History</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Month/Year</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Due Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Paid Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Method</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>

                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($payments as $payment)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">{{ $payment->month_year }}</td>

                            <td class="px-6 py-4">
                                ${{ number_format($payment->amount, 2) }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $payment->due_date ? $payment->due_date->format('M d, Y') : '—' }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $payment->paid_date ? $payment->paid_date->format('M d, Y') : 'Not paid' }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $payment->payment_method ?? 'N/A' }}
                            </td>

                            <td class="px-6 py-4">
                                <span class="px-2 text-xs font-semibold rounded-full
                                    {{ $payment->status === 'Paid' ? 'bg-green-100 text-green-800' :
                                       ($payment->status === 'Pending' ? 'bg-yellow-100 text-yellow-800' :
                                        'bg-red-100 text-red-800') }}">
                                    {{ $payment->status }}
                                </span>
                            </td>

                            <td class="px-6 py-4 space-x-3">
                                @if(in_array($payment->status, ['Pending', 'Overdue']))
                                    <button
                                        type="button"
                                        data-open-payment
                                        data-payment-id="{{ $payment->id }}"
                                        data-amount="{{ $payment->amount }}"
                                        data-due="{{ $payment->due_date ? $payment->due_date->format('F d, Y') : '' }}"
                                        class="text-blue-600 hover:text-blue-900">
                                        Pay Now
                                    </button>
                                @endif

                                @if($payment->status === 'Paid' && $payment->receipt_url)
                                    <a
                                        href="{{ $payment->receipt_url }}"
                                        target="_blank"
                                        class="text-green-600 hover:text-green-900 text-sm underline">
                                        View Receipt
                                    </a>
                                @elseif($payment->status === 'Paid')
                                    <span class="text-xs text-gray-400">No receipt</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                No payment records found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-gray-200">
            {{ $payments->links() }}
        </div>
    </div>
</div>

{{-- Payment Modal --}}
<div id="paymentModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 overflow-y-auto p-4">
    <div class="bg-white w-full max-w-lg rounded-xl shadow-lg p-6 relative max-h-[90vh] overflow-y-auto" id="paymentModalContent">

        <button
            type="button"
            id="paymentModalClose"
            class="absolute top-4 right-4 text-gray-400 hover:text-gray-700 text-xl">
            ✕
        </button>

        <h2 class="text-2xl font-bold mb-1">Make a Payment</h2>
        <p class="text-gray-600 mb-6">Submit your rent payment. Your landlord will verify it.</p>

        <div class="bg-blue-50 border border-blue-100 rounded-lg p-4 mb-6">
            <div class="flex justify-between">
                <p class="text-gray-600 text-sm">Amount Due (Reference):</p>
                <p class="text-2xl font-bold text-blue-700" id="payAmount">$0.00</p>
            </div>
            <div class="flex justify-between mt-1">
                <p class="text-gray-600 text-sm">Due Date (Reference):</p>
                <p class="text-gray-800 font-medium" id="payDueDate">---</p>
            </div>
        </div>

        {{-- Payment form --}}
        <form method="POST"
              action="{{ route('tenant.payments.pay') }}"
              id="paymentForm"
              class="space-y-4"
              enctype="multipart/form-data">
            @csrf

            {{-- Optional: if paying an existing invoice row --}}
            <input type="hidden" name="payment_id" id="paymentId">

            {{-- Amount --}}
            <div>
                <label class="block mb-2 font-semibold">Amount</label>
                <input
                    type="number"
                    step="0.01"
                    name="amount"
                    id="amountInput"
                    class="w-full border rounded-lg p-3"
                    placeholder="Enter amount paid"
                    required>
            </div>

            {{-- Month / Year + Paid Date --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block mb-2 font-semibold">Month / Year</label>
                    <input
                        type="month"
                        name="month_year"
                        id="monthYearInput"
                        class="w-full border rounded-lg p-3">
                    <p class="mt-1 text-xs text-gray-500">
                        This will appear in the "Month/Year" column of your history.
                    </p>
                </div>
                <div>
                    <label class="block mb-2 font-semibold">Paid Date</label>
                    <input
                        type="date"
                        name="paid_date"
                        id="paidDateInput"
                        value="{{ now()->toDateString() }}"
                        class="w-full border rounded-lg p-3">
                </div>
            </div>

            {{-- Payment Method --}}
            <div>
                <label class="block mb-2 font-semibold">Payment Method</label>
                <select name="payment_method" id="paymentMethod" class="w-full border rounded-lg p-3" required>
                    <option value="GCash">GCash</option>
                    <option value="Maya">Maya</option>
                </select>
            </div>

            {{-- Mobile --}}
            <div>
                <label class="block mb-2 font-semibold">Mobile Number</label>
                <input
                    type="text"
                    name="mobile_number"
                    class="w-full border rounded-lg p-3"
                    placeholder="09xx xxx xxxx">
            </div>

            {{-- Receipt Upload --}}
            <div>
                <label class="block mb-2 font-semibold">Upload Payment Receipt</label>
                <input
                    type="file"
                    name="receipt"
                    accept="image/*,application/pdf"
                    class="w-full border rounded-lg p-3 text-sm">
                <p class="mt-1 text-xs text-gray-500">
                    Upload a screenshot or PDF of your payment (max 2MB).
                </p>
            </div>

            {{-- QR Code Box --}}
            <div id="qrBox" class="hidden p-4 border rounded-lg bg-gray-50 text-center">
                <p class="font-semibold mb-2">Scan or send to this number</p>

                {{-- QR Image --}}
                <img id="paymentQR"
                     src=""
                     alt="Payment QR"
                     class="w-48 h-48 mx-auto rounded-lg shadow-md object-contain bg-white mb-3 hidden">

                {{-- Number display --}}
                <div id="qrNumberWrapper" class="mb-2 hidden">
                    <p class="text-xs text-gray-500" id="qrNumberLabel"></p>
                    <p class="font-mono font-semibold text-gray-900 text-sm" id="qrNumberValue"></p>
                </div>

                {{-- Optional deep-link button --}}
                <a id="paymentLink"
                   href="#"
                   target="_blank"
                   class="mt-3 inline-block px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 hidden">
                    Open App
                </a>

                <p class="text-xs text-gray-500 mt-3">
                    1. Scan the QR or send payment to the number above.<br>
                    2. After paying, click
                    <span class="font-semibold">"I have paid, record payment"</span> below.
                </p>
            </div>

            {{-- Pay Button --}}
            <button
                id="payButton"
                type="submit"
                class="w-full bg-black text-white py-3 rounded-lg hover:bg-gray-900 transition font-semibold">
                Pay Now
            </button>
        </form>
    </div>
</div>

<script>
    (function () {
        const modal        = document.getElementById('paymentModal');
        const modalContent = document.getElementById('paymentModalContent');
        const closeBtn     = document.getElementById('paymentModalClose');

        const payAmountEl  = document.getElementById('payAmount');
        const payDueDateEl = document.getElementById('payDueDate');
        const paymentIdEl  = document.getElementById('paymentId');

        const amountInput    = document.getElementById('amountInput');
        const monthYearInput = document.getElementById('monthYearInput');
        const paidDateInput  = document.getElementById('paidDateInput');

        const paymentMethodSelect = document.getElementById('paymentMethod');
        const qrBox          = document.getElementById('qrBox');
        const qrImg          = document.getElementById('paymentQR');
        const qrNumberWrapper = document.getElementById('qrNumberWrapper');
        const qrNumberLabel   = document.getElementById('qrNumberLabel');
        const qrNumberValue   = document.getElementById('qrNumberValue');
        const qrLinkBtn      = document.getElementById('paymentLink');
        const payButton      = document.getElementById('payButton');
        const paymentForm    = document.getElementById('paymentForm');

        // Landlord-specific settings from backend
        const GCASH_QR     = @json(optional($paymentSettings)->gcash_qr_url);
        const MAYA_QR      = @json(optional($paymentSettings)->maya_qr_url);
        const GCASH_NUMBER = @json(optional($paymentSettings)->gcash_number);
        const MAYA_NUMBER  = @json(optional($paymentSettings)->maya_number);

        const GCASH_LINK = "#";
        const MAYA_LINK  = "#";

        function updateQR(method) {
            if (!qrBox) return;

            let imgSrc      = null;
            let numberLabel = '';
            let numberValue = null;
            let linkHref    = '#';
            let linkText    = '';

            if (method === 'GCash') {
                imgSrc      = GCASH_QR;
                numberLabel = 'GCash Number';
                numberValue = GCASH_NUMBER;
                linkHref    = GCASH_LINK;
                linkText    = 'Open GCash App';
            } else if (method === 'Maya') {
                imgSrc      = MAYA_QR;
                numberLabel = 'Maya Number';
                numberValue = MAYA_NUMBER;
                linkHref    = MAYA_LINK;
                linkText    = 'Open Maya App';
            }

            if (!imgSrc && !numberValue) {
                qrBox.classList.add('hidden');
                if (qrImg) qrImg.classList.add('hidden');
                if (qrNumberWrapper) qrNumberWrapper.classList.add('hidden');
                if (qrLinkBtn) qrLinkBtn.classList.add('hidden');
                return;
            }

            qrBox.classList.remove('hidden');

            if (qrImg) {
                if (imgSrc) {
                    qrImg.src = imgSrc;
                    qrImg.classList.remove('hidden');
                } else {
                    qrImg.classList.add('hidden');
                }
            }

            if (qrNumberWrapper && qrNumberLabel && qrNumberValue) {
                if (numberValue) {
                    qrNumberLabel.innerText = numberLabel;
                    qrNumberValue.innerText = numberValue;
                    qrNumberWrapper.classList.remove('hidden');
                } else {
                    qrNumberWrapper.classList.add('hidden');
                }
            }

            if (qrLinkBtn) {
                if (linkHref && linkHref !== '#') {
                    qrLinkBtn.href = linkHref;
                    qrLinkBtn.innerText = linkText;
                    qrLinkBtn.classList.remove('hidden');
                } else {
                    qrLinkBtn.classList.add('hidden');
                }
            }
        }

        function resetQRState() {
            if (!qrBox || !payButton) return;
            qrBox.classList.add('hidden');
            if (qrImg) qrImg.classList.add('hidden');
            if (qrNumberWrapper) qrNumberWrapper.classList.add('hidden');
            if (qrLinkBtn) qrLinkBtn.classList.add('hidden');
            payButton.innerText = 'Pay Now';
        }

        function openPaymentModal(amount = 0, dueDate = '', paymentId = '') {
            amount = parseFloat(amount) || 0;

            if (payAmountEl) {
                payAmountEl.innerText = '$' + amount.toFixed(2);
            }

            if (payDueDateEl) {
                payDueDateEl.innerText = dueDate || '---';
            }

            if (paymentIdEl) {
                paymentIdEl.value = paymentId || '';
            }

            if (amountInput) {
                amountInput.value = amount > 0 ? amount.toFixed(2) : '';
            }

            if (paidDateInput && !paidDateInput.value) {
                paidDateInput.value = new Date().toISOString().slice(0, 10);
            }

            if (monthYearInput && dueDate) {
                const d = new Date(dueDate);
                if (!isNaN(d)) {
                    monthYearInput.value = d.toISOString().slice(0, 7); // YYYY-MM
                }
            }

            resetQRState();

            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }
        }

        function closePaymentModal() {
            if (modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
        }

        document.querySelectorAll('[data-open-payment]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const amount    = this.getAttribute('data-amount') || 0;
                const due       = this.getAttribute('data-due') || '';
                const paymentId = this.getAttribute('data-payment-id') || '';

                openPaymentModal(amount, due, paymentId);
            });
        });

        if (closeBtn) {
            closeBtn.addEventListener('click', closePaymentModal);
        }

        if (modal) {
            modal.addEventListener('click', function (e) {
                if (e.target === modal) {
                    closePaymentModal();
                }
            });
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closePaymentModal();
            }
        });

        if (paymentMethodSelect) {
            paymentMethodSelect.addEventListener('change', function () {
                resetQRState();
            });
        }

        // 1st click -> show QR, 2nd click -> submit
        if (payButton && paymentForm && qrBox) {
            payButton.addEventListener('click', function (e) {
                if (qrBox.classList.contains('hidden')) {
                    e.preventDefault();
                    const method = paymentMethodSelect ? paymentMethodSelect.value : null;
                    if (!method) return;

                    updateQR(method);
                    qrBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    this.innerText = 'I have paid, record payment';
                } else {
                    // Let the form submit normally
                }
            });
        }

        window.openPaymentModal  = openPaymentModal;
        window.closePaymentModal = closePaymentModal;
    })();
</script>
@endsection
