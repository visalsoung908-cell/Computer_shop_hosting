
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <meta
        name="csrf-token"
        content="{{ csrf_token() }}"
    >

    <title>
        @yield('title', 'ComputerPro - Computer Store')
    </title>


    {{-- =====================================================
         BOOTSTRAP
    ====================================================== --}}

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >


    {{-- =====================================================
         FONT AWESOME
    ====================================================== --}}

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >


    {{-- =====================================================
         WEBSITE ANIMATION CSS
    ====================================================== --}}

    <style>

        html {
            scroll-behavior: smooth;
        }

        body {
            overflow-x: hidden;
        }


        /* =====================================================
           DEFAULT SCROLL ANIMATION
        ====================================================== */

        .scroll-animation {
            opacity: 0;
            transform: translateY(60px);

            transition:
                opacity 0.8s ease,
                transform 0.8s ease;
        }

        .scroll-animation.show {
            opacity: 1;
            transform: translateY(0);
        }


        /* =====================================================
           MAIN / HERO
        ====================================================== */

        .animation-main {
            opacity: 0;
            transform: scale(0.95) translateY(30px);

            transition:
                opacity 1s ease,
                transform 1s ease;
        }

        .animation-main.show {
            opacity: 1;
            transform: scale(1) translateY(0);
        }


        /* =====================================================
           BRAND
        ====================================================== */

        .animation-brand {
            opacity: 0;
            transform: translateY(70px);

            transition:
                opacity 0.8s ease,
                transform 0.8s ease;
        }

        .animation-brand.show {
            opacity: 1;
            transform: translateY(0);
        }


        /* =====================================================
           CATEGORY
        ====================================================== */

        .animation-category {
            opacity: 0;
            transform: translateX(-70px);

            transition:
                opacity 0.8s ease,
                transform 0.8s ease;
        }

        .animation-category.show {
            opacity: 1;
            transform: translateX(0);
        }


        /* =====================================================
           PRODUCT
        ====================================================== */

        .animation-product {
            opacity: 0;
            transform: translateY(80px);

            transition:
                opacity 0.7s ease,
                transform 0.7s ease;
        }

        .animation-product.show {
            opacity: 1;
            transform: translateY(0);
        }


        /* =====================================================
           PRODUCT DELAY
        ====================================================== */

        .animation-product:nth-child(1) {
            transition-delay: 0.05s;
        }

        .animation-product:nth-child(2) {
            transition-delay: 0.10s;
        }

        .animation-product:nth-child(3) {
            transition-delay: 0.15s;
        }

        .animation-product:nth-child(4) {
            transition-delay: 0.20s;
        }

        .animation-product:nth-child(5) {
            transition-delay: 0.25s;
        }

        .animation-product:nth-child(6) {
            transition-delay: 0.30s;
        }

        .animation-product:nth-child(7) {
            transition-delay: 0.35s;
        }

        .animation-product:nth-child(8) {
            transition-delay: 0.40s;
        }


        /* =====================================================
           FOOTER
        ====================================================== */

        .animation-footer {
            opacity: 0;
            transform: translateY(70px);

            transition:
                opacity 1s ease,
                transform 1s ease;
        }

        .animation-footer.show {
            opacity: 1;
            transform: translateY(0);
        }


        /* =====================================================
           SECTION TITLE
        ====================================================== */

        .animation-title {
            opacity: 0;
            transform: translateY(40px);

            transition:
                opacity 0.8s ease,
                transform 0.8s ease;
        }

        .animation-title.show {
            opacity: 1;
            transform: translateY(0);
        }


        /* =====================================================
           REDUCE MOTION
        ====================================================== */

        @media (prefers-reduced-motion: reduce) {

            .scroll-animation,
            .animation-main,
            .animation-brand,
            .animation-category,
            .animation-product,
            .animation-footer,
            .animation-title {

                opacity: 1;
                transform: none;
                transition: none;
            }

        }

    </style>


    {{-- =====================================================
         PAGE CUSTOM CSS
    ====================================================== --}}

    @yield('css')

</head>


<body>


    {{-- =====================================================
         NAVBAR
    ====================================================== --}}

    @include('layouts.navbar')


    {{-- =====================================================
         CART SIDEBAR
    ====================================================== --}}

    @include('layouts.cart')


    {{-- =====================================================
         MAIN CONTENT
    ====================================================== --}}

    <main>

        @yield('content')

    </main>


    {{-- =====================================================
         FOOTER
    ====================================================== --}}

    <div class="animation-footer">

        @include('layouts.footer')

    </div>


    {{-- =====================================================
         BOOTSTRAP JS
    ====================================================== --}}

    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>


    {{-- =====================================================
         SCROLL ANIMATION JAVASCRIPT
    ====================================================== --}}

    <script>

        document.addEventListener(
            'DOMContentLoaded',
            function () {

                const animationElements =
                    document.querySelectorAll(
                        '.scroll-animation, ' +
                        '.animation-main, ' +
                        '.animation-brand, ' +
                        '.animation-category, ' +
                        '.animation-product, ' +
                        '.animation-footer, ' +
                        '.animation-title'
                    );


                const observer =
                    new IntersectionObserver(
                        function (entries) {

                            entries.forEach(
                                function (entry) {

                                    if (
                                        entry.isIntersecting
                                    ) {

                                        entry.target
                                            .classList
                                            .add('show');

                                    } else {

                                        entry.target
                                            .classList
                                            .remove('show');

                                    }

                                }
                            );

                        },
                        {
                            threshold: 0.15
                        }
                    );


                animationElements.forEach(
                    function (element) {

                        observer.observe(element);

                    }
                );

            }
        );

    </script>


    {{-- =====================================================
         ORDER NOTIFICATION
    ====================================================== --}}

    @auth

    <script>

        document.addEventListener(
            'DOMContentLoaded',
            function () {

                /*
                |--------------------------------------------------------------------------
                | CURRENT ROUTE
                |--------------------------------------------------------------------------
                */

                const currentRoute =
                    @json(
                        optional(request()->route())->getName()
                    );


                /*
                |--------------------------------------------------------------------------
                | MY ORDER ROUTES
                |--------------------------------------------------------------------------
                */

                const myOrderRoutes = [

                    'website.orders',

                    'website.order-detail',

                    'website.order-tracking',

                    'orders.payment.show'

                ];


                /*
                |--------------------------------------------------------------------------
                | CHECK CURRENT PAGE
                |--------------------------------------------------------------------------
                */

                function isCurrentMyOrderPage() {

                    return myOrderRoutes.includes(
                        currentRoute
                    );

                }


                /*
                |--------------------------------------------------------------------------
                | CHECK DESTINATION
                |--------------------------------------------------------------------------
                */

                function isMyOrderDestination(href) {

                    if (!href) {

                        return false;

                    }


                    let url;


                    try {

                        url = new URL(
                            href,
                            window.location.origin
                        );

                    } catch (error) {

                        return false;

                    }


                    /*
                    | External website
                    */

                    if (
                        url.origin !==
                        window.location.origin
                    ) {

                        return false;

                    }


                    const path =
                        url.pathname;


                    /*
                    |--------------------------------------------------------------------------
                    | /my-orders
                    |--------------------------------------------------------------------------
                    */

                    if (
                        path === '/my-orders'
                    ) {

                        return true;

                    }


                    /*
                    |--------------------------------------------------------------------------
                    | /my-orders/{id}
                    |--------------------------------------------------------------------------
                    */

                    if (
                        /^\/my-orders\/\d+$/.test(path)
                    ) {

                        return true;

                    }


                    /*
                    |--------------------------------------------------------------------------
                    | /my-orders/{id}/tracking
                    |--------------------------------------------------------------------------
                    */

                    if (
                        /^\/my-orders\/\d+\/tracking$/.test(path)
                    ) {

                        return true;

                    }


                    /*
                    |--------------------------------------------------------------------------
                    | /orders/{id}/payment
                    |--------------------------------------------------------------------------
                    */

                    if (
                        /^\/orders\/\d+\/payment$/.test(path)
                    ) {

                        return true;

                    }


                    return false;

                }


                /*
                |--------------------------------------------------------------------------
                | REMOVE BADGE
                |--------------------------------------------------------------------------
                */

                function removeBadge() {

                    document
                        .querySelectorAll(
                            '.order-notification-badge'
                        )
                        .forEach(
                            function (badge) {

                                badge.remove();

                            }
                        );

                }


                /*
                |--------------------------------------------------------------------------
                | MARK ALL NOTIFICATIONS AS READ
                |--------------------------------------------------------------------------
                */

                function markNotificationsAsRead() {

                    /*
                    | Prevent duplicate request
                    */

                    if (
                        window.notificationMarked
                    ) {

                        return;

                    }


                    window.notificationMarked =
                        true;


                    const csrfToken =
                        document
                            .querySelector(
                                'meta[name="csrf-token"]'
                            )
                            .getAttribute('content');


                    /*
                    |--------------------------------------------------------------------------
                    | POST REQUEST
                    |--------------------------------------------------------------------------
                    */

                    fetch(
                        "{{ route('notifications.markRead') }}",
                        {

                            method: 'POST',

                            credentials:
                                'same-origin',

                            headers: {

                                'Content-Type':
                                    'application/json',

                                'X-CSRF-TOKEN':
                                    csrfToken,

                                'Accept':
                                    'application/json',

                                'X-Requested-With':
                                    'XMLHttpRequest'

                            },

                            body:
                                JSON.stringify({}),

                            keepalive:
                                true

                        }
                    )
                    .then(
                        function (response) {

                            console.log(
                                'Notification mark-read status:',
                                response.status
                            );


                            if (
                                !response.ok
                            ) {

                                throw new Error(
                                    'HTTP ' +
                                    response.status
                                );

                            }


                            return response.json();

                        }
                    )
                    .then(
                        function (data) {

                            console.log(
                                'Notification mark-read response:',
                                data
                            );


                            if (
                                data.success
                            ) {

                                removeBadge();

                            }

                        }
                    )
                    .catch(
                        function (error) {

                            console.error(
                                'Notification mark-read error:',
                                error
                            );

                            window.notificationMarked =
                                false;

                        }
                    );

                }


                /*
                |--------------------------------------------------------------------------
                | CLICK EVENT
                |--------------------------------------------------------------------------
                */

                document.addEventListener(
                    'click',
                    function (event) {

                        const link =
                            event.target.closest('a');


                        if (!link) {

                            return;

                        }


                        /*
                        |--------------------------------------------------------------------------
                        | IMPORTANT
                        |--------------------------------------------------------------------------
                        |
                        | Only mark read when CURRENT PAGE
                        | is a My Order page.
                        |
                        */

                        if (
                            !isCurrentMyOrderPage()
                        ) {

                            return;

                        }


                        const href =
                            link.getAttribute('href');


                        if (!href) {

                            return;

                        }


                        /*
                        | Ignore #
                        */

                        if (
                            href === '#'
                        ) {

                            return;

                        }


                        /*
                        | Ignore javascript:
                        */

                        if (
                            href
                                .toLowerCase()
                                .startsWith(
                                    'javascript:'
                                )
                        ) {

                            return;

                        }


                        /*
                        |--------------------------------------------------------------------------
                        | STILL INSIDE MY ORDER
                        |--------------------------------------------------------------------------
                        */

                        if (
                            isMyOrderDestination(href)
                        ) {

                            return;

                        }


                        /*
                        |--------------------------------------------------------------------------
                        | LEAVING MY ORDER
                        |--------------------------------------------------------------------------
                        */

                        console.log(
                            'Leaving My Order → Mark notifications as read'
                        );


                        markNotificationsAsRead();

                    }
                );


                /*
                |--------------------------------------------------------------------------
                | FORM SUBMIT
                |--------------------------------------------------------------------------
                */

                document.addEventListener(
                    'submit',
                    function (event) {

                        /*
                        | Only My Order pages
                        */

                        if (
                            !isCurrentMyOrderPage()
                        ) {

                            return;

                        }


                        const form =
                            event.target;


                        /*
                        | Internal My Order form
                        */

                        if (
                            form.closest(
                                '.my-order-internal-form'
                            )
                        ) {

                            return;

                        }


                        markNotificationsAsRead();

                    }
                );

            }
        );

    </script>

    @endauth


    {{-- =====================================================
         PAGE CUSTOM JAVASCRIPT
    ====================================================== --}}

    @yield('js')


</body>

</html>

