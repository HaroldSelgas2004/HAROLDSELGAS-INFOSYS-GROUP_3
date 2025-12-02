@extends('layouts.tenant')

@section('title', 'Settings')

@section('content')
<div class="space-y-6 relative">
     <div id="toast-container" class="fixed top-5 right-5 z-50 flex flex-col gap-2"></div>

    <div>
        <h2 class="text-2xl font-bold text-gray-900">Account Settings</h2>
        <p class="text-gray-600 mt-1">Manage your account information and preferences</p>
    </div>

    @php
        $user = auth()->user();
    @endphp

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow p-4">
                <nav class="space-y-1">
                    <button onclick="showTab('profile')" id="profile-tab" 
                        class="settings-tab w-full flex items-center px-4 py-3 text-sm font-medium text-blue-600 bg-blue-50 rounded-lg transition-colors">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        Profile Information
                    </button>
                    
                    <button onclick="showTab('password')" id="password-tab" 
                        class="settings-tab w-full flex items-center px-4 py-3 text-sm font-medium text-gray-600 hover:bg-gray-50 rounded-lg transition-colors">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        Change Password
                    </button>
                    
                    <button onclick="showTab('notifications')" id="notifications-tab" 
                        class="settings-tab w-full flex items-center px-4 py-3 text-sm font-medium text-gray-600 hover:bg-gray-50 rounded-lg transition-colors">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        Notifications
                    </button>
                </nav>
            </div>
        </div>

        <div class="lg:col-span-2 space-y-6">
            
            <div id="profile-content" class="settings-content bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Profile Information</h3>
                </div>
                <form id="tenant-profile-form" action="{{ route('tenant.settings.update-profile') }}" class="p-6 space-y-4" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="flex items-center gap-6 mb-2">
                        <div id="avatar-preview" class="w-24 h-24 bg-blue-600 rounded-full flex items-center justify-center text-white text-4xl font-bold overflow-hidden shadow-sm">
                            @if($user->avatar)
                                <img src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar" class="w-full h-full object-cover">
                            @else
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            @endif
                        </div>
                        <div>
                            <input type="file" name="avatar" id="avatar-input" class="hidden" accept="image/*" onchange="previewImage(this)">
                            <button type="button" onclick="document.getElementById('avatar-input').click()"
                                    class="px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors text-sm font-medium shadow-sm">
                                Change Photo
                            </button>
                            <p class="text-xs text-gray-500 mt-2">JPG, GIF or PNG. Max size 2MB.</p>
                        </div>
                    </div>

                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                        <input type="text" id="name" name="name" value="{{ $user->name }}" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                         <span class="text-red-500 text-sm error-msg" id="error-name"></span>
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                        <input type="email" id="email" name="email" value="{{ $user->email }}" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                         <span class="text-red-500 text-sm error-msg" id="error-email"></span>
                    </div>

                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                        <input type="tel" id="phone" name="phone" value="{{ $user->phone }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>

                    <div>
                        <label for="address" class="block text-sm font-medium text-gray-700 mb-2">Address</label>
                        <textarea id="address" name="address" rows="3"
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ $user->address }}</textarea>
                    </div>

                    <div class="flex justify-end pt-2">
                        <button type="submit" class="submit-btn px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>

            <div id="password-content" class="settings-content bg-white rounded-lg shadow hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Change Password</h3>
                </div>
                <form id="tenant-password-form" action="{{ route('tenant.settings.update-password') }}" class="p-6 space-y-4">
                    @csrf
                    @method('PUT')
                    
                    <div>
                        <label for="current_password" class="block text-sm font-medium text-gray-700 mb-2">Current Password</label>
                        <input type="password" id="current_password" name="current_password" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <span class="text-red-500 text-sm error-msg" id="error-current_password"></span>
                    </div>

                    <div>
                        <label for="new_password" class="block text-sm font-medium text-gray-700 mb-2">New Password</label>
                        <input type="password" id="new_password" name="new_password" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <span class="text-red-500 text-sm error-msg" id="error-new_password"></span>
                    </div>

                    <div>
                        <label for="new_password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">Confirm New Password</label>
                        <input type="password" id="new_password_confirmation" name="new_password_confirmation" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>

                    <div class="flex justify-end pt-2">
                        <button type="submit" class="submit-btn px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                            Update Password
                        </button>
                    </div>
                </form>
            </div>

            <div id="notifications-content" class="settings-content bg-white rounded-lg shadow hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Notification Preferences</h3>
                </div>
                <form id="tenant-notifications-form" action="{{ route('tenant.settings.update-notifications') }}" class="p-6 space-y-4">
                    @csrf
                    @method('PUT')

                    <div class="flex items-center justify-between">
                        <div>
                            <p class="font-medium text-gray-900">Payment Reminders</p>
                            <p class="text-sm text-gray-500">Receive notifications about upcoming payments</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="notify_payments" class="sr-only peer" {{ $user->notify_payments ? 'checked' : '' }}>
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        </label>
                    </div>

                    <div class="flex items-center justify-between border-t border-gray-100 pt-4">
                        <div>
                            <p class="font-medium text-gray-900">Maintenance Updates</p>
                            <p class="text-sm text-gray-500">Get updates on your maintenance requests</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="notify_maintenance" class="sr-only peer" {{ $user->notify_maintenance ? 'checked' : '' }}>
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        </label>
                    </div>

                    <div class="flex items-center justify-between border-t border-gray-100 pt-4">
                        <div>
                            <p class="font-medium text-gray-900">Announcements</p>
                            <p class="text-sm text-gray-500">Receive important announcements from management</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="notify_announcements" class="sr-only peer" {{ $user->notify_announcements ? 'checked' : '' }}>
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        </label>
                    </div>

                    <div class="flex items-center justify-between border-t border-gray-100 pt-4">
                        <div>
                            <p class="font-medium text-gray-900">Email Notifications</p>
                            <p class="text-sm text-gray-500">Receive notifications via email</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="notify_email" class="sr-only peer" {{ $user->notify_email ? 'checked' : '' }}>
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        </label>
                    </div>

                    <div class="flex justify-end pt-2">
                        <button type="submit" class="submit-btn px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                            Save Preferences
                        </button>
                    </div>
                </form>
            </div>

            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Account Details</h3>
                </div>
                <div class="p-6 space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-600">Account Type</p>
                            <p class="font-medium text-gray-900">Tenant</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Room Number</p>
                            <p class="font-medium text-gray-900">{{ $tenant->room->room_number ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Move-in Date</p>
                            <p class="font-medium text-gray-900">{{ $tenant->move_in_date->format('M d, Y') }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Monthly Rent</p>
                            <p class="font-medium text-gray-900">${{ number_format($tenant->monthly_rent, 2) }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// 1. Image Preview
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

// 2. Tab Switching Logic
function showTab(tabName) {
    document.querySelectorAll('.settings-content').forEach(content => {
        content.classList.add('hidden');
    });

    document.querySelectorAll('.settings-tab').forEach(tab => {
        tab.classList.remove('bg-blue-50', 'text-blue-600');
        tab.classList.add('text-gray-600', 'hover:bg-gray-50');
    });

    document.getElementById(tabName + '-content').classList.remove('hidden');

    const activeTab = document.getElementById(tabName + '-tab');
    activeTab.classList.remove('text-gray-600', 'hover:bg-gray-50');
    activeTab.classList.add('bg-blue-50', 'text-blue-600');
    
    localStorage.setItem('tenant_settings_tab', tabName);
}

// 3. Toast Notification
function showToast(message, type = 'success') {
    const container = document.getElementById('toast-container');
    const toast = document.createElement('div');
    const bgClass = type === 'success' ? 'bg-green-500' : 'bg-red-500';
    const icon = type === 'success' 
        ? `<svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>`
        : `<svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>`;

    toast.className = `${bgClass} text-white px-6 py-4 rounded-lg shadow-lg flex items-center transition-opacity duration-300 opacity-0 transform translate-x-full`;
    toast.innerHTML = `${icon} <span class="font-medium">${message}</span>`;
    container.appendChild(toast);
    
    setTimeout(() => { toast.classList.remove('opacity-0', 'translate-x-full'); }, 10);
    setTimeout(() => { 
        toast.classList.add('opacity-0', 'translate-x-full'); 
        setTimeout(() => toast.remove(), 300); 
    }, 3000);
}

// 4. AJAX Submission
function handleAjaxSubmit(formId) {
    const form = document.getElementById(formId);
    if (!form) return;

    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        const btn = form.querySelector('.submit-btn');
        const originalText = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = 'Saving...';

        form.querySelectorAll('.error-msg').forEach(el => el.textContent = '');
        const formData = new FormData(form);

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value },
                body: formData
            });

            const data = await response.json();

            if (response.ok) {
                showToast(data.message, 'success');
                if (formId === 'tenant-password-form') form.reset();
                
                // If the response contains a new avatar URL, update the preview area
                if (data.avatar_url && formId === 'tenant-profile-form') {
                     const preview = document.getElementById('avatar-preview');
                     preview.innerHTML = `<img src="${data.avatar_url}" class="w-full h-full object-cover">`;
                }

            } else {
                if (data.errors) {
                    Object.keys(data.errors).forEach(key => {
                        const errorEl = form.querySelector(`#error-${key}`);
                        if (errorEl) errorEl.textContent = data.errors[key][0];
                    });
                    showToast('Please fix the errors below.', 'error');
                } else {
                    showToast(data.message || 'An error occurred.', 'error');
                }
            }
        } catch (error) {
            console.error(error);
            showToast('Server error.', 'error');
        } finally {
            btn.disabled = false;
            btn.innerHTML = originalText;
        }
    });
}

// Initialize
document.addEventListener('DOMContentLoaded', () => {
    // Restore last tab
    const lastTab = localStorage.getItem('tenant_settings_tab') || 'profile';
    if(document.getElementById(lastTab + '-tab')) showTab(lastTab);

    handleAjaxSubmit('tenant-profile-form');
    handleAjaxSubmit('tenant-password-form');
    handleAjaxSubmit('tenant-notifications-form');
});
</script>
@endsection