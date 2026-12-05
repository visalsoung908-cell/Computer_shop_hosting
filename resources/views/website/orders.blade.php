
@extends('layouts.app')

@section('title', 'My Orders')

@section('content')

<style>
    /* =========================
       MY ORDERS PAGE
    ========================= */

    .my-orders-page {
        --order-primary: #6d4aff;
        --order-primary-dark: #5635df;
        --order-bg: #f8f9fd;
        --order-border: #eceef4;
        --order-text: #202438;
        --order-muted: #858b9e;

        min-height: 70vh;
        padding: 40px 0 70px;
        background: var(--order-bg);
        color: var(--order-text);
    }

    .my-orders-page .container {
        max-width: 1120px;
    }

    /* PAGE HEADER */

    .orders-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        flex-wrap: wrap;
        margin-bottom: 30px;
    }

    .orders-title-group {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .orders-title-icon {
        width: 58px;
        height: 58px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 18px;
        background: linear-gradient(135deg, #ede8ff, #ded5ff);
        color: var(--order-primary);
        font-size: 24px;
    }

    .orders-heading h2 {
        font-size: 28px;
        font-weight: 800;
        letter-spacing: -0.7px;
        margin: 0 0 6px;
    }

    .orders-heading p {
        color: var(--order-muted);
        font-size: 14px;
        margin: 0;
    }

    .orders-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 12px 18px;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        transition: all .25s ease;
    }

    .orders-btn-primary {
        background: var(--order-primary);
        border: 1px solid var(--order-primary);
        color: #fff;
    }

    .orders-btn-primary:hover {
        background: var(--order-primary-dark);
        border-color: var(--order-primary-dark);
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(109, 74, 255, .2);
    }

    .orders-btn-outline {
        background: #fff;
        border: 1px solid #e4e6ef;
        color: #454b60;
    }

    .orders-btn-outline:hover {
        background: #f4f1ff;
        border-color: #cfc4ff;
        color: var(--order-primary);
    }

    .orders-btn-warning {
        background: #fff6df;
        border: 1px solid #ffe6a1;
        color: #9a6500;
    }

    .orders-btn-warning:hover {
        background: #ffedc0;
        color: #805400;
    }

    /* ALERTS */

    .orders-alert {
        border: 0;
        border-radius: 13px;
        padding: 15px 18px;
        margin-bottom: 22px;
        box-shadow: 0 3px 12px rgba(20, 25, 50, .025);
    }

    /* ORDER CARD */

    .order-card {
        overflow: hidden;
        margin-bottom: 24px;
        background: #fff;
        border: 1px solid var(--order-border);
        border-radius: 18px;
        box-shadow: 0 5px 22px rgba(30, 35, 70, .035);
        transition: transform .25s ease, box-shadow .25s ease;
    }

    .order-card:hover {
        box-shadow: 0 12px 30px rgba(30, 35, 70, .07);
    }

    .order-card-header {
        padding: 22px 24px;
        background: #fff;
        border-bottom: 1px solid var(--order-border);
    }

    .order-number-icon {
        width: 43px;
        height: 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        background: #f0ecff;
        color: var(--order-primary);
        border-radius: 13px;
        font-size: 18px;
    }

    .order-number {
        font-size: 16px;
        font-weight: 800;
        margin: 0 0 5px;
    }

    .order-date {
        display: block;
        font-size: 12px;
        color: var(--order-muted);
    }

    /* STATUS BADGES */

    .order-status-group {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }

    .order-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 11px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .order-badge-paid,
    .order-badge-delivered {
        background: #e5f8ed;
        color: #18834b;
    }

    .order-badge-unpaid,
    .order-badge-pending {
        background: #fff4d8;
        color: #996500;
    }

    .order-badge-confirmed {
        background: #e7f0ff;
        color: #2864c5;
    }

    .order-badge-processing {
        background: #f0eaff;
        color: #7141d8;
    }

    .order-badge-shipping {
        background: #e0f7fa;
        color: #087e8b;
    }

    .order-badge-cancelled,
    .order-badge-failed {
        background: #ffebeb;
        color: #cc3434;
    }

    .order-badge-refunded {
        background: #f0f1f5;
        color: #5c6377;
    }

    /* ORDER BODY */

    .order-card-body {
        padding: 8px 24px 24px;
    }

    .order-product {
        display: grid;
        grid-template-columns: 82px minmax(0, 1fr) auto;
        align-items: center;
        gap: 18px;
        padding: 20px 0;
        border-bottom: 1px solid #f0f1f6;
    }

    .order-product:last-child {
        border-bottom: 0;
    }

    .order-product-image {
        width: 82px;
        height: 82px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        background: #f6f7fb;
        border: 1px solid #eff0f5;
        border-radius: 13px;
    }

    .order-product-image img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        padding: 5px;
        transition: transform .3s ease;
    }

    .order-product:hover .order-product-image img {
        transform: scale(1.06);
    }

    .order-product-placeholder {
        color: #b6bac8;
        font-size: 25px;
    }

    .order-product-name {
        font-size: 14px;
        line-height: 1.5;
        font-weight: 750;
        color: #272b3d;
        margin: 0 0 7px;
        overflow-wrap: anywhere;
    }

    .order-product-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 8px 14px;
        color: var(--order-muted);
        font-size: 12px;
    }

    .order-product-meta i {
        margin-right: 4px;
        color: #a0a5b5;
    }

    .order-product-price {
        text-align: right;
        white-space: nowrap;
    }

    .order-product-price strong {
        display: block;
        color: #292d40;
        font-size: 15px;
        font-weight: 800;
    }

    .order-product-price small {
        display: block;
        margin-top: 4px;
        color: var(--order-muted);
        font-size: 11px;
    }

    /* ORDER SUMMARY */

    .order-summary {
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto;
        align-items: center;
        gap: 24px;
        margin-top: 24px;
        padding-top: 22px;
        border-top: 1px dashed #e3e5ed;
    }

    .order-message {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding: 14px 16px;
        margin: 0;
        border: 1px solid transparent;
        border-radius: 12px;
        font-size: 12px;
        line-height: 1.7;
    }

    .order-message i {
        margin-top: 3px;
        font-size: 15px;
    }

    .order-message-warning {
        background: #fff9e9;
        color: #906300;
        border-color: #ffedbd;
    }

    .order-message-primary {
        background: #f0f5ff;
        color: #285bb1;
        border-color: #dce8ff;
    }

    .order-message-success {
        background: #eaf9f0;
        color: #187747;
        border-color: #d0f0dd;
    }

    .order-message-danger {
        background: #fff0f0;
        color: #bd3333;
        border-color: #ffdada;
    }

    .order-total {
        min-width: 145px;
        text-align: right;
    }

    .order-total-label {
        display: block;
        color: var(--order-muted);
        font-size: 12px;
        margin-bottom: 5px;
    }

    .order-total-amount {
        color: var(--order-primary);
        font-size: 27px;
        font-weight: 850;
        letter-spacing: -0.7px;
        margin: 0;
        white-space: nowrap;
    }

    /* ORDER FOOTER */

    .order-card-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
        padding: 17px 24px;
        background: #fcfcfe;
        border-top: 1px solid var(--order-border);
    }

    .order-footer-label {
        color: var(--order-muted);
        font-size: 12px;
    }

    .order-actions {
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 9px;
    }

    /* EMPTY STATE */

    .orders-empty {
        padding: 65px 20px;
        background: #fff;
        border: 1px dashed #dfe1eb;
        border-radius: 20px;
        text-align: center;
    }

    .orders-empty-icon {
        width: 100px;
        height: 100px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 22px;
        background: #f0ecff;
        color: var(--order-primary);
        border-radius: 30px;
        font-size: 42px;
    }

    .orders-empty h4 {
        color: var(--order-text);
        font-weight: 800;
        margin-bottom: 10px;
    }

    .orders-empty p {
        max-width: 360px;
        margin: 0 auto 24px;
        color: var(--order-muted);
        font-size: 14px;
        line-height: 1.8;
    }

    /* RESPONSIVE */

    @media (max-width: 767.98px) {
        .my-orders-page {
            padding: 25px 0 45px;
        }

        .orders-heading {
            align-items: stretch;
            margin-bottom: 24px;
        }

        .orders-heading h2 {
            font-size: 23px;
        }

        .orders-title-icon {
            width: 49px;
            height: 49px;
            border-radius: 14px;
            font-size: 20px;
        }

        .orders-heading > .orders-btn {
            width: 100%;
        }

        .order-card-header {
            padding: 18px 16px;
        }

        .order-status-group {
            justify-content: flex-start;
            margin-top: 16px;
        }

        .order-card-body {
            padding: 5px 16px 20px;
        }

        .order-product {
            grid-template-columns: 66px minmax(0, 1fr);
            gap: 12px;
            padding: 17px 0;
        }

        .order-product-image {
            width: 66px;
            height: 66px;
        }

        .order-product-name {
            font-size: 13px;
        }

        .order-product-meta {
            gap: 5px 10px;
        }

        .order-product-price {
            grid-column: 2;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            text-align: left;
            white-space: normal;
        }

        .order-product-price small {
            margin-top: 0;
        }

        .order-summary {
            grid-template-columns: 1fr;
            gap: 18px;
            margin-top: 20px;
            padding-top: 18px;
        }

        .order-total {
            text-align: left;
        }

        .order-total-amount {
            font-size: 25px;
        }

        .order-card-footer {
            align-items: stretch;
            padding: 16px;
        }

        .order-footer-label {
            display: none;
        }

        .order-actions {
            width: 100%;
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        .order-actions .orders-btn {
            width: 100%;
            padding: 11px 8px;
            font-size: 12px;
        }

        .order-actions .orders-btn:last-child:nth-child(3) {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 380px) {
        .order-product-meta {
            display: grid;
        }

        .order-actions {
            grid-template-columns: 1fr;
        }

        .order-actions .orders-btn:last-child:nth-child(3) {
            grid-column: auto;
        }

        .order-total-amount {
            font-size: 23px;
        }
    }
</style>


<div class="my-orders-page">
    <div class="container">

        {{-- PAGE HEADER --}}

        <div class="orders-heading">

            <div class="orders-title-group">

                <div class="orders-title-icon">
                    <i class="fa-solid fa-box-open"></i>
                </div>

                <div>
                    <h2>My Orders</h2>
                    <p>View your purchases and track every delivery.</p>
                </div>

            </div>

            <a
                href="{{ route('website.products.index2') }}"
                class="orders-btn orders-btn-primary"
            >
                <i class="fa-solid fa-cart-shopping"></i>
                Continue Shopping
            </a>

        </div>


        {{-- SUCCESS MESSAGE --}}

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show orders-alert">
                <i class="fa-solid fa-circle-check me-2"></i>
                {{ session('success') }}

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close"
                ></button>
            </div>
        @endif


        {{-- ERROR MESSAGE --}}

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show orders-alert">
                <i class="fa-solid fa-circle-exclamation me-2"></i>
                {{ session('error') }}

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close"
                ></button>
            </div>
        @endif


        {{-- EMPTY STATE --}}

        @if($orders->count() === 0)

            <div class="orders-empty">

                <div class="orders-empty-icon">
                    <i class="fa-solid fa-box-open"></i>
                </div>

                <h4>No Orders Yet</h4>

                <p>
                    You haven't placed any orders yet.
                    Explore our products and find something you love.
                </p>

                <a
                    href="{{ route('website.products.index2') }}"
                    class="orders-btn orders-btn-primary"
                >
                    <i class="fa-solid fa-cart-shopping"></i>
                    Start Shopping
                </a>

            </div>

        @else

            {{-- ORDER LIST --}}

            @foreach($orders as $order)

                @php
                    $orderStatus = strtolower($order->status ?? 'pending');
                    $paymentStatus = strtolower($order->payment_status ?? 'unpaid');

                    $orderStatusLabels = [
                        'pending' => 'Pending',
                        'confirmed' => 'Confirmed',
                        'processing' => 'Processing',
                        'shipping' => 'Shipping',
                        'delivered' => 'Delivered',
                        'cancelled' => 'Cancelled',
                    ];

                    $orderStatusIcons = [
                        'pending' => 'fa-clock',
                        'confirmed' => 'fa-circle-check',
                        'processing' => 'fa-gears',
                        'shipping' => 'fa-truck-fast',
                        'delivered' => 'fa-box-open',
                        'cancelled' => 'fa-circle-xmark',
                    ];

                    $paymentStatusLabels = [
                        'unpaid' => 'Unpaid',
                        'paid' => 'Paid',
                        'failed' => 'Payment Failed',
                        'refunded' => 'Refunded',
                    ];

                    $paymentBadgeClass = match($paymentStatus) {
                        'paid' => 'order-badge-paid',
                        'failed' => 'order-badge-failed',
                        'refunded' => 'order-badge-refunded',
                        default => 'order-badge-unpaid',
                    };

                    $orderBadgeClass = match($orderStatus) {
                        'confirmed' => 'order-badge-confirmed',
                        'processing' => 'order-badge-processing',
                        'shipping' => 'order-badge-shipping',
                        'delivered' => 'order-badge-delivered',
                        'cancelled' => 'order-badge-cancelled',
                        default => 'order-badge-pending',
                    };

                    $orderMessageClass = match($orderStatus) {
                        'confirmed' => 'order-message-primary',
                        'processing', 'shipping' => 'order-message-primary',
                        'delivered' => 'order-message-success',
                        'cancelled' => 'order-message-danger',
                        default => 'order-message-warning',
                    };

                    $orderMessages = [
                        'pending' => 'Your order is waiting for confirmation.',
                        'confirmed' => 'Your order has been confirmed.',
                        'processing' => 'Your order is being prepared.',
                        'shipping' => 'Your order is on the way.',
                        'delivered' => 'Your order has been delivered successfully.',
                        'cancelled' => 'This order has been cancelled.',
                    ];

                    $orderTotal = $order->total_amount
                        ?? $order->total
                        ?? 0;
                @endphp


                <div class="order-card">

                    {{-- ORDER HEADER --}}

                    <div class="order-card-header">

                        <div class="row align-items-center">

                            <div class="col-md-6">

                                <div class="d-flex align-items-center gap-3">

                                    <div class="order-number-icon">
                                        <i class="fa-solid fa-receipt"></i>
                                    </div>

                                    <div>
                                        <h5 class="order-number">
                                            Order #{{ $order->id }}
                                        </h5>

                                        <span class="order-date">
                                            <i class="fa-regular fa-calendar me-1"></i>

                                            @if($order->order_date)
                                                {{ \Carbon\Carbon::parse($order->order_date)->format('d M Y, h:i A') }}
                                            @elseif($order->created_at)
                                                {{ $order->created_at->format('d M Y, h:i A') }}
                                            @else
                                                Date unavailable
                                            @endif
                                        </span>
                                    </div>

                                </div>

                            </div>


                            {{-- PAYMENT + ORDER STATUS --}}

                            <div class="col-md-6">

                                <div class="order-status-group">

                                    <span class="order-badge {{ $paymentBadgeClass }}">

                                        <i class="fa-solid
                                            {{ $paymentStatus === 'paid'
                                                ? 'fa-circle-check'
                                                : ($paymentStatus === 'failed'
                                                    ? 'fa-circle-xmark'
                                                    : 'fa-credit-card') }}">
                                        </i>

                                        {{ $paymentStatusLabels[$paymentStatus]
                                            ?? ucfirst($paymentStatus) }}

                                    </span>

                                    <span class="order-badge {{ $orderBadgeClass }}">

                                        <i class="fa-solid
                                            {{ $orderStatusIcons[$orderStatus] ?? 'fa-clock' }}">
                                        </i>

                                        {{ $orderStatusLabels[$orderStatus]
                                            ?? ucfirst($orderStatus) }}

                                    </span>

                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- ORDER BODY --}}

                    <div class="order-card-body">

                        {{-- PRODUCTS --}}

                        @foreach($order->items as $item)

                            <div class="order-product">

                                {{-- PRODUCT IMAGE --}}

                                <div class="order-product-image">

                                    @if($item->product && $item->product->image)

                                        <img
                                            src="{{ asset('products/' . $item->product->image) }}"
                                            alt="{{ $item->product->name }}"
                                            loading="lazy"
                                        >

                                    @else

                                        <i class="fa-solid fa-image order-product-placeholder"></i>

                                    @endif

                                </div>


                                {{-- PRODUCT DETAILS --}}

                                <div>

                                    <h6 class="order-product-name">

                                        {{ $item->product->name ?? 'Product Deleted' }}

                                    </h6>

                                    <div class="order-product-meta">

                                        <span>
                                            <i class="fa-solid fa-box"></i>
                                            Qty: {{ $item->quantity }}
                                        </span>

                                        <span>
                                            <i class="fa-solid fa-tag"></i>
                                            ${{ number_format($item->price, 2) }} each
                                        </span>

                                    </div>

                                </div>


                                {{-- ITEM TOTAL --}}

                                <div class="order-product-price">

                                    <strong>
                                        ${{ number_format(
                                            $item->subtotal
                                                ?? ($item->price * $item->quantity),
                                            2
                                        ) }}
                                    </strong>

                                    <small>Item total</small>

                                </div>

                            </div>

                        @endforeach


                        {{-- ORDER SUMMARY --}}

                        <div class="order-summary">

                            <div>

                                @if($paymentStatus !== 'paid' && $orderStatus !== 'cancelled')

                                    <div class="order-message order-message-warning">

                                        <i class="fa-solid fa-credit-card"></i>

                                        <div>
                                            <strong>Payment pending</strong>
                                            <br>
                                            Please complete your payment to continue with this order.
                                        </div>

                                    </div>

                                @elseif($paymentStatus === 'failed')

                                    <div class="order-message order-message-danger">

                                        <i class="fa-solid fa-circle-exclamation"></i>

                                        <div>
                                            <strong>Payment unsuccessful</strong>
                                            <br>
                                            Your payment has not been completed successfully.
                                        </div>

                                    </div>

                                @elseif($orderStatus === 'cancelled')

                                    <div class="order-message order-message-danger">

                                        <i class="fa-solid fa-circle-xmark"></i>

                                        <div>
                                            <strong>Order cancelled</strong>
                                            <br>
                                            This order is no longer being processed.
                                        </div>

                                    </div>

                                @else

                                    <div class="order-message {{ $orderMessageClass }}">

                                        <i class="fa-solid
                                            {{ $orderStatusIcons[$orderStatus] ?? 'fa-circle-info' }}">
                                        </i>

                                        <div>
                                            <strong>
                                                {{ $orderStatusLabels[$orderStatus]
                                                    ?? ucfirst($orderStatus) }}
                                            </strong>

                                            <br>

                                            {{ $orderMessages[$orderStatus]
                                                ?? 'Check your order details for more information.' }}
                                        </div>

                                    </div>

                                @endif

                            </div>


                            {{-- TOTAL --}}

                            <div class="order-total">

                                <span class="order-total-label">
                                    Total Amount
                                </span>

                                <h4 class="order-total-amount">
                                    ${{ number_format($orderTotal, 2) }}
                                </h4>

                            </div>

                        </div>

                    </div>


                    {{-- ORDER FOOTER --}}

                    <div class="order-card-footer">

                        <span class="order-footer-label">
                            <i class="fa-solid fa-shield-halved me-1"></i>
                            Your order information
                        </span>

                        <div class="order-actions">

                            {{-- PAY NOW --}}

                            @if(
                                $paymentStatus !== 'paid' &&
                                $paymentStatus !== 'refunded' &&
                                $orderStatus !== 'cancelled'
                            )

                                <a
                                    href="{{ route('orders.payment.show', $order->id) }}"
                                    class="orders-btn orders-btn-warning"
                                >
                                    <i class="fa-solid fa-qrcode"></i>
                                    Pay Now
                                </a>

                            @endif


                            {{-- VIEW ORDER --}}

                            <a
                                href="{{ route('website.order-detail', $order->id) }}"
                                class="orders-btn orders-btn-outline"
                            >
                                <i class="fa-solid fa-eye"></i>
                                View Order
                            </a>


                            {{-- TRACK ORDER --}}

                            <a
                                href="{{ route('website.order-tracking', $order->id) }}"
                                class="orders-btn orders-btn-primary"
                            >
                                <i class="fa-solid fa-truck-fast"></i>
                                Track Order
                            </a>

                        </div>

                    </div>

                </div>

            @endforeach

        @endif

    </div>
</div>

@endsection
