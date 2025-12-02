<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>@yield('title', 'Dashboard') - BoardingHub</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
    <div class="flex h-screen" x-data="{ sidebarOpen: true }">
        <!-- Sidebar -->
        <aside x-show="sidebarOpen" 
               x-transition:enter="transition ease-out duration-300"
               x-transition:enter-start="-translate-x-full"
               x-transition:enter-end="translate-x-0"
               x-transition:leave="transition ease-in duration-300"
               x-transition:leave-start="translate-x-0"
               x-transition:leave-end="-translate-x-full"
               class="w-64 bg-gradient-to-b from-slate-800 to-slate-900 text-white shadow-2xl flex flex-col">
            
            <div class="p-6 border-b border-slate-700">
                <h1 class="text-2xl font-bold">BoardingHub</h1>
                <p class="text-sm text-slate-400 mt-1">Landlord Portal</p>
            </div>

            <nav class="mt-6 px-3 flex-1 overflow-y-auto">
                <a href="{{ route('landlord.dashboard') }}" 
                   class="w-full flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-slate-700/50 transition-all mb-1 {{ request()->routeIs('landlord.dashboard') ? 'bg-blue-600 shadow-lg' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('landlord.rooms') }}" 
                   class="w-full flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-slate-700/50 transition-all mb-1 {{ request()->routeIs('landlord.rooms') ? 'bg-blue-600 shadow-lg' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    <span>Room Management</span>
                </a>

                <a href="{{ route('landlord.tenants') }}" 
                   class="w-full flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-slate-700/50 transition-all mb-1 {{ request()->routeIs('landlord.tenants') ? 'bg-blue-600 shadow-lg' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <span>Tenant Management</span>
                </a>

                <a href="{{ route('landlord.reports') }}" 
                   class="w-full flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-slate-700/50 transition-all mb-1 {{ request()->routeIs('landlord.reports') ? 'bg-blue-600 shadow-lg' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Financial Reports</span>
                </a>

                <a href="{{ route('landlord.maintenance') }}" 
                   class="w-full flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-slate-700/50 transition-all mb-1 {{ request()->routeIs('landlord.maintenance') ? 'bg-blue-600 shadow-lg' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span>Maintenance</span>
                </a>

                <a href="{{ route('landlord.announcements') }}" 
                   class="w-full flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-slate-700/50 transition-all mb-1 {{ request()->routeIs('landlord.announcements') ? 'bg-blue-600 shadow-lg' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    <span>Announcements</span>
                </a> 
                
                <!-- Messages -->
                <a href="{{ route('landlord.messages.index') }}"
                   class="w-full flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-slate-700/50 transition-all mb-1 {{ request()->routeIs('landlord.messages.*') ? 'bg-blue-600 shadow-lg' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M7 8h10M7 12h6m-6 4h10M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Messages</span>
                </a>

                <!-- AI Automation -->
                <a href="{{ route('landlord.ai-automation.settings') }}" 
                   class="w-full flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-slate-700/50 transition-all mb-1
                          {{ request()->routeIs('landlord.ai-automation.*') ? 'bg-blue-600 shadow-lg' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 6v6l4 2M5.5 19a9 9 0 1113 0"/>
                    </svg>
                    <span>AI Automation</span>
                </a>
            </nav>

            <!-- Bottom Navigation -->
            <div class="p-3 border-t border-slate-700">
                <a href="{{ route('landlord.settings') }}" 
                   class="w-full flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-slate-700/50 transition-all mb-2 {{ request()->routeIs('landlord.settings') ? 'bg-blue-600 shadow-lg' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span>Settings</span>
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-red-600/20 transition-all text-red-400 hover:text-red-300">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top Bar -->
<header class="bg-white shadow-sm border-b border-gray-200">
    <div class="px-4 py-3 flex items-center justify-between gap-4">
        {{-- LEFT: sidebar toggle + search --}}
        <div class="flex items-center gap-3 flex-1">
            <!-- Sidebar toggle -->
            <button @click="sidebarOpen = !sidebarOpen"
                    class="hover:bg-gray-100 p-2 rounded-lg transition-colors flex-shrink-0">
                <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

            <!-- Search bar -->
            <form action="{{ route('landlord.dashboard') }}" method="GET" class="flex-1 max-w-xl">
                <div class="relative">
                    <span class="absolute inset-y-0 left-3 flex items-center text-gray-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M21 21l-4.35-4.35M10 18a8 8 0 100-16 8 8 0 000 16z"/>
                        </svg>
                    </span>
                    <input
                        type="text"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Search rooms, tenants..."
                        class="w-full pl-10 pr-4 py-2 rounded-full border border-gray-300
                               focus:outline-none focus:ring-2 focus:ring-purple-500
                               focus:border-purple-500 text-sm"
                    >
                </div>
            </form>
        </div>

        {{-- RIGHT: AI Assistant + messages + notifications + user --}}
        <div class="flex items-center gap-4 flex-shrink-0">
            <!-- AI Assistant -->
            <a href="{{ route('landlord.ai-automation.settings') }}"
               class="inline-flex items-center px-4 py-2 rounded-full bg-purple-600 text-white
                      text-sm font-medium hover:bg-purple-700 transition">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
                AI Assistant
            </a>

           <!-- Notifications dropdown -->
<div class="relative" x-data="{ open: false }">
    <button type="button"
            @click="open = !open"
            class="relative focus:outline-none">
        <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2c0 .53-.21 1.04-.59 1.41L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
        </svg>

        @if(($landlordUnreadNotificationsCount ?? 0) > 0)
            <span class="absolute -top-2 -right-2 min-w-[1.25rem] h-5 px-1 bg-red-600 text-white text-xs rounded-full flex items-center justify-center">
                {{ $landlordUnreadNotificationsCount }}
            </span>
        @endif
    </button>

    <!-- Dropdown panel -->
    <div x-cloak
         x-show="open"
         x-transition
         @click.outside="open = false"
         class="absolute right-0 mt-2 w-80 bg-white rounded-xl shadow-xl border border-gray-100 z-40">
        <div class="px-4 py-3 border-b border-gray-100 flex items-center justify-between">
            <h3 class="text-sm font-semibold text-gray-800">Notifications</h3>

            @if(($landlordUnreadNotificationsCount ?? 0) > 0)
                <form method="POST" action="{{ route('landlord.notifications.mark-all-read') }}">
                    @csrf
                    <button type="submit"
                            class="text-xs text-purple-600 hover:text-purple-700">
                        Mark all as read
                    </button>
                </form>
            @endif
        </div>

        <div class="max-h-80 overflow-y-auto">
          @forelse(($landlordNotifications ?? []) as $notification)
    <div class="px-4 py-3 border-b border-gray-50
                {{ $notification->is_read ? 'bg-white' : 'bg-purple-50' }}">
        <p class="text-sm font-medium text-gray-900">
            {{ $notification->title ?? 'Update' }}
        </p>
        @if(!empty($notification->details))
            <p class="text-xs text-gray-600 mt-1">
                {{ $notification->details }}
            </p>
        @endif
        <p class="text-[11px] text-gray-400 mt-1">
            {{ $notification->created_at->diffForHumans() }}
        </p>
    </div>
@empty
    <div class="px-4 py-6 text-center text-sm text-gray-500">
        You're all caught up. 🎉
    </div>
@endforelse

        </div>
    </div>
</div>


            <!-- User avatar / name -->
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center text-white font-semibold">
                    {{ strtoupper(substr(auth()->user()->name ?? 'L', 0, 1)) }}
                </div>
                <span class="text-gray-700 font-medium">
                    {{ auth()->user()->name ?? 'Landlord' }}
                </span>
            </div>
        </div>
    </div>
</header>

            <!-- Page Content -->
            <main class="flex-1 p-6 overflow-auto">
                <div class="max-w-7xl mx-auto">
                    @if(session('success'))
                        <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
                            <p class="text-sm text-green-600">{{ session('success') }}</p>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                            <p class="text-sm text-red-600">{{ session('error') }}</p>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <script src="//unpkg.com/alpinejs" defer></script>
</body>
</html>
