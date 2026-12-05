<?php

namespace App\Http\Controllers;

use App\Model\Order;
use App\Model\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * =========================================================
     * SHOW MY ORDERS
     * =========================================================
     */
    public function index()
    {
        $orders = Order::with('items.product')
            ->where('customer_id', Auth::id())
           ->where('payment_status', 'paid')
            ->latest('order_date')
            ->get();

        return view('website.orders', compact('orders'));
    }

    /**
     * =========================================================
     * CREATE ORDER FROM CHECKOUT
     *
     * IMPORTANT:
     * - Check stock only
     * - Do not reduce stock here
     * - Reduce stock after successful payment
     * - Free delivery when subtotal > $5000
     * =========================================================
     */
    public function store(Request $request)
    {
        // 1. Validate checkout data
        $validated = $request->validate([
            'phone' => [
                'required',
                'string',
                'max:20',
            ],

            'city' => [
                'required',
                'in:phnom_penh,kandal,other',
            ],

            'address' => [
                'required',
                'string',
                'max:500',
            ],

            'note' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'payment_method' => [
                'required',
                'in:aba_qr',
            ],
        ]);

        // 2. Get cart from session
        $cart = session()->get('cart', []);

        // 3. Check empty cart
        if (!is_array($cart) || count($cart) === 0) {
            return redirect()
                ->route('website.cart')
                ->with('error', 'Your cart is empty.');
        }

        DB::beginTransaction();

        try {
            $subtotal = 0;
            $orderItems = [];

            // 4. Validate products and stock
            foreach ($cart as $cartItem) {
                $productId = $cartItem['id'] ?? null;

                $quantity = (int) (
                    $cartItem['quantity'] ?? 1
                );

                // Validate product ID
                if (!$productId) {
                    throw new \Exception(
                        'Invalid product in your cart.'
                    );
                }

                // Validate quantity
                if ($quantity < 1) {
                    throw new \Exception(
                        'Invalid quantity for product #' .
                        $productId . '.'
                    );
                }

                // Get active product and lock its row
                $product = Product::where(
                    'status',
                    'active'
                )
                    ->lockForUpdate()
                    ->find($productId);

                // Check product availability
                if (!$product) {
                    throw new \Exception(
                        'A product in your cart is no longer available.'
                    );
                }

                // Check stock without reducing it
                if ($product->stock < $quantity) {
                    throw new \Exception(
                        'Product "' .
                        $product->name .
                        '" does not have enough stock. ' .
                        'Available: ' .
                        $product->stock .
                        ', Required: ' .
                        $quantity . '.'
                    );
                }

                // Get current product price
                $price = (float) $product->price;

                // Calculate item subtotal
                $itemSubtotal = $price * $quantity;

                // Add to order subtotal
                $subtotal += $itemSubtotal;

                // Prepare order item
                $orderItems[] = [
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $price,
                    'subtotal' => $itemSubtotal,
                ];
            }

            // 5. Calculate discount
            $discount = 0;

            // 6. Calculate delivery fee
            // Free delivery when subtotal is greater than $5000
            if ($subtotal > 5000) {
                $deliveryAmount = 0;
            } else {
                switch ($validated['city']) {
                    case 'phnom_penh':
                        $deliveryAmount = 3;
                        break;

                    case 'kandal':
                        $deliveryAmount = 5;
                        break;

                    case 'other':
                        $deliveryAmount = 10;
                        break;

                    default:
                        $deliveryAmount = 10;
                        break;
                }
            }

            // 7. Calculate final total
            $totalAmount =
                $subtotal
                - $discount
                + $deliveryAmount;

            // 8. Create order
            $order = Order::create([
                'customer_id' => Auth::id(),

                'subtotal' => $subtotal,

                'discount' => $discount,

                'delivery_amount' => $deliveryAmount,

                'total_amount' => $totalAmount,

                'status' => 'pending',

                'payment_method' => $validated['payment_method'],

                'payment_status' => 'unpaid',

                'order_date' => now(),

                'phone' => $validated['phone'],

                'city' => $validated['city'],

                'address' => $validated['address'],

                'note' => $validated['note'] ?? null,
            ]);

            // 9. Create order items
            foreach ($orderItems as $item) {
                $order->items()->create([
                    'product_id' => $item['product_id'],

                    'quantity' => $item['quantity'],

                    'price' => $item['price'],

                    'subtotal' => $item['subtotal'],
                ]);
            }

            // 10. Commit transaction
            DB::commit();
            // 11. Clear cart after successful order creation
            session()->forget('cart');

            // 12. Redirect to payment page
            if ($order->payment_method === 'aba_qr') {
                return redirect()
                    ->route(
                        'orders.payment.show',
                        $order->id
                    )
                    ->with(
                        'success',
                        'Order created successfully. Please complete your payment.'
                    );
            }

            // 13. Redirect to order tracking
            return redirect()
                ->route(
                    'website.order-tracking',
                    $order->id
                )
                ->with(
                    'success',
                    'Order placed successfully!'
                );

        } catch (\Throwable $e) {
            // Rollback transaction on error
            DB::rollBack();

            return back()
                ->withInput()
                ->with(
                    'error',
                    $e->getMessage()
                );
        }
    }

    /**
     * =========================================================
     * SHOW ORDER DETAIL
     * =========================================================
     */
    public function show($id)
    {
        $order = Order::with('items.product')
            ->where('customer_id', Auth::id())
            ->findOrFail($id);

        return view(
            'website.order-detail',
            compact('order')
        );
    }

    /**
     * =========================================================
     * ORDER TRACKING
     * =========================================================
     */
    public function tracking($id)
    {
        $order = Order::with('items.product')
            ->where('customer_id', Auth::id())
            ->findOrFail($id);

        return view(
            'website.order_tracking',
            compact('order')
        );
    }
}