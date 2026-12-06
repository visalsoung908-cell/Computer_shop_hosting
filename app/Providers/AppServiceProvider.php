<?php
namespace App\Providers;

use App\Model\OrderNotification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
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
        /*
        |--------------------------------------------------------------------------
        | Force HTTPS on Production
        |--------------------------------------------------------------------------
        */

        if (app()->environment('production')) {
            URL::forceScheme('https');
        }

        /*
        |--------------------------------------------------------------------------
        | Database
        |--------------------------------------------------------------------------
        */

        Schema::defaultStringLength(191);

        /*
        |--------------------------------------------------------------------------
        | Order Notification
        |--------------------------------------------------------------------------
        |
        | Send unread notification count to all Blade views.
        |
        */

        View::composer('*', function ($view) {

            $unreadOrderNotifications = 0;

            /*
            |--------------------------------------------------------------------------
            | Check Login
            |--------------------------------------------------------------------------
            */

            if (Auth::check()) {

                $unreadOrderNotifications = OrderNotification::where(
                    'user_id',
                    Auth::id()
                )
                ->where(
                    'is_read',
                    false
                )
                ->count();
            }

            /*
            |--------------------------------------------------------------------------
            | Send to Blade
            |--------------------------------------------------------------------------
            */

            $view->with(
                'unreadOrderNotifications',
                $unreadOrderNotifications
            );
        });
    }
}
