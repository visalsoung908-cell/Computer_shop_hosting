<?php

namespace App\Http\Controllers;

use App\Model\OrderNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderNotificationController extends Controller
{
    /**
     * ============================================================
     * OPEN ONE NOTIFICATION
     * ============================================================
     *
     * IMPORTANT:
     * Do NOT mark notification as read here.
     *
     * Because we want the red badge to remain
     * until the user leaves My Order.
     *
     */
    public function read(OrderNotification $notification)
    {
        /*
        |--------------------------------------------------------------------------
        | SECURITY
        |--------------------------------------------------------------------------
        */

        if ($notification->user_id !== Auth::id()) {
            abort(403);
        }

        /*
        |--------------------------------------------------------------------------
        | GO TO ORDER DETAIL
        |--------------------------------------------------------------------------
        |
        | Do NOT:
        |
        | $notification->update([
        |     'is_read' => true
        | ]);
        |
        | because the badge must remain visible.
        |
        */

        return redirect()->route(
            'website.order-detail',
            $notification->order_id
        );
    }


    /**
     * ============================================================
     * MARK ALL UNREAD NOTIFICATIONS AS READ
     * ============================================================
     *
     * This is called ONLY when user leaves My Order.
     *
     */
    public function markRead(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | USER MUST BE LOGIN
        |--------------------------------------------------------------------------
        */

        if (!Auth::check()) {

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthenticated.',
                ], 401);
            }

            return redirect()->route('login');
        }


        /*
        |--------------------------------------------------------------------------
        | MARK ALL USER NOTIFICATIONS AS READ
        |--------------------------------------------------------------------------
        */

        OrderNotification::where('user_id', Auth::id())
            ->where('is_read', false)
            ->update([
                'is_read' => true,
            ]);


        /*
        |--------------------------------------------------------------------------
        | AJAX / SEND BEACON
        |--------------------------------------------------------------------------
        */

        if (
            $request->expectsJson() ||
            $request->ajax()
        ) {
            return response()->json([
                'success' => true,
                'message' => 'Notifications marked as read.',
            ]);
        }


        /*
        |--------------------------------------------------------------------------
        | OPTIONAL REDIRECT
        |--------------------------------------------------------------------------
        */

        $redirect = $request->input('redirect');

        if ($redirect) {
            return redirect($redirect);
        }


        /*
        |--------------------------------------------------------------------------
        | DEFAULT
        |--------------------------------------------------------------------------
        */

        return redirect()->route('website.home');
    }
}

