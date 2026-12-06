<?php

namespace App\Http\Controllers;

use App\Model\Order;
use App\Model\Product;
use App\Services\PayWayService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    protected PayWayService $paywayService;

    public function __construct(PayWayService $paywayService)
    {
        $this->paywayService = $paywayService;
    }

    /**
     * ============================================================
     * SHOW PAYMENT PAGE
     * ============================================================
     */
    public function show($orderId)
    {
        $order = Order::with('items.product')
            ->where('customer_id', Auth::id())
            ->findOrFail($orderId);

        /*
        |--------------------------------------------------------------------------
        | Only ABA QR
        |--------------------------------------------------------------------------
        */

        if ($order->payment_method !== 'aba_qr') {
            return redirect()
                ->route(
                    'website.order-detail',
                    $order->id
                );
        }

        /*
        |--------------------------------------------------------------------------
        | Already Paid
        |--------------------------------------------------------------------------
        */

        if ($order->payment_status === 'paid') {
            return redirect()
                ->route(
                    'website.order-detail',
                    $order->id
                )
                ->with(
                    'success',
                    'This order has already been paid.'
                );
        }
        return view(
            'website.payment',
            compact('order')
        );
    }

    /**
     * ============================================================
     * CREATE ABA QR
     * ============================================================
     */
    public function createQr(
        Request $request,
        Order $order
    ): JsonResponse {
        



        try {

            /*
            |--------------------------------------------------------------------------
            | CHECK OWNER
            |--------------------------------------------------------------------------
            */

            if (
                (int) $order->customer_id !==
                (int) Auth::id()
            ) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized.',
                ], 403);
            }

            /*
            |--------------------------------------------------------------------------
            | CHECK PAYMENT STATUS
            |--------------------------------------------------------------------------
            */

            if ($order->payment_status === 'paid') {
                return response()->json([
                    'success' => false,
                    'message' => 'Order is already paid.',
                ], 422);
            }

            /*
            |--------------------------------------------------------------------------
            | CHECK PAYMENT METHOD
            |--------------------------------------------------------------------------
            */

            if ($order->payment_method !== 'aba_qr') {
                return response()->json([
                    'success' => false,
                    'message' =>
                    'This order does not use ABA QR payment.',
                ], 422);
            }

            /*
            |--------------------------------------------------------------------------
            | CHECK ORDER AMOUNT
            |--------------------------------------------------------------------------
            */

            if ((float) $order->total_amount <= 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid order amount.',
                ], 422);
            }

            /*
            |--------------------------------------------------------------------------
            | CUSTOMER
            |--------------------------------------------------------------------------
            */

            $customer = $order->customer;

            if (!$customer) {
                return response()->json([
                    'success' => false,
                    'message' => 'Customer not found.',
                ], 422);
            }

            /*
            |--------------------------------------------------------------------------
            | TRANSACTION ID
            |--------------------------------------------------------------------------
            */

            if (!$order->payway_tran_id) {

                $tranId =
                    'ORD'
                    . now()->format('ymdHis')
                    . random_int(100, 999);

                $order->update([
                    'payway_tran_id' => $tranId,
                    'payment_method' => 'aba_qr',
                    'payment_status' => 'pending',
                    'status' => 'pending',
                    'confirmed_at' => null,
                ]);
            } else {

                $tranId = $order->payway_tran_id;
            }

            Log::info('PAYWAY TRAN ID', [
                'order_id' => $order->id,
                'tran_id' => $tranId,
            ]);

            /*
            |--------------------------------------------------------------------------
            | CUSTOMER NAME
            |--------------------------------------------------------------------------
            */

            $fullName = trim(
                $customer->name ?? 'Customer'
            );

            $nameParts = preg_split(
                '/\s+/',
                $fullName,
                2
            );

            $firstName =
                $nameParts[0] ?? 'Customer';

            $lastName =
                $nameParts[1] ?? '';

            /*
            |--------------------------------------------------------------------------
            | PHONE
            |--------------------------------------------------------------------------
            */

            $phone =
                $order->phone
                ?? $customer->phone
                ?? '';

            /*
            |--------------------------------------------------------------------------
            | ITEMS
            |--------------------------------------------------------------------------
            */

            $items = [];

            foreach (
                $order->items()
                    ->with('product')
                    ->get()
                as $item
            ) {

                $items[] = [
                    'name' =>
                    $item->product->name
                        ?? 'Product',

                    'quantity' =>
                    (int) $item->quantity,

                    'price' =>
                    (float) $item->price,
                ];
            }

            /*
            |--------------------------------------------------------------------------
            | PAYWAY DATA
            |--------------------------------------------------------------------------
            */

            $payWayData = [

                'tran_id' =>
                $tranId,

                'first_name' =>
                $firstName,

                'last_name' =>
                $lastName,

                'email' =>
                $customer->email ?? '',

                'phone' =>
                $phone,

                'amount' =>
                number_format(
                    (float) $order->total_amount,
                    2,
                    '.',
                    ''
                ),

                'purchase_type' =>
                'purchase',

                'payment_option' =>
                'abapay_khqr',

                'items' =>
                $items,

                'currency' =>
                config(
                    'services.payway.currency',
                    'USD'
                ),

                'callback_url' =>
                config(
                    'services.payway.callback_url'
                ),

                'return_deeplink' =>
                null,

                'custom_fields' =>
                null,

                'return_params' =>
                [
                    'order_id' =>
                    $order->id,
                ],

                'payout' =>
                null,

                'lifetime' =>
                6,

                'qr_image_template' =>
                'template3_color',
            ];

            Log::info(
                'BEFORE PAYWAY GENERATE',
                [
                    'order_id' =>
                    $order->id,

                    'tran_id' =>
                    $tranId,

                    'amount' =>
                    $payWayData['amount'],

                    'currency' =>
                    $payWayData['currency'],

                    'payment_option' =>
                    $payWayData['payment_option'],
                ]
            );

            /*
            |--------------------------------------------------------------------------
            | CALL PAYWAY
            |--------------------------------------------------------------------------
            */

            $response =
                $this->paywayService
                ->generateQr($payWayData);

            Log::info(
                'AFTER PAYWAY GENERATE',
                [
                    'order_id' =>
                    $order->id,

                    'tran_id' =>
                    $tranId,
                ]
            );

            
Log::info('PAYWAY QR RESPONSE', [
    'order_id' => $order->id,
    'tran_id' => $tranId,
    'response_tran_id' =>
        $response['status']['tran_id'] ?? null,
    'trace_id' =>
        $response['trace_id']
        ?? $response['status']['trace_id']
        ?? null,
    'status_code' =>
        $response['status']['code'] ?? null,
    'status_message' =>
        $response['status']['message'] ?? null,
    'has_qr_string' =>
        !empty($response['qr_string'])
        || !empty($response['qrString']),
    'has_qr_image' =>
        !empty($response['qr_image'])
        || !empty($response['qrImage']),
]);


            /*
            |--------------------------------------------------------------------------
            | CHECK PAYWAY RESPONSE
            |--------------------------------------------------------------------------
            */

            if (
                (string) (
                    $response['status']['code']
                    ?? ''
                ) !== '0'
            ) {

                Log::error(
                    'PayWay QR Error',
                    [
                        'order_id' =>
                        $order->id,

                        'tran_id' =>
                        $tranId,

                        'response' =>
                        $response,
                    ]
                );

                return response()->json([
                    'success' => false,

                    'message' =>
                    $response['status']['message']
                        ?? 'Unable to generate QR.',

                    'payway_response' =>
                    $response,

                ], 422);
            }

            /*
            |--------------------------------------------------------------------------
            | GET QR DATA
            |--------------------------------------------------------------------------
            */

            $qrImage =
                $response['qr_image']
                ?? $response['qrImage']
                ?? null;

            $qrString =
                $response['qr_string']
                ?? $response['qrString']
                ?? null;

            $abaPayDeeplink =
                $response['abapay_deeplink']
                ?? $response['abaPay_deeplink']
                ?? null;

            /*
            |--------------------------------------------------------------------------
            | CHECK QR
            |--------------------------------------------------------------------------
            */

            if (
                empty($qrImage)
                && empty($qrString)
            ) {

                Log::error(
                    'PayWay QR Empty',
                    [
                        'order_id' =>
                        $order->id,

                        'tran_id' =>
                        $tranId,

                        'response' =>
                        $response,
                    ]
                );

                return response()->json([
                    'success' => false,

                    'message' =>
                    'PayWay returned an empty QR.',

                    'payway_response' =>
                    $response,

                ], 422);
            }

            /*
            |--------------------------------------------------------------------------
            | SAVE QR
            |--------------------------------------------------------------------------
            */

            $order->update([
                'payment_status' =>
                'pending',

                'payway_qr' =>
                $qrImage,

                'status' =>
                'pending',

                'confirmed_at' =>
                null,
            ]);
            



            /*
            |--------------------------------------------------------------------------
            | RETURN QR
            |--------------------------------------------------------------------------
            */

            return response()->json([

                'success' =>
                true,

                'message' =>
                'QR generated successfully.',

                'qr_image' =>
                $qrImage,

                'qr_string' =>
                $qrString,

                'abapay_deeplink' =>
                $abaPayDeeplink,

                'amount' =>
                $response['amount']
                    ?? $order->total_amount,

                'currency' =>
                $response['currency']
                    ?? config(
                        'services.payway.currency',
                        'USD'
                    ),

                'tran_id' =>
                $tranId,
            ]);
        } catch (\Throwable $e) {

            Log::error(
                'PayWay QR Exception',
                [
                    'order_id' =>
                    $order->id,

                    'tran_id' =>
                    $order->payway_tran_id,

                    'error' =>
                    $e->getMessage(),

                    'file' =>
                    $e->getFile(),

                    'line' =>
                    $e->getLine(),
                ]
            );

            return response()->json([
                'success' => false,

                'message' =>
                $e->getMessage(),

                'file' =>
                basename(
                    $e->getFile()
                ),

                'line' =>
                $e->getLine(),

            ], 500);
        }
    }

    /**
     * ============================================================
     * PAYMENT STATUS
     * ============================================================
     *
     * Browser checks every few seconds.
     *
     * Payment success:
     *
     * PayWay APPROVED
     *       ↓
     * Check amount
     *       ↓
     * Lock order
     *       ↓
     * Lock products
     *       ↓
     * Check stock AGAIN
     *       ↓
     * Reduce stock
     *       ↓
     * payment_status = paid
     *       ↓
     * order status = pending
     *
     * Admin will confirm later.
     */
    public function paymentStatus(
        Request $request,
        Order $order
    ): JsonResponse {

        /*
        |--------------------------------------------------------------------------
        | CHECK OWNER
        |--------------------------------------------------------------------------
        */

        if (
            (int) $order->customer_id !==
            (int) Auth::id()
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized.',
            ], 403);
        }

        /*
        |--------------------------------------------------------------------------
        | ALREADY PAID
        |--------------------------------------------------------------------------
        */

        if ($order->payment_status === 'paid') {

            return response()->json([
                'success' =>
                true,

                'payment_status' =>
                'paid',

                'order_status' =>
                $order->status,

                'payment_method' =>
                $order->payment_method,

                'paid_at' =>
                $order->paid_at,

                'tran_id' =>
                $order->payway_tran_id,

                'apv' =>
                $order->payway_apv,

                'message' =>
                'Payment successful.',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | NO TRANSACTION ID
        |--------------------------------------------------------------------------
        */

        if (
            empty($order->payway_tran_id)
        ) {

            return response()->json([
                'success' =>
                true,

                'payment_status' =>
                $order->payment_status,

                'order_status' =>
                $order->status,

                'payment_method' =>
                $order->payment_method,

                'paid_at' =>
                $order->paid_at,

                'tran_id' =>
                null,

                'apv' =>
                $order->payway_apv,
            ]);
        }

        try {

            /*
            |--------------------------------------------------------------------------
            | CHECK PAYWAY TRANSACTION
            |--------------------------------------------------------------------------
            */

            $payWayResponse =
                $this->paywayService
                ->checkTransaction(
                    $order->payway_tran_id
                );

            Log::info(
                'PAYWAY CHECK TRANSACTION',
                [
                    'order_id' =>
                    $order->id,

                    'tran_id' =>
                    $order->payway_tran_id,

                    'response' =>
                    $payWayResponse,
                ]
            );

            /*
            |--------------------------------------------------------------------------
            | PAYWAY RESPONSE
            |--------------------------------------------------------------------------
            */

            $data =
                $payWayResponse['data']
                ?? [];

            $payWayStatus =
                $payWayResponse['status']
                ?? [];

            /*
            |--------------------------------------------------------------------------
            | API REQUEST STATUS
            |--------------------------------------------------------------------------
            */

            if (
                (string) (
                    $payWayStatus['code']
                    ?? ''
                ) !== '00'
            ) {

                return response()->json([
                    'success' =>
                    true,

                    'payment_status' =>
                    $order->payment_status,

                    'order_status' =>
                    $order->status,

                    'payment_method' =>
                    $order->payment_method,

                    'paid_at' =>
                    $order->paid_at,

                    'tran_id' =>
                    $order->payway_tran_id,

                    'apv' =>
                    $order->payway_apv,

                    'payway_status' =>
                    $payWayStatus,
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | PAYWAY PAYMENT STATUS
            |--------------------------------------------------------------------------
            */

            $payWayPaymentStatus =
                strtoupper(
                    trim(
                        (string) (
                            $data['payment_status']
                            ?? ''
                        )
                    )
                );

            /*
            |--------------------------------------------------------------------------
            | PAYMENT STATUS CODE
            |--------------------------------------------------------------------------
            */

            $paymentStatusCode =
                (string) (
                    $data['payment_status_code']
                    ?? ''
                );

            /*
            |--------------------------------------------------------------------------
            | PAYMENT AMOUNT
            |--------------------------------------------------------------------------
            */

            $paymentAmount =
                (float) (
                    $data['payment_amount']
                    ?? 0
                );

            $orderAmount =
                (float) $order->total_amount;

            /*
            |--------------------------------------------------------------------------
            | DETERMINE PAYMENT SUCCESS
            |--------------------------------------------------------------------------
            */

            $isPaid =
                $payWayPaymentStatus === 'APPROVED'
                ||
                (
                    $paymentStatusCode === '0'
                    && $paymentAmount > 0
                );

            /*
            |--------------------------------------------------------------------------
            | PAYMENT SUCCESS
            |--------------------------------------------------------------------------
            */

            if ($isPaid) {

                /*
                |--------------------------------------------------------------------------
                | VERIFY PAYMENT AMOUNT
                |--------------------------------------------------------------------------
                */

                if (
                    abs(
                        $paymentAmount
                            - $orderAmount
                    ) > 0.01
                ) {

                    Log::error(
                        'PayWay Payment Amount Mismatch',
                        [
                            'order_id' =>
                            $order->id,

                            'tran_id' =>
                            $order->payway_tran_id,

                            'order_amount' =>
                            $orderAmount,

                            'payment_amount' =>
                            $paymentAmount,
                        ]
                    );

                    return response()->json([
                        'success' =>
                        false,

                        'message' =>
                        'Payment amount mismatch.',

                        'payment_status' =>
                        'failed',

                    ], 422);
                }

                /*
                |--------------------------------------------------------------------------
                | PROCESS PAYMENT
                |--------------------------------------------------------------------------
                */

                DB::transaction(
                    function () use (
                        $order,
                        $data
                    ) {

                        /*
                        |--------------------------------------------------------------------------
                        | LOCK ORDER
                        |--------------------------------------------------------------------------
                        */

                        $lockedOrder =
                            Order::where(
                                'id',
                                $order->id
                            )
                            ->lockForUpdate()
                            ->first();

                        if (!$lockedOrder) {
                            throw new \Exception(
                                'Order not found.'
                            );
                        }

                        /*
                        |--------------------------------------------------------------------------
                        | IDEMPOTENCY
                        |--------------------------------------------------------------------------
                        |
                        | If another request already processed
                        | this payment, DO NOT reduce stock again.
                        |
                        */

                        if (
                            $lockedOrder->payment_status
                            === 'paid'
                        ) {
                            return;
                        }

                        /*
                        |--------------------------------------------------------------------------
                        | ORDER ITEMS
                        |--------------------------------------------------------------------------
                        */

                        $items =
                            $lockedOrder
                            ->items()
                            ->get();

                        /*
                        |--------------------------------------------------------------------------
                        | LOCK PRODUCTS + CHECK STOCK
                        |--------------------------------------------------------------------------
                        */

                        $lockedProducts = [];

                        foreach (
                            $items as $item
                        ) {

                            $product =
                                Product::where(
                                    'id',
                                    $item->product_id
                                )
                                ->lockForUpdate()
                                ->first();

                            if (!$product) {

                                throw new \Exception(
                                    'Product ID '
                                        . $item->product_id
                                        . ' not found.'
                                );
                            }

                            /*
                            |--------------------------------------------------------------------------
                            | CHECK STOCK AGAIN
                            |--------------------------------------------------------------------------
                            */

                            if (
                                (int) $product->stock
                                <
                                (int) $item->quantity
                            ) {

                                throw new \Exception(
                                    $product->name
                                        . ' does not have enough stock for payment.'
                                );
                            }

                            $lockedProducts[$item->product_id] = $product;
                        }

                        /*
                        |--------------------------------------------------------------------------
                        | REDUCE STOCK
                        |--------------------------------------------------------------------------
                        */

                        foreach (
                            $items as $item
                        ) {

                            $product =
                                $lockedProducts[$item->product_id];

                            $product->decrement(
                                'stock',
                                (int) $item->quantity
                            );
                        }

                        /*
                        |--------------------------------------------------------------------------
                        | MARK PAYMENT PAID
                        |--------------------------------------------------------------------------
                        |
                        | Payment = PAID
                        | Order = PENDING
                        |
                        | Admin must confirm manually.
                        |
                        */

                        $lockedOrder->update([

                            'payment_status' =>
                            'paid',

                            'paid_at' =>
                            now(),

                            'payway_apv' =>
                            $data['apv']
                                ?? null,

                            'status' =>
                            'pending',

                            'confirmed_at' =>
                            null,
                        ]);
                    }
                );

                /*
                |--------------------------------------------------------------------------
                | SUCCESS
                |--------------------------------------------------------------------------
                */

                return response()->json([

                    'success' =>
                    true,

                    'payment_status' =>
                    'paid',

                    'order_status' =>
                    'pending',

                    'payment_method' =>
                    $order->payment_method,

                    'paid_at' =>
                    now(),

                    'tran_id' =>
                    $order->payway_tran_id,

                    'apv' =>
                    $data['apv']
                        ?? null,

                    'message' =>
                    'Payment successful.',
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | FAILED / CANCELLED / EXPIRED
            |--------------------------------------------------------------------------
            */

            if (
                in_array(
                    $payWayPaymentStatus,
                    [
                        'FAILED',
                        'CANCELLED',
                        'CANCELED',
                        'EXPIRED',
                    ],
                    true
                )
            ) {

                /*
                |--------------------------------------------------------------------------
                | IMPORTANT
                |--------------------------------------------------------------------------
                |
                | Payment failed:
                |
                | ❌ DO NOT reduce stock
                |
                */

                return response()->json([

                    'success' =>
                    true,

                    'payment_status' =>
                    'failed',

                    'order_status' =>
                    $order->status,

                    'payment_method' =>
                    $order->payment_method,

                    'paid_at' =>
                    $order->paid_at,

                    'tran_id' =>
                    $order->payway_tran_id,

                    'apv' =>
                    $order->payway_apv,

                    'payway_status' =>
                    $payWayPaymentStatus,

                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | PENDING
            |--------------------------------------------------------------------------
            */

            return response()->json([

                'success' =>
                true,

                'payment_status' =>
                strtolower(
                    $payWayPaymentStatus
                        ?: 'pending'
                ),

                'order_status' =>
                $order->status,

                'payment_method' =>
                $order->payment_method,

                'paid_at' =>
                $order->paid_at,

                'tran_id' =>
                $order->payway_tran_id,

                'apv' =>
                $order->payway_apv,

                'payway_status' =>
                $payWayPaymentStatus,

                'payment_status_code' =>
                $paymentStatusCode,

                'payment_amount' =>
                $paymentAmount,
            ]);
        } catch (\Throwable $e) {

            Log::error(
                'PayWay Check Transaction Failed',
                [
                    'order_id' =>
                    $order->id,

                    'tran_id' =>
                    $order->payway_tran_id,

                    'error' =>
                    $e->getMessage(),

                    'file' =>
                    $e->getFile(),

                    'line' =>
                    $e->getLine(),
                ]
            );

            return response()->json([

                'success' =>
                true,

                'payment_status' =>
                $order->payment_status,

                'order_status' =>
                $order->status,

                'payment_method' =>
                $order->payment_method,

                'paid_at' =>
                $order->paid_at,

                'tran_id' =>
                $order->payway_tran_id,

                'apv' =>
                $order->payway_apv,

                'message' =>
                'Unable to check PayWay status. Retrying...',

            ]);
        }
    }

    /**
     * ============================================================
     * PAYWAY CALLBACK
     * ============================================================
     */
    public function callback(
        Request $request
    ): JsonResponse {

        Log::info(
            'PayWay Callback',
            [
                'body' =>
                $request->all(),

                'headers' =>
                $request->headers->all(),
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | TRANSACTION ID
        |--------------------------------------------------------------------------
        */

        $tranId =
            $request->input('tran_id');

        if (!$tranId) {

            return response()->json([
                'success' =>
                false,

                'message' =>
                'Missing tran_id.',

            ], 400);
        }

        /*
        |--------------------------------------------------------------------------
        | FIND ORDER
        |--------------------------------------------------------------------------
        */

        $order =
            Order::where(
                'payway_tran_id',
                $tranId
            )->first();

        if (!$order) {

            Log::warning(
                'PayWay Order Not Found',
                [
                    'tran_id' =>
                    $tranId,
                ]
            );

            return response()->json([
                'success' =>
                false,

                'message' =>
                'Order not found.',

            ], 404);
        }

        /*
        |--------------------------------------------------------------------------
        | IDEMPOTENCY
        |--------------------------------------------------------------------------
        */

        if (
            $order->payment_status === 'paid'
        ) {

            return response()->json([
                'success' =>
                true,

                'message' =>
                'Already processed.',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | VERIFY SIGNATURE
        |--------------------------------------------------------------------------
        */

        $signature =
            $request->header(
                'X-PayWay-Hmac-SHA512'
            );

        if (!$signature) {

            return response()->json([
                'success' =>
                false,

                'message' =>
                'Missing PayWay signature.',

            ], 401);
        }

        /*
        |--------------------------------------------------------------------------
        | GENERATE EXPECTED SIGNATURE
        |--------------------------------------------------------------------------
        */

        $body =
            $request->all();

        ksort(
            $body,
            SORT_STRING
        );

        $beforeHash = '';

        array_walk_recursive(
            $body,
            function ($value)
            use (&$beforeHash) {

                $beforeHash .= $value;
            }
        );

        $expectedSignature =
            base64_encode(
                hash_hmac(
                    'sha512',
                    $beforeHash,
                    config(
                        'services.payway.api_key'
                    ),
                    true
                )
            );

        /*
        |--------------------------------------------------------------------------
        | COMPARE SIGNATURE
        |--------------------------------------------------------------------------
        */

        if (
            !hash_equals(
                $expectedSignature,
                $signature
            )
        ) {

            Log::warning(
                'Invalid PayWay Callback Signature',
                [
                    'order_id' =>
                    $order->id,
                ]
            );

            return response()->json([
                'success' =>
                false,

                'message' =>
                'Invalid signature.',

            ], 401);
        }

        /*
        |--------------------------------------------------------------------------
        | CALLBACK STATUS
        |--------------------------------------------------------------------------
        */

        $status =
            (string) $request->input(
                'status'
            );

        if ($status !== '0') {

            return response()->json([
                'success' =>
                true,

                'message' =>
                'Payment not approved.',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | AMOUNT
        |--------------------------------------------------------------------------
        */

        $callbackAmount =
            (float) $request->input(
                'amount',
                $request->input(
                    'total_amount',
                    0
                )
            );

        $orderAmount =
            (float) $order->total_amount;

        if (
            abs(
                $callbackAmount
                    - $orderAmount
            ) > 0.01
        ) {

            Log::error(
                'PayWay Amount Mismatch',
                [
                    'order_id' =>
                    $order->id,

                    'order_amount' =>
                    $orderAmount,

                    'callback_amount' =>
                    $callbackAmount,
                ]
            );

            return response()->json([
                'success' =>
                false,

                'message' =>
                'Payment amount mismatch.',

            ], 422);
        }

        /*
        |--------------------------------------------------------------------------
        | PROCESS PAYMENT
        |--------------------------------------------------------------------------
        */

        try {

            DB::transaction(
                function () use (
                    $order,
                    $request
                ) {

                    /*
                    |--------------------------------------------------------------------------
                    | LOCK ORDER
                    |--------------------------------------------------------------------------
                    */

                    $lockedOrder =
                        Order::where(
                            'id',
                            $order->id
                        )
                        ->lockForUpdate()
                        ->first();

                    if (!$lockedOrder) {

                        throw new \Exception(
                            'Order not found.'
                        );
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | IDEMPOTENCY
                    |--------------------------------------------------------------------------
                    */

                    if (
                        $lockedOrder->payment_status
                        === 'paid'
                    ) {
                        return;
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | GET ITEMS
                    |--------------------------------------------------------------------------
                    */

                    $items =
                        $lockedOrder
                        ->items()
                        ->get();

                    /*
                    |--------------------------------------------------------------------------
                    | LOCK + CHECK PRODUCTS
                    |--------------------------------------------------------------------------
                    */

                    $lockedProducts = [];

                    foreach (
                        $items as $item
                    ) {

                        $product =
                            Product::where(
                                'id',
                                $item->product_id
                            )
                            ->lockForUpdate()
                            ->first();

                        if (!$product) {

                            throw new \Exception(
                                'Product ID '
                                    . $item->product_id
                                    . ' not found.'
                            );
                        }

                        /*
                        |--------------------------------------------------------------------------
                        | CHECK STOCK AGAIN
                        |--------------------------------------------------------------------------
                        */

                        if (
                            (int) $product->stock
                            <
                            (int) $item->quantity
                        ) {

                            throw new \Exception(
                                $product->name
                                    . ' does not have enough stock for payment.'
                            );
                        }

                        $lockedProducts[$item->product_id] = $product;
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | REDUCE STOCK
                    |--------------------------------------------------------------------------
                    */

                    foreach (
                        $items as $item
                    ) {

                        $product =
                            $lockedProducts[$item->product_id];

                        $product->decrement(
                            'stock',
                            (int) $item->quantity
                        );
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | MARK PAID
                    |--------------------------------------------------------------------------
                    */

                    $lockedOrder->update([

                        'payment_status' =>
                        'paid',

                        'paid_at' =>
                        now(),

                        'payway_apv' =>
                        $request->input(
                            'apv'
                        ),

                        'status' =>
                        'pending',

                        'confirmed_at' =>
                        null,
                    ]);
                }
            );

            return response()->json([

                'success' =>
                true,

                'message' =>
                'Payment processed successfully.',

                'payment_status' =>
                'paid',

                'order_status' =>
                'pending',

            ]);
        } catch (\Throwable $e) {

            Log::error(
                'PayWay Payment Processing Failed',
                [
                    'order_id' =>
                    $order->id,

                    'error' =>
                    $e->getMessage(),

                    'file' =>
                    $e->getFile(),

                    'line' =>
                    $e->getLine(),
                ]
            );

            return response()->json([

                'success' =>
                false,

                'message' =>
                $e->getMessage(),

            ], 422);
        }
    }
}
