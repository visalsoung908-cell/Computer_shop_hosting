
{{-- =========================================================
     NAVBAR
========================================================= --}}

<style>

    /* =========================================================
       GLOBAL
    ========================================================= */

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    html {
        scroll-behavior: smooth;
    }


    /* =========================================================
       STICKY NAVBAR
    ========================================================= */

    .sticky-navbar {
        position: sticky;
        top: 0;
        z-index: 9999;
        background: #ffffff;
    }


    /* =========================================================
       TOP BAR
    ========================================================= */

    .top-bar {
        background: #0b1220;
        color: #ffffff;
        font-size: 11px;
        padding: 5px 0;
    }

    .top-bar-content {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
    }

    .top-left {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .top-left span {
        color: #d8dee9;
        white-space: nowrap;
    }

    .top-left i {
        color: #4d9cff;
        margin-right: 4px;
    }

    .shipping-text {
        color: #d8dee9;
        white-space: nowrap;
    }

    .shipping-text i {
        color: #4d9cff;
        margin-right: 4px;
    }


    /* =========================================================
       TOP AUTH
    ========================================================= */

    .top-auth {
        display: flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
    }

    .top-auth a {
        color: #ffffff;
        text-decoration: none;
        font-weight: 600;
    }

    .top-auth a:hover {
        color: #4d9cff;
    }

    .top-auth .divider {
        color: #596579;
    }

    .welcome-user {
        color: #d8dee9;
        font-weight: 600;
        white-space: nowrap;
    }

    .logout-form {
        display: inline;
        margin: 0;
        padding: 0;
    }

    .logout-link {
        border: none;
        background: transparent;
        color: #ffffff;
        font-size: 11px;
        font-weight: 600;
        padding: 0;
        cursor: pointer;
    }

    .logout-link:hover {
        color: #4d9cff;
    }


    /* =========================================================
       MAIN NAVBAR
    ========================================================= */

    .main-navbar {
        background: #ffffff;
        padding: 9px 0;
        border-bottom: 1px solid #eeeeee;
        box-shadow: 0 2px 8px rgba(0, 0, 0, .06);
    }

    .navbar-main-row {
        display: flex;
        align-items: center;
        gap: 15px;
    }


    /* =========================================================
       LOGO
    ========================================================= */

    .navbar-brand-custom {
        display: flex;
        align-items: center;
        gap: 7px;
        text-decoration: none;
        flex-shrink: 0;
    }

    .logo-box {
        width: 36px;
        height: 36px;
        background: linear-gradient(135deg, #0d6efd, #084298);
        color: #ffffff;
        border-radius: 7px;

        display: flex;
        align-items: center;
        justify-content: center;

        font-size: 16px;
    }

    .logo-text {
        font-size: 18px;
        font-weight: 800;
        color: #111827;
    }

    .logo-text span {
        color: #0d6efd;
    }


    /* =========================================================
       SEARCH BOX
    ========================================================= */

    .search-box-wrapper {
        position: relative;
        flex: 1;
        min-width: 180px;
    }

    .search-box {
        position: relative;
    }

    .search-box input {
        width: 100%;
        height: 36px;

        border: 1px solid #dfe3e8;
        border-radius: 6px;

        padding: 0 40px 0 12px;

        outline: none;
        font-size: 12px;

        background: #f8fafc;
    }

    .search-box input:focus {
        border-color: #0d6efd;
        background: #ffffff;

        box-shadow:
            0 0 0 2px rgba(13, 110, 253, .1);
    }

    .search-box button {
        position: absolute;

        right: 0;
        top: 0;

        width: 38px;
        height: 36px;

        border: none;

        background: #0d6efd;
        color: #ffffff;

        border-radius: 0 6px 6px 0;

        cursor: pointer;
    }

    .search-box button:hover {
        background: #0b5ed7;
    }


    /* =========================================================
       LIVE SEARCH DROPDOWN
    ========================================================= */

    .live-search-dropdown {
        position: absolute;

        top: calc(100% + 6px);
        left: 0;
        right: 0;

        background: #ffffff;

        border: 1px solid #e2e8f0;
        border-radius: 10px;

        box-shadow:
            0 12px 30px rgba(15, 23, 42, .12);

        max-height: 420px;

        overflow-y: auto;

        z-index: 99999;

        display: none;
    }

    .live-search-dropdown.show {
        display: block;
    }

    .live-search-item {
        display: flex;

        align-items: center;

        gap: 12px;

        padding: 10px 14px;

        text-decoration: none;
        color: inherit;

        border-bottom: 1px solid #f1f5f9;

        transition: background .15s ease;
    }

    .live-search-item:last-child {
        border-bottom: none;
    }

    .live-search-item:hover {
        background: #f8fafc;
    }

    .live-search-image {
        width: 48px;
        height: 48px;

        border-radius: 8px;

        background: #f8fafc;

        display: flex;
        align-items: center;
        justify-content: center;

        flex-shrink: 0;

        overflow: hidden;
    }

    .live-search-image img {
        width: 100%;
        height: 100%;

        object-fit: contain;

        padding: 4px;
    }

    .live-search-image i {
        color: #cbd5e1;
        font-size: 18px;
    }

    .live-search-info {
        flex: 1;
        min-width: 0;
    }

    .live-search-name {
        color: #0f172a;

        font-size: 13px;
        font-weight: 700;

        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;

        margin: 0 0 3px;
    }

    .live-search-meta {
        color: #64748b;
        font-size: 11px;

        margin: 0;
    }

    .live-search-price {
        color: #2563eb;

        font-size: 13px;
        font-weight: 800;

        white-space: nowrap;
        flex-shrink: 0;
    }

    .live-search-empty {
        padding: 25px 15px;

        text-align: center;

        color: #94a3b8;

        font-size: 13px;
    }

    .live-search-empty i {
        display: block;

        font-size: 24px;

        margin-bottom: 8px;

        color: #cbd5e1;
    }

    .live-search-view-all {
        display: block;

        padding: 10px 14px;

        background: #f8fafc;

        text-align: center;

        color: #2563eb;

        font-size: 12px;
        font-weight: 700;

        text-decoration: none;

        border-top: 1px solid #e2e8f0;

        border-radius: 0 0 10px 10px;
    }

    .live-search-view-all:hover {
        background: #eff6ff;
    }

    .live-search-loading {
        padding: 20px;

        text-align: center;

        color: #94a3b8;

        font-size: 12px;
    }


    /* =========================================================
       NAVBAR ACTIONS
    ========================================================= */

    .navbar-actions {
        display: flex;
        align-items: center;

        gap: 8px;

        flex-shrink: 0;
    }


    /* =========================================================
       CART
    ========================================================= */

    .nav-icon {
        position: relative;

        width: 34px;
        height: 34px;

        display: flex;

        align-items: center;
        justify-content: center;

        color: #1f2937;

        text-decoration: none;

        border-radius: 6px;
    }

    .nav-icon:hover {
        background: #eef5ff;
        color: #0d6efd;
    }

    .nav-icon i {
        font-size: 16px;
    }


    /* =========================================================
       CART BADGE
    ========================================================= */

    .cart-badge {
        position: absolute;

        top: -2px;
        right: -2px;

        min-width: 15px;
        height: 15px;

        padding: 0 3px;

        border-radius: 50%;

        background: #dc3545;
        color: #ffffff;

        font-size: 8px;
        font-weight: 700;

        display: flex;

        align-items: center;
        justify-content: center;
    }


    /* =========================================================
       MY ACCOUNT
    ========================================================= */

    .my-account-link {
        display: flex;

        align-items: center;
        justify-content: center;

        gap: 6px;

        height: 34px;

        padding: 0 8px;

        color: #1f2937;

        text-decoration: none;

        font-size: 12px;
        font-weight: 600;

        border-radius: 6px;

        white-space: nowrap;

        transition: .2s;
    }

    .my-account-link:hover {
        background: #eef5ff;
        color: #0d6efd;
    }


    /* =========================================================
       USER IMAGE
    ========================================================= */

    .navbar-user-avatar {
        width: 30px;
        height: 30px;

        min-width: 30px;
        min-height: 30px;

        border-radius: 50%;

        object-fit: cover;

        border: 2px solid #e5e7eb;

        background: #f1f5f9;

        display: flex;

        align-items: center;
        justify-content: center;

        overflow: hidden;

        transition: .2s;
    }

    .my-account-link:hover .navbar-user-avatar {
        border-color: #0d6efd;
    }

    .navbar-user-avatar img {
        width: 100%;
        height: 100%;

        object-fit: cover;

        display: block;
    }

    .navbar-user-avatar i {
        font-size: 16px;
        color: #64748b;
    }


    /* =========================================================
       WISHLIST
    ========================================================= */

    .wishlist-link {
        display: flex;

        align-items: center;

        gap: 5px;

        text-decoration: none;

        color: #1f2937;

        font-size: 12px;
        font-weight: 600;

        white-space: nowrap;

        height: 34px;

        padding: 0 8px;

        border-radius: 6px;

        transition: .2s;
    }

    .wishlist-link i {
        color: #dc3545;
        font-size: 15px;
    }

    .wishlist-link:hover {
        color: #0d6efd;
        background: #eef5ff;
    }

    .wishlist-badge {
        min-width: 15px;
        height: 15px;

        padding: 0 4px;

        display: inline-flex;

        align-items: center;
        justify-content: center;

        background: #dc3545;
        color: #ffffff;

        border-radius: 50%;

        font-size: 8px;
        font-weight: 700;
    }


    /* =========================================================
       LOGIN BUTTON
    ========================================================= */

    .login-btn {
        display: flex;

        align-items: center;

        gap: 5px;

        padding: 7px 11px;

        border-radius: 6px;

        background: #0d6efd;
        color: #ffffff;

        text-decoration: none;

        font-size: 12px;
        font-weight: 600;

        white-space: nowrap;
    }

    .login-btn:hover {
        background: #0b5ed7;
        color: #ffffff;
    }


    /* =========================================================
       USER NAVBAR AREA
    ========================================================= */

    .user-navbar-area {
        display: flex;

        align-items: center;

        gap: 8px;
    }

    .user-welcome {
        color: #374151;

        font-size: 12px;
        font-weight: 600;

        white-space: nowrap;
    }

    .logout-main-form {
        margin: 0;
        padding: 0;
    }

    .logout-main-btn {
        border: none;
        cursor: pointer;
    }


    /* =========================================================
       SECONDARY MENU
    ========================================================= */

    .secondary-menu {
        background: #ffffff;

        border-top: 1px solid #f0f0f0;

        box-shadow:
            0 2px 7px rgba(0, 0, 0, .04);
    }

    .secondary-menu-inner {
        display: flex;

        align-items: center;

        justify-content: center;

        overflow-x: auto;

        white-space: nowrap;

        scrollbar-width: none;
    }

    .secondary-menu-inner::-webkit-scrollbar {
        display: none;
    }

    .secondary-menu a {
        position: relative;

        display: flex;

        align-items: center;

        gap: 5px;

        padding: 9px 14px;

        color: #374151;

        text-decoration: none;

        font-size: 12px;
        font-weight: 600;

        transition: .2s;

        flex-shrink: 0;
    }

    .secondary-menu a i {
        font-size: 11px;
    }

    .secondary-menu a:hover {
        color: #0d6efd;
        background: #f5f9ff;
    }

    .secondary-menu a.active {
        color: #0d6efd;
    }

    .secondary-menu a.active::after {
        content: "";

        position: absolute;

        left: 14px;
        right: 14px;

        bottom: 0;

        height: 2px;

        background: #0d6efd;

        border-radius: 2px 2px 0 0;
    }


    /* =========================================================
       POPULAR CATEGORY
    ========================================================= */

    .popular-category {
        color: #ffffff !important;

        background: #0d6efd;

        margin-right: 5px;

        padding-left: 15px !important;
        padding-right: 15px !important;
    }

    .popular-category:hover {
        background: #0b5ed7 !important;
        color: #ffffff !important;
    }

    .popular-category.active {
        color: #ffffff !important;

        background: #0b5ed7 !important;
    }

    .popular-category.active::after {
        display: none;
    }


    /* =========================================================
       MY ORDER
    ========================================================= */

    .my-order-link {
        position: relative;

        display: flex;

        align-items: center;

        gap: 5px;
    }

    .my-order-icon {
        position: relative;

        display: inline-flex;

        align-items: center;
        justify-content: center;

        width: 18px;
        height: 18px;
    }

    .my-order-icon > i {
        font-size: 11px;
    }


    /* =========================================================
       ORDER NOTIFICATION BADGE
    ========================================================= */

    .order-notification-badge {
        position: absolute;

        top: -9px;
        right: -11px;

        min-width: 17px;
        height: 17px;

        padding: 0 4px;

        display: flex;

        align-items: center;
        justify-content: center;

        background-color: #dc3545 !important;

        color: #ffffff !important;

        border-radius: 50%;

        font-size: 9px;
        font-weight: 700;

        line-height: 1;

        border: 2px solid #ffffff;

        z-index: 99999;

        box-shadow:
            0 1px 4px rgba(0, 0, 0, .15);
    }


    /* =========================================================
       RESPONSIVE - TABLET
    ========================================================= */

    @media (max-width: 992px) {

        .shipping-text {
            display: none;
        }

        .navbar-main-row {
            gap: 10px;
        }

        .wishlist-link span:not(.wishlist-badge) {
            display: none;
        }

        .my-account-link > span:last-child {
            display: none;
        }

        .search-box-wrapper {
            min-width: 150px;
        }

        .user-welcome {
            display: none;
        }
    }


    /* =========================================================
       RESPONSIVE - MOBILE
    ========================================================= */

    @media (max-width: 768px) {

        .top-bar-content {
            justify-content: center;
        }

        .top-left {
            display: none;
        }

        .navbar-main-row {
            flex-wrap: wrap;
        }

        .navbar-brand-custom {
            order: 1;
        }

        .navbar-actions {
            order: 2;

            margin-left: auto;
        }

        .search-box-wrapper {
            order: 3;

            flex-basis: 100%;
        }

        .welcome-user {
            font-size: 10px;
        }

        .navbar-user-avatar {
            width: 28px;
            height: 28px;

            min-width: 28px;
            min-height: 28px;
        }
    }


    /* =========================================================
       SMALL MOBILE
    ========================================================= */

    @media (max-width: 500px) {

        .logo-text {
            font-size: 16px;
        }

        .logo-box {
            width: 32px;
            height: 32px;

            font-size: 14px;
        }

        .login-btn {
            padding: 6px 8px;
            font-size: 11px;
        }

        .secondary-menu a {
            padding: 8px 10px;
            font-size: 11px;
        }

        .top-auth {
            font-size: 10px;
        }

        .order-notification-badge {
            top: -8px;
            right: -10px;

            min-width: 16px;
            height: 16px;

            font-size: 8px;
        }

        .navbar-user-avatar {
            width: 28px;
            height: 28px;

            min-width: 28px;
            min-height: 28px;
        }
    }

</style>


{{-- =========================================================
     STICKY NAVBAR
========================================================= --}}

<div class="sticky-navbar">


    {{-- =====================================================
         TOP BAR
    ====================================================== --}}

    <div class="top-bar">

        <div class="container">

            <div class="top-bar-content">


                {{-- LEFT --}}

                <div class="top-left">

                    <span>
                        <i class="fa-solid fa-phone"></i>
                        +855 12 345 678
                    </span>

                    <span>
                        <i class="fa-solid fa-envelope"></i>
                        Latop@computerpro.com
                    </span>

                </div>


                {{-- SHIPPING --}}

                <div class="shipping-text">

                    <i class="fa-solid fa-truck-fast"></i>

                    Free Shipping on orders over $5000

                </div>


                {{-- AUTH --}}

                <div class="top-auth">

                    @auth

                        <span class="welcome-user">
                            Hi, {{ Auth::user()->name }}
                        </span>

                        <span class="divider">
                            |
                        </span>

                        <form
                            action="{{ route('logout') }}"
                            method="POST"
                            class="logout-form"
                        >

                            @csrf

                            <button
                                type="submit"
                                class="logout-link"
                            >
                                Logout
                            </button>

                        </form>

                    @else

                        <a href="{{ route('login') }}">
                            Login
                        </a>

                        <span class="divider">
                            |
                        </span>

                        <a href="{{ route('register') }}">
                            Register
                        </a>

                    @endauth

                </div>

            </div>

        </div>

    </div>



    {{-- =====================================================
         MAIN NAVBAR
    ====================================================== --}}

    <nav class="main-navbar">

        <div class="container">

            <div class="navbar-main-row">


                {{-- =================================================
                     LOGO
                ================================================== --}}

                <a
                    href="{{ route('website.home') }}"
                    class="navbar-brand-custom"
                >

                    <div class="logo-box">

                        <i class="fa-solid fa-laptop"></i>

                    </div>

                    <div class="logo-text">

                        Computer<span>Pro</span>

                    </div>

                </a>



                {{-- =================================================
                     SEARCH
                ================================================== --}}

                <div class="search-box-wrapper">

                    <form
                        action="{{ route('website.search') }}"
                        method="GET"
                        class="search-box"
                        autocomplete="off"
                    >

                        <input
                            type="text"
                            name="q"
                            id="liveSearchInput"
                            placeholder="Search product..."
                            value="{{ request('q') }}"
                            autocomplete="off"
                        >

                        <button type="submit">

                            <i class="fa-solid fa-magnifying-glass"></i>

                        </button>

                    </form>


                    {{-- LIVE SEARCH DROPDOWN --}}

                    <div
                        class="live-search-dropdown"
                        id="liveSearchDropdown"
                    ></div>

                </div>



                {{-- =================================================
                     NAVBAR ACTIONS
                ================================================== --}}

                <div class="navbar-actions">


                    {{-- =================================================
                         CART
                    ================================================== --}}

                    <a
                        href="{{ route('website.cart') }}"
                        class="nav-icon"
                    >

                        <i class="fa-solid fa-cart-shopping"></i>

                        <span class="cart-badge">

                            {{ collect(session('cart', []))->sum('quantity') }}

                        </span>

                    </a>



                    {{-- =================================================
                         MY ACCOUNT
                    ================================================== --}}

                    @auth

                        <a
                            href="{{ route('website.profile.index') }}"
                            class="my-account-link"
                        >

                            <span class="navbar-user-avatar">

                                @if(Auth::user()->image)

                                    <img
                                        src="{{ asset('storage/' . Auth::user()->image) }}"
                                        alt="{{ Auth::user()->name }}"
                                    >

                                @else

                                    <i class="fa-solid fa-user"></i>

                                @endif

                            </span>


                            <span>
                                My Account
                            </span>

                        </a>

                    @endauth



                    {{-- =================================================
                         WISHLIST
                    ================================================== --}}

                    <a
                        href="{{ route('website.wishlist') }}"
                        class="wishlist-link"
                    >

                        <i class="fa-regular fa-heart"></i>

                        <span>
                            Wishlist
                        </span>

                        <span class="wishlist-badge">

                            {{ count(session('wishlist', [])) }}

                        </span>

                    </a>



                    {{-- =================================================
                         LOGIN / LOGOUT
                    ================================================== --}}

                    @auth

                        <div class="user-navbar-area">

                            <span class="user-welcome">

                                Hi, {{ Auth::user()->name }}

                            </span>


                            <form
                                action="{{ route('logout') }}"
                                method="POST"
                                class="logout-main-form"
                            >

                                @csrf

                                <button
                                    type="submit"
                                    class="login-btn logout-main-btn"
                                >

                                    <i class="fa-solid fa-right-from-bracket"></i>

                                    Logout

                                </button>

                            </form>

                        </div>

                    @else

                        <a
                            href="{{ route('login') }}"
                            class="login-btn"
                        >

                            <i class="fa-solid fa-user"></i>

                            Login

                        </a>

                    @endauth

                </div>

            </div>

        </div>

    </nav>



    {{-- =====================================================
         SECONDARY MENU
    ====================================================== --}}

    <div class="secondary-menu">

        <div class="container">

            <div class="secondary-menu-inner">


                {{-- =================================================
                     POPULAR CATEGORY
                ================================================== --}}

                <a
                    href="{{ route('categories.index2') }}"
                    class="popular-category
                    {{ request()->routeIs(
                        'categories.index',
                        'categories.show'
                    ) ? 'active' : '' }}"
                >

                    <i class="fa-solid fa-bars"></i>

                    Popular Category

                </a>



                {{-- =================================================
                     HOME
                ================================================== --}}

                <a
                    href="{{ route('website.home') }}"
                    class="{{ request()->routeIs(
                        'website.home'
                    ) ? 'active' : '' }}"
                >

                    <i class="fa-solid fa-house"></i>

                    Home

                </a>



                {{-- =================================================
                     SHOP
                ================================================== --}}

                <a
                    href="{{ route('website.products.index2') }}"
                    class="{{ request()->routeIs(
                        'website.products.*',
                        'website.product-detail'
                    ) ? 'active' : '' }}"
                >

                    <i class="fa-solid fa-store"></i>

                    Shop

                </a>



                {{-- =================================================
                     CATEGORY
                ================================================== --}}

                <a
                    href="{{ route('categories.index2') }}"
                    class="{{ request()->routeIs(
                        'categories.*'
                    ) ? 'active' : '' }}"
                >

                    <i class="fa-solid fa-layer-group"></i>

                    Category

                </a>



                {{-- =================================================
                     BRAND
                ================================================== --}}

                <a
                    href="{{ route('brands.index2') }}"
                    class="{{ request()->routeIs(
                        'brands.*'
                    ) ? 'active' : '' }}"
                >

                    <i class="fa-solid fa-tags"></i>

                    Brand

                </a>



                {{-- =================================================
                     MY ORDER
                ================================================== --}}

                @auth

                    <a
                        href="{{ route('website.orders') }}"
                        class="my-order-link
                        {{ request()->routeIs(
                            'website.orders',
                            'website.order-detail',
                            'website.order-tracking',
                            'orders.payment.show'
                        ) ? 'active' : '' }}"
                    >

                        <span class="my-order-icon">

                            <i class="fa-solid fa-box"></i>


                            {{-- =================================================
                                 UNREAD NOTIFICATION COUNT
                            ================================================== --}}

                            @if(($unreadOrderNotifications ?? 0) > 0)

                                <span
                                    class="order-notification-badge"
                                >

                                    {{
                                        $unreadOrderNotifications > 9
                                            ? '9+'
                                            : $unreadOrderNotifications
                                    }}

                                </span>

                            @endif

                        </span>


                        <span>
                            My Order
                        </span>

                    </a>

                @else

                    <a href="{{ route('login') }}">

                        <i class="fa-solid fa-box"></i>

                        My Order

                    </a>

                @endauth


            </div>

        </div>

    </div>

</div>



{{-- =========================================================
     LIVE SEARCH SCRIPT
========================================================= --}}

<script>

document.addEventListener(
    'DOMContentLoaded',
    function () {


        /* =====================================================
           ELEMENTS
        ===================================================== */

        const input =
            document.getElementById(
                'liveSearchInput'
            );

        const dropdown =
            document.getElementById(
                'liveSearchDropdown'
            );


        if (
            !input ||
            !dropdown
        ) {
            return;
        }


        let debounceTimer = null;

        let currentRequest = null;



        /* =====================================================
           FETCH LIVE SEARCH
        ===================================================== */

        function fetchLiveSearch(keyword) {


            if (currentRequest) {

                currentRequest.abort();

            }


            dropdown.innerHTML = `

                <div class="live-search-loading">

                    <i class="fa-solid fa-spinner fa-spin"></i>

                    Searching...

                </div>

            `;


            dropdown.classList.add('show');


            currentRequest =
                fetch(
                    `/search/live?q=${encodeURIComponent(keyword)}`,
                    {
                        headers: {
                            'Accept':
                                'application/json'
                        }
                    }
                )

                .then(
                    response =>
                        response.json()
                )

                .then(
                    data =>
                        renderResults(
                            data,
                            keyword
                        )
                )

                .catch(
                    error => {

                        if (
                            error.name !==
                            'AbortError'
                        ) {

                            console.error(
                                'Search error:',
                                error
                            );

                        }

                    }
                );

        }



        /* =====================================================
           RENDER SEARCH RESULTS
        ===================================================== */

        function renderResults(
            products,
            keyword
        ) {


            if (
                !products.length
            ) {

                dropdown.innerHTML = `

                    <div class="live-search-empty">

                        <i class="fa-solid fa-magnifying-glass"></i>

                        No results found for
                        "<strong>${keyword}</strong>"

                    </div>

                `;

                return;

            }


            let html = '';


            products.forEach(
                product => {


                    const image =
                        product.image

                            ? `
                                <img
                                    src="${product.image}"
                                    alt="${product.name}"
                                >
                              `

                            : `
                                <i class="fa-solid fa-laptop"></i>
                              `;


                    const meta =
                        [
                            product.brand,
                            product.category
                        ]
                        .filter(Boolean)
                        .join(' • ');


                    const price =
                        product.price !== null

                            ? `$${parseFloat(
                                product.price
                            ).toFixed(2)}`

                            : 'N/A';


                    html += `

                        <a
                            href="${product.url}"
                            class="live-search-item"
                        >

                            <div class="live-search-image">

                                ${image}

                            </div>


                            <div class="live-search-info">

                                <p class="live-search-name">

                                    ${product.name}

                                </p>


                                <p class="live-search-meta">

                                    ${meta}

                                </p>

                            </div>


                            <div class="live-search-price">

                                ${price}

                            </div>

                        </a>

                    `;

                }
            );


            html += `

                <a
                    href="/search?q=${encodeURIComponent(keyword)}"
                    class="live-search-view-all"
                >

                    View all results for
                    "${keyword}"

                    <i class="fa-solid fa-arrow-right ms-1"></i>

                </a>

            `;


            dropdown.innerHTML = html;

        }



        /* =====================================================
           SEARCH INPUT
        ===================================================== */

        input.addEventListener(
            'input',
            function () {


                const keyword =
                    this.value.trim();


                clearTimeout(
                    debounceTimer
                );


                if (
                    keyword.length < 2
                ) {

                    dropdown.classList.remove(
                        'show'
                    );

                    dropdown.innerHTML = '';

                    return;

                }


                debounceTimer =
                    setTimeout(
                        function () {

                            fetchLiveSearch(
                                keyword
                            );

                        },
                        300
                    );

            }
        );



        /* =====================================================
           CLOSE SEARCH WHEN CLICK OUTSIDE
        ===================================================== */

        document.addEventListener(
            'click',
            function (event) {


                if (
                    !event.target.closest(
                        '.search-box-wrapper'
                    )
                ) {

                    dropdown.classList.remove(
                        'show'
                    );

                }

            }
        );



        /* =====================================================
           FOCUS SEARCH
        ===================================================== */

        input.addEventListener(
            'focus',
            function () {


                const keyword =
                    this.value.trim();


                if (
                    keyword.length >= 2 &&
                    dropdown.innerHTML.trim() !== ''
                ) {

                    dropdown.classList.add(
                        'show'
                    );

                }

            }
        );

    }
);

</script>

