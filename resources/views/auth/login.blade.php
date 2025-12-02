@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="relative min-h-screen flex items-center justify-center overflow-hidden">

    {{-- Background gradient --}}
    <div class="absolute inset-0 bg-gradient-to-br from-[#03C9A9] via-[#00C3AF] to-[#D5CA46]"></div>

    {{-- Floating glass icons (pure inline SVG, no files needed) --}}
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

        {{-- Bottom-left: Bag / Briefcase --}}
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

    {{-- Center card --}}
    <div class="relative w-full max-w-md z-10">
        <div class="bg-white/95 backdrop-blur-md rounded-2xl shadow-2xl p-8">

            {{-- Logo --}}
            <div class="text-center mb-8">
                <div class="mx-auto mb-4 w-16 h-16 rounded-2xl bg-gradient-to-br from-blue-500 to-blue-700 flex items-center justify-center shadow-md">
                    <span class="text-white text-2xl font-bold">BH</span>
                </div>
                <h1 class="text-3xl font-bold text-gray-800 mb-1">BoardingHub</h1>
                <p class="text-gray-600 text-sm">Boarding House Management System</p>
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

            {{-- Success --}}
            @if (session('success'))
                <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
                    <p class="text-sm text-green-600">{{ session('success') }}</p>
                </div>
            @endif

            {{-- Login form --}}
            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf

                {{-- Email --}}
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                        Email Address
                    </label>
                    <input
                        type="email"
                        name="email"
                        id="email"
                        required
                        value="{{ old('email') }}"
                        class="w-full px-4 py-3 border border-gray-200 rounded-lg bg-gray-50/70
                               focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-transparent
                               transition"
                        placeholder="Enter your email"
                    >
                </div>

                {{-- Password --}}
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
                               focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-transparent
                               transition"
                        placeholder="Enter your password"
                    >
                </div>

                {{-- Remember / Forgot --}}
                <div class="flex items-center justify-between">
                    <label class="flex items-center">
                        <input
                            type="checkbox"
                            name="remember"
                            class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
                        >
                        <span class="ml-2 text-sm text-gray-600">Remember me</span>
                    </label>

                    <a href="{{ route('password.request') }}"
                       class="text-sm text-blue-600 hover:underline">
                        Forgot password?
                    </a>
                </div>

                {{-- Submit --}}
                <button
                    type="submit"
                    class="w-full bg-gradient-to-r from-blue-600 to-blue-700 text-white py-3
                           rounded-lg font-medium hover:from-blue-700 hover:to-blue-800
                           transition duration-200 shadow-lg"
                >
                    Sign In
                </button>
            </form>

            {{-- Register link --}}
            <div class="mt-6 text-center">
                <p class="text-sm text-gray-600">
                    Don't have an account?
                    <a href="{{ route('register') }}" class="text-blue-600 hover:underline font-medium">
                        Register here
                    </a>
                </p>
            </div>
        </div>

        <p class="text-center text-white text-xs mt-6 drop-shadow-sm">
            © 2025 BoardingHub. All rights reserved.
        </p>
    </div>
</div>

{{-- Inline styles just for this page --}}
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

    .floating-icon {
        animation: float 8s ease-in-out infinite;
    }

    .floating-icon:nth-child(2) { animation-delay: 1.2s; }
    .floating-icon:nth-child(3) { animation-delay: 2.4s; }
    .floating-icon:nth-child(4) { animation-delay: 3.6s; }
</style>
@endsection
