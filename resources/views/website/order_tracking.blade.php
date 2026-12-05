@extends('layouts.app')

@section('title', 'Order Tracking')

@section('content')

@php
    $status = $order->status ?? 'pending';

    $steps = [
        'pending' => [
            'title' => 'Order Placed',
            'description' => 'Your order has been created successfully.',
            'icon' => '🛒',
        ],
        'confirmed' => [
            'title' => 'Order Confirmed',
            'description' => 'The shop has confirmed your order.',
            'icon' => '✅',
        ],
        'processing' => [
            'title' => 'Processing',
            'description' => 'Your products are being prepared.',
            'icon' => '📦',
        ],
        'shipping' => [
            'title' => 'Shipping',
            'description' => 'Your order is on its way to you.',
            'icon' => '🚚',
        ],
        'delivered' => [
            'title' => 'Delivered',
            'description' => 'Your order has been delivered successfully.',
            'icon' => '🎉',
        ],
    ];

    $statusOrder = [
        'pending' => 0,
        'confirmed' => 1,
        'processing' => 2,
        'shipping' => 3,
        'delivered' => 4,
    ];

    $currentStep = $statusOrder[$status] ?? 0;

    $isCancelled = $status === 'cancelled';

    $paymentStatus = $order->payment_status ?? 'unpaid';

    $paymentLabels = [
        'unpaid' => 'Unpaid',
        'paid' => 'Paid',
        'failed' => 'Failed',
        'refunded' => 'Refunded',
    ];

    $paymentColors = [
        'unpaid' => 'warning',
        'paid' => 'success',
        'failed' => 'danger',
        'refunded' => 'info',
    ];
@endphp

<style>
    .tracking-page {
        min-height: 100vh;
        padding: 45px 0;
        background: #f5f3ff;
    }

    .tracking-card {
        background: #fff;
        border-radius: 20px;
        padding: 32px;
        box-shadow: 0 10px 35px rgba(76, 29, 149, 0.08);
        border: 1px solid #ede9fe;
    }

    .tracking-title {
        font-size: 30px;
        font-weight: 800;
        color: #5b21b6;
        margin-bottom: 8px;
    }

    .order-number {
        color: #7c3aed;
        font-weight: 600;
        margin-bottom: 25px;
    }

    .tracking-header-icon {
        width: 75px;
        height: 75px;
        border-radius: 22px;
        background: #ede9fe;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 36px;
        margin: 0 auto 15px;
    }

    .status-banner {
        padding: 18px;
        border-radius: 14px;
        margin-bottom: 25px;
        background: #f5f3ff;
        border: 1px solid #ddd6fe;
        color: #5b21b6;
    }

    .status-banner.cancelled {
        background: #fef2f2;
        border-color: #fecaca;
        color: #b91c1c;
    }

    .timeline {
        position: relative;
        margin: 35px 0;
    }

    .timeline-item {
        position: relative;
        display: flex;
        gap: 18px;
        padding-bottom: 32px;
    }

    .timeline-item:last-child {
        padding-bottom: 0;
    }

    .timeline-left {
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .timeline-left::after {
        content: "";
        position: absolute;
        top: 42px;
        bottom: -32px;
        width: 3px;
        background: #e5e7eb;
    }

    .timeline-item:last-child .timeline-left::after {
        display: none;
    }

    .timeline-item.completed .timeline-left::after {
        background: #7c3aed;
    }

    .timeline-icon {
        width: 42px;
        height: 42px;
        min-width: 42px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        background: #e5e7eb;
        color: #6b7280;
        z-index: 1;
    }

    .timeline-item.completed .timeline-icon {
        background: #7c3aed;
        color: #fff;
    }

    .timeline-item.current .timeline-icon {
        background: #ede9fe;
        color: #6d28d9;
        border: 2px solid #7c3aed;
        box-shadow: 0 0 0 5px #f5f3ff;
    }

    .timeline-item.cancelled .timeline-icon {
        background: #dc2626;
        color: #fff;
    }

    .timeline-content {
        padding-top: 3px;
    }

    .timeline-content h5 {
        font-size: 16px;
        font-weight: 700;
        color: #1f2937;
        margin: 0 0 5px;
    }

    .timeline-content p {
        margin: 0;
        color: #6b7280;
        font-size: 14px;
        line-height: 1.6;
    }

    .timeline-item.current .timeline-content h5 {
        color: #6d28d9;
    }

    .section-title {
        font-size: 18px;
        font-weight: 800;
        color: #4c1d95;
        margin-bottom: 18px;
    }

    .info-box {
        height: 100%;
        padding: 22px;
        border: 1px solid #ede9fe;
        background: #fff;
        border-radius: 15px;
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 15px;
        margin-bottom: 15px;
        font-size: 14px;
    }

    .info-row:last-child {
        margin-bottom: 0;
    }

    .info-label {
        color: #6b7280;
    }

    .info-value {
        font-weight: 600;
        color: #1f2937;
        text-align: right;
        overflow-wrap: anywhere;
    }

    .product-item {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 16px 0;
        border-bottom: 1px solid #f3f4f6;
    }

    .product-item:last-child {
        border-bottom: none;
    }

    .product-image {
        width: 72px;
        height: 72px;
        min-width: 72px;
        object-fit: cover;
        border-radius: 12px;
        background: #f5f3ff;
    }

    .product-placeholder {
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
    }

    .product-name {
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 5px;
    }

    .product-meta {
        color: #6b7280;
        font-size: 13px;
    }

    .product-price {
        font-weight: 800;
        color: #5b21b6;
        white-space: nowrap;
    }

    .order-summary {
        padding: 22px;
        background: #faf5ff;
        border: 1px solid #ede9fe;
        border-radius: 15px;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 14px;
        color: #4b5563;
    }

    .summary-row strong {
        color: #1f2937;
    }

    .summary-total {
        padding-top: 16px;
        margin-top: 16px;
        margin-bottom: 0;
        border-top: 1px solid #ddd6fe;
        font-size: 21px;
        font-weight: 800;
        color: #5b21b6;
    }

    .summary-total strong {
        color: #5b21b6;
    }

    .free-delivery {
        color: #15803d !important;
    }

    .btn-purple {
        background: #6d28d9;
        color: #fff;
        border: 1px solid #6d28d9;
        border-radius: 10px;
        padding: 11px 20px;
        font-weight: 600;
    }

    .btn-purple:hover {
        background: #5b21b6;
        color: #fff;
    }

    .btn-outline-purple {
        border: 1px solid #7c3aed;
        color: #6d28d9;
        border-radius: 10px;
        padding: 11px 20px;
        font-weight: 600;
    }

    .btn-outline-purple:hover {
        background: #6d28d9;
        color: #fff;
    }

    .section-divider {
        border: 0;
        border-top: 1px solid #ede9fe;
        margin: 28px 0;
    }

    @media (max-width: 767px) {
        .tracking-page {
            padding: 20px 0;
        }

        .tracking-card {
            padding: 20px 16px;
            border-radius: 15px;
        }

        .tracking-title {
            font-size: 25px;
        }

        .info-box {
            padding: 17px;
        }

        .product-image {
            width: 58px;
            height: 58px;
            min-width: 58px;
        }

        .product-item {
            gap: 10px;
        }

        .product-price {
            font-size: 13px;
        }

        .summary-total {
            font-size: 18px;
        }

        .tracking-buttons {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .tracking-buttons .btn {
            width: 100%;
            margin: 0 !important;
        }
    }
</style>

<div class="tracking-page">

    <div class="container">

        {{-- SUCCESS MESSAGE --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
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
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close"
                ></button>
            </div>
        @endif

        <div class="tracking-card">

            {{-- HEADER --}}
            <div class="text-center mb-4">

                <div class="tracking-header-icon">
                    📦
                </div>

                <h1 class="tracking-title">
                    Order Tracking
                </h1>

                <div class="order-number">
                    Order #{{ $order->id }}
                </div>

                <p class="text-muted mb-0">
                    Track your order from purchase to delivery.
                </p>

            </div>

            {{-- CURRENT STATUS --}}
            @if($isCancelled)

                <div class="status-banner cancelled">
                    <div class="fw-bold mb-1">
                        ❌ Order Cancelled
                    </div>

                    <div>
                        This order has been cancelled.
                    </div>

                    @if($order->cancelled_at)
                        <small class="d-block mt-2">
                            {{ \Carbon\Carbon::parse($order->cancelled_at)->format('d M Y, h:i A') }}
                        </small>
                    @endif
                </div>

            @elseif($status === 'delivered')

                <div class="status-banner">
                    <div class="fw-bold mb-1">
                        🎉 Order Delivered
                    </div>

                    <div>
                        Your order has been delivered successfully.
                    </div>
                </div>

            @else

                <div class="status-banner">
                    <div class="fw-bold mb-1">
                        @switch($status)
                            @case('pending')
                                ⏳ Order Pending
                                @break

                            @case('confirmed')
                                ✅ Order Confirmed
                                @break

                            @case('processing')
                                📦 Processing Your Order
                                @break

                            @case('shipping')
                                🚚 Your Order Is Shipping
                                @break

                            @default
                                📦 Order Status
                        @endswitch
                    </div>

                    <div>
                        @switch($status)
                            @case('pending')
                                Your order is waiting for the shop to confirm it.
                                @break

                            @case('confirmed')
                                The shop has confirmed your order.
                                @break

                            @case('processing')
                                The shop is preparing your products.
                                @break

                            @case('shipping')
                                Your order is on its way to you.
                                @break

                            @default
                                Please check your order details below.
                        @endswitch
                    </div>
                </div>

            @endif

            {{-- ORDER TIMELINE --}}
            <h4 class="section-title">
                Order Progress
            </h4>

            <div class="timeline">

                {{-- ORDER PLACED --}}
                <div class="timeline-item completed">

                    <div class="timeline-left">
                        <div class="timeline-icon">✓</div>
                    </div>

                    <div class="timeline-content">

                        <h5>Order Placed</h5>

                        <p>
                            Your order has been created successfully.
                        </p>

                        @if($order->order_date)
                            <small class="text-muted">
                                {{ \Carbon\Carbon::parse($order->order_date)->format('d M Y, h:i A') }}
                            </small>
                        @endif

                    </div>

                </div>

                {{-- PAYMENT --}}
                <div class="timeline-item
                    {{ $paymentStatus === 'paid' ? 'completed' : 'current' }}">

                    <div class="timeline-left">
                        <div class="timeline-icon">
                            {{ $paymentStatus === 'paid' ? '✓' : '$' }}
                        </div>
                    </div>

                    <div class="timeline-content">

                        <h5>
                            @if($paymentStatus === 'paid')
                                Payment Completed
                            @elseif($paymentStatus === 'failed')
                                Payment Failed
                            @elseif($paymentStatus === 'refunded')
                                Payment Refunded
                            @else
                                Waiting for Payment
                            @endif
                        </h5>

                        <p>
                            @if($paymentStatus === 'paid')
                                Your payment has been received successfully.
                            @elseif($paymentStatus === 'failed')
                                Your payment was unsuccessful.
                            @elseif($paymentStatus === 'refunded')
                                Your payment has been refunded.
                            @else
                                Please complete your payment to continue.
                            @endif
                        </p>

                        @if($paymentStatus === 'unpaid' && !$isCancelled)
                            <a
                                href="{{ route('orders.payment.show', $order->id) }}"
                                class="btn btn-warning btn-sm mt-2"
                            >
                                💳 Pay Now
                            </a>
                        @endif

                        @if($paymentStatus === 'paid' && $order->paid_at)
                            <small class="text-muted d-block mt-1">
                                {{ \Carbon\Carbon::parse($order->paid_at)->format('d M Y, h:i A') }}
                            </small>
                        @endif

                    </div>

                </div>

                {{-- ORDER STATUS STEPS --}}
                @foreach($steps as $stepStatus => $step)

                    @if($stepStatus !== 'pending')
                        @php
                            $stepNumber = $statusOrder[$stepStatus];

                            $isCompleted = !$isCancelled
                                && $currentStep >= $stepNumber;

                            $isCurrent = !$isCancelled
                                && $currentStep === $stepNumber;
                        @endphp

                        <div class="timeline-item
                            {{ $isCompleted ? 'completed' : '' }}
                            {{ $isCurrent ? 'current' : '' }}
                            {{ $isCancelled ? 'cancelled' : '' }}">

                            <div class="timeline-left">

                                <div class="timeline-icon">

                                    @if($isCompleted)
                                        ✓
                                    @elseif($isCancelled && $stepStatus === 'confirmed')
                                        ✕
                                    @else
                                        {{ $step['icon'] }}
                                    @endif

                                </div>

                            </div>

                            <div class="timeline-content">

                                <h5>
                                    {{ $step['title'] }}
                                </h5>

                                <p>
                                    @if($isCancelled)
                                        This order was cancelled.
                                    @elseif($isCompleted)
                                        @if($stepStatus === 'confirmed')
                                            Your order has been confirmed.
                                        @elseif($stepStatus === 'processing')
                                            Your products are being prepared.
                                        @elseif($stepStatus === 'shipping')
                                            Your order is on its way.
                                        @elseif($stepStatus === 'delivered')
                                            Your order has arrived successfully.
                                        @endif
                                    @else
                                        {{ $step['description'] }}
                                    @endif
                                </p>

                                @if($isCompleted)

                                    @if($stepStatus === 'confirmed' && $order->confirmed_at)

                                        <small class="text-muted">
                                            {{ \Carbon\Carbon::parse($order->confirmed_at)->format('d M Y, h:i A') }}
                                        </small>

                                    @elseif($stepStatus === 'delivered' && $order->delivered_at)

                                        <small class="text-muted">
                                            {{ \Carbon\Carbon::parse($order->delivered_at)->format('d M Y, h:i A') }}
                                        </small>

                                    @endif

                                @endif

                            </div>

                        </div>

                    @endif

                @endforeach

                {{-- CANCELLED STATUS --}}
                @if($isCancelled)

                    <div class="timeline-item cancelled">

                        <div class="timeline-left">
                            <div class="timeline-icon">✕</div>
                        </div>

                        <div class="timeline-content">

                            <h5>Order Cancelled</h5>

                            <p>
                                This order has been cancelled and will not proceed to delivery.
                            </p>

                        </div>

                    </div>

                @endif

            </div>

            <hr class="section-divider">

            {{-- DELIVERY & PAYMENT INFORMATION --}}
            <div class="row g-4">

                <div class="col-md-6">

                    <div class="info-box">

                        <h4 class="section-title">
                            🚚 Delivery Information
                        </h4>

                        <div class="info-row">

                            <span class="info-label">
                                Phone
                            </span>

                            <span class="info-value">
                                {{ $order->phone }}
                            </span>

                        </div>

                        <div class="info-row">

                            <span class="info-label">
                                City
                            </span>

                            <span class="info-value">
                                {{ ucfirst(str_replace('_', ' ', $order->city)) }}
                            </span>

                        </div>

                        <div class="info-row">

                            <span class="info-label">
                                Address
                            </span>

                            <span class="info-value">
                                {{ $order->address }}
                            </span>

                        </div>

                        @if($order->note)

                            <div class="info-row">

                                <span class="info-label">
                                    Note
                                </span>

                                <span class="info-value">
                                    {{ $order->note }}
                                </span>

                            </div>

                        @endif

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="info-box">

                        <h4 class="section-title">
                            💳 Payment Information
                        </h4>

                        <div class="info-row">

                            <span class="info-label">
                                Payment Method
                            </span>

                            <span class="info-value">
                                ABA QR
                            </span>

                        </div>

                        <div class="info-row">

                            <span class="info-label">
                                Payment Status
                            </span>

                            <span class="info-value">

                                <span class="badge bg-{{ $paymentColors[$paymentStatus] ?? 'secondary' }}">
                                    {{ $paymentLabels[$paymentStatus] ?? ucfirst($paymentStatus) }}
                                </span>

                            </span>

                        </div>

                        <div class="info-row">

                            <span class="info-label">
                                Order Status
                            </span>

                            <span class="info-value">

                                @php
                                    $orderStatusColors = [
                                        'pending' => 'warning',
                                        'confirmed' => 'primary',
                                        'processing' => 'info',
                                        'shipping' => 'primary',
                                        'delivered' => 'success',
                                        'cancelled' => 'danger',
                                    ];

                                    $orderStatusLabels = [
                                        'pending' => 'Pending',
                                        'confirmed' => 'Confirmed',
                                        'processing' => 'Processing',
                                        'shipping' => 'Shipping',
                                        'delivered' => 'Delivered',
                                        'cancelled' => 'Cancelled',
                                    ];
                                @endphp

                                <span class="badge bg-{{ $orderStatusColors[$status] ?? 'secondary' }}
                                    {{ in_array($status, ['pending', 'processing']) ? 'text-dark' : '' }}">

                                    {{ $orderStatusLabels[$status] ?? ucfirst($status) }}

                                </span>

                            </span>

                        </div>

                        <div class="info-row">

                            <span class="info-label">
                                Order Date
                            </span>

                            <span class="info-value">
                                {{ \Carbon\Carbon::parse($order->order_date)->format('d M Y') }}
                            </span>

                        </div>

                    </div>

                </div>

            </div>

            <hr class="section-divider">

            {{-- ORDER ITEMS --}}
            <div>

                <h4 class="section-title">
                    🛍️ Order Items
                </h4>

                @forelse($order->items as $item)

                    <div class="product-item">

                        @if($item->product && $item->product->image)

                            <img
                                src="{{ asset('products/' . $item->product->image) }}"
                                class="product-image"
                                alt="{{ $item->product->name ?? 'Product' }}"
                            >
                        @else

                            <div class="product-image product-placeholder">
                                🖥️
                            </div>

                        @endif

                        <div class="flex-grow-1">

                            <div class="product-name">
                                {{ $item->product->name ?? 'Product unavailable' }}
                            </div>

                            <div class="product-meta">
                                Quantity: {{ $item->quantity }}
                            </div>

                            <div class="product-meta">
                                Unit Price:
                                ${{ number_format($item->price, 2) }}
                            </div>

                        </div>

                        <div class="product-price">
                            ${{ number_format($item->subtotal, 2) }}
                        </div>

                    </div>

                @empty

                    <div class="alert alert-light">
                        No order items found.
                    </div>

                @endforelse

            </div>

            <hr class="section-divider">

            {{-- ORDER SUMMARY --}}
            <div class="row justify-content-end">

                <div class="col-lg-6">

                    <div class="order-summary">

                        <h4 class="section-title">
                            💰 Order Summary
                        </h4>

                        <div class="summary-row">

                            <span>Subtotal</span>

                            <strong>
                                ${{ number_format($order->subtotal, 2) }}
                            </strong>

                        </div>

                        <div class="summary-row">

                            <span>Discount</span>

                            <strong>
                                -${{ number_format($order->discount, 2) }}
                            </strong>

                        </div>

                        <div class="summary-row">

                            <span>Delivery Fee</span>

                            <strong class="{{ (float) $order->delivery_amount === 0.0 ? 'free-delivery' : '' }}">

                                @if((float) $order->delivery_amount === 0.0)
                                    FREE
                                @else
                                    ${{ number_format($order->delivery_amount, 2) }}
                                @endif

                            </strong>

                        </div>

                        @if((float) $order->delivery_amount === 0.0)

                            <div class="alert alert-success py-2 mb-3">
                                🎉 Congratulations! You received free delivery.
                            </div>

                        @endif

                        <div class="summary-row summary-total">

                            <span>Total</span>

                            <strong>
                                ${{ number_format($order->total_amount, 2) }}
                            </strong>

                        </div>

                    </div>

                </div>

            </div>

            {{-- ACTION BUTTONS --}}
            <div class="tracking-buttons text-center mt-4">

                <a
                    href="{{ route('website.orders') }}"
                    class="btn btn-purple me-2"
                >
                    📋 My Orders
                </a>

                <a
                    href="{{ route('website.home') }}"
                    class="btn btn-outline-purple"
                >
                    🛍️ Continue Shopping
                </a>

            </div>

        </div>

    </div>

</div>

@endsection