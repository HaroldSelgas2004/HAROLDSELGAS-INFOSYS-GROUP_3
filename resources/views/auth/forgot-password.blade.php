@extends('layouts.app')

@section('title', 'Forgot Password')

@section('content')
<div class="relative min-h-screen flex items-center justify-center overflow-hidden">

    {{-- Background --}}
    <div class="absolute inset-0 bg-gradient-to-br from-[#03C9A9] via-[#00C3AF] to-[#D5CA46]"></div>

    {{-- Floating icons --}}
    <div class="absolute inset-0 pointer-events-none">
        <div class="floating-icon top-24 left-20">
            <svg class="floating-icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                      d="M12 21s-6-5.373-6-10a6 6 0 1112 0c0 4.627-6 10-6 10z" />
                <circle cx="12" cy="11" r="2.5" stroke-width="1.8" />
            </svg>
        </div>

        <div class="floating-icon top-32 right-24">
            <svg class="floating-icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                      d="M4 11.5L12 4l8 7.5M5.5 10.5V20h13v-9.5" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                      d="M10 20v-5h4v5" />
            </svg>
        </div>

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

            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-100 rounded-2xl mb-4">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M16 12a4 4 0 10-8 0m8 0v1a4 4 0 11-8 0v-1m8 0h1a2 2 0 012 2v3a2 2 0 01-2 2h-1m-8-7H7a2 2 0 00-2 2v3a2 2 0 002 2h1" />
                    </svg>
                </div>
                <h1 class="text-3xl font-bold text-gray-800 mb-1">Forgot Password?</h1>
                <p class="text-gray-600 text-sm">Enter your email and we’ll send you a reset link.</p>
            </div>

            {{-- Errors --}}
            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                    <ul class="text-sm text-red-600">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Status --}}
            @if (session('status'))
                <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
                    <p class="text-sm text-green-600">{{ session('status') }}</p>
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
                @csrf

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
                        autofocus
                        class="w-full px-4 py-3 border border-gray-200 rounded-lg bg-gray-50/70
                               focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                        placeholder="Enter your registered email"
                    >
                    <p class="mt-2 text-xs text-gray-500">
                        We’ll send a password reset link if this email is registered.
                    </p>
                </div>

                <button
                    type="submit"
                    class="w-full bg-gradient-to-r from-blue-600 to-blue-700 text-white py-3 rounded-lg
                           font-medium hover:from-blue-700 hover:to-blue-800 transition duration-200 shadow-lg"
                >
                    Send Reset Link
                </button>
            </form>

            <div class="mt-6 text-center">
                <a href="{{ route('login') }}"
                   class="inline-flex items-center text-sm text-gray-600 hover:text-blue-600 transition">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Back to login
                </a>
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
