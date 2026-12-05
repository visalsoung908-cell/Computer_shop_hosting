<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Model\Order;
use App\Model\OrderNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    /**
     * ============================================================
     * DISPLAY ALL PAID ORDERS
     * ============================================================
     */
    public function index()
    {
        $orders = Order::with('customer')
            ->where('payment_status', 'paid')
            ->latest('order_date')
            ->paginate(10);

        return view(
            'Admin.orders.index',
            compact('orders')
        );
    }

    /**
     * ============================================================
     * DISPLAY ORDER DETAIL
     * ============================================================
     */
    public function show(Order $order)
    {
        $order->load([
            'customer',
            'items.product',
        ]);

        return view(
            'Admin.orders.show',
            compact('order')
        );
    }

    /**
     * ============================================================
     * SHOW EDIT ORDER STATUS PAGE
     * ============================================================
     */
    public function edit(Order $order)
    {
        $order->load([
            'customer',
            'items.product',
        ]);

        return view(
            'Admin.orders.edit',
            compact('order')
        );
    }

    /**
     * ============================================================
     * UPDATE ORDER STATUS
     * ============================================================
     *
     * ORDER WORKFLOW
     *
     * pending
     *    |
     *    v
     * confirmed
     *    |
     *    v
     * processing
     *    |
     *    v
     * shipping
     *    |
     *    v
     * delivered
     *
     * Cancellation is allowed from:
     * pending, processing, shipping.
     *
     * IMPORTANT:
     * - Only paid orders can be confirmed.
     * - Do not reduce stock here.
     * - Do not change payment_status here.
     * - Create notification after status changes.
     */
    public function updateStatus(
        Request $request,
        Order $order
    ) {
        /*
        |--------------------------------------------------------------------------
        | 1. VALIDATE REQUEST
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([
            'status' => [
                'required',
                'string',
                Rule::in([
                    'pending',
                    'confirmed',
                    'processing',
                    'shipping',
                    'delivered',
                    'cancelled',
                ]),
            ],
        ]);

        $newStatus = $validated['status'];

        try {
            DB::transaction(function () use (
                $order,
                $newStatus
            ) {
                /*
                |--------------------------------------------------------------------------
                | 2. LOCK ORDER
                |--------------------------------------------------------------------------
                */

                $lockedOrder = Order::query()
                    ->lockForUpdate()
                    ->findOrFail($order->id);

                $oldStatus = $lockedOrder->status;

                /*
                |--------------------------------------------------------------------------
                | 3. CHECK SAME STATUS
                |--------------------------------------------------------------------------
                */

                if ($oldStatus === $newStatus) {
                    throw new \RuntimeException(
                        'The order is already ' .
                            $newStatus . '.'
                    );
                }

                /*
                |--------------------------------------------------------------------------
                | 4. DEFINE ALLOWED TRANSITIONS
                |--------------------------------------------------------------------------
                |
                | Each status can only move to the statuses
                | specified below.
                */

                $allowedTransitions = [
                    'pending' => [
                        'confirmed',
                        'cancelled',
                    ],

                    'confirmed' => [
                        'processing',
                    ],

                    'processing' => [
                        'shipping',
                        'cancelled',
                    ],

                    'shipping' => [
                        'delivered',
                        'cancelled',
                    ],

                    'delivered' => [],

                    'cancelled' => [],
                ];

                if (
                    !in_array(
                        $newStatus,
                        $allowedTransitions[$oldStatus] ?? [],
                        true
                    )
                ) {
                    throw new \RuntimeException(
                        'Cannot change order status from ' .
                            $oldStatus .
                            ' to ' .
                            $newStatus .
                            '.'
                    );
                }

                /*
                |--------------------------------------------------------------------------
                | 5. CONFIRM ORDER
                |--------------------------------------------------------------------------
                */

                if ($newStatus === 'confirmed') {
                    if (
                        $lockedOrder->payment_status !== 'paid'
                    ) {
                        throw new \RuntimeException(
                            'Cannot confirm this order because payment has not been completed.'
                        );
                    }
                }

                /*
                |--------------------------------------------------------------------------
                | 6. PREPARE STATUS UPDATE
                |--------------------------------------------------------------------------
                */

                $updateData = [
                    'status' => $newStatus,
                ];

                /*
                |--------------------------------------------------------------------------
                | 7. UPDATE STATUS TIMESTAMPS
                |--------------------------------------------------------------------------
                */

                switch ($newStatus) {
                    case 'confirmed':

                        $updateData['confirmed_at'] = now();

                        break;

                    case 'delivered':

                        $updateData['delivered_at'] = now();

                        break;

                    case 'cancelled':

                        $updateData['cancelled_at'] = now();

                        break;
                }

                /*
                |--------------------------------------------------------------------------
                | 8. SAVE ORDER
                |--------------------------------------------------------------------------
                |
                | Do not reduce stock here.
                | Payment success handles stock reduction.
                */

                $lockedOrder->update($updateData);

                /*
                |--------------------------------------------------------------------------
                | 9. CREATE CUSTOMER NOTIFICATION
                |--------------------------------------------------------------------------
                */

                if ($lockedOrder->customer_id) {
                    OrderNotification::create([
                        'order_id' => $lockedOrder->id,

                        'user_id' => $lockedOrder->customer_id,

                        'title' => 'Order Status Updated',

                        'message' => $this->getStatusMessage(
                            $lockedOrder,
                            $newStatus
                        ),

                        'type' => 'status_update',

                        'is_read' => false,
                    ]);
                }
            });

            /*
            |--------------------------------------------------------------------------
            | 10. SUCCESS RESPONSE
            |--------------------------------------------------------------------------
            */

            return redirect()
                ->route('admin.orders.index')
                ->with(
                    'success',
                    'Order status updated to ' .
                        ucfirst($newStatus) .
                        ' successfully.'
                );
        } catch (\Throwable $e) {
            /*
            |--------------------------------------------------------------------------
            | 11. ERROR RESPONSE
            |--------------------------------------------------------------------------
            */

            return back()
                ->withInput()
                ->with(
                    'error',
                    $e->getMessage()
                );
        }
    }

    /**
     * ============================================================
     * GET STATUS MESSAGE
     * ============================================================
     */
    private function getStatusMessage(
        Order $order,
        string $status
    ): string {
        $messages = [
            'pending' =>
            'Your order is pending.',

            'confirmed' =>
            'Your order has been confirmed by the shop.',

            'processing' =>
            'The shop is preparing your order.',

            'shipping' =>
            'Your order is on its way to you.',

            'delivered' =>
            'Your order has been delivered successfully.',

            'cancelled' =>
            'Your order has been cancelled.',
        ];

        $message = $messages[$status]
            ?? 'Your order status has been updated.';

        return 'Order #' .
            $order->id .
            ': ' .
            $message;
    }
}
