<?php

namespace App\Providers;

use App\Models\Message;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Share counts with all landlord layout views
        View::composer('layouts.landlord', function ($view) {
            $user = Auth::user();

            if (! $user) {
                return $view->with([
                    'landlordUnreadMessagesCount'      => 0,
                    'landlordUnreadNotificationsCount' => 0,
                ]);
            }

            $landlordUnreadMessagesCount = Message::where('receiver_id', $user->id)
                ->where('is_read', false)
                ->count();

            // If you're using Laravel database notifications:
            $landlordUnreadNotificationsCount = method_exists($user, 'unreadNotifications')
                ? $user->unreadNotifications()->count()
                : 0;

            $view->with(compact(
                'landlordUnreadMessagesCount',
                'landlordUnreadNotificationsCount'
            ));
        });
    }
}
