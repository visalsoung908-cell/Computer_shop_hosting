@extends('layouts.app')

@section('title', 'Products - ComputerPro')

@section('content')

    <style>
        /* =========================================================
       PRODUCT SECTION
    ========================================================= */

        .product-section {
            padding: 60px 0;
            background: #ffffff;
            overflow: hidden;
        }

        .product-title {
            text-align: center;
            margin-bottom: 35px;

            opacity: 0;
            transform: translateY(50px);

            transition:
                opacity .8s ease,
                transform .8s ease;
        }

        .product-title.show {
            opacity: 1;
            transform: translateY(0);
        }

        .product-title .small-title {
            color: #2563eb;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 6px;
        }

        .product-title h2 {
            color: #0f172a;
            font-size: 30px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .product-title p {
            color: #64748b;
            font-size: 14px;
            margin: 0;
        }


        /* =========================================================
       PRODUCT ROW
    ========================================================= */

        .product-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }


        /* =========================================================
       PRODUCT LINK
    ========================================================= */

        .product-link {
            display: block;
            text-decoration: none;
            color: inherit;

            opacity: 0;
            transform: translateY(70px) scale(.95);

            transition:
                opacity .7s ease,
                transform .7s ease;
        }

        .product-link.show {
            opacity: 1;
            transform: translateY(0) scale(1);
        }


        /* STAGGER */

        .product-link:nth-child(1) {
            transition-delay: .05s;
        }

        .product-link:nth-child(2) {
            transition-delay: .10s;
        }

        .product-link:nth-child(3) {
            transition-delay: .15s;
        }

        .product-link:nth-child(4) {
            transition-delay: .20s;
        }

        .product-link:nth-child(5) {
            transition-delay: .25s;
        }

        .product-link:nth-child(6) {
            transition-delay: .30s;
        }

        .product-link:nth-child(7) {
            transition-delay: .35s;
        }

        .product-link:nth-child(8) {
            transition-delay: .40s;
        }


        /* =========================================================
       PRODUCT CARD
    ========================================================= */

        .product-card {
            position: relative;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;

            transition:
                transform .3s ease,
                box-shadow .3s ease,
                border-color .3s ease;
        }

        .product-card:hover {
            transform: translateY(-7px);
            border-color: #2563eb;
            box-shadow: 0 12px 28px rgba(15, 23, 42, .12);
        }


        /* =========================================================
       WISHLIST HEART
    ========================================================= */

        .product-wishlist {
            position: absolute;
            top: 12px;
            right: 12px;

            width: 36px;
            height: 36px;

            border-radius: 50%;
            background: #ffffff;
            border: 1px solid #e2e8f0;

            display: flex;
            align-items: center;
            justify-content: center;

            color: #64748b;
            font-size: 15px;

            z-index: 5;
            cursor: pointer;

            transition:
                color .3s ease,
                background .3s ease,
                transform .3s ease;
        }

        .product-wishlist:hover {
            color: #ef4444;
            background: #fff1f2;
            transform: scale(1.08);
        }

        .product-wishlist.heart-animation {
            animation: heartPop .35s ease;
        }

        @keyframes heartPop {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.25);
            }

            100% {
                transform: scale(1);
            }
        }


        /* =========================================================
       PRODUCT IMAGE
    ========================================================= */

        .product-image-box {
            width: 100%;
            height: 210px;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .product-image {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 20px;
            transition: transform .4s ease;
        }

        .product-card:hover .product-image {
            transform: scale(1.07);
        }


        /* NO IMAGE */

        .product-no-image {
            width: 100%;
            height: 210px;
            background: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .product-no-image i {
            color: #cbd5e1;
            transition:
                transform .3s ease,
                color .3s ease;
        }

        .product-card:hover .product-no-image i {
            color: #2563eb;
            transform: scale(1.1);
        }


        /* =========================================================
       PRODUCT BODY
    ========================================================= */

        .product-body {
            padding: 16px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }


        /* PRODUCT NAME */

        .product-name {
            color: #0f172a;
            font-size: 16px;
            font-weight: 700;
            line-height: 1.4;
            margin: 0 0 6px;

            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;

            transition: color .3s ease;
        }

        .product-card:hover .product-name {
            color: #2563eb;
        }


        /* PRODUCT DESCRIPTION (NEW) */

        .product-description {
            color: #64748b;
            font-size: 12px;
            line-height: 1.5;
            margin: 0 0 8px;

            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }


        /* PRICE */

        .product-price {
            color: #2563eb;
            font-size: 18px;
            font-weight: 800;
            margin: 0;
        }


        /* STOCK */

        .product-stock {
            color: #64748b;
            font-size: 12px;
            margin-top: 6px;
        }


        /* =========================================================
       ADD TO CART BUTTON
    ========================================================= */

        .product-cart-btn {
            margin-top: 14px;
            width: 100%;
            min-height: 42px;

            display: inline-flex;
            align-items: center;
            justify-content: center;

            gap: 8px;

            padding: 10px 16px;

            border: 0;
            border-radius: 10px;

            background: linear-gradient(135deg, #2563eb, #4f46e5);

            color: #ffffff;
            font-size: 13px;
            font-weight: 700;

            cursor: pointer;

            box-shadow: 0 4px 12px rgba(37, 99, 235, .2);

            transition:
                background .25s ease,
                transform .25s ease,
                box-shadow .25s ease;
        }

        .product-cart-btn:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(37, 99, 235, .3);
        }

        .product-cart-btn:active:not(:disabled) {
            transform: translateY(0) scale(.97);
        }

        .product-cart-btn:disabled {
            opacity: .7;
            cursor: not-allowed;
        }

        .product-cart-btn i {
            font-size: 14px;
        }


        /* OUT OF STOCK */

        .product-cart-btn.out-of-stock {
            background: #cbd5e1;
            color: #475569;
            box-shadow: none;
            cursor: not-allowed;
        }

        .product-cart-btn.out-of-stock:hover {
            transform: none;
            box-shadow: none;
        }


        /* LOADING */

        .product-cart-btn.loading {
            pointer-events: none;
            opacity: .8;
        }

        .product-cart-btn.loading::before {
            content: '';
            width: 14px;
            height: 14px;
            border: 2px solid rgba(255, 255, 255, .4);
            border-top-color: #ffffff;
            border-radius: 50%;
            animation: cartSpin .7s linear infinite;
            margin-right: 6px;
        }

        @keyframes cartSpin {
            to {
                transform: rotate(360deg);
            }
        }


        /* SUCCESS */

        .product-cart-btn.success {
            background: linear-gradient(135deg, #059669, #16a34a);
            box-shadow: 0 8px 18px rgba(16, 185, 129, .3);
        }


        /* =========================================================
       CART TOAST
    ========================================================= */

        .cart-toast-wrapper {
            position: fixed;
            top: 90px;
            right: 25px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 12px;
            pointer-events: none;
        }

        .cart-toast {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 280px;
            max-width: 360px;
            padding: 14px 18px;

            background: #ffffff;
            border: 1px solid #d1fae5;
            border-left: 4px solid #10b981;
            border-radius: 12px;

            box-shadow: 0 12px 30px rgba(15, 23, 42, .12);

            animation:
                toastSlideIn .35s ease,
                toastFadeOut .35s ease 3s forwards;

            pointer-events: auto;
        }

        @keyframes toastSlideIn {
            from {
                opacity: 0;
                transform: translateX(60px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes toastFadeOut {
            to {
                opacity: 0;
                transform: translateX(60px);
            }
        }

        .cart-toast-icon {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border-radius: 50%;
            background: #d1fae5;
            color: #10b981;
            font-size: 16px;
        }

        .cart-toast-content {
            flex: 1;
            min-width: 0;
        }

        .cart-toast-title {
            color: #0f172a;
            font-size: 14px;
            font-weight: 800;
            margin: 0 0 2px;
        }

        .cart-toast-message {
            color: #64748b;
            font-size: 12px;
            margin: 0;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .cart-toast-desc {
            color: #94a3b8;
            font-size: 11px;
            margin: 2px 0 0;

            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }


        /* =========================================================
       EMPTY
    ========================================================= */

        .product-empty {
            grid-column: 1 / -1;
            text-align: center;
            padding: 60px 20px;
        }

        .product-empty i {
            color: #94a3b8;
            margin-bottom: 15px;
        }

        .product-empty h5 {
            color: #334155;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .product-empty p {
            color: #64748b;
            margin: 0;
        }


        /* =========================================================
       TABLET
    ========================================================= */

        @media (max-width: 992px) {

            .product-row {
                grid-template-columns: repeat(3, 1fr);
                gap: 16px;
            }

            .product-image-box,
            .product-no-image {
                height: 190px;
            }
        }


        /* =========================================================
       MOBILE
    ========================================================= */

        @media (max-width: 576px) {

            .product-section {
                padding: 45px 15px;
            }

            .product-title h2 {
                font-size: 26px;
            }

            .product-row {
                grid-template-columns: repeat(2, 1fr);
                gap: 12px;
            }

            .product-image-box,
            .product-no-image {
                height: 150px;
            }

            .product-body {
                padding: 12px;
            }

            .product-name {
                font-size: 14px;
            }

            .product-description {
                font-size: 11px;
            }

            .product-price {
                font-size: 16px;
            }

            .product-wishlist {
                width: 32px;
                height: 32px;
                top: 8px;
                right: 8px;
                font-size: 13px;
            }

            .product-cart-btn {
                font-size: 12px;
                min-height: 38px;
                padding: 8px 12px;
            }

            .cart-toast-wrapper {
                top: 80px;
                right: 12px;
                left: 12px;
            }

            .cart-toast {
                min-width: auto;
                max-width: 100%;
            }
        }


        /* =========================================================
       REDUCE MOTION
    ========================================================= */

        @media (prefers-reduced-motion: reduce) {

            .product-title,
            .product-link {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
            }

            .cart-toast {
                animation: none;
            }
        }
    </style>


    {{-- TOAST WRAPPER --}}

    <div class="cart-toast-wrapper" id="cartToastWrapper"></div>


    {{-- PRODUCT SECTION --}}

    <section class="product-section" id="products">

        <div class="container">

            {{-- TITLE --}}

            <div class="product-title">

                <div class="small-title">Our Products</div>

                <h2>All Products</h2>

                <p>Explore all of our latest computer products</p>

            </div>


            {{-- PRODUCT ROW --}}

            <div class="product-row">

                @forelse($products as $product)
                    <a href="{{ route('website.product-detail', $product->id) }}" class="product-link">

                        <div class="product-card">

                            {{-- WISHLIST --}}
                            <div class="product-wishlist"
                                onclick="event.preventDefault(); event.stopPropagation(); addWishlist({{ $product->id }}, this);">
                                <i class="fa-regular fa-heart"></i>
                            </div>


                            {{-- IMAGE --}}
                            {{-- IMAGE --}}
                            @if ($product->image)
                                <div class="product-image-box">
                                    <img src="{{ asset('storage/products/' . $product->image) }}" alt="{{ $product->name }}"
                                        class="product-image" loading="lazy">
                                </div>
                            @else
                                <div class="product-no-image">
                                    <i class="fa-solid fa-laptop fa-3x"></i>
                                </div>
                            @endif


                            {{-- BODY --}}
                            <div class="product-body">

                                <h5 class="product-name">
                                    {{ $product->name }}
                                </h5>


                                {{-- ⭐ DESCRIPTION (NEW) --}}
                                @if ($product->description)
                                    <p class="product-description">
                                        {{ \Illuminate\Support\Str::limit($product->description, 80) }}
                                    </p>
                                @endif


                                {{-- PRICE --}}
                                @if ($product->price !== null)
                                    <div class="product-price">
                                        ${{ number_format($product->price, 2) }}
                                    </div>
                                @else
                                    <div class="product-price">
                                        Price unavailable
                                    </div>
                                @endif


                                {{-- STOCK --}}
                                <div class="product-stock">
                                    @if ($product->stock > 0)
                                        <i class="fa-solid fa-check text-success"></i>
                                        In Stock
                                    @else
                                        <i class="fa-solid fa-xmark text-danger"></i>
                                        Out of Stock
                                    @endif
                                </div>


                                {{-- ADD TO CART --}}
                                @if ($product->stock > 0)
                                    <button type="button" class="product-cart-btn"
                                        onclick="event.preventDefault(); event.stopPropagation(); addToCart({{ $product->id }}, @json($product->name), @json($product->description), this);">

                                        <i class="fa-solid fa-cart-plus"></i>
                                        Add to Cart

                                    </button>
                                @else
                                    <button type="button" class="product-cart-btn out-of-stock" disabled>
                                        <i class="fa-solid fa-ban"></i>
                                        Out of Stock
                                    </button>
                                @endif

                            </div>

                        </div>

                    </a>

                @empty

                    <div class="product-empty">
                        <i class="fa-solid fa-box-open fa-3x"></i>
                        <h5>No Products Available</h5>
                        <p>There are currently no products available.</p>
                    </div>
                @endforelse

            </div>

        </div>

    </section>


    <script>
        /* =========================================================
       SCROLL ANIMATION
    ========================================================= */

        document.addEventListener('DOMContentLoaded', function() {

            const productTitle = document.querySelector('.product-title');
            const productItems = document.querySelectorAll('.product-link');

            const productObserver = new IntersectionObserver(
                function(entries) {
                    entries.forEach(function(entry) {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('show');
                        } else {
                            entry.target.classList.remove('show');
                        }
                    });
                }, {
                    threshold: 0.12
                }
            );

            if (productTitle) productObserver.observe(productTitle);

            productItems.forEach(function(item) {
                productObserver.observe(item);
            });

        });


        /* =========================================================
           SHOW CART TOAST (now with description)
        ========================================================= */

        function showCartToast(productName, productDescription) {

            const wrapper = document.getElementById('cartToastWrapper');
            if (!wrapper) return;

            const toast = document.createElement('div');
            toast.className = 'cart-toast';

            toast.innerHTML = `
        <div class="cart-toast-icon">
            <i class="fa-solid fa-check"></i>
        </div>
        <div class="cart-toast-content">
            <p class="cart-toast-title">Added to Cart</p>
            <p class="cart-toast-message">${productName}</p>
            ${productDescription
                ? `<p class="cart-toast-desc">${productDescription.substring(0, 60)}</p>`
                : ''}
        </div>
    `;

            wrapper.appendChild(toast);

            setTimeout(function() {
                if (toast.parentNode) {
                    toast.parentNode.removeChild(toast);
                }
            }, 3500);
        }


        /* =========================================================
           ADD TO CART (with description)
        ========================================================= */

        async function addToCart(productId, productName, productDescription, button) {

            if (button.disabled || button.classList.contains('loading')) {
                return;
            }

            const originalHTML = button.innerHTML;

            button.classList.add('loading');
            button.disabled = true;

            try {

                const response = await fetch(`/cart/add/${productId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        quantity: 1
                    })
                });

                const data = await response.json();

                /* SUCCESS */
                if (data.success) {

                    button.classList.remove('loading');
                    button.classList.add('success');
                    button.innerHTML = '<i class="fa-solid fa-check"></i> Added';

                    showCartToast(productName, productDescription);

                    if (typeof updateCartBadge === 'function') {
                        updateCartBadge(data.cartCount);
                    }

                    if (typeof refreshCartSidebar === 'function') {
                        refreshCartSidebar();
                    }

                    setTimeout(function() {
                        button.classList.remove('success');
                        button.innerHTML = originalHTML;
                        button.disabled = false;
                    }, 1500);
                }

                /* FAILED */
                else {
                    button.classList.remove('loading');
                    button.innerHTML = originalHTML;
                    button.disabled = false;
                    alert(data.message || 'Failed to add to cart.');
                }

            } catch (error) {

                console.error('Cart Error:', error);

                button.classList.remove('loading');
                button.innerHTML = originalHTML;
                button.disabled = false;

                alert('Something went wrong. Please try again.');
            }
        }


        /* =========================================================
           UPDATE CART BADGE
        ========================================================= */

        function updateCartBadge(count) {
            const badge = document.querySelector('.cart-badge');
            if (badge) {
                badge.innerText = count;
                badge.style.display = count > 0 ? 'inline-block' : 'none';
            }
        }


        /* =========================================================
           WISHLIST
        ========================================================= */

        async function addWishlist(productId, button) {

            try {

                const response = await fetch(`/wishlist/toggle/${productId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();

                if (data.success) {

                    const icon = button.querySelector('i');

                    if (data.added) {
                        icon.classList.remove('fa-regular');
                        icon.classList.add('fa-solid');
                        icon.style.color = '#ef4444';
                    } else {
                        icon.classList.remove('fa-solid');
                        icon.classList.add('fa-regular');
                        icon.style.color = '';
                    }

                    button.classList.remove('heart-animation');
                    void button.offsetWidth;
                    button.classList.add('heart-animation');

                    if (typeof updateWishlistBadge === 'function') {
                        updateWishlistBadge(data.wishlistCount);
                    }
                }

            } catch (error) {
                console.error('Wishlist Error:', error);
            }
        }


        /* =========================================================
           UPDATE WISHLIST BADGE
        ========================================================= */

        function updateWishlistBadge(count) {
            const badge = document.querySelector('.wishlist-badge');
            if (badge) badge.innerText = count;
        }
    </script>

@endsection
