<?php

namespace App\Http\Middleware;

use App\Model\OrderNotification;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class MarkOrderNotificationsRead
{
    /**
     * Handle an incoming request.
     */
    public function handle(
        Request $request,
        Closure $next
    ): Response {

        /*
        |--------------------------------------------------------------------------
        | User must be logged in
        |--------------------------------------------------------------------------
        */

        if (Auth::check()) {

            /*
            |--------------------------------------------------------------------------
            | Mark all unread order notifications as read
            |--------------------------------------------------------------------------
            */

            OrderNotification::where(
                'user_id',
                Auth::id()
            )
            ->where(
                'is_read',
                false
            )
            ->update([
                'is_read' => true,
            ]);
        }

        return $next($request);
    }
}

