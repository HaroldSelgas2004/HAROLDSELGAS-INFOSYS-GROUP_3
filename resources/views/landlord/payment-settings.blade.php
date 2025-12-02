@extends('layouts.landlord')

@section('title', 'Payment Details')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Payment Details</h1>
            <p class="text-gray-600 mt-1">
                Configure your GCash and Maya information. Tenants will use these details when paying.
            </p>
        </div>

        {{-- Back button --}}
        <a href="{{ route('landlord.dashboard') }}"
           class="inline-flex items-center px-3 py-2 rounded-lg border border-gray-300 text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M15 19l-7-7 7-7" />
            </svg>
            Back
        </a>
    </div>

    @if (session('success'))
        <div class="p-4 bg-green-50 border border-green-200 text-green-800 rounded-lg text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">
            <ul class="list-disc pl-4 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-8">
        <form action="{{ route('landlord.payment-settings.update') }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-8">
            @csrf

            {{-- GCash --}}
            <div class="space-y-4">
                <h2 class="text-xl font-semibold text-gray-900 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                    GCash Details
                </h2>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        GCash Number
                    </label>
                    <input
                        type="text"
                        name="gcash_number"
                        value="{{ old('gcash_number', $settings->gcash_number) }}"
                        class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        placeholder="09xx xxx xxxx"
                    >
                </div>

                <div class="grid grid-cols-1 md:grid-cols-[1.5fr,1fr] gap-6 items-start">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            GCash QR Code Image
                        </label>
                        <input
                            type="file"
                            name="gcash_qr"
                            accept="image/*"
                            class="block w-full text-sm text-gray-700
                                   file:mr-4 file:py-2 file:px-4
                                   file:rounded-lg file:border-0
                                   file:text-sm file:font-semibold
                                   file:bg-blue-50 file:text-blue-700
                                   hover:file:bg-blue-100"
                        >
                        <p class="mt-1 text-xs text-gray-500">
                            PNG / JPG / JPEG / WEBP, up to 2MB.
                        </p>

                        @if ($settings->gcash_qr_url)
                            <label class="mt-3 inline-flex items-center gap-2 text-xs text-red-600 cursor-pointer">
                                <input
                                    type="checkbox"
                                    name="remove_gcash_qr"
                                    value="1"
                                    class="rounded border-gray-300 text-red-600 focus:ring-red-500"
                                >
                                <span>Remove current GCash QR</span>
                            </label>
                        @endif
                    </div>

                    <div class="flex flex-col items-center">
                        <p class="text-xs font-medium text-gray-500 mb-2">Current GCash QR</p>
                        @if ($settings->gcash_qr_url)
                            <img src="{{ $settings->gcash_qr_url }}"
                                 alt="GCash QR"
                                 class="w-40 h-40 rounded-lg object-contain border bg-white shadow-sm">
                        @else
                            <div class="w-40 h-40 rounded-lg border border-dashed flex items-center justify-center text-xs text-gray-400 bg-gray-50">
                                No QR uploaded
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <hr class="border-gray-200">

            {{-- Maya --}}
            <div class="space-y-4">
                <h2 class="text-xl font-semibold text-gray-900 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    Maya Details
                </h2>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Maya Number
                    </label>
                    <input
                        type="text"
                        name="maya_number"
                        value="{{ old('maya_number', $settings->maya_number) }}"
                        class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                        placeholder="09xx xxx xxxx"
                    >
                </div>

                <div class="grid grid-cols-1 md:grid-cols-[1.5fr,1fr] gap-6 items-start">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Maya QR Code Image
                        </label>
                        <input
                            type="file"
                            name="maya_qr"
                            accept="image/*"
                            class="block w-full text-sm text-gray-700
                                   file:mr-4 file:py-2 file:px-4
                                   file:rounded-lg file:border-0
                                   file:text-sm file:font-semibold
                                   file:bg-emerald-50 file:text-emerald-700
                                   hover:file:bg-emerald-100"
                        >
                        <p class="mt-1 text-xs text-gray-500">
                            PNG / JPG / JPEG / WEBP, up to 2MB.
                        </p>

                        @if ($settings->maya_qr_url)
                            <label class="mt-3 inline-flex items-center gap-2 text-xs text-red-600 cursor-pointer">
                                <input
                                    type="checkbox"
                                    name="remove_maya_qr"
                                    value="1"
                                    class="rounded border-gray-300 text-red-600 focus:ring-red-500"
                                >
                                <span>Remove current Maya QR</span>
                            </label>
                        @endif
                    </div>

                    <div class="flex flex-col items-center">
                        <p class="text-xs font-medium text-gray-500 mb-2">Current Maya QR</p>
                        @if ($settings->maya_qr_url)
                            <img src="{{ $settings->maya_qr_url }}"
                                 alt="Maya QR"
                                 class="w-40 h-40 rounded-lg object-contain border bg-white shadow-sm">
                        @else
                            <div class="w-40 h-40 rounded-lg border border-dashed flex items-center justify-center text-xs text-gray-400 bg-gray-50">
                                No QR uploaded
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-4 border-t border-gray-200">
                <button
                    type="submit"
                    class="px-6 py-2.5 rounded-lg bg-gray-900 text-white text-sm font-semibold hover:bg-black transition">
                    Save Payment Details
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
