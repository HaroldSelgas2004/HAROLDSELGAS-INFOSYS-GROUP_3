@extends('layouts.landlord')

@section('title', 'Settings')

@section('content')
<div class="space-y-6 relative">
    <div id="toast-container" class="fixed top-5 right-5 z-50 flex flex-col gap-2"></div>

    <div>
        <h1 class="text-3xl font-bold text-gray-900">Settings</h1>
        <p class="text-gray-600 mt-1">Manage your account and system preferences</p>
    </div>

    @php
        $user = auth()->user();
    @endphp

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
                <nav class="space-y-1">
                    <button onclick="showTab('profile')" id="profile-tab"
                            class="settings-tab w-full flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-100 transition-all text-left bg-blue-50 text-blue-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        <span class="font-medium">Profile</span>
                    </button>

                    <button onclick="showTab('security')" id="security-tab"
                            class="settings-tab w-full flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-100 transition-all text-left text-gray-700">
                         <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        <span class="font-medium">Security</span>
                    </button>

                    <button onclick="showTab('notifications')" id="notifications-tab"
                            class="settings-tab w-full flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-100 transition-all text-left text-gray-700">
                         <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        <span class="font-medium">Notifications</span>
                    </button>

                    <button onclick="showTab('system')" id="system-tab"
                            class="settings-tab w-full flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-100 transition-all text-left text-gray-700">
                         <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span class="font-medium">System</span>
                    </button>
                </nav>
            </div>
        </div>

        <div class="lg:col-span-2 space-y-6">

            <div id="profile-content" class="settings-content bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-6">Profile Information</h2>
                <form id="profile-form" class="space-y-6" action="{{ route('landlord.settings.profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="flex items-center gap-6">
                        <div id="avatar-preview" class="w-24 h-24 bg-blue-600 rounded-full flex items-center justify-center text-white text-4xl font-bold overflow-hidden">
                            @if($user->avatar)
                                <img src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar" class="w-full h-full object-cover">
                            @else
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            @endif
                        </div>
                        <div>
                            <input type="file" name="avatar" id="avatar-input" class="hidden" accept="image/*" onchange="previewImage(this)">
                            <button type="button" onclick="document.getElementById('avatar-input').click()"
                                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm">
                                Upload Photo
                            </button>
                            <p class="text-xs text-gray-500 mt-2">JPG, GIF or PNG. Max size 2MB</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                            <input type="text" name="name" value="{{ $user->name }}" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                            <input type="email" name="email" value="{{ $user->email }}" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Phone</label>
                            <input type="tel" name="phone" value="{{ $user->phone }}" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                    </div>

                    <div class="flex gap-3 pt-4">
                        <button type="submit" class="submit-btn px-6 py-3 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition-colors flex items-center gap-2">
                            <span>Save Changes</span>
                        </button>
                    </div>
                </form>
            </div>

            <div id="security-content" class="settings-content bg-white rounded-xl shadow-sm border border-gray-100 p-6 hidden">
                <h2 class="text-xl font-bold text-gray-900 mb-6">Security Settings</h2>
                <form id="security-form" class="space-y-6" action="{{ route('landlord.settings.security.update') }}">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Current Password</label>
                        <input type="password" name="current_password" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <span class="text-red-500 text-sm error-msg" id="error-current_password"></span>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">New Password</label>
                        <input type="password" name="password" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <p class="text-xs text-gray-500 mt-1">Must be at least 8 characters</p>
                        <span class="text-red-500 text-sm error-msg" id="error-password"></span>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Confirm New Password</label>
                        <input type="password" name="password_confirmation" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>

                    <div class="flex gap-3 pt-4">
                        <button type="submit" class="submit-btn px-6 py-3 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition-colors">
                            Update Password
                        </button>
                    </div>
                </form>
            </div>

            <div id="notifications-content" class="settings-content bg-white rounded-xl shadow-sm border border-gray-100 p-6 hidden">
                <h2 class="text-xl font-bold text-gray-900 mb-6">Notification Preferences</h2>
                <form id="notifications-form" action="{{ route('landlord.settings.notifications.update') }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="flex items-center justify-between py-4 border-b border-gray-200">
                        <div>
                            <p class="font-medium text-gray-900">Email Notifications</p>
                            <p class="text-sm text-gray-500">Receive email updates about important events</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="notify_email" class="sr-only peer" {{ $user->notify_email ? 'checked' : '' }}>
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        </label>
                    </div>

                    <div class="flex items-center justify-between py-4 border-b border-gray-200">
                        <div>
                             <p class="font-medium text-gray-900">Payment Notifications</p>
                         </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="notify_payments" class="sr-only peer" {{ $user->notify_payments ? 'checked' : '' }}>
                            <div class="w-11 h-6 bg-gray-200 rounded-full peer peer-checked:after:translate-x-full peer-checked:bg-blue-600 after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all"></div>
                        </label>
                    </div>

                    <div class="flex gap-3 pt-4">
                        <button type="submit" class="submit-btn px-6 py-3 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition-colors">
                            Save Preferences
                        </button>
                    </div>
                </form>
            </div>

            <div id="system-content" class="settings-content bg-white rounded-xl shadow-sm border border-gray-100 p-6 hidden">
                <h2 class="text-xl font-bold text-gray-900 mb-6">System Settings</h2>
                <form id="system-form" action="{{ route('landlord.settings.system.update') }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Timezone</label>
                        <select name="timezone" class="w-full px-4 py-3 border border-gray-300 rounded-lg">
                            <option value="UTC-8" {{ $user->timezone === 'UTC-8' ? 'selected' : '' }}>UTC-8 (Pacific Time)</option>
                            <option value="UTC+8" {{ $user->timezone === 'UTC+8' ? 'selected' : '' }}>UTC+8 (Manila)</option>
                            </select>
                    </div>
                    
                     <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Currency</label>
                        <select name="currency" class="w-full px-4 py-3 border border-gray-300 rounded-lg">
                             <option value="PHP" {{ $user->currency === 'PHP' ? 'selected' : '' }}>PHP (₱)</option>
                            <option value="USD" {{ $user->currency === 'USD' ? 'selected' : '' }}>USD ($)</option>
                        </select>
                    </div>

                    <div class="flex gap-3 pt-4">
                        <button type="submit" class="submit-btn px-6 py-3 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition-colors">
                            Save Settings
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// 1. Tab Logic
function showTab(tabName) {
    document.querySelectorAll('.settings-content').forEach(c => c.classList.add('hidden'));
    document.querySelectorAll('.settings-tab').forEach(t => {
        t.classList.remove('bg-blue-50', 'text-blue-600');
        t.classList.add('text-gray-700');
    });
    document.getElementById(tabName + '-content').classList.remove('hidden');
    const selectedTab = document.getElementById(tabName + '-tab');
    selectedTab.classList.add('bg-blue-50', 'text-blue-600');
    selectedTab.classList.remove('text-gray-700');
    localStorage.setItem('landlord_settings_tab', tabName);
}

document.addEventListener('DOMContentLoaded', () => {
    const lastTab = localStorage.getItem('landlord_settings_tab') || 'profile';
    if(document.getElementById(lastTab + '-tab')) showTab(lastTab);
});

// 2. Image Preview
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('avatar-preview');
            preview.innerHTML = `<img src="${e.target.result}" class="w-full h-full object-cover">`;
        }
        reader.readAsDataURL(input.files[0]);
    }
}

// 3. Toast Function
function showToast(message, type = 'success') {
    const container = document.getElementById('toast-container');
    const toast = document.createElement('div');
    
    // Tailwind classes for toast
    const bgClass = type === 'success' ? 'bg-green-500' : 'bg-red-500';
    const icon = type === 'success' 
        ? `<svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>`
        : `<svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>`;

    toast.className = `${bgClass} text-white px-6 py-4 rounded-lg shadow-lg flex items-center transition-opacity duration-300 opacity-0 transform translate-x-full`;
    toast.innerHTML = `${icon} <span class="font-medium">${message}</span>`;

    container.appendChild(toast);

    // Animate in
    setTimeout(() => {
        toast.classList.remove('opacity-0', 'translate-x-full');
    }, 10);

    // Remove after 3 seconds
    setTimeout(() => {
        toast.classList.add('opacity-0', 'translate-x-full');
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

// 4. AJAX Handler for all forms
function handleAjaxSubmit(formId) {
    const form = document.getElementById(formId);
    if (!form) return;

    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const btn = form.querySelector('.submit-btn');
        const originalText = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = `<svg class="animate-spin h-5 w-5 mr-3 text-white inline" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Saving...`;

        // Clear previous errors
        form.querySelectorAll('.error-msg').forEach(el => el.textContent = '');

        const formData = new FormData(form);

        try {
            const response = await fetch(form.action, {
                method: 'POST', // Method spoofing via _method field in form handles PUT
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                },
                body: formData
            });

            const data = await response.json();

            if (response.ok) {
                showToast(data.message, 'success');
                // Optional: update avatar URL if returned
                if (data.avatar_url) {
                    const preview = document.getElementById('avatar-preview');
                    preview.innerHTML = `<img src="${data.avatar_url}" class="w-full h-full object-cover">`;
                }
                if (formId === 'security-form') form.reset(); // clear password fields
            } else {
                if (data.errors) {
                    // Validation errors
                    Object.keys(data.errors).forEach(key => {
                        const errorEl = form.querySelector(`#error-${key}`);
                        if (errorEl) errorEl.textContent = data.errors[key][0];
                    });
                    showToast('Please check the form for errors.', 'error');
                } else {
                    showToast(data.message || 'An error occurred.', 'error');
                }
            }
        } catch (error) {
            console.error('Error:', error);
            showToast('Server error. Please try again.', 'error');
        } finally {
            btn.disabled = false;
            btn.innerHTML = originalText;
        }
    });
}

// Initialize AJAX for all forms
document.addEventListener('DOMContentLoaded', () => {
    handleAjaxSubmit('profile-form');
    handleAjaxSubmit('security-form');
    handleAjaxSubmit('notifications-form');
    handleAjaxSubmit('system-form');
});
</script>
@endsection