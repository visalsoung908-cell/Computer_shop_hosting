```blade
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        @yield('title', 'Computer Shop Admin')
    </title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">


    <style>
        /* =====================================================
           ROOT VARIABLES
        ===================================================== */

        :root {

            --sidebar-width: 260px;
            --topbar-height: 70px;

            --primary: #4f46e5;
            --primary-hover: #4338ca;

            --bg-body: #f5f7fb;
            --bg-card: #ffffff;

            --text-main: #1e293b;
            --text-secondary: #475569;
            --text-muted: #64748b;

            --border-color: #e2e8f0;

            --primary-soft: rgba(79, 70, 229, 0.1);

            --transition-fast: 0.2s ease;
            --transition-normal: 0.35s ease;
            --transition-slow: 0.5s ease;
        }


        /* =====================================================
           GLOBAL
        ===================================================== */

        * {
            box-sizing: border-box;
        }


        html {
            scroll-behavior: smooth;
        }


        body {

            margin: 0;

            background: var(--bg-body);

            color: var(--text-main);

            font-family:
                'Segoe UI',
                system-ui,
                -apple-system,
                sans-serif;

            overflow-x: hidden;

            transition:
                background-color var(--transition-slow),
                color var(--transition-slow);
        }


        body,
        .sidebar,
        .sidebar-brand,
        .sidebar-label,
        .sidebar-link,
        .main,
        .topbar,
        .content,
        .card,
        .table,
        .table thead,
        .table tbody,
        .table tr,
        .table td,
        .table th,
        .icon-btn,
        .user-box,
        .logout-btn,
        .form-control,
        .form-select,
        .dropdown-menu,
        .dropdown-item,
        input,
        textarea,
        select,
        button {

            transition:
                background-color var(--transition-normal),
                color var(--transition-normal),
                border-color var(--transition-normal),
                box-shadow var(--transition-normal);
        }


        /* =====================================================
           PAGE LOAD
        ===================================================== */

        @keyframes pageFadeIn {

            from {

                opacity: 0;

                transform:
                    translateY(12px);

            }

            to {

                opacity: 1;

                transform:
                    translateY(0);

            }

        }


        .content {

            animation:
                pageFadeIn 0.45s ease both;
        }


        /* =====================================================
           SIDEBAR
        ===================================================== */

        .sidebar {

            position: fixed;

            top: 0;
            left: 0;

            width: var(--sidebar-width);
            height: 100vh;

            background: var(--bg-card);

            border-right:
                1px solid var(--border-color);

            z-index: 1000;

            overflow-y: auto;

            scrollbar-width: thin;

            transition:
                transform 0.35s cubic-bezier(.4, 0, .2, 1),
                background-color var(--transition-normal),
                border-color var(--transition-normal),
                box-shadow var(--transition-normal);
        }


        .sidebar::-webkit-scrollbar {
            width: 5px;
        }


        .sidebar::-webkit-scrollbar-thumb {

            background: #cbd5e1;

            border-radius: 10px;

            transition:
                background-color var(--transition-normal);
        }


        /* =====================================================
           SIDEBAR BRAND
        ===================================================== */

        .sidebar-brand {

            padding: 22px 24px;

            border-bottom:
                1px solid var(--border-color);

            display: flex;

            align-items: center;

            gap: 10px;
        }


        .sidebar-brand .logo-icon {

            width: 40px;
            height: 40px;

            background: var(--primary);

            color: #ffffff;

            border-radius: 10px;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 20px;

            transition:
                transform var(--transition-normal),
                background-color var(--transition-normal);
        }


        .sidebar-brand:hover .logo-icon {

            transform:
                rotate(-5deg) scale(1.08);
        }


        .sidebar-brand h5 {

            font-size: 16px;

            font-weight: 700;

            margin: 0;

            color: var(--text-main);
        }


        .sidebar-brand small {

            font-size: 11px;

            color: var(--text-muted);
        }


        /* =====================================================
           SIDEBAR SECTION
        ===================================================== */

        .sidebar-section {
            padding: 8px 16px;
        }


        .sidebar-label {

            font-size: 11px;

            font-weight: 700;

            letter-spacing: 1px;

            color: var(--text-muted);

            padding:
                16px 12px 8px;

            text-transform: uppercase;
        }


        /* =====================================================
           SIDEBAR LINK
        ===================================================== */

        .sidebar-link {

            display: flex;

            align-items: center;

            gap: 12px;

            padding: 11px 14px;

            margin-bottom: 2px;

            border-radius: 10px;

            text-decoration: none;

            color: var(--text-secondary);

            font-size: 14px;

            font-weight: 500;

            position: relative;

            transition:
                background-color var(--transition-fast),
                color var(--transition-fast),
                transform var(--transition-fast),
                box-shadow var(--transition-fast);
        }


        .sidebar-link i {

            font-size: 17px;

            width: 20px;

            text-align: center;

            transition:
                transform var(--transition-fast);
        }


        .sidebar-link:hover {

            background:
                var(--primary-soft);

            color:
                var(--primary);

            transform:
                translateX(4px);
        }


        .sidebar-link:hover i {

            transform:
                scale(1.12);
        }


        .sidebar-link.active {

            background:
                var(--primary);

            color:
                #ffffff;

            box-shadow:
                0 5px 15px rgba(79, 70, 229, 0.28);

            transform:
                translateX(0);
        }


        .sidebar-link.active::before {

            content: '';

            position: absolute;

            left: -16px;

            top: 50%;

            transform:
                translateY(-50%);

            width: 4px;

            height: 22px;

            background:
                var(--primary);

            border-radius:
                0 4px 4px 0;

            animation:
                activeBar 0.3s ease;
        }


        @keyframes activeBar {

            from {

                height: 0;

                opacity: 0;

            }

            to {

                height: 22px;

                opacity: 1;

            }
        }


        /* =====================================================
           MAIN
        ===================================================== */

        .main {

            margin-left:
                var(--sidebar-width);

            min-height: 100vh;

            display: flex;

            flex-direction: column;

            background:
                var(--bg-body);

            transition:
                background-color var(--transition-normal);
        }


        /* =====================================================
           TOPBAR
        ===================================================== */

        .topbar {

            height:
                var(--topbar-height);

            background:
                var(--bg-card);

            border-bottom:
                1px solid var(--border-color);

            display: flex;

            align-items: center;

            justify-content: space-between;

            padding: 0 28px;

            position: sticky;

            top: 0;

            z-index: 999;

            backdrop-filter:
                blur(10px);
        }


        .topbar h5 {

            font-size: 18px;

            font-weight: 700;

            margin: 0;

            color:
                var(--text-main);
        }


        .topbar-toggle {

            display: none;

            background: none;

            border: none;

            font-size: 22px;

            color:
                var(--text-main);

            transition:
                transform var(--transition-fast),
                color var(--transition-fast);
        }


        .topbar-toggle:hover {

            transform:
                scale(1.15);
        }


        /* =====================================================
           ICON BUTTON
        ===================================================== */

        .icon-btn {

            width: 42px;
            height: 42px;

            border-radius: 12px;

            border:
                1px solid var(--border-color);

            background:
                transparent;

            display: flex;

            align-items: center;

            justify-content: center;

            color:
                var(--text-secondary);

            position: relative;

            transition:
                background-color var(--transition-fast),
                color var(--transition-fast),
                border-color var(--transition-fast),
                transform var(--transition-fast),
                box-shadow var(--transition-fast);
        }


        .icon-btn:hover {

            background:
                var(--primary-soft);

            color:
                var(--primary);

            border-color:
                transparent;

            transform:
                translateY(-2px);

            box-shadow:
                0 5px 12px rgba(79, 70, 229, 0.12);
        }


        .icon-btn:active {

            transform:
                translateY(0) scale(0.94);
        }


        .icon-btn .dot {

            position: absolute;

            top: 9px;

            right: 10px;

            width: 8px;

            height: 8px;

            background:
                #ef4444;

            border-radius: 50%;

            border:
                2px solid var(--bg-card);

            animation:
                notificationPulse 1.8s infinite;
        }


        @keyframes notificationPulse {

            0%,
            100% {

                transform:
                    scale(1);

                opacity: 1;

            }

            50% {

                transform:
                    scale(1.35);

                opacity: 0.65;

            }
        }


        /* =====================================================
           THEME ICON
        ===================================================== */

        #themeToggle i {

            display: inline-block;

            transition:
                transform 0.4s cubic-bezier(.4, 0, .2, 1),
                opacity 0.2s ease;
        }


        /* =====================================================
           USER PROFILE
        ===================================================== */

        .user-box {

            display: flex;

            align-items: center;

            gap: 10px;

            padding: 6px;

            border-radius: 14px;

            transition:
                background-color var(--transition-fast);
        }


        .user-box:hover {

            background:
                var(--primary-soft);
        }


        /* =====================================================
           USER AVATAR
        ===================================================== */

        .user-avatar {

            width: 40px;
            height: 40px;

            min-width: 40px;

            border-radius: 12px;

            background:
                linear-gradient(135deg,
                    #6366f1,
                    #8b5cf6);

            color: #ffffff;

            display: flex;

            align-items: center;

            justify-content: center;

            overflow: hidden;

            font-weight: 700;

            font-size: 15px;

            transition:
                transform var(--transition-normal),
                box-shadow var(--transition-normal),
                background-color var(--transition-normal);
        }


        .user-avatar img {

            width: 100%;

            height: 100%;

            object-fit: cover;

            display: block;
        }


        .user-avatar i {

            font-size: 20px;

            color: #ffffff;
        }


        .user-box:hover .user-avatar {

            transform:
                scale(1.06);

            box-shadow:
                0 5px 15px rgba(99, 102, 241, 0.25);
        }


        .user-box .name {

            font-size: 14px;

            font-weight: 600;

            color:
                var(--text-main);

            line-height: 1.2;
        }


        .user-box .role {

            font-size: 12px;

            color:
                var(--text-muted);
        }


        /* =====================================================
           LOGOUT
        ===================================================== */

        .logout-btn {

            width: 38px;
            height: 38px;

            border-radius: 10px;

            display: flex;

            align-items: center;

            justify-content: center;

            border:
                1px solid #fecaca;

            background:
                #ffffff;

            color:
                #dc2626;

            transition:
                all var(--transition-fast);
        }


        .logout-btn:hover {

            background:
                #dc2626;

            color:
                #ffffff;

            border-color:
                #dc2626;

            transform:
                translateY(-2px) rotate(-3deg);
        }


        /* =====================================================
           CONTENT
        ===================================================== */

        .content {

            padding: 28px;

            flex: 1;

            background:
                var(--bg-body);

            transition:
                background-color var(--transition-normal);
        }


        /* =====================================================
           CARD
        ===================================================== */

        .card {

            background:
                var(--bg-card);

            color:
                var(--text-main);

            border:
                1px solid var(--border-color);

            transition:
                background-color var(--transition-normal),
                color var(--transition-normal),
                border-color var(--transition-normal),
                box-shadow var(--transition-normal),
                transform var(--transition-normal);
        }


        .card:hover {

            box-shadow:
                0 10px 28px rgba(0, 0, 0, 0.08);

            transform:
                translateY(-2px);
        }


        .card h1,
        .card h2,
        .card h3,
        .card h4,
        .card h5,
        .card h6 {

            color:
                var(--text-main);
        }


        .text-muted {

            color:
                var(--text-muted) !important;
        }


        /* =====================================================
           TABLE
        ===================================================== */

        .table {

            color:
                var(--text-main);

            border-color:
                var(--border-color);

            transition:
                background-color var(--transition-normal),
                color var(--transition-normal),
                border-color var(--transition-normal);
        }


        .table thead {

            color:
                var(--text-main);
        }


        .table tbody {

            color:
                var(--text-main);
        }


        .table tbody tr {

            transition:
                background-color var(--transition-fast),
                color var(--transition-fast),
                transform var(--transition-fast);
        }


        .table tbody tr:hover {

            transform:
                translateX(2px);

            background:
                var(--primary-soft);
        }


        /* =====================================================
           FORM
        ===================================================== */

        .form-control,
        .form-select {

            background:
                var(--bg-card);

            color:
                var(--text-main);

            border-color:
                var(--border-color);

            transition:
                background-color var(--transition-normal),
                color var(--transition-normal),
                border-color var(--transition-fast),
                box-shadow var(--transition-fast),
                transform var(--transition-fast);
        }


        .form-control::placeholder {

            color:
                var(--text-muted);
        }


        .form-control:focus,
        .form-select:focus {

            background:
                var(--bg-card);

            color:
                var(--text-main);

            border-color:
                var(--primary);

            box-shadow:
                0 0 0 0.2rem rgba(79, 70, 229, 0.12);

            transform:
                translateY(-1px);
        }


        /* =====================================================
           DARK MODE
        ===================================================== */

        [data-theme="dark"] {

            --bg-body: #0b1120;

            --bg-card: #111827;

            --text-main: #ffffff;

            --text-secondary: #e2e8f0;

            --text-muted: #94a3b8;

            --border-color: #334155;

            --primary: #6366f1;

            --primary-soft:
                rgba(99, 102, 241, 0.15);
        }


        [data-theme="dark"] body {

            background:
                #0b1120;

            color:
                #ffffff;
        }


        [data-theme="dark"] .main {

            background:
                #0b1120;
        }


        [data-theme="dark"] .content {

            background:
                #0b1120;
        }


        [data-theme="dark"] .sidebar {

            background:
                #111827;

            border-color:
                #334155;
        }


        [data-theme="dark"] .sidebar-brand {

            background:
                #111827;

            border-color:
                #334155;
        }


        [data-theme="dark"] .sidebar-brand h5 {

            color:
                #ffffff;
        }


        [data-theme="dark"] .sidebar-brand small {

            color:
                #94a3b8;
        }


        [data-theme="dark"] .sidebar-label {

            color:
                #94a3b8;
        }


        [data-theme="dark"] .sidebar-link {

            color:
                #e2e8f0;
        }


        [data-theme="dark"] .sidebar-link:hover {

            background:
                rgba(99, 102, 241, 0.15);

            color:
                #a5b4fc;
        }


        [data-theme="dark"] .sidebar-link.active {

            background:
                #6366f1;

            color:
                #ffffff;
        }


        [data-theme="dark"] .topbar {

            background:
                #111827;

            border-color:
                #334155;
        }


        [data-theme="dark"] .topbar h5 {

            color:
                #ffffff;
        }


        [data-theme="dark"] .card {

            background:
                #111827;

            color:
                #ffffff;

            border-color:
                #334155 !important;
        }


        [data-theme="dark"] .card h1,
        [data-theme="dark"] .card h2,
        [data-theme="dark"] .card h3,
        [data-theme="dark"] .card h4,
        [data-theme="dark"] .card h5,
        [data-theme="dark"] .card h6 {

            color:
                #ffffff;
        }


        [data-theme="dark"] .card p {

            color:
                #e2e8f0;
        }


        [data-theme="dark"] .text-muted {

            color:
                #94a3b8 !important;
        }


        /* =====================================================
           DARK TABLE
        ===================================================== */

        [data-theme="dark"] .table {

            --bs-table-bg:
                #111827;

            --bs-table-color:
                #ffffff;

            --bs-table-border-color:
                #334155;

            color:
                #ffffff;
        }


        [data-theme="dark"] .table thead {

            background:
                #0b1120;

            color:
                #ffffff;
        }


        [data-theme="dark"] .table tbody {

            color:
                #e2e8f0;
        }


        [data-theme="dark"] .table tbody tr {

            border-color:
                #334155;
        }


        [data-theme="dark"] .table tbody tr:hover {

            background:
                rgba(99, 102, 241, 0.12);
        }


        /* =====================================================
           DARK FORM
        ===================================================== */

        [data-theme="dark"] .form-control,
        [data-theme="dark"] .form-select {

            background:
                #0b1120;

            color:
                #ffffff;

            border-color:
                #334155;
        }


        [data-theme="dark"] .form-control::placeholder {

            color:
                #64748b;
        }


        [data-theme="dark"] .form-control:focus,
        [data-theme="dark"] .form-select:focus {

            background:
                #0b1120;

            color:
                #ffffff;

            border-color:
                #6366f1;

            box-shadow:
                0 0 0 0.2rem rgba(99, 102, 241, 0.15);
        }


        /* =====================================================
           DARK ICON BUTTON
        ===================================================== */

        [data-theme="dark"] .icon-btn {

            background:
                #111827;

            color:
                #ffffff;

            border-color:
                #334155;
        }


        [data-theme="dark"] .icon-btn:hover {

            background:
                #334155;

            color:
                #a5b4fc;
        }


        /* =====================================================
           DARK USER
        ===================================================== */

        [data-theme="dark"] .user-box .name {

            color:
                #ffffff;
        }


        [data-theme="dark"] .user-box .role {

            color:
                #94a3b8;
        }


        /* =====================================================
           DARK LOGOUT
        ===================================================== */

        [data-theme="dark"] .logout-btn {

            background:
                #111827;

            color:
                #f87171;

            border-color:
                #7f1d1d;
        }


        [data-theme="dark"] .logout-btn:hover {

            background:
                #dc2626;

            color:
                #ffffff;
        }


        /* =====================================================
           DARK BOOTSTRAP WHITE
        ===================================================== */

        [data-theme="dark"] .bg-white {

            background:
                #111827 !important;
        }


        /* =====================================================
           DARK DROPDOWN
        ===================================================== */

        [data-theme="dark"] .dropdown-menu {

            background:
                #111827;

            border-color:
                #334155;
        }


        [data-theme="dark"] .dropdown-item {

            color:
                #e2e8f0;
        }


        [data-theme="dark"] .dropdown-item:hover {

            background:
                #334155;

            color:
                #ffffff;
        }


        /* =====================================================
           RESPONSIVE
        ===================================================== */

        @media (max-width: 991.98px) {

            .sidebar {

                transform:
                    translateX(-100%);
            }


            .sidebar.show {

                transform:
                    translateX(0);

                box-shadow:
                    0 0 40px rgba(0, 0, 0, 0.15);
            }


            .main {

                margin-left: 0;
            }


            .topbar-toggle {

                display: block;
            }


            .topbar {

                padding:
                    0 16px;
            }


            .content {

                padding:
                    18px;
            }
        }


        /* =====================================================
           MOBILE SIDEBAR
        ===================================================== */

        @media (max-width: 991.98px) {

            .sidebar {

                transition:
                    transform 0.4s cubic-bezier(.4, 0, .2, 1),
                    background-color var(--transition-normal),
                    box-shadow var(--transition-normal);
            }
        }


        /* =====================================================
           REDUCE MOTION
        ===================================================== */

        @media (prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {

                transition:
                    none !important;

                animation:
                    none !important;
            }
        }
    </style>


    @stack('styles')

</head>


<body>


    {{-- =====================================================
         SIDEBAR
    ====================================================== --}}

    <aside class="sidebar" id="sidebar">

        <div class="sidebar-brand">

            <div class="logo-icon">

                <i class="bi bi-pc-display"></i>

            </div>

            <div>

                <h5>
                    Computer Shop
                </h5>

                <small>
                    Admin Panel
                </small>

            </div>

        </div>


        <div class="sidebar-section">

            <div class="sidebar-label">
                Main
            </div>


            <a href="{{ route('admin.dashboard') }}"
                class="sidebar-link
               {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">

                <i class="bi bi-grid-1x2-fill"></i>

                Dashboard

            </a>


            <div class="sidebar-label">
                Management
            </div>


            <a href="{{ route('admin.categories.index') }}"
                class="sidebar-link
               {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">

                <i class="bi bi-folder2-open"></i>

                Category

            </a>


            <a href="{{ route('admin.brands.index') }}"
                class="sidebar-link
               {{ request()->routeIs('admin.brands.*') ? 'active' : '' }}">

                <i class="bi bi-tags"></i>

                Brand

            </a>


            <a href="{{ route('admin.models.index') }}"
                class="sidebar-link
               {{ request()->routeIs('admin.models.*') ? 'active' : '' }}">

                <i class="bi bi-cpu"></i>

                Model

            </a>


            <a href="{{ route('admin.products.index') }}"
                class="sidebar-link
               {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">

                <i class="bi bi-box-seam"></i>

                Product

            </a>


          


           
             <a href="{{ route('admin.delivery-methods.index') }}"
                class="sidebar-link
               {{ request()->routeIs('admin.deliverys.*') ? 'active' : '' }}">

                <i class="bi bi-cart-check"></i>

                Delivery

            </a>
              <a href="{{ route('admin.customers.index') }}"
                class="sidebar-link
               {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">

                <i class="bi bi-people"></i>

                Customer

            </a>
             <a href="{{ route('admin.orders.index') }}"
                class="sidebar-link
               {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">

                <i class="bi bi-cart-check"></i>

                Order

            </a>


          

        </div>

    </aside>


    {{-- =====================================================
         MAIN
    ====================================================== --}}

    <div class="main">


        <header class="topbar">

            <div class="d-flex align-items-center gap-3">

                <button class="topbar-toggle" id="sidebarToggle" type="button">

                    <i class="bi bi-list"></i>

                </button>


                <h5>
                    Admin Panel
                </h5>

            </div>


            <div class="d-flex align-items-center gap-2 gap-md-3">


                {{-- =================================================
                     THEME
                ================================================== --}}

                <button class="icon-btn" id="themeToggle" type="button" title="Toggle theme">

                    <i class="bi bi-moon-stars"></i>

                </button>


                {{-- =================================================
                     NOTIFICATION
                ================================================== --}}

                <button class="icon-btn" type="button" title="Notifications">

                    <i class="bi bi-bell"></i>

                    <span class="dot"></span>

                </button>


                {{-- =================================================
                     USER PROFILE
                ================================================== --}}

                
                <a href="{{ route('admin.profiles.index') }}" class="user-box text-decoration-none">

                    <div class="user-avatar">

                        @if (Auth::check() && Auth::user()->image)
                            <img src="{{ asset('storage/' . Auth::user()->image) }}" alt="{{ Auth::user()->name }}"
                                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">

                            <i class="bi bi-person-fill" style="display:none;">
                            </i>
                        @else
                            <i class="bi bi-person-fill"></i>
                        @endif

                    </div>


                    <div class="d-none d-md-block">

                        <div class="name">
                            {{ Auth::user()->name }}
                        </div>

                        <div class="role">
                            Administrator
                        </div>

                    </div>

                </a>


                <form action="{{ route('logout') }}" method="POST" class="ms-1"
                    onsubmit="return confirm('Are you sure you want to logout?')">

                    @csrf

                    <button type="submit" class="logout-btn" title="Logout">

                        <i class="bi bi-box-arrow-right"></i>

                    </button>

                </form>



            </div>

        </header>


        {{-- =====================================================
             PAGE CONTENT
        ====================================================== --}}

        <main class="content">

            @yield('content')

        </main>


    </div>


    {{-- =====================================================
         BOOTSTRAP JS
    ====================================================== --}}

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


    <script>
        /* =================================================
               SIDEBAR
            ================================================= */

        const sidebar =
            document.getElementById('sidebar');

        const sidebarToggle =
            document.getElementById('sidebarToggle');


        sidebarToggle?.addEventListener(
            'click',
            () => {

                sidebar.classList.toggle('show');

            }
        );


        /* =================================================
           CLOSE SIDEBAR OUTSIDE
        ================================================= */

        document.addEventListener(
            'click',
            (e) => {

                if (

                    window.innerWidth < 992 &&

                    sidebar.classList.contains('show') &&

                    !sidebar.contains(e.target) &&

                    !sidebarToggle.contains(e.target)

                ) {

                    sidebar.classList.remove('show');

                }

            }
        );


        /* =================================================
           THEME
        ================================================= */

        const themeToggle =
            document.getElementById('themeToggle');

        const themeIcon =
            themeToggle.querySelector('i');


        const savedTheme =
            localStorage.getItem('theme') || 'light';


        document.documentElement.setAttribute(
            'data-theme',
            savedTheme
        );


        updateThemeIcon(
            savedTheme,
            false
        );


        /* =================================================
           THEME TOGGLE
        ================================================= */

        themeToggle.addEventListener(
            'click',
            () => {

                const current =
                    document.documentElement
                    .getAttribute('data-theme');


                const next =
                    current === 'dark' ?
                    'light' :
                    'dark';


                themeIcon.style.opacity =
                    '0';

                themeIcon.style.transform =
                    'rotate(180deg) scale(0.4)';


                document.documentElement
                    .setAttribute(
                        'data-theme',
                        next
                    );


                localStorage.setItem(
                    'theme',
                    next
                );


                setTimeout(
                    () => {

                        updateThemeIcon(
                            next,
                            true
                        );

                    },
                    180
                );

            }
        );


        /* =================================================
           UPDATE THEME ICON
        ================================================= */

        function updateThemeIcon(
            theme,
            animate = true
        ) {

            if (animate) {

                themeIcon.style.opacity =
                    '0';

                themeIcon.style.transform =
                    'rotate(180deg) scale(0.4)';
            }


            setTimeout(
                () => {

                    if (theme === 'dark') {

                        themeIcon.className =
                            'bi bi-sun-fill';

                    } else {

                        themeIcon.className =
                            'bi bi-moon-stars';

                    }


                    themeIcon.style.opacity =
                        '1';

                    themeIcon.style.transform =
                        'rotate(0deg) scale(1)';

                },
                animate ? 150 : 0
            );

        }
    </script>


    @stack('scripts')

</body>

</html>
