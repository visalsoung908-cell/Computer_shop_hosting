{{-- ========================================================= --}}
{{-- CART SIDEBAR --}}
{{-- ========================================================= --}}

<div class="cart-overlay" id="cartOverlay" onclick="closeCartSidebar()"></div>


<div class="cart-sidebar" id="cartSidebar">

    {{-- ===================================================== --}}
    {{-- HEADER --}}
    {{-- ===================================================== --}}

    <div class="cart-sidebar-header">

        <div>

            <div class="cart-sidebar-small">
                SHOPPING
            </div>

            <h4>
                🛒 Your Cart
            </h4>

        </div>


        <button type="button" class="cart-close-btn" onclick="closeCartSidebar()">

            <i class="fa-solid fa-xmark"></i>

        </button>

    </div>


    {{-- ===================================================== --}}
    {{-- CART BODY --}}
    {{-- ===================================================== --}}

    <div class="cart-sidebar-body" id="cartSidebarBody">

        @include('layouts.cart-content')

    </div>


    {{-- ===================================================== --}}
    {{-- CART FOOTER --}}
    {{-- ===================================================== --}}

    @php

        $currentCart = session('cart', []);

        if (!is_array($currentCart)) {
            $currentCart = [];
        }

    @endphp


    <div class="cart-sidebar-footer" id="cartSidebarFooter"
        style="{{ count($currentCart) > 0 ? '' : 'display:none;' }}">

        @include('layouts.cart-footer')

    </div>

</div>



{{-- ========================================================= --}}
{{-- CSS --}}
{{-- ========================================================= --}}

<style>
    .cart-overlay {

        position: fixed;

        inset: 0;

        background:
            rgba(15, 23, 42, 0.45);

        z-index: 9998;

        opacity: 0;

        visibility: hidden;

        transition:
            opacity .3s ease,
            visibility .3s ease;

    }


    .cart-overlay.active {

        opacity: 1;

        visibility: visible;

    }



    .cart-sidebar {

        position: fixed;

        top: 0;

        right: 0;

        width: 420px;

        max-width: 100%;

        height: 100vh;

        background: #ffffff;

        z-index: 9999;

        display: flex;

        flex-direction: column;

        box-shadow:
            -10px 0 35px rgba(0, 0, 0, .15);

        transform:
            translateX(100%);

        transition:
            transform .35s ease;

    }


    .cart-sidebar.active {

        transform:
            translateX(0);

    }



    .cart-sidebar-header {

        padding: 20px;

        border-bottom:
            1px solid #e2e8f0;

        display: flex;

        align-items: center;

        justify-content: space-between;

        flex-shrink: 0;

    }


    .cart-sidebar-small {

        color: #2563eb;

        font-size: 11px;

        font-weight: 800;

        letter-spacing: 1px;

        margin-bottom: 3px;

    }


    .cart-sidebar-header h4 {

        margin: 0;

        color: #0f172a;

        font-size: 21px;

        font-weight: 800;

    }


    .cart-close-btn {

        width: 38px;

        height: 38px;

        border: none;

        border-radius: 8px;

        background: #f1f5f9;

        color: #334155;

        cursor: pointer;

        display: flex;

        align-items: center;

        justify-content: center;

        transition: .2s;

    }


    .cart-close-btn:hover {

        background: #ef4444;

        color: #ffffff;

    }



    .cart-sidebar-body {

        flex: 1;

        overflow-y: auto;

        padding: 10px 15px;

    }


    .cart-sidebar-body::-webkit-scrollbar {

        width: 5px;

    }


    .cart-sidebar-body::-webkit-scrollbar-thumb {

        background: #cbd5e1;

        border-radius: 10px;

    }



    .sidebar-cart-item {

        position: relative;

        display: flex;

        align-items: flex-start;

        gap: 12px;

        padding: 15px 5px;

        border-bottom:
            1px solid #e2e8f0;

    }


    .sidebar-cart-image {

        width: 75px;

        height: 75px;

        flex-shrink: 0;

        border-radius: 10px;

        background: #f8fafc;

        display: flex;

        align-items: center;

        justify-content: center;

        overflow: hidden;

    }


    .sidebar-cart-image img {

        width: 100%;

        height: 100%;

        object-fit: contain;

        padding: 6px;

    }


    .sidebar-cart-image i {

        color: #94a3b8;

        font-size: 24px;

    }



    .sidebar-cart-info {

        flex: 1;

        min-width: 0;

    }


    .sidebar-cart-name {

        color: #0f172a;

        font-size: 14px;

        font-weight: 700;

        line-height: 1.35;

        margin-bottom: 5px;

        padding-right: 5px;

    }


    .sidebar-cart-price {

        color: #2563eb;

        font-size: 14px;

        font-weight: 800;

        margin-bottom: 8px;

    }



    .sidebar-quantity {

        display: flex;

        align-items: center;

        width: fit-content;

        border:
            1px solid #cbd5e1;

        border-radius: 6px;

        overflow: hidden;

    }


    .sidebar-quantity button {

        width: 28px;

        height: 28px;

        border: none;

        background: #f8fafc;

        color: #334155;

        cursor: pointer;

        display: flex;

        align-items: center;

        justify-content: center;

        transition: .2s;

    }


    .sidebar-quantity button:hover {

        background: #2563eb;

        color: #ffffff;

    }


    .sidebar-quantity button:disabled {

        opacity: .5;

        cursor: not-allowed;

    }


    .sidebar-quantity span {

        width: 32px;

        text-align: center;

        color: #0f172a;

        font-size: 13px;

        font-weight: 700;

    }



    .sidebar-item-subtotal {

        margin-top: 7px;

        color: #0f172a;

        font-size: 13px;

        font-weight: 800;

    }



    .sidebar-remove {

        width: 30px;

        height: 30px;

        border: none;

        border-radius: 6px;

        background: #fff1f2;

        color: #ef4444;

        cursor: pointer;

        flex-shrink: 0;

        display: flex;

        align-items: center;

        justify-content: center;

        transition: .2s;

    }


    .sidebar-remove:hover {

        background: #ef4444;

        color: #ffffff;

    }



    .sidebar-empty {

        text-align: center;

        padding: 70px 20px;

    }


    .sidebar-empty-icon {

        width: 80px;

        height: 80px;

        margin:
            0 auto 18px;

        border-radius: 50%;

        background: #eff6ff;

        color: #2563eb;

        display: flex;

        align-items: center;

        justify-content: center;

        font-size: 30px;

    }


    .sidebar-empty h5 {

        color: #0f172a;

        font-weight: 800;

        margin-bottom: 7px;

    }


    .sidebar-empty p {

        color: #64748b;

        font-size: 14px;

        margin-bottom: 20px;

    }


    .sidebar-shop-btn {

        display: inline-flex;

        align-items: center;

        justify-content: center;

        gap: 7px;

        padding: 10px 18px;

        background: #2563eb;

        color: #ffffff;

        border-radius: 7px;

        text-decoration: none;

        font-size: 13px;

        font-weight: 700;

    }


    .sidebar-shop-btn:hover {

        background: #1d4ed8;

        color: #ffffff;

    }



    .cart-sidebar-footer {

        padding: 18px;

        border-top:
            1px solid #e2e8f0;

        background: #ffffff;

        flex-shrink: 0;

    }


    .sidebar-items-count {

        display: flex;

        justify-content: space-between;

        align-items: center;

        color: #64748b;

        font-size: 13px;

        margin-bottom: 7px;

    }


    .sidebar-items-count strong {

        color: #0f172a;

    }


    .sidebar-total {

        display: flex;

        justify-content: space-between;

        align-items: center;

        margin-bottom: 12px;

        padding-top: 10px;

        border-top:
            1px solid #e2e8f0;

    }


    .sidebar-total span {

        color: #0f172a;

        font-size: 16px;

        font-weight: 700;

    }


    .sidebar-total strong {

        color: #2563eb;

        font-size: 22px;

        font-weight: 800;

    }



    .view-cart-btn,
    .sidebar-checkout-btn {

        width: 100%;

        padding: 11px 15px;

        border-radius: 7px;

        text-decoration: none;

        display: flex;

        justify-content: center;

        align-items: center;

        gap: 8px;

        font-size: 14px;

        font-weight: 700;

        margin-top: 8px;

        transition: .2s;

    }


    .view-cart-btn {

        background: #f1f5f9;

        color: #334155;

    }


    .view-cart-btn:hover {

        background: #e2e8f0;

        color: #0f172a;

    }


    .sidebar-checkout-btn {

        background: #2563eb;

        color: #ffffff;

    }


    .sidebar-checkout-btn:hover {

        background: #1d4ed8;

        color: #ffffff;

    }



    .cart-sidebar-body.loading {

        opacity: .55;

        pointer-events: none;

        transition: opacity .2s ease;

    }



    .sidebar-cart-item.cart-new-item {

        animation:
            cartItemAppear .35s ease;

    }


    @keyframes cartItemAppear {

        from {

            opacity: 0;

            transform:
                translateX(25px);

        }

        to {

            opacity: 1;

            transform:
                translateX(0);

        }

    }



    @media (max-width: 480px) {

        .cart-sidebar {

            width: 100%;

        }


        .sidebar-cart-image {

            width: 65px;

            height: 65px;

        }

    }
</style>



{{-- ========================================================= --}}
{{-- JAVASCRIPT --}}
{{-- ========================================================= --}}

<script>
    /*
|--------------------------------------------------------------------------
| OPEN CART
|--------------------------------------------------------------------------
*/

    function openCartSidebar() {

        const sidebar =
            document.getElementById(
                'cartSidebar'
            );


        const overlay =
            document.getElementById(
                'cartOverlay'
            );


        if (!sidebar || !overlay) {

            return;

        }


        sidebar.classList.add(
            'active'
        );


        overlay.classList.add(
            'active'
        );


        document.body.style.overflow =
            'hidden';


        /*
        |--------------------------------------------------------------------------
        | Load Latest Cart
        |--------------------------------------------------------------------------
        */

        refreshCartSidebar();

    }



    /*
    |--------------------------------------------------------------------------
    | CLOSE CART
    |--------------------------------------------------------------------------
    */

    function closeCartSidebar() {

        const sidebar =
            document.getElementById(
                'cartSidebar'
            );


        const overlay =
            document.getElementById(
                'cartOverlay'
            );


        if (!sidebar || !overlay) {

            return;

        }


        sidebar.classList.remove(
            'active'
        );


        overlay.classList.remove(
            'active'
        );


        document.body.style.overflow =
            '';

    }



    /*
    |--------------------------------------------------------------------------
    | REFRESH CART SIDEBAR
    |--------------------------------------------------------------------------
    */

    function refreshCartSidebar() {

        const body =
            document.getElementById(
                'cartSidebarBody'
            );


        const footer =
            document.getElementById(
                'cartSidebarFooter'
            );


        if (!body) {

            return;

        }


        body.classList.add(
            'loading'
        );


        fetch(
                "{{ route('cart.sidebar') }}", {

                    method: 'GET',

                    headers: {

                        'X-Requested-With': 'XMLHttpRequest',

                        'Accept': 'application/json'

                    }

                }
            )

            .then(response => {

                if (!response.ok) {

                    throw new Error(
                        'Failed to load cart.'
                    );

                }


                return response.json();

            })


            .then(data => {

                /*
                |--------------------------------------------------------------------------
                | Body
                |--------------------------------------------------------------------------
                */

                if (
                    data.body !== undefined
                ) {

                    body.innerHTML =
                        data.body;

                }


                /*
                |--------------------------------------------------------------------------
                | Footer
                |--------------------------------------------------------------------------
                */

                if (footer) {

                    if (data.footer) {

                        footer.innerHTML =
                            data.footer;

                        footer.style.display =
                            '';

                    } else {

                        footer.innerHTML =
                            '';

                        footer.style.display =
                            'none';

                    }

                }


                /*
                |--------------------------------------------------------------------------
                | Navbar Badge
                |--------------------------------------------------------------------------
                */

                if (
                    data.cartCount !== undefined
                ) {

                    updateCartBadge(
                        data.cartCount
                    );

                }


                /*
                |--------------------------------------------------------------------------
                | Animation
                |--------------------------------------------------------------------------
                */

                const items =
                    body.querySelectorAll(
                        '.sidebar-cart-item'
                    );


                items.forEach(
                    function(item) {

                        item.classList.add(
                            'cart-new-item'
                        );

                    }
                );

            })


            .catch(error => {

                console.error(
                    'Cart Sidebar Error:',
                    error
                );

            })


            .finally(() => {

                body.classList.remove(
                    'loading'
                );

            });

    }



    /*
    |--------------------------------------------------------------------------
    | UPDATE NAVBAR CART BADGE
    |--------------------------------------------------------------------------
    */

    function updateCartBadge(count) {

        document
            .querySelectorAll(
                '.cart-badge'
            )
            .forEach(
                function(badge) {

                    badge.innerText =
                        count;

                }
            );

    }



    /*
    |--------------------------------------------------------------------------
    | INCREASE
    |--------------------------------------------------------------------------
    */

    function sidebarIncrease(
        productId
    ) {

        const quantityElement =
            document.getElementById(
                'sidebar-quantity-' +
                productId
            );


        if (!quantityElement) {

            return;

        }


        let quantity =
            parseInt(
                quantityElement.innerText
            );


        quantity++;


        updateSidebarCart(
            productId,
            quantity
        );

    }



    /*
    |--------------------------------------------------------------------------
    | DECREASE
    |--------------------------------------------------------------------------
    */

    function sidebarDecrease(
        productId
    ) {

        const quantityElement =
            document.getElementById(
                'sidebar-quantity-' +
                productId
            );


        if (!quantityElement) {

            return;

        }


        let quantity =
            parseInt(
                quantityElement.innerText
            );


        if (quantity <= 1) {

            return;

        }


        quantity--;


        updateSidebarCart(
            productId,
            quantity
        );

    }



    /*
    |--------------------------------------------------------------------------
    | UPDATE SIDEBAR CART
    |--------------------------------------------------------------------------
    */

    function updateSidebarCart(
        productId,
        quantity
    ) {

        const quantityElement =
            document.getElementById(
                'sidebar-quantity-' +
                productId
            );


        const increaseButton =
            document.getElementById(
                'increase-btn-' +
                productId
            );


        const decreaseButton =
            document.getElementById(
                'decrease-btn-' +
                productId
            );


        if (increaseButton) {

            increaseButton.disabled =
                true;

        }


        if (decreaseButton) {

            decreaseButton.disabled =
                true;

        }


        fetch(
                "{{ url('/cart/update') }}/" +
                productId, {

                    method: "PUT",

                    headers: {

                        "Content-Type": "application/json",

                        "X-CSRF-TOKEN": "{{ csrf_token() }}",

                        "Accept": "application/json"

                    },

                    body: JSON.stringify({

                        quantity: quantity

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
                        'Unable to update cart.'
                    );

                    return;

                }


                /*
                |--------------------------------------------------------------------------
                | Quantity
                |--------------------------------------------------------------------------
                */

                if (quantityElement) {

                    quantityElement.innerText =
                        data.quantity ??
                        quantity;

                }


                /*
                |--------------------------------------------------------------------------
                | Subtotal
                |--------------------------------------------------------------------------
                */

                const subtotalElement =
                    document.getElementById(
                        'sidebar-subtotal-' +
                        productId
                    );


                if (
                    subtotalElement &&
                    data.subtotal !== undefined
                ) {

                    subtotalElement.innerText =
                        '$' +
                        Number(
                            data.subtotal
                        ).toLocaleString(
                            'en-US', {

                                minimumFractionDigits: 2,

                                maximumFractionDigits: 2

                            }
                        );

                }


                /*
                |--------------------------------------------------------------------------
                | Total
                |--------------------------------------------------------------------------
                */

                const totalElement =
                    document.getElementById(
                        'sidebar-cart-total'
                    );


                if (
                    totalElement &&
                    data.total !== undefined
                ) {

                    totalElement.innerText =
                        '$' +
                        Number(
                            data.total
                        ).toLocaleString(
                            'en-US', {

                                minimumFractionDigits: 2,

                                maximumFractionDigits: 2

                            }
                        );

                }


                /*
                |--------------------------------------------------------------------------
                | Count
                |--------------------------------------------------------------------------
                */

                if (
                    data.cartCount !== undefined
                ) {

                    updateCartBadge(
                        data.cartCount
                    );


                    const countElement =
                        document.getElementById(
                            'sidebar-cart-count'
                        );


                    if (countElement) {

                        countElement.innerText =
                            data.cartCount;

                    }

                }


                /*
                |--------------------------------------------------------------------------
                | Refresh
                |--------------------------------------------------------------------------
                */

                refreshCartSidebar();

            })


            .catch(error => {

                console.error(
                    'Cart Update Error:',
                    error
                );


                alert(
                    'Something went wrong. Please try again.'
                );

            })


            .finally(() => {

                if (increaseButton) {

                    increaseButton.disabled =
                        false;

                }


                if (decreaseButton) {

                    decreaseButton.disabled =
                        false;

                }

            });

    }



    /*
    |--------------------------------------------------------------------------
    | REMOVE
    |--------------------------------------------------------------------------
    */

    function sidebarRemove(
        productId
    ) {

        const item =
            document.getElementById(
                'sidebar-cart-item-' +
                productId
            );


        const removeButton =
            item ?
            item.querySelector(
                '.sidebar-remove'
            ) :
            null;


        if (removeButton) {

            removeButton.disabled =
                true;

        }


        fetch(
                "{{ url('/cart/remove') }}/" +
                productId, {

                    method: "DELETE",

                    headers: {

                        "X-CSRF-TOKEN": "{{ csrf_token() }}",

                        "Accept": "application/json"

                    }

                }
            )


            .then(response => {

                if (!response.ok) {

                    throw new Error(
                        'Remove request failed'
                    );

                }


                return response.json();

            })


            .then(data => {

                if (!data.success) {

                    alert(
                        data.message ||
                        'Unable to remove product.'
                    );

                    return;

                }


                /*
                |--------------------------------------------------------------------------
                | Navbar
                |--------------------------------------------------------------------------
                */

                if (
                    data.cartCount !== undefined
                ) {

                    updateCartBadge(
                        data.cartCount
                    );

                }


                /*
                |--------------------------------------------------------------------------
                | Refresh
                |--------------------------------------------------------------------------
                */

                refreshCartSidebar();

            })


            .catch(error => {

                console.error(
                    'Remove Cart Error:',
                    error
                );


                alert(
                    'Something went wrong. Please try again.'
                );

            })


            .finally(() => {

                if (removeButton) {

                    removeButton.disabled =
                        false;

                }

            });

    }



    /*
    |--------------------------------------------------------------------------
    | ESC
    |--------------------------------------------------------------------------
    */

    document.addEventListener(
        'keydown',
        function(event) {

            if (
                event.key === 'Escape'
            ) {

                closeCartSidebar();

            }

        }
    );
</script>
