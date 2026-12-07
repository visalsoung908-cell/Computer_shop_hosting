@php

    $cart = session('cart', []);

    if (!is_array($cart)) {
        $cart = [];
    }

@endphp


@if(count($cart) > 0)

    @foreach($cart as $item)

        @php

            $productId =
                $item['id'] ?? 0;

            $quantity =
                (int) ($item['quantity'] ?? 1);

            $price =
                (float) ($item['price'] ?? 0);

            $subtotal =
                $price * $quantity;

        @endphp


        <div
            class="sidebar-cart-item"
            id="sidebar-cart-item-{{ $productId }}"
        >

            {{-- IMAGE --}}
            <div class="sidebar-cart-image">

                @if(!empty($item['image']))

                     <img src="{{ asset('storage/products/' . $item['image']) }}"
                                                    alt="{{ $item['name'] ?? 'Product' }}"
                                                    onerror="this.style.display='none';">

                @else

                    <i class="fa-solid fa-laptop"></i>

                @endif

            </div>


            {{-- PRODUCT INFO --}}
            <div class="sidebar-cart-info">

                <div class="sidebar-cart-name">

                    {{ $item['name'] ?? 'Unknown Product' }}

                </div>


                <div class="sidebar-cart-price">

                    ${{ number_format($price, 2) }}

                </div>


                {{-- QUANTITY --}}
                <div class="sidebar-quantity">

                    <button
                        type="button"
                        onclick="sidebarDecrease({{ $productId }})"
                        id="decrease-btn-{{ $productId }}"
                        @disabled($quantity <= 1)
                    >

                        <i class="fa-solid fa-minus"></i>

                    </button>


                    <span
                        id="sidebar-quantity-{{ $productId }}"
                    >

                        {{ $quantity }}

                    </span>


                    <button
                        type="button"
                        onclick="sidebarIncrease({{ $productId }})"
                        id="increase-btn-{{ $productId }}"
                    >

                        <i class="fa-solid fa-plus"></i>

                    </button>

                </div>


                {{-- SUBTOTAL --}}
                <div
                    class="sidebar-item-subtotal"
                    id="sidebar-subtotal-{{ $productId }}"
                >

                    ${{ number_format($subtotal, 2) }}

                </div>

            </div>


            {{-- REMOVE --}}
            <button
                type="button"
                class="sidebar-remove"
                onclick="sidebarRemove({{ $productId }})"
                title="Remove"
            >

                <i class="fa-solid fa-trash"></i>

            </button>

        </div>

    @endforeach


@else

    {{-- EMPTY CART --}}

    <div class="sidebar-empty">

        <div class="sidebar-empty-icon">

            <i class="fa-solid fa-cart-shopping"></i>

        </div>


        <h5>
            Your Cart is Empty
        </h5>


        <p>
            You haven't added any products yet.
        </p>


        <a
            href="{{ route('website.home') }}"
            class="sidebar-shop-btn"
            onclick="closeCartSidebar()"
        >

            <i class="fa-solid fa-store"></i>

            Continue Shopping

        </a>

    </div>

@endif