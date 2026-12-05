@extends('layouts.app')

@section('title', 'My Wishlist - ComputerPro')

@section('css')

<style>

    /* =========================================================
       WISHLIST PAGE
    ========================================================= */

    .wishlist-page {

        background: #f8fafc;

        min-height: calc(100vh - 150px);

        padding: 45px 0 70px;

    }


    /* =========================================================
       HEADER
    ========================================================= */

    .wishlist-header {

        display: flex;

        align-items: center;

        justify-content: space-between;

        margin-bottom: 30px;

        gap: 20px;

    }


    .wishlist-title-area h1 {

        margin: 0 0 6px;

        color: #0f172a;

        font-size: 30px;

        font-weight: 800;

    }


    .wishlist-title-area p {

        margin: 0;

        color: #64748b;

        font-size: 14px;

    }


    .wishlist-count {

        display: inline-flex;

        align-items: center;

        gap: 7px;

        padding: 8px 14px;

        background: #ffffff;

        border: 1px solid #e2e8f0;

        border-radius: 8px;

        color: #334155;

        font-size: 13px;

        font-weight: 700;

    }


    .wishlist-count i {

        color: #ef4444;

    }



    /* =========================================================
       PRODUCT GRID
    ========================================================= */

    .wishlist-grid {

        display: grid;

        grid-template-columns:
            repeat(4, 1fr);

        gap: 20px;

    }



    /* =========================================================
       PRODUCT CARD
    ========================================================= */

    .wishlist-card {

        position: relative;

        background: #ffffff;

        border: 1px solid #e2e8f0;

        border-radius: 12px;

        overflow: hidden;

        transition:
            transform .25s ease,
            box-shadow .25s ease;

    }


    .wishlist-card:hover {

        transform: translateY(-4px);

        box-shadow:
            0 10px 30px rgba(15, 23, 42, .10);

    }



    /* =========================================================
       IMAGE
    ========================================================= */

    .wishlist-image {

        position: relative;

        height: 220px;

        background: #f8fafc;

        overflow: hidden;

    }


    .wishlist-image img {

        width: 100%;

        height: 100%;

        object-fit: contain;

        padding: 15px;

        transition:
            transform .3s ease;

    }


    .wishlist-card:hover
    .wishlist-image img {

        transform: scale(1.05);

    }



    /* =========================================================
       REMOVE BUTTON
    ========================================================= */

    .wishlist-remove {

        position: absolute;

        top: 10px;

        right: 10px;

        width: 34px;

        height: 34px;

        border: none;

        border-radius: 50%;

        background: #ffffff;

        color: #ef4444;

        box-shadow:
            0 3px 12px rgba(0, 0, 0, .12);

        cursor: pointer;

        display: flex;

        align-items: center;

        justify-content: center;

        transition: .2s;

        z-index: 2;

    }


    .wishlist-remove:hover {

        background: #ef4444;

        color: #ffffff;

    }



    /* =========================================================
       PRODUCT INFO
    ========================================================= */

    .wishlist-info {

        padding: 17px;

    }


    .wishlist-product-name {

        display: block;

        color: #0f172a;

        text-decoration: none;

        font-size: 15px;

        font-weight: 700;

        line-height: 1.4;

        margin-bottom: 8px;

        min-height: 42px;

    }


    .wishlist-product-name:hover {

        color: #2563eb;

    }


    .wishlist-price {

        color: #2563eb;

        font-size: 18px;

        font-weight: 800;

        margin-bottom: 13px;

    }



    /* =========================================================
       ADD TO CART
    ========================================================= */

    .wishlist-cart-btn {

        width: 100%;

        border: none;

        border-radius: 7px;

        padding: 10px 12px;

        background: #2563eb;

        color: #ffffff;

        font-size: 13px;

        font-weight: 700;

        cursor: pointer;

        display: flex;

        align-items: center;

        justify-content: center;

        gap: 7px;

        transition: .2s;

    }


    .wishlist-cart-btn:hover {

        background: #1d4ed8;

    }


    .wishlist-cart-btn:disabled {

        opacity: .6;

        cursor: not-allowed;

    }



    /* =========================================================
       EMPTY WISHLIST
    ========================================================= */

    .wishlist-empty {

        background: #ffffff;

        border: 1px solid #e2e8f0;

        border-radius: 14px;

        text-align: center;

        padding: 80px 20px;

    }


    .wishlist-empty-icon {

        width: 90px;

        height: 90px;

        margin:
            0 auto 20px;

        border-radius: 50%;

        background: #fff1f2;

        color: #ef4444;

        display: flex;

        align-items: center;

        justify-content: center;

        font-size: 36px;

    }


    .wishlist-empty h3 {

        margin: 0 0 8px;

        color: #0f172a;

        font-size: 22px;

        font-weight: 800;

    }


    .wishlist-empty p {

        margin: 0 auto 22px;

        color: #64748b;

        font-size: 14px;

        max-width: 450px;

    }


    .wishlist-shop-btn {

        display: inline-flex;

        align-items: center;

        justify-content: center;

        gap: 8px;

        padding: 11px 20px;

        background: #2563eb;

        color: #ffffff;

        border-radius: 7px;

        text-decoration: none;

        font-size: 13px;

        font-weight: 700;

        transition: .2s;

    }


    .wishlist-shop-btn:hover {

        background: #1d4ed8;

        color: #ffffff;

    }



    /* =========================================================
       TOAST
    ========================================================= */

    .wishlist-toast {

        position: fixed;

        right: 25px;

        bottom: 25px;

        z-index: 10000;

        min-width: 280px;

        max-width: 380px;

        padding: 13px 16px;

        border-radius: 8px;

        background: #0f172a;

        color: #ffffff;

        box-shadow:
            0 8px 30px rgba(0, 0, 0, .20);

        display: none;

        align-items: center;

        gap: 10px;

        font-size: 13px;

        font-weight: 600;

    }


    .wishlist-toast.show {

        display: flex;

        animation:
            wishlistToastIn .25s ease;

    }


    .wishlist-toast i {

        color: #4ade80;

    }


    @keyframes wishlistToastIn {

        from {

            opacity: 0;

            transform:
                translateY(10px);

        }

        to {

            opacity: 1;

            transform:
                translateY(0);

        }

    }



    /* =========================================================
       RESPONSIVE
    ========================================================= */

    @media (max-width: 1200px) {

        .wishlist-grid {

            grid-template-columns:
                repeat(3, 1fr);

        }

    }


    @media (max-width: 768px) {

        .wishlist-page {

            padding:
                30px 0 50px;

        }

        .wishlist-header {

            align-items: flex-start;

            flex-direction: column;

            margin-bottom: 22px;

        }

        .wishlist-title-area h1 {

            font-size: 25px;

        }

        .wishlist-grid {

            grid-template-columns:
                repeat(2, 1fr);

            gap: 14px;

        }

        .wishlist-image {

            height: 180px;

        }

    }


    @media (max-width: 500px) {

        .wishlist-grid {

            grid-template-columns:
                1fr;

        }

        .wishlist-image {

            height: 230px;

        }

        .wishlist-toast {

            right: 15px;

            left: 15px;

            bottom: 15px;

            min-width: auto;

        }

    }

</style>

@endsection


@section('content')

@php

    $wishlist =
        session('wishlist', []);

    if (!is_array($wishlist)) {

        $wishlist = [];

    }

@endphp


<div class="wishlist-page">

    <div class="container">


        {{-- ================================================= --}}
        {{-- HEADER --}}
        {{-- ================================================= --}}

        <div class="wishlist-header">

            <div class="wishlist-title-area">

                <h1>

                    ❤️ My Wishlist

                </h1>

                <p>

                    Products you saved for later.

                </p>

            </div>


            <div class="wishlist-count">

                <i class="fa-solid fa-heart"></i>

                <span>

                    {{ count($wishlist) }}

                    {{ count($wishlist) == 1 ? 'Product' : 'Products' }}

                </span>

            </div>

        </div>



        {{-- ================================================= --}}
        {{-- WISHLIST --}}
        {{-- ================================================= --}}

        @if(count($wishlist) > 0)


            <div
                class="wishlist-grid"
                id="wishlistGrid"
            >


                @foreach($wishlist as $item)

                    @php

                        $productId =
                            $item['id'] ?? 0;

                        $productName =
                            $item['name']
                            ?? 'Unknown Product';

                        $productPrice =
                            (float)
                            ($item['price'] ?? 0);

                        $productImage =
                            $item['image'] ?? null;

                    @endphp


                    <div
                        class="wishlist-card"
                        id="wishlist-item-{{ $productId }}"
                    >


                        {{-- ================================= --}}
                        {{-- IMAGE --}}
                        {{-- ================================= --}}

                        <div class="wishlist-image">


                            @if(!empty($productImage))

                                <a
                                    href="{{ route(
                                        'website.product-detail',
                                        $productId
                                    ) }}"
                                >

                                    <img
                                        src="{{ asset(
                                            'products/' .
                                            $productImage
                                        ) }}"
                                        alt="{{ $productName }}"
                                    >

                                </a>

                            @else

                                <a
                                    href="{{ route(
                                        'website.product-detail',
                                        $productId
                                    ) }}"
                                >

                                    <div
                                        style="
                                            width:100%;
                                            height:100%;
                                            display:flex;
                                            align-items:center;
                                            justify-content:center;
                                            color:#94a3b8;
                                            font-size:45px;
                                        "
                                    >

                                        <i
                                            class="fa-solid fa-laptop"
                                        ></i>

                                    </div>

                                </a>

                            @endif



                            {{-- REMOVE --}}
                            <button
                                type="button"
                                class="wishlist-remove"
                                onclick="removeWishlist({{ $productId }})"
                                title="Remove from Wishlist"
                            >

                                <i
                                    class="fa-solid fa-heart"
                                ></i>

                            </button>

                        </div>



                        {{-- ================================= --}}
                        {{-- INFO --}}
                        {{-- ================================= --}}

                        <div class="wishlist-info">


                            <a
                                href="{{ route(
                                    'website.product-detail',
                                    $productId
                                ) }}"
                                class="wishlist-product-name"
                            >

                                {{ $productName }}

                            </a>


                            <div class="wishlist-price">

                                ${{ number_format(
                                    $productPrice,
                                    2
                                ) }}

                            </div>



                            {{-- ================================= --}}
                            {{-- ADD TO CART --}}
                            {{-- ================================= --}}

                            <button
                                type="button"
                                class="wishlist-cart-btn"
                                onclick="addWishlistToCart(
                                    {{ $productId }}
                                )"
                            >

                                <i
                                    class="fa-solid fa-cart-shopping"
                                ></i>

                                Add to Cart

                            </button>

                        </div>

                    </div>

                @endforeach

            </div>


        @else


            {{-- ================================================= --}}
            {{-- EMPTY --}}
            {{-- ================================================= --}}

            <div class="wishlist-empty">

                <div class="wishlist-empty-icon">

                    <i
                        class="fa-regular fa-heart"
                    ></i>

                </div>


                <h3>

                    Your Wishlist is Empty

                </h3>


                <p>

                    You haven't saved any products yet.
                    Browse our products and add your
                    favorite items to your wishlist.

                </p>


                <a
                    href="{{ route('website.products.index2') }}"
                    class="wishlist-shop-btn"
                >

                    <i
                        class="fa-solid fa-store"
                    ></i>

                    Browse Products

                </a>

            </div>


        @endif

    </div>

</div>



{{-- ========================================================= --}}
{{-- TOAST --}}
{{-- ========================================================= --}}

<div
    class="wishlist-toast"
    id="wishlistToast"
>

    <i
        class="fa-solid fa-circle-check"
    ></i>

    <span id="wishlistToastMessage">
        Success
    </span>

</div>


@endsection



@section('js')

<script>

    /* =========================================================
       TOAST
    ========================================================= */

    function showWishlistToast(message) {

        const toast =
            document.getElementById(
                'wishlistToast'
            );

        const messageElement =
            document.getElementById(
                'wishlistToastMessage'
            );


        if (!toast || !messageElement) {

            return;

        }


        messageElement.innerText =
            message;


        toast.classList.add('show');


        setTimeout(function() {

            toast.classList.remove('show');

        }, 2500);

    }



    /* =========================================================
       REMOVE WISHLIST
    ========================================================= */

    function removeWishlist(productId) {

        const card =
            document.getElementById(
                'wishlist-item-' + productId
            );


        const button =
            card
                ? card.querySelector(
                    '.wishlist-remove'
                )
                : null;


        if (button) {

            button.disabled = true;

        }


        fetch(
            "{{ url('/wishlist/toggle') }}/" +
            productId,
            {

                method: "POST",

                headers: {

                    "Content-Type":
                        "application/json",

                    "X-CSRF-TOKEN":
                        "{{ csrf_token() }}",

                    "Accept":
                        "application/json"

                }

            }

        )

        .then(response => {

            if (!response.ok) {

                throw new Error(
                    'Request failed'
                );

            }

            return response.json();

        })

        .then(data => {

            if (!data.success) {

                alert(
                    data.message ||
                    'Unable to remove wishlist item.'
                );

                return;

            }


            /*
            -----------------------------------------------------
            Remove card
            -----------------------------------------------------
            */

            if (card) {

                card.remove();

            }


            /*
            -----------------------------------------------------
            Update navbar wishlist badge
            -----------------------------------------------------
            */

            const wishlistBadge =
                document.querySelector(
                    '.wishlist-badge'
                );


            if (
                wishlistBadge &&
                data.wishlistCount !== undefined
            ) {

                wishlistBadge.innerText =
                    data.wishlistCount;

            }


            showWishlistToast(
                data.message ||
                'Product removed from wishlist.'
            );


            /*
            -----------------------------------------------------
            Check if empty
            -----------------------------------------------------
            */

            if (
                data.wishlistCount === 0
            ) {

                setTimeout(function() {

                    location.reload();

                }, 400);

            }

        })

        .catch(error => {

            console.error(
                'Wishlist Error:',
                error
            );

            alert(
                'Something went wrong. Please try again.'
            );

        })

        .finally(function() {

            if (button) {

                button.disabled = false;

            }

        });

    }



    /* =========================================================
       ADD WISHLIST PRODUCT TO CART
    ========================================================= */

    function addWishlistToCart(productId) {

        const card =
            document.getElementById(
                'wishlist-item-' + productId
            );


        const button =
            card
                ? card.querySelector(
                    '.wishlist-cart-btn'
                )
                : null;


        if (button) {

            button.disabled = true;

            button.innerHTML =
                '<i class="fa-solid fa-spinner fa-spin"></i> Adding...';

        }


        fetch(
            "{{ url('/cart/add') }}/" +
            productId,
            {

                method: "POST",

                headers: {

                    "Content-Type":
                        "application/json",

                    "X-CSRF-TOKEN":
                        "{{ csrf_token() }}",

                    "Accept":
                        "application/json"

                },

                body: JSON.stringify({

                    quantity: 1

                })

            }

        )

        .then(response => {

            if (!response.ok) {

                throw new Error(
                    'Request failed'
                );

            }

            return response.json();

        })

        .then(data => {

            if (!data.success) {

                alert(
                    data.message ||
                    'Unable to add product to cart.'
                );

                return;

            }


            /*
            -----------------------------------------------------
            Update navbar cart badge
            -----------------------------------------------------
            */

            const cartBadge =
                document.querySelector(
                    '.cart-badge'
                );


            if (
                cartBadge &&
                data.cartCount !== undefined
            ) {

                cartBadge.innerText =
                    data.cartCount;

            }


            showWishlistToast(
                'Product added to cart.'
            );


            /*
            -----------------------------------------------------
            Open Cart Sidebar
            -----------------------------------------------------
            */

            if (
                typeof openCartSidebar ===
                'function'
            ) {

                openCartSidebar();

            }

        })

        .catch(error => {

            console.error(
                'Cart Error:',
                error
            );

            alert(
                'Something went wrong. Please try again.'
            );

        })

        .finally(function() {

            if (button) {

                button.disabled = false;

                button.innerHTML =
                    '<i class="fa-solid fa-cart-shopping"></i> Add to Cart';

            }

        });

    }

</script>

@endsection