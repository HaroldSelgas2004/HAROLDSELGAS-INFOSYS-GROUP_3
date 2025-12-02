<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\LandlordController;
use App\Http\Controllers\TenantController;
use App\Http\Controllers\Landlord\LandlordMessageController;
use App\Http\Controllers\Tenant\TenantMessageController;
use App\Http\Controllers\AIAutomationController;
use App\Http\Controllers\LandlordSettingsController;
use App\Http\Controllers\Landlord\PaymentSettingsController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Redirect root -> login
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| AUTHENTICATION — GUEST ONLY
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    // Register
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    // Forgot Password
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLinkEmail'])->name('password.email');

    // Reset Password
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

/*
|--------------------------------------------------------------------------
| LOGOUT — AUTH ONLY
|--------------------------------------------------------------------------
*/
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| LANDLORD ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'landlord'])
    ->prefix('landlord')
    ->name('landlord.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [LandlordController::class, 'dashboard'])->name('dashboard');

        /*
        |--------------------------------------------------------------------------
        | Rooms
        |--------------------------------------------------------------------------
        */
        // List + create
        Route::get('/rooms', [LandlordController::class, 'rooms'])->name('rooms');
        Route::post('/rooms', [LandlordController::class, 'storeRoom'])->name('rooms.store');

        // Edit / update / delete
        Route::get('/rooms/{room}/edit', [LandlordController::class, 'editRoom'])->name('rooms.edit');
        Route::put('/rooms/{room}', [LandlordController::class, 'updateRoom'])->name('rooms.update');
        Route::delete('/rooms/{room}', [LandlordController::class, 'destroyRoom'])->name('rooms.destroy');

        /*
        |--------------------------------------------------------------------------
        | Tenants
        |--------------------------------------------------------------------------
        */
        Route::get('/tenants', [LandlordController::class, 'tenants'])->name('tenants');
        Route::post('/tenants', [LandlordController::class, 'storeTenant'])->name('tenants.store');

        // edit / update / delete tenant
        Route::get('/tenants/{tenant}/edit', [LandlordController::class, 'editTenant'])->name('tenants.edit');
        Route::put('/tenants/{tenant}', [LandlordController::class, 'updateTenant'])->name('tenants.update');
        Route::delete('/tenants/{tenant}', [LandlordController::class, 'destroyTenant'])->name('tenants.destroy');

        /*
        |--------------------------------------------------------------------------
        | Reports
        |--------------------------------------------------------------------------
        */
        Route::get('/reports', [LandlordController::class, 'reports'])->name('reports');
        Route::get('/reports/export', [LandlordController::class, 'exportReports'])->name('reports.export');

        /*
        |--------------------------------------------------------------------------
        | Payment Settings (Landlord QR / Numbers)
        |--------------------------------------------------------------------------
        |
        | Landlord can upload GCash / Maya QR codes and numbers.
        | Tenants will use these settings for payments.
        |
        */
        Route::get('/payment-settings', [PaymentSettingsController::class, 'edit'])
            ->name('payment-settings.edit');

        Route::post('/payment-settings', [PaymentSettingsController::class, 'update'])
            ->name('payment-settings.update');

        /*
        |--------------------------------------------------------------------------
        | Maintenance
        |--------------------------------------------------------------------------
        */
        Route::get('/maintenance', [LandlordController::class, 'maintenance'])->name('maintenance');
        Route::patch(
            '/maintenance/{maintenanceRequest}',
            [LandlordController::class, 'updateMaintenanceStatus']
        )->name('maintenance.update');

        /*
        |--------------------------------------------------------------------------
        | Announcements
        |--------------------------------------------------------------------------
        */
        Route::get('/announcements', [LandlordController::class, 'announcements'])->name('announcements');
        Route::post('/announcements', [LandlordController::class, 'storeAnnouncement'])->name('announcements.store');
        Route::delete('/announcements/{announcement}', [LandlordController::class, 'deleteAnnouncement'])
            ->name('announcements.delete');

        /*
        |--------------------------------------------------------------------------
        | Messaging — LANDLORD
        |--------------------------------------------------------------------------
        |
        | Route names:
        |   landlord.messages.index
        |   landlord.messages.show
        |   landlord.messages.store
        |   landlord.messages.read
        |   landlord.messages.unread-count
        |   landlord.messages.generate-ai
        |   landlord.messages.send-ai
        */
        Route::prefix('messages')->name('messages.')->group(function () {
            Route::get('/', [LandlordMessageController::class, 'index'])->name('index');
            Route::get('/{user}', [LandlordMessageController::class, 'show'])->name('show');
            Route::post('/{user}', [LandlordMessageController::class, 'store'])->name('store');

            Route::post('/{message}/read', [LandlordMessageController::class, 'markAsRead'])->name('read');
            Route::get('/unread-count', [LandlordMessageController::class, 'getUnreadCount'])
                ->name('unread-count');

            // AI assisted
            Route::post('/{user}/generate-ai', [LandlordMessageController::class, 'generateAiResponse'])
                ->name('generate-ai');
            Route::post('/{user}/send-ai', [LandlordMessageController::class, 'sendAiMessage'])
                ->name('send-ai');
        });

        /*
        |--------------------------------------------------------------------------
        | Notifications — LANDLORD
        |--------------------------------------------------------------------------
        |
        | Used by the notifications dropdown "Mark all as read"
        | Route name: landlord.notifications.mark-all-read
        */
        Route::post('/notifications/mark-all-read', [LandlordController::class, 'markAllNotificationsRead'])
            ->name('notifications.mark-all-read');

        /*
        |--------------------------------------------------------------------------
        | AI AUTOMATION MODULE
        |--------------------------------------------------------------------------
        */
        Route::get('/ai-automation/settings', [AIAutomationController::class, 'settings'])
            ->name('ai-automation.settings');

        Route::post('/ai-automation/settings', [AIAutomationController::class, 'updateSettings'])
            ->name('ai-automation.update-settings');

        Route::get('/ai-automation/logs', [AIAutomationController::class, 'logs'])
            ->name('ai-automation.logs');

        Route::post('/ai-automation/generate-response', [AIAutomationController::class, 'generateResponse'])
            ->name('ai-automation.generate-response');

        Route::post('/ai-automation/bulk-reminders', [AIAutomationController::class, 'sendBulkReminders'])
            ->name('ai-automation.bulk-reminders');

        /*
        |--------------------------------------------------------------------------
        | Settings
        |--------------------------------------------------------------------------
        */
        Route::get('/settings', [LandlordSettingsController::class, 'index'])
            ->name('settings');

        Route::put('/settings/profile', [LandlordSettingsController::class, 'updateProfile'])
            ->name('settings.profile.update');

        Route::put('/settings/security', [LandlordSettingsController::class, 'updateSecurity'])
            ->name('settings.security.update');

        Route::put('/settings/notifications', [LandlordSettingsController::class, 'updateNotifications'])
            ->name('settings.notifications.update');

        Route::put('/settings/system', [LandlordSettingsController::class, 'updateSystem'])
            ->name('settings.system.update');

        /*
        |--------------------------------------------------------------------------
        | Payments: landlord verifies / changes payment status
        |--------------------------------------------------------------------------
        |
        | Used when landlord reviews tenant-submitted payments and
        | marks them as Paid / Pending / Overdue.
        | Route name: landlord.payments.update-status
        */
        Route::patch('/payments/{payment}/status', [LandlordController::class, 'updatePaymentStatus'])
            ->name('payments.update-status');
    });

/*
|--------------------------------------------------------------------------
| TENANT ROUTES
|--------------------------------------------------------------------------
*//*
|--------------------------------------------------------------------------
| TENANT ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'tenant'])
    ->prefix('tenant')
    ->name('tenant.')
    ->group(function () {

        // 1. Dashboard
        Route::get('/dashboard', [TenantController::class, 'dashboard'])->name('dashboard');

        // 2. Payments
        Route::get('/payments', [TenantController::class, 'payments'])->name('payments');
        Route::post('/payments/pay', [TenantController::class, 'makePayment'])->name('payments.pay');

        // 3. Maintenance
        Route::get('/maintenance', [TenantController::class, 'maintenance'])->name('maintenance');
        Route::post('/maintenance', [TenantController::class, 'storeMaintenance'])->name('maintenance.store');

        // 4. Announcements
        Route::get('/announcements', [TenantController::class, 'announcements'])->name('announcements');

        /*
        |--------------------------------------------------------------------------
        | Messaging — TENANT
        |--------------------------------------------------------------------------
        */
        Route::prefix('messages')->name('messages.')->group(function () {
            Route::get('/', [TenantMessageController::class, 'index'])->name('index');
            Route::get('/{user}', [TenantMessageController::class, 'show'])->name('show');
            Route::post('/{user}', [TenantMessageController::class, 'store'])->name('store');
            Route::post('/{message}/read', [TenantMessageController::class, 'markAsRead'])->name('read');
            Route::get('/unread-count', [TenantMessageController::class, 'getUnreadCount'])->name('unread-count');
        });

        /*
        |--------------------------------------------------------------------------
        | Settings
        |--------------------------------------------------------------------------
        */
        Route::get('/settings', [TenantController::class, 'settings'])->name('settings');
        
        Route::put('/settings/profile', [TenantController::class, 'updateProfile'])
            ->name('settings.update-profile');
            
        Route::put('/settings/password', [TenantController::class, 'updatePassword'])
            ->name('settings.update-password');
            
        Route::put('/settings/notifications', [TenantController::class, 'updateNotifications'])
            ->name('settings.update-notifications');
    });