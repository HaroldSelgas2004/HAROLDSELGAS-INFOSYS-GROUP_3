@extends('layouts.landlord')

@section('content')
<div class="container mt-4">
    <h3 class="mb-4">Settings</h3>

    <div class="card border-primary shadow-sm">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <span>Account Settings</span>
            <button class="btn btn-sm btn-light" type="button" data-bs-toggle="collapse" data-bs-target="#accountSettingsForm" aria-expanded="true" aria-controls="accountSettingsForm">
                <i class="fas fa-minus"></i>
            </button>
        </div>

        <div id="accountSettingsForm" class="collapse show">
            <div class="card-body">
                <form method="POST" action="{{ route('landlord.settings.update') }}">
                 @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label fw-bold">Full Name</label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ $user->name ?? '' }}" placeholder="Enter full name" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-bold">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ $user->email ?? '' }}" placeholder="Enter email" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-bold">New Password</label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Enter new password">
                    </div>

                    <div class="mb-3">
                        <label for="confirm-password" class="form-label fw-bold">Confirm Password</label>
                        <input type="password" class="form-control" id="confirm-password" name="password_confirmation" placeholder="Confirm new password">
                    </div>

                    <div class="d-flex justify-content-start">
                        <button type="submit" class="btn btn-primary me-2">Save Changes</button>
                        <a href="{{ route('landlord.settings') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
