<?php

namespace App\Providers;

use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
        View::composer('layouts.app', function ($view): void {
            $user = Auth::user();

            if (! $user) {
                $view->with('headerNotifications', collect())
                    ->with('unreadNotificationsCount', 0);

                return;
            }

            $notifications = Notification::query()
                ->where('user_id', $user->user_id)
                ->orderBy('is_read')
                ->orderByDesc('created_at')
                ->take(8)
                ->get();

            $unreadCount = Notification::query()
                ->where('user_id', $user->user_id)
                ->where('is_read', false)
                ->count();

            $view->with('headerNotifications', $notifications)
                ->with('unreadNotificationsCount', $unreadCount);
        });
    }
}
