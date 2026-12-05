
@extends('layouts.app')

@section('title', 'Order Details')

@section('content')

<style>
    .order-details-page {
        --od-primary: #7047eb;
        --od-primary-dark: #5933cf;
        --od-bg: #f8f9fd;
        --od-text: #24263a;
        --od-muted: #85899c;
        --od-border: #eceef5;

        background: var(--od-bg);
        min-height: 75vh;
        padding: 35px 0 65px;
        color: var(--od-text);
    }

    .order-details-page .container {
        max-width: 1180px;
    }

    /* HEADER */

    .od-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        flex-wrap: wrap;
        margin-bottom: 28px;
    }

    .od-header-left {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .od-header-icon {
        width: 58px;
        height: 58px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 17px;
        background: linear-gradient(135deg, #eee8ff, #ded3ff);
        color: var(--od-primary);
        font-size: 25px;
        flex-shrink: 0;
    }

    .od-header h2 {
        font-size: 27px;
        font-weight: 800;
        letter-spacing: -.6px;
        margin: 0 0 5px;
    }

    .od-header p {
        color: var(--od-muted);
        font-size: 13px;
        margin: 0;
    }

    .od-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 16px;
        border-radius: 11px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        transition: all .2s ease;
    }

    .od-btn:hover {
        transform: translateY(-2px);
    }

    .od-btn-purple {
        background: var(--od-primary);
        border: 1px solid var(--od-primary);
        color: #fff;
    }

    .od-btn-purple:hover {
        background: var(--od-primary-dark);
        border-color: var(--od-primary-dark);
        color: #fff;
        box-shadow: 0 7px 18px rgba(112, 71, 235, .2);
    }

    .od-btn-light {
        background: #fff;
        border: 1px solid var(--od-border);
        color: #4b5063;
    }

    .od-btn-light:hover {
        color: var(--od-primary);
        border-color: #cfc2ff;
        background: #f7f4ff;
    }

    .od-btn-pay {
        background: #fff3d9;
        border: 1px solid #ffe5a7;
        color: #946000;
    }

    .od-btn-pay:hover {
        background: #ffe9b5;
        color: #805100;
    }

    .od-alert {
        border: 0;
        border-radius: 13px;
        padding: 15px 18px;
    }

    /* CARD */

    .od-card {
        background: #fff;
        border: 1px solid var(--od-border);
        border-radius: 17px;
        box-shadow: 0 5px 22px rgba(36, 38, 58, .035);
        overflow: hidden;
        margin-bottom: 22px;
    }

    .od-card-body {
        padding: 23px;
    }

    .od-card-title {
        display: flex;
        align-items: center;
        gap: 11px;
        font-size: 16px;
        font-weight: 800;
        margin: 0 0 23px;
    }

    .od-card-title-icon {
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        background: #f0ecff;
        color: var(--od-primary);
        font-size: 17px;
        flex-shrink: 0;
    }

    /* STATUS BADGE */

    .od-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border-radius: 8px;
        padding: 8px 12px;
        font-size: 11px;
        font-weight: 800;
    }

    .od-status-pending {
        background: #fff3d4;
        color: #936000;
    }

    .od-status-confirmed {
        background: #e8f0ff;
        color: #285db7;
    }

    .od-status-processing {
        background: #f0eaff;
        color: #7040cf;
    }

    .od-status-shipping {
        background: #e0f7fa;
        color: #087e8b;
    }

    .od-status-delivered,
    .od-status-paid {
        background: #e4f8eb;
        color: #19804b;
    }

    .od-status-cancelled,
    .od-status-failed {
        background: #ffebeb;
        color: #c62f39;
    }

    .od-status-unpaid {
        background: #fff3d4;
        color: #936000;
    }

    .od-status-refunded,
    .od-status-default {
        background: #f0f1f5;
        color: #606579;
    }

    /* ORDER TIMELINE */

    .od-timeline {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        position: relative;
        gap: 8px;
        margin: 8px 0 25px;
    }

    .od-timeline-step {
        text-align: center;
        position: relative;
        z-index: 1;
        min-width: 0;
    }

    .od-timeline-step:not(:last-child)::after {
        content: "";
        position: absolute;
        top: 19px;
        left: calc(50% + 23px);
        width: calc(100% - 34px);
        height: 3px;
        background: #e9eaf1;
        border-radius: 5px;
        z-index: -1;
    }

    .od-timeline-step.is-complete:not(:last-child)::after {
        background: #b9a5ff;
    }

    .od-step-icon {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 12px;
        border: 2px solid #e5e6ee;
        border-radius: 50%;
        background: #fff;
        color: #a3a6b5;
        font-size: 15px;
        transition: all .2s ease;
    }

    .od-timeline-step.is-complete .od-step-icon {
        color: #fff;
        border-color: var(--od-primary);
        background: var(--od-primary);
        box-shadow: 0 4px 12px rgba(112, 71, 235, .18);
    }

    .od-timeline-step.is-current .od-step-icon {
        color: var(--od-primary);
        border-color: var(--od-primary);
        background: #f0ecff;
        box-shadow: 0 0 0 4px rgba(112, 71, 235, .08);
    }

    .od-step-title {
        display: block;
        color: #34374b;
        font-size: 11px;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    .od-step-date {
        display: block;
        color: var(--od-muted);
        font-size: 10px;
        margin-top: 5px;
    }

    .od-current-status {
        text-align: center;
        padding-top: 18px;
        border-top: 1px dashed var(--od-border);
    }

    /* PAYMENT */

    .od-payment-method {
        color: var(--od-muted);
        font-size: 12px;
        margin: 7px 0 0;
    }

    .od-payment-notice {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 13px 14px;
        margin-top: 18px;
        border-radius: 11px;
        font-size: 12px;
        line-height: 1.7;
    }

    .od-payment-notice.warning {
        background: #fff8e8;
        color: #8f6200;
        border: 1px solid #ffebbd;
    }

    .od-payment-notice.success {
        background: #eaf9f0;
        color: #187747;
        border: 1px solid #d2f0de;
    }

    .od-payment-notice.danger {
        background: #fff0f0;
        color: #b52e35;
        border: 1px solid #ffd9d9;
    }

    /* PRODUCTS */

    .od-product {
        display: grid;
        grid-template-columns: 76px minmax(0, 1fr) auto;
        align-items: center;
        gap: 15px;
        padding: 17px 0;
        border-bottom: 1px solid #f0f1f6;
    }

    .od-product:first-of-type {
        padding-top: 0;
    }

    .od-product:last-child {
        border-bottom: 0;
        padding-bottom: 0;
    }

    .od-product-image {
        width: 76px;
        height: 76px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        border: 1px solid #eff0f5;
        border-radius: 13px;
        background: #f8f8fc;
    }

    .od-product-image img {
        width: 100%;
        height: 100%;
        padding: 5px;
        object-fit: contain;
    }

    .od-product-placeholder {
        color: #b8bbca;
        font-size: 23px;
    }

    .od-product-name {
        font-size: 13px;
        font-weight: 800;
        line-height: 1.5;
        overflow-wrap: anywhere;
        margin: 0 0 7px;
        color: #292c40;
    }

    .od-product-meta {
        color: var(--od-muted);
        font-size: 11px;
    }

    .od-product-unit {
        margin-top: 5px;
        color: var(--od-muted);
        font-size: 11px;
    }

    .od-product-subtotal {
        color: var(--od-primary);
        font-size: 14px;
        font-weight: 800;
        white-space: nowrap;
        text-align: right;
    }

    .od-product-subtotal small {
        display: block;
        color: var(--od-muted);
        font-size: 10px;
        font-weight: 500;
        margin-top: 4px;
    }

    .od-empty-items {
        padding: 35px 15px;
        text-align: center;
        color: var(--od-muted);
    }

    .od-empty-items i {
        display: block;
        font-size: 35px;
        margin-bottom: 12px;
    }

    /* DELIVERY */

    .od-info-row {
        display: grid;
        grid-template-columns: 35px minmax(0, 1fr);
        gap: 12px;
        margin-bottom: 20px;
    }

    .od-info-row:last-child {
        margin-bottom: 0;
    }

    .od-info-icon {
        width: 35px;
        height: 35px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: #f0ecff;
        color: var(--od-primary);
        font-size: 14px;
    }

    .od-info-label {
        display: block;
        color: var(--od-muted);
        font-size: 11px;
        margin-bottom: 5px;
    }

    .od-info-value {
        display: block;
        color: #34374b;
        font-size: 13px;
        font-weight: 700;
        line-height: 1.7;
        overflow-wrap: anywhere;
        white-space: pre-line;
    }

    /* SUMMARY */

    .od-summary-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 15px;
        margin-bottom: 15px;
        font-size: 13px;
    }

    .od-summary-label {
        color: #777c90;
    }

    .od-summary-value {
        color: #34374b;
        font-weight: 700;
        text-align: right;
    }

    .od-summary-discount {
        color: #16804a;
    }

    .od-summary-divider {
        border: 0;
        border-top: 1px dashed #dedfea;
        margin: 19px 0;
    }

    .od-summary-total {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }

    .od-summary-total-label {
        font-size: 15px;
        font-weight: 800;
    }

    .od-summary-total-value {
        color: var(--od-primary);
        font-size: 24px;
        font-weight: 850;
        letter-spacing: -.5px;
        white-space: nowrap;
    }

    /* TRACK ORDER */

    .od-track-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        width: 100%;
        padding: 13px;
        border-radius: 12px;
        background: #f0ecff;
        border: 1px solid #e2d9ff;
        color: var(--od-primary);
        text-decoration: none;
        font-size: 13px;
        font-weight: 800;
        transition: all .2s ease;
        margin-bottom: 22px;
    }

    .od-track-btn:hover {
        background: var(--od-primary);
        border-color: var(--od-primary);
        color: #fff;
        transform: translateY(-2px);
    }

    /* RESPONSIVE */

    @media (max-width: 767.98px) {
        .order-details-page {
            padding: 23px 0 45px;
        }

        .od-header {
            align-items: stretch;
        }

        .od-header h2 {
            font-size: 22px;
        }

        .od-header-icon {
            width: 48px;
            height: 48px;
            font-size: 21px;
        }

        .od-header > .od-btn {
            width: 100%;
        }

        .od-card-body {
            padding: 18px;
        }

        .od-card-title {
            font-size: 15px;
            margin-bottom: 20px;
        }

        .od-timeline {
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 24px 8px;
        }

        .od-timeline-step:not(:last-child)::after {
            left: calc(50% + 21px);
            width: calc(100% - 28px);
            top: 16px;
        }

        .od-step-title {
            font-size: 10px;
        }

        .od-step-date {
            font-size: 10px;
        }

        .od-step-icon {
            width: 35px;
            height: 35px;
            font-size: 13px;
        }

        .od-product {
            grid-template-columns: 62px minmax(0, 1fr);
            gap: 12px;
        }

        .od-product-image {
            width: 62px;
            height: 62px;
        }

        .od-product-subtotal {
            grid-column: 2;
            display: flex;
            justify-content: space-between;
            align-items: center;
            text-align: left;
            white-space: normal;
        }

        .od-product-subtotal small {
            margin-top: 0;
        }

        .od-summary-total-value {
            font-size: 21px;
        }
    }

    @media (max-width: 380px) {
        .od-header-left {
            gap: 10px;
        }

        .od-header h2 {
            font-size: 20px;
        }

        .od-card-body {
            padding: 15px;
        }

        .od-step-title {
            font-size: 9px;
        }

        .od-summary-row {
            font-size: 12px;
        }
    }
</style>

<div class="order-details-page">
    <div class="container">

        {{-- ALERTS --}}

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show od-alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show od-alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- HEADER --}}

        <div class="od-header">
            <div class="od-header-left">
                <div class="od-header-icon">
                    <i class="bi bi-receipt-cutoff"></i>
                </div>

                <div>
                    <h2>Order #{{ $order->id }}</h2>

                    <p>
                        <i class="bi bi-calendar3 me-1"></i>
                        Placed on
                        {{ $order->order_date
                            ? \Carbon\Carbon::parse($order->order_date)->format('d M Y, h:i A')
                            : ($order->created_at
                                ? $order->created_at->format('d M Y, h:i A')
                                : '-') }}
                    </p>
                </div>
            </div>

            <a href="{{ route('website.orders') }}" class="od-btn od-btn-light">
                <i class="bi bi-arrow-left"></i>
                Back to My Orders
            </a>
        </div>

        @php
            $orderStatus = strtolower($order->status ?? 'pending');
            $paymentStatus = strtolower($order->payment_status ?? 'unpaid');

            $orderStatusLabels = [
                'pending' => 'Pending',
                'processing' => 'Processing',
                'confirmed' => 'Confirmed',
                'shipping' => 'Shipping',
                'delivered' => 'Delivered',
                'cancelled' => 'Cancelled',
            ];

            $orderStatusIcons = [
                'pending' => 'bi-clock',
                'processing' => 'bi-gear',
                'confirmed' => 'bi-check-circle',
                'shipping' => 'bi-truck',
                'delivered' => 'bi-house-check',
                'cancelled' => 'bi-x-circle',
            ];

            $orderStatusClasses = [
                'pending' => 'od-status-pending',
                'processing' => 'od-status-processing',
                'confirmed' => 'od-status-confirmed',
                'shipping' => 'od-status-shipping',
                'delivered' => 'od-status-delivered',
                'cancelled' => 'od-status-cancelled',
            ];

            $paymentStatusLabels = [
                'paid' => 'Paid',
                'pending' => 'Pending',
                'unpaid' => 'Unpaid',
                'failed' => 'Failed',
                'refunded' => 'Refunded',
            ];

            $paymentStatusClasses = [
                'paid' => 'od-status-paid',
                'pending' => 'od-status-pending',
                'unpaid' => 'od-status-unpaid',
                'failed' => 'od-status-failed',
                'refunded' => 'od-status-refunded',
            ];

            $currentOrderLabel = $orderStatusLabels[$orderStatus] ?? ucfirst($orderStatus);
            $currentPaymentLabel = $paymentStatusLabels[$paymentStatus] ?? ucfirst($paymentStatus);

            $isCancelled = $orderStatus === 'cancelled';

            /*
             * Workflow:
             * pending -> processing -> confirmed -> shipping -> delivered
             *
             * cancelled is a terminal status, not a normal delivery step.
             */
            $orderSteps = [
                'pending' => [
                    'label' => 'Pending',
                    'icon' => 'bi-clock',
                ],
                'processing' => [
                    'label' => 'Processing',
                    'icon' => 'bi-gear',
                ],
                'confirmed' => [
                    'label' => 'Confirmed',
                    'icon' => 'bi-check-circle',
                ],
                'shipping' => [
                    'label' => 'Shipping',
                    'icon' => 'bi-truck',
                ],
                'delivered' => [
                    'label' => 'Delivered',
                    'icon' => 'bi-house-check',
                ],
            ];

            $orderStepKeys = array_keys($orderSteps);
            $currentStepIndex = array_search($orderStatus, $orderStepKeys, true);

            $orderSubtotal = (float) ($order->subtotal ?? 0);
            $orderDiscount = (float) ($order->discount ?? 0);
            $deliveryAmount = (float) ($order->delivery_amount ?? 0);

            $orderTotal = (float) (
                $order->total_amount
                ?? ($orderSubtotal - $orderDiscount + $deliveryAmount)
            );
        @endphp

        <div class="row g-4">

            {{-- LEFT COLUMN --}}

            <div class="col-lg-8">

                {{-- ORDER STATUS --}}

                <div class="od-card">
                    <div class="od-card-body">

                        <h5 class="od-card-title">
                            <span class="od-card-title-icon">
                                <i class="bi bi-box-seam"></i>
                            </span>
                            Order Status
                        </h5>

                        @if ($isCancelled)
                            <div class="od-payment-notice danger mb-4">
                                <i class="bi bi-x-circle-fill"></i>
                                <div>
                                    <strong>This order has been cancelled.</strong>
                                    <br>
                                    The normal delivery progress no longer applies.
                                </div>
                            </div>
                        @else

                            {{-- FIVE-STEP TIMELINE --}}

                            <div class="od-timeline">

                                @foreach ($orderSteps as $status => $step)

                                    @php
                                        $stepIndex = array_search($status, $orderStepKeys, true);

                                        $isComplete = $currentStepIndex !== false
                                            && $stepIndex < $currentStepIndex;

                                        $isCurrent = $status === $orderStatus;
                                    @endphp

                                    <div class="od-timeline-step
                                        {{ $isComplete ? 'is-complete' : '' }}
                                        {{ $isCurrent ? 'is-current' : '' }}">

                                        <div class="od-step-icon">
                                            <i class="bi {{ $step['icon'] }}"></i>
                                        </div>

                                        <span class="od-step-title">
                                            {{ $step['label'] }}
                                        </span>

                                        <span class="od-step-date">
                                            @if ($isComplete)
                                                Completed
                                            @elseif ($isCurrent)
                                                Current
                                            @else
                                                Waiting
                                            @endif
                                        </span>

                                    </div>

                                @endforeach

                            </div>
                        @endif

                        {{-- CURRENT STATUS --}}

                        <div class="od-current-status">
                            <span class="text-muted small me-2">
                                Current status:
                            </span>

                            <span class="od-badge
                                {{ $orderStatusClasses[$orderStatus] ?? 'od-status-default' }}">

                                <i class="bi {{ $orderStatusIcons[$orderStatus] ?? 'bi-info-circle' }}"></i>

                                {{ $currentOrderLabel }}
                            </span>
                        </div>

                    </div>
                </div>

                {{-- PAYMENT INFORMATION --}}

                <div class="od-card">
                    <div class="od-card-body">

                        <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap">
                            <div>
                                <h5 class="od-card-title mb-0">
                                    <span class="od-card-title-icon">
                                        <i class="bi bi-credit-card"></i>
                                    </span>
                                    Payment Information
                                </h5>

                                <p class="od-payment-method ms-1">
                                    Method:
                                    {{ strtoupper(str_replace('_', ' ', $order->payment_method ?? 'N/A')) }}
                                </p>
                            </div>

                            <span class="od-badge
                                {{ $paymentStatusClasses[$paymentStatus] ?? 'od-status-default' }}">

                                <i class="bi
                                    {{ $paymentStatus === 'paid'
                                        ? 'bi-check-circle-fill'
                                        : ($paymentStatus === 'failed'
                                            ? 'bi-x-circle-fill'
                                            : 'bi-clock') }}">
                                </i>

                                {{ $currentPaymentLabel }}
                            </span>
                        </div>

                        @if ($paymentStatus === 'paid')

                            <div class="od-payment-notice success">
                                <i class="bi bi-shield-check"></i>
                                <div>
                                    <strong>Payment received successfully.</strong>
                                    <br>
                                    Your payment has been recorded.
                                </div>
                            </div>

                        @elseif ($paymentStatus === 'failed')

                            <div class="od-payment-notice danger">
                                <i class="bi bi-exclamation-circle"></i>
                                <div>
                                    <strong>Payment failed.</strong>
                                    <br>
                                    Please check your payment status before trying again.
                                </div>
                            </div>

                        @elseif (!$isCancelled && $paymentStatus !== 'refunded')

                            <div class="od-payment-notice warning">
                                <i class="bi bi-info-circle"></i>
                                <div>
                                    <strong>Payment is not complete.</strong>
                                    <br>
                                    Complete your payment to proceed with this order.
                                </div>
                            </div>

                        @endif

                        {{-- PAY NOW --}}

                        @if (!in_array($paymentStatus, ['paid', 'refunded']) && !$isCancelled)

                            <div class="mt-3">
                                <a href="{{ route('orders.payment.show', $order->id) }}"
                                   class="od-btn od-btn-pay">

                                    <i class="bi bi-qr-code"></i>
                                    Pay Now

                                </a>
                            </div>

                        @endif

                    </div>
                </div>

                {{-- ORDER ITEMS --}}

                <div class="od-card">
                    <div class="od-card-body">

                        <h5 class="od-card-title">
                            <span class="od-card-title-icon">
                                <i class="bi bi-cart3"></i>
                            </span>

                            Order Items

                            <span class="text-muted fw-normal small">
                                ({{ $order->items->count() }})
                            </span>
                        </h5>

                        @forelse ($order->items as $item)

                            @php
                                $image = $item->product->image ?? null;

                                if ($image) {
                                    if (
                                        str_starts_with($image, 'http://')
                                        || str_starts_with($image, 'https://')
                                    ) {
                                        $imageUrl = $image;
                                    } else {
                                        $imageUrl = asset('products/' . ltrim($image, '/'));
                                    }
                                } else {
                                    $imageUrl = null;
                                }

                                $quantity = (int) ($item->quantity ?? 0);
                                $unitPrice = (float) ($item->price ?? 0);

                                $itemSubtotal = $item->subtotal !== null
                                    ? (float) $item->subtotal
                                    : $unitPrice * $quantity;
                            @endphp

                            <div class="od-product">

                                {{-- IMAGE --}}

                                <div class="od-product-image">

                                    @if ($imageUrl)

                                        <img
                                            src="{{ $imageUrl }}"
                                            alt="{{ $item->product->name ?? 'Product' }}"
                                            loading="lazy"
                                            onerror="this.onerror=null;this.style.display='none';this.nextElementSibling.style.display='flex';">

                                        <i class="bi bi-image od-product-placeholder"
                                           style="display:none;"></i>

                                    @else

                                        <i class="bi bi-image od-product-placeholder"></i>

                                    @endif

                                </div>

                                {{-- PRODUCT NAME --}}

                                <div>

                                    <h6 class="od-product-name">
                                        {{ $item->product->name ?? 'Product deleted' }}
                                    </h6>

                                    <div class="od-product-meta">
                                        <i class="bi bi-box me-1"></i>
                                        Quantity: {{ $quantity }}
                                    </div>

                                    <div class="od-product-unit">
                                        Unit price: ${{ number_format($unitPrice, 2) }}
                                    </div>

                                </div>

                                {{-- SUBTOTAL --}}

                                <div class="od-product-subtotal">

                                    ${{ number_format($itemSubtotal, 2) }}

                                    <small>Subtotal</small>

                                </div>

                            </div>

                        @empty

                            <div class="od-empty-items">
                                <i class="bi bi-cart-x"></i>
                                <strong>No items found.</strong>

                                <div class="small mt-2">
                                    There are no products associated with this order.
                                </div>
                            </div>

                        @endforelse

                    </div>
                </div>

            </div>

            {{-- RIGHT COLUMN --}}

            <div class="col-lg-4">

                {{-- DELIVERY INFORMATION --}}

                <div class="od-card">
                    <div class="od-card-body">

                        <h5 class="od-card-title">
                            <span class="od-card-title-icon">
                                <i class="bi bi-truck"></i>
                            </span>
                            Delivery Information
                        </h5>

                        <div class="od-info-row">

                            <div class="od-info-icon">
                                <i class="bi bi-telephone"></i>
                            </div>

                            <div>
                                <span class="od-info-label">Phone Number</span>

                                <span class="od-info-value">
                                    {{ $order->phone ?: 'Not provided' }}
                                </span>
                            </div>

                        </div>

                        <div class="od-info-row">

                            <div class="od-info-icon">
                                <i class="bi bi-geo-alt"></i>
                            </div>

                            <div>
                                <span class="od-info-label">City</span>

                                <span class="od-info-value">
                                    {{ $order->city
                                        ? ucwords(str_replace('_', ' ', $order->city))
                                        : 'Not provided' }}
                                </span>
                            </div>

                        </div>

                        <div class="od-info-row">

                            <div class="od-info-icon">
                                <i class="bi bi-house-door"></i>
                            </div>

                            <div>
                                <span class="od-info-label">Delivery Address</span>

                                <span class="od-info-value">
                                    {{ $order->address ?: 'Not provided' }}
                                </span>
                            </div>

                        </div>

                        @if ($order->note)

                            <div class="od-info-row">

                                <div class="od-info-icon">
                                    <i class="bi bi-chat-left-text"></i>
                                </div>

                                <div>
                                    <span class="od-info-label">Order Note</span>

                                    <span class="od-info-value">
                                        {{ $order->note }}
                                    </span>
                                </div>

                            </div>

                        @endif

                    </div>
                </div>

                {{-- ORDER SUMMARY --}}

                <div class="od-card">
                    <div class="od-card-body">

                        <h5 class="od-card-title">
                            <span class="od-card-title-icon">
                                <i class="bi bi-receipt"></i>
                            </span>
                            Order Summary
                        </h5>

                        <div class="od-summary-row">

                            <span class="od-summary-label">
                                Subtotal
                            </span>

                            <span class="od-summary-value">
                                ${{ number_format($orderSubtotal, 2) }}
                            </span>

                        </div>

                        <div class="od-summary-row">

                            <span class="od-summary-label">
                                Discount
                            </span>

                            <span class="od-summary-value od-summary-discount">
                                - ${{ number_format($orderDiscount, 2) }}
                            </span>

                        </div>

                        <div class="od-summary-row">

                            <span class="od-summary-label">
                                Delivery Fee
                            </span>

                            <span class="od-summary-value">
                                ${{ number_format($deliveryAmount, 2) }}
                            </span>

                        </div>

                        <hr class="od-summary-divider">

                        <div class="od-summary-total">

                            <span class="od-summary-total-label">
                                Total
                            </span>

                            <span class="od-summary-total-value">
                                ${{ number_format($orderTotal, 2) }}
                            </span>

                        </div>

                    </div>
                </div>

                {{-- TRACK ORDER --}}

                <a href="{{ route('website.order-tracking', $order->id) }}"
                   class="od-track-btn">

                    <i class="bi bi-geo-alt"></i>
                    Track Your Order
                    <i class="bi bi-arrow-right ms-auto"></i>

                </a>

            </div>

        </div>

    </div>
</div>

@endsection
