@extends('layouts.app')


@section('title', 'Shopping Cart')


@section('content')

    {{-- ========================================================= --}}
    {{-- CART PAGE --}}
    {{-- ========================================================= --}}

    <div class="cart-page">

        <div class="container py-5">

            {{-- ================================================= --}}
            {{-- PAGE HEADER --}}
            {{-- ================================================= --}}

            <div class="cart-page-header mb-4">

                <div>

                    <div class="cart-small-title">
                        SHOPPING
                    </div>

                    <h2>
                        🛒 Shopping Cart
                    </h2>

                    <p>
                        Review your products before checkout.
                    </p>

                </div>

            </div>


            {{-- ================================================= --}}
            {{-- CART --}}
            {{-- ================================================= --}}

            @php

                /*
            |--------------------------------------------------------------------------
            | MAKE SURE CART IS ALWAYS ARRAY
            |--------------------------------------------------------------------------
            */

                $cart = $cart ?? [];

                if (!is_array($cart)) {
                    $cart = [];
                }

            @endphp


            @if (count($cart) > 0)

                <div class="row g-4">

                    {{-- ================================================= --}}
                    {{-- CART ITEMS --}}
                    {{-- ================================================= --}}

                    <div class="col-lg-8">

                        <div class="cart-items-card">

                            {{-- CARD HEADER --}}

                            <div class="cart-card-header">

                                <h5>
                                    Your Products
                                </h5>

                                <span>
                                    {{ collect($cart)->sum('quantity') }}
                                    Items
                                </span>

                            </div>


                            {{-- ================================================= --}}
                            {{-- ITEMS --}}
                            {{-- ================================================= --}}

                            <div class="cart-items">

                                @foreach ($cart as $id => $item)
                                    @php

                                        $quantity = (int) ($item['quantity'] ?? 1);

                                        $price = (float) ($item['price'] ?? 0);

                                        $subtotal = $price * $quantity;
                                    @endphp


                                    <div class="cart-item" id="cart-item-{{ $id }}">

                                        {{-- ================================= --}}
                                        {{-- IMAGE --}}
                                        {{-- ================================= --}}

                                        {{-- IMAGE --}}
                                        <div class="cart-item-image">

                                            @if (!empty($item['image']))
                                                <img src="{{ asset('storage/products/' . $item['image']) }}"
                                                    alt="{{ $item['name'] }}">
                                            @else
                                                <div class="cart-no-image">
                                                    <i class="fa-solid fa-laptop"></i>
                                                </div>
                                            @endif

                                        </div>


                                        {{-- ================================= --}}
                                        {{-- PRODUCT INFO --}}
                                        {{-- ================================= --}}

                                        <div class="cart-item-info">

                                            <h5>
                                                {{ $item['name'] }}
                                            </h5>

                                            <div class="cart-item-price">

                                                ${{ number_format($price, 2) }}

                                            </div>


                                            {{-- ================================= --}}
                                            {{-- QUANTITY --}}
                                            {{-- ================================= --}}

                                            <div class="cart-quantity">

                                                <button type="button"
                                                    onclick="decreaseCart({{ $id }}, {{ $quantity }})">

                                                    <i class="fa-solid fa-minus"></i>

                                                </button>


                                                <span id="quantity-{{ $id }}">
                                                    {{ $quantity }}
                                                </span>


                                                <button type="button"
                                                    onclick="increaseCart({{ $id }}, {{ $quantity }})">

                                                    <i class="fa-solid fa-plus"></i>

                                                </button>

                                            </div>

                                        </div>


                                        {{-- ================================= --}}
                                        {{-- SUBTOTAL --}}
                                        {{-- ================================= --}}

                                        <div class="cart-item-subtotal">

                                            <small>
                                                Subtotal
                                            </small>

                                            <strong>
                                                ${{ number_format($subtotal, 2) }}
                                            </strong>

                                        </div>


                                        {{-- ================================= --}}
                                        {{-- REMOVE --}}
                                        {{-- ================================= --}}

                                        <button type="button" class="cart-remove"
                                            onclick="removeCart({{ $id }})" title="Remove">

                                            <i class="fa-solid fa-trash"></i>

                                        </button>

                                    </div>
                                @endforeach

                            </div>

                        </div>

                    </div>


                    {{-- ================================================= --}}
                    {{-- ORDER SUMMARY --}}
                    {{-- ================================================= --}}

                    <div class="col-lg-4">

                        <div class="cart-summary">

                            <div class="cart-summary-header">

                                <h5>
                                    Order Summary
                                </h5>

                            </div>


                            {{-- ITEMS --}}

                            <div class="summary-row">

                                <span>
                                    Items
                                </span>

                                <strong>
                                    {{ collect($cart)->sum('quantity') }}
                                </strong>

                            </div>


                            {{-- SUBTOTAL --}}

                            <div class="summary-row">

                                <span>
                                    Subtotal
                                </span>

                                <strong>
                                    ${{ number_format($total, 2) }}
                                </strong>

                            </div>


                            {{-- SHIPPING --}}

                            <div class="summary-row">

                                <span>
                                    Shipping
                                </span>

                                <strong class="text-success">
                                    FREE
                                </strong>

                            </div>


                            <hr>


                            {{-- TOTAL --}}

                            <div class="summary-total">

                                <span>
                                    Total
                                </span>

                                <strong>
                                    ${{ number_format($total, 2) }}
                                </strong>

                            </div>


                            {{-- ================================= --}}
                            {{-- CHECKOUT --}}
                            {{-- ================================= --}}

                            @auth

                                <a href="{{ route('website.checkout') }}" class="checkout-btn">

                                    <i class="fa-solid fa-credit-card"></i>

                                    Proceed to Checkout

                                </a>
                            @else
                                <a href="{{ route('login') }}" class="checkout-btn">

                                    <i class="fa-solid fa-right-to-bracket"></i>

                                    Login to Checkout

                                </a>

                            @endauth


                            {{-- ================================= --}}
                            {{-- CONTINUE SHOPPING --}}
                            {{-- ================================= --}}

                            <a href="{{ route('website.products.index2') }}" class="continue-shopping">

                                <i class="fa-solid fa-arrow-left"></i>

                                Continue Shopping

                            </a>

                        </div>

                    </div>

                </div>
            @else
                {{-- ================================================= --}}
                {{-- EMPTY CART --}}
                {{-- ================================================= --}}

                <div class="empty-cart">

                    <div class="empty-cart-icon">

                        <i class="fa-solid fa-cart-shopping"></i>

                    </div>


                    <h3>
                        Your Cart is Empty
                    </h3>


                    <p>
                        You haven't added any products to your cart yet.
                    </p>


                    <a href="{{ route('website.products.index2') }}" class="empty-cart-btn">

                        <i class="fa-solid fa-store"></i>

                        Continue Shopping

                    </a>

                </div>

            @endif

        </div>

    </div>

@endsection


{{-- ========================================================= --}}
{{-- CSS --}}
{{-- ========================================================= --}}

@section('css')

    <style>
        /* =========================================================
           PAGE
        ========================================================= */

        .cart-page {

            background: #f8fafc;

            min-height: 70vh;

        }


        .cart-page-header {

            display: flex;

            justify-content: space-between;

            align-items: center;

        }


        .cart-small-title {

            color: #2563eb;

            font-size: 11px;

            font-weight: 800;

            letter-spacing: 1px;

            margin-bottom: 5px;

        }


        .cart-page-header h2 {

            color: #0f172a;

            font-size: 30px;

            font-weight: 800;

            margin-bottom: 5px;

        }


        .cart-page-header p {

            color: #64748b;

            margin: 0;

        }


        /* =========================================================
           CART ITEMS CARD
        ========================================================= */

        .cart-items-card {

            background: #ffffff;

            border-radius: 12px;

            border: 1px solid #e2e8f0;

            overflow: hidden;

        }


        .cart-card-header {

            padding: 18px 20px;

            border-bottom: 1px solid #e2e8f0;

            display: flex;

            justify-content: space-between;

            align-items: center;

        }


        .cart-card-header h5 {

            margin: 0;

            color: #0f172a;

            font-weight: 800;

        }


        .cart-card-header span {

            color: #64748b;

            font-size: 13px;

        }


        /* =========================================================
           CART ITEM
        ========================================================= */

        .cart-item {

            display: flex;

            align-items: center;

            gap: 18px;

            padding: 20px;

            border-bottom: 1px solid #e2e8f0;

        }


        .cart-item:last-child {

            border-bottom: none;

        }


        /* =========================================================
           IMAGE
        ========================================================= */

        .cart-item-image {

            width: 100px;

            height: 100px;

            flex-shrink: 0;

            background: #f8fafc;

            border-radius: 10px;

            overflow: hidden;

            display: flex;

            align-items: center;

            justify-content: center;

        }


        .cart-item-image img {

            width: 100%;

            height: 100%;

            object-fit: contain;

            padding: 8px;

        }


        .cart-no-image {

            color: #94a3b8;

            font-size: 30px;

        }


        /* =========================================================
           INFO
        ========================================================= */

        .cart-item-info {

            flex: 1;

            min-width: 0;

        }


        .cart-item-info h5 {

            color: #0f172a;

            font-size: 16px;

            font-weight: 700;

            margin-bottom: 7px;

        }


        .cart-item-price {

            color: #2563eb;

            font-size: 14px;

            font-weight: 800;

            margin-bottom: 12px;

        }


        /* =========================================================
           QUANTITY
        ========================================================= */

        .cart-quantity {

            display: flex;

            align-items: center;

            width: fit-content;

            border: 1px solid #cbd5e1;

            border-radius: 7px;

            overflow: hidden;

        }


        .cart-quantity button {

            width: 32px;

            height: 32px;

            border: none;

            background: #f8fafc;

            color: #334155;

            cursor: pointer;

            display: flex;

            align-items: center;

            justify-content: center;

        }


        .cart-quantity button:hover {

            background: #2563eb;

            color: #ffffff;

        }


        .cart-quantity span {

            width: 38px;

            text-align: center;

            font-weight: 700;

            color: #0f172a;

        }


        /* =========================================================
           SUBTOTAL
        ========================================================= */

        .cart-item-subtotal {

            text-align: right;

            min-width: 90px;

        }


        .cart-item-subtotal small {

            display: block;

            color: #94a3b8;

            font-size: 11px;

            margin-bottom: 4px;

        }


        .cart-item-subtotal strong {

            color: #0f172a;

            font-size: 16px;

        }


        /* =========================================================
           REMOVE
        ========================================================= */

        .cart-remove {

            width: 34px;

            height: 34px;

            border: none;

            border-radius: 7px;

            background: #fff1f2;

            color: #ef4444;

            cursor: pointer;

            flex-shrink: 0;

        }


        .cart-remove:hover {

            background: #ef4444;

            color: #ffffff;

        }


        /* =========================================================
           SUMMARY
        ========================================================= */

        .cart-summary {

            background: #ffffff;

            border: 1px solid #e2e8f0;

            border-radius: 12px;

            padding: 22px;

            position: sticky;

            top: 100px;

        }


        .cart-summary-header h5 {

            color: #0f172a;

            font-weight: 800;

            margin-bottom: 20px;

        }


        .summary-row {

            display: flex;

            justify-content: space-between;

            align-items: center;

            margin-bottom: 13px;

            color: #64748b;

            font-size: 14px;

        }


        .summary-row strong {

            color: #0f172a;

        }


        .summary-total {

            display: flex;

            justify-content: space-between;

            align-items: center;

            margin-bottom: 20px;

        }


        .summary-total span {

            color: #0f172a;

            font-size: 18px;

            font-weight: 800;

        }


        .summary-total strong {

            color: #2563eb;

            font-size: 24px;

            font-weight: 800;

        }


        /* =========================================================
           CHECKOUT BUTTON
        ========================================================= */

        .checkout-btn {

            width: 100%;

            padding: 13px;

            border-radius: 8px;

            background: #2563eb;

            color: #ffffff;

            text-decoration: none;

            display: flex;

            justify-content: center;

            align-items: center;

            gap: 8px;

            font-weight: 700;

            font-size: 14px;

            transition: .2s;

        }


        .checkout-btn:hover {

            background: #1d4ed8;

            color: #ffffff;

        }


        /* =========================================================
           CONTINUE
        ========================================================= */

        .continue-shopping {

            width: 100%;

            margin-top: 10px;

            padding: 11px;

            border-radius: 8px;

            background: #f1f5f9;

            color: #334155;

            text-decoration: none;

            display: flex;

            justify-content: center;

            align-items: center;

            gap: 7px;

            font-size: 14px;

            font-weight: 700;

        }


        .continue-shopping:hover {

            background: #e2e8f0;

            color: #0f172a;

        }


        /* =========================================================
           EMPTY CART
        ========================================================= */

        .empty-cart {

            background: #ffffff;

            border: 1px solid #e2e8f0;

            border-radius: 12px;

            text-align: center;

            padding: 80px 20px;

        }


        .empty-cart-icon {

            width: 90px;

            height: 90px;

            margin: 0 auto 20px;

            border-radius: 50%;

            background: #eff6ff;

            color: #2563eb;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 35px;

        }


        .empty-cart h3 {

            color: #0f172a;

            font-weight: 800;

        }


        .empty-cart p {

            color: #64748b;

            margin-bottom: 25px;

        }


        .empty-cart-btn {

            display: inline-flex;

            align-items: center;

            gap: 8px;

            padding: 11px 20px;

            background: #2563eb;

            color: #ffffff;

            text-decoration: none;

            border-radius: 8px;

            font-size: 14px;

            font-weight: 700;

        }


        .empty-cart-btn:hover {

            background: #1d4ed8;

            color: #ffffff;

        }


        /* =========================================================
           MOBILE
        ========================================================= */

        @media (max-width: 768px) {

            .cart-page-header h2 {

                font-size: 24px;

            }


            .cart-item {

                align-items: flex-start;

                flex-wrap: wrap;

                gap: 12px;

            }


            .cart-item-image {

                width: 80px;

                height: 80px;

            }


            .cart-item-info {

                width: calc(100% - 100px);

            }


            .cart-item-subtotal {

                text-align: left;

                margin-left: 92px;

            }


            .cart-remove {

                margin-left: auto;

            }


            .cart-summary {

                position: static;

            }

        }
    </style>

@endsection


{{-- ========================================================= --}}
{{-- JAVASCRIPT --}}
{{-- ========================================================= --}}

@section('js')

    <script>
        /*
        |--------------------------------------------------------------------------
        | INCREASE
        |--------------------------------------------------------------------------
        */

        function increaseCart(
            productId,
            currentQuantity
        ) {

            const quantity =
                currentQuantity + 1;

            updateCart(
                productId,
                quantity
            );
        }


        /*
        |--------------------------------------------------------------------------
        | DECREASE
        |--------------------------------------------------------------------------
        */

        function decreaseCart(
            productId,
            currentQuantity
        ) {

            if (currentQuantity <= 1) {
                return;
            }

            const quantity =
                currentQuantity - 1;

            updateCart(
                productId,
                quantity
            );
        }


        /*
        |--------------------------------------------------------------------------
        | UPDATE
        |--------------------------------------------------------------------------
        */

        async function updateCart(
            productId,
            quantity
        ) {

            try {

                const response =
                    await fetch(
                        `/cart/update/${productId}`, {

                            method: 'PUT',

                            headers: {

                                'Content-Type': 'application/json',

                                'X-CSRF-TOKEN': '{{ csrf_token() }}',

                                'Accept': 'application/json'

                            },

                            body: JSON.stringify({

                                quantity: quantity

                            })

                        }
                    );


                const data =
                    await response.json();


                if (data.success) {

                    location.reload();

                    return;
                }


                alert(
                    data.message ||
                    'Unable to update cart.'
                );

            } catch (error) {

                console.error(error);

                alert(
                    'Something went wrong.'
                );

            }

        }


        /*
        |--------------------------------------------------------------------------
        | REMOVE
        |--------------------------------------------------------------------------
        */

        async function removeCart(
            productId
        ) {

            const confirmed =
                confirm(
                    'Are you sure you want to remove this product?'
                );


            if (!confirmed) {
                return;
            }


            try {

                const response =
                    await fetch(
                        `/cart/remove/${productId}`, {

                            method: 'DELETE',

                            headers: {

                                'X-CSRF-TOKEN': '{{ csrf_token() }}',

                                'Accept': 'application/json'

                            }

                        }
                    );


                const data =
                    await response.json();


                if (data.success) {

                    location.reload();

                    return;
                }


                alert(
                    data.message ||
                    'Unable to remove product.'
                );

            } catch (error) {

                console.error(error);

                alert(
                    'Something went wrong.'
                );

            }

        }
    </script>

@endsection
