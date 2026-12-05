@php

    $cart = session('cart', []);

    if (!is_array($cart)) {
        $cart = [];
    }


    $cartTotal =
        collect($cart)->sum(function ($item) {

            return
                ((float)
                    ($item['price'] ?? 0))
                *
                ((int)
                    ($item['quantity'] ?? 1));

        });


    $cartCount =
        collect($cart)->sum(function ($item) {

            return (int)
                ($item['quantity'] ?? 0);

        });

@endphp


@if(count($cart) > 0)

    {{-- ITEMS COUNT --}}

    <div class="sidebar-items-count">

        <span>
            Items
        </span>


        <strong id="sidebar-cart-count">

            {{ $cartCount }}

        </strong>

    </div>


    {{-- TOTAL --}}

    <div class="sidebar-total">

        <span>
            Total
        </span>


        <strong id="sidebar-cart-total">

            ${{ number_format($cartTotal, 2) }}

        </strong>

    </div>


    {{-- VIEW CART --}}

    <a
        href="{{ route('website.cart') }}"
        class="view-cart-btn"
    >

        <i class="fa-solid fa-cart-shopping"></i>

        View Cart

    </a>


    {{-- CHECKOUT --}}

    @auth

        <a
            href="{{ route('website.checkout') }}"
            class="sidebar-checkout-btn"
        >

            <i class="fa-solid fa-credit-card"></i>

            Checkout

        </a>

    @else

        <a
            href="{{ route('login') }}"
            class="sidebar-checkout-btn"
        >

            <i class="fa-solid fa-right-to-bracket"></i>

            Login to Checkout

        </a>

    @endauth

@endif