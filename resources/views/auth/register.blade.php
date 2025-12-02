@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="relative min-h-screen flex items-center justify-center overflow-hidden">

    {{-- Background gradient --}}
    <div class="absolute inset-0 bg-gradient-to-br from-[#03C9A9] via-[#00C3AF] to-[#D5CA46]"></div>

    {{-- Floating glass icons (same as login) --}}
    <div class="absolute inset-0 pointer-events-none">
        {{-- Top-left: Location --}}
        <div class="floating-icon top-24 left-20">
            <svg class="floating-icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                      d="M12 21s-6-5.373-6-10a6 6 0 1112 0c0 4.627-6 10-6 10z" />
                <circle cx="12" cy="11" r="2.5" stroke-width="1.8" />
            </svg>
        </div>

        {{-- Top-right: Home --}}
        <div class="floating-icon top-32 right-24">
            <svg class="floating-icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                      d="M4 11.5L12 4l8 7.5M5.5 10.5V20h13v-9.5" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                      d="M10 20v-5h4v5" />
            </svg>
        </div>

        {{-- Bottom-left: Bag --}}
        <div class="floating-icon bottom-24 left-28">
            <svg class="floating-icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <rect x="4" y="8" width="16" height="11" rx="2"
                      stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                      d="M9 8V6.5A2.5 2.5 0 0111.5 4h1A2.5 2.5 0 0115 6.5V8" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                      d="M4 12h16" />
            </svg>
        </div>

        {{-- Bottom-right: Key --}}
        <div class="floating-icon bottom-20 right-32">
            <svg class="floating-icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <circle cx="9" cy="9" r="4" stroke-width="1.8" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                      d="M12.5 12.5l5 5m0 0h2.5M17.5 17.5V15" />
            </svg>
        </div>
    </div>

    <div class="relative w-full max-w-md z-10">
        <div class="bg-white/95 backdrop-blur-md rounded-2xl shadow-2xl p-8">
            {{-- Logo / Title --}}
            <div class="text-center mb-8">
                <div class="mx-auto mb-4 w-16 h-16 rounded-2xl bg-gradient-to-br from-blue-500 to-blue-700 flex items-center justify-center shadow-md">
                    <span class="text-white text-2xl font-bold">BH</span>
                </div>
                <h1 class="text-3xl font-bold text-gray-800 mb-1">Create Account</h1>
                <p class="text-gray-600 text-sm">Join BoardingHub today</p>
            </div>

            {{-- Errors --}}
            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                    <ul class="text-sm text-red-600 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Form --}}
            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                        Full Name
                    </label>
                    <input
                        type="text"
                        name="name"
                        id="name"
                        value="{{ old('name') }}"
                        required
                        autofocus
                        class="w-full px-4 py-3 border border-gray-200 rounded-lg bg-gray-50/70
                               focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                        placeholder="Enter your full name"
                    >
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                        Email Address
                    </label>
                    <input
                        type="email"
                        name="email"
                        id="email"
                        value="{{ old('email') }}"
                        required
                        class="w-full px-4 py-3 border border-gray-200 rounded-lg bg-gray-50/70
                               focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                        placeholder="Enter your email"
                    >
                </div>

                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                        Phone Number
                    </label>
                    <input
                        type="text"
                        name="phone"
                        id="phone"
                        value="{{ old('phone') }}"
                        required
                        class="w-full px-4 py-3 border border-gray-200 rounded-lg bg-gray-50/70
                               focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                        placeholder="Enter your phone number"
                    >
                </div>

              {{-- Auto-selected role --}}
<input type="hidden" name="role" value="landlord">

<div>
    <label class="block text-sm font-medium text-gray-700 mb-2">
        Register As
    </label>

    {{-- Displayed box (not editable) --}}
    <div class="w-full px-4 py-3 rounded-lg bg-gray-100 border border-gray-200 text-gray-700">
        Landlord
    </div>
</div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                        Password
                    </label>
                    <input
                        type="password"
                        name="password"
                        id="password"
                        required
                        class="w-full px-4 py-3 border border-gray-200 rounded-lg bg-gray-50/70
                               focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                        placeholder="Create a password"
                    >
                    <p class="mt-1 text-xs text-gray-500">Must be at least 8 characters.</p>
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                        Confirm Password
                    </label>
                    <input
                        type="password"
                        name="password_confirmation"
                        id="password_confirmation"
                        required
                        class="w-full px-4 py-3 border border-gray-200 rounded-lg bg-gray-50/70
                               focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                        placeholder="Confirm your password"
                    >
                </div>

                <div class="flex items-start">
                    <input
                        type="checkbox"
                        name="terms"
                        id="terms"
                        required
                        class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500 mt-1"
                    >
                    <label for="terms" class="ml-2 text-sm text-gray-600">
                        I agree to the
                        <a href="#" class="text-blue-600 hover:underline">Terms & Conditions</a>
                        and
                        <a href="#" class="text-blue-600 hover:underline">Privacy Policy</a>.
                    </label>
                </div>

                <button
                    type="submit"
                    class="w-full bg-gradient-to-r from-blue-600 to-blue-700 text-white py-3 rounded-lg
                           font-medium hover:from-blue-700 hover:to-blue-800 transition duration-200 shadow-lg"
                >
                    Create Account
                </button>
            </form>

            <div class="mt-6 text-center">
                <p class="text-sm text-gray-600">
                    Already have an account?
                    <a href="{{ route('login') }}" class="text-blue-600 hover:underline font-medium">
                        Sign in here
                    </a>
                </p>
            </div>
        </div>

        <p class="text-center text-white text-xs mt-6 drop-shadow-sm">
            © 2025 BoardingHub. All rights reserved.
        </p>
    </div>
</div>

<style>
    .floating-icon {
        position: absolute;
        width: 96px;
        height: 96px;
        border-radius: 24px;
        background: rgba(255, 255, 255, 0.16);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0.9;
        animation: float 8s ease-in-out infinite;
    }
    .floating-icon-svg {
        width: 40px;
        height: 40px;
        color: #ffffff;
        opacity: 0.95;
    }
    @keyframes float {
        0%   { transform: translateY(0); }
        50%  { transform: translateY(-10px); }
        100% { transform: translateY(0); }
    }
    .floating-icon:nth-child(2) { animation-delay: 1.2s; }
    .floating-icon:nth-child(3) { animation-delay: 2.4s; }
    .floating-icon:nth-child(4) { animation-delay: 3.6s; }
</style>
@endsection
