<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\SystemNotification;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Share landlord notifications with the landlord layout
        View::composer('layouts.landlord', function ($view) {
            $user = Auth::user();

            // Default values (for guests or tenants)
            $notifications = collect();
            $unreadCount   = 0;

            if ($user && $user->role === 'landlord') {
                $notifications = SystemNotification::where('user_id', $user->id)
                    ->latest()
                    ->limit(15)
                    ->get();

                $unreadCount = $notifications->where('is_read', false)->count();
            }

            $view->with('landlordNotifications', $notifications);
            $view->with('landlordUnreadNotificationsCount', $unreadCount);
        });
    }
}
