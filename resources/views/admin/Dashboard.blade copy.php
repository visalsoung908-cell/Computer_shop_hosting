@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')

<div class="container-fluid dashboard-page">

    {{-- =====================================================
        PAGE HEADER
    ====================================================== --}}

    <div class="dashboard-header">

        <div>
            <h2 class="dashboard-title">
                <i class="bi bi-speedometer2"></i>
                Admin Dashboard
            </h2>

            <p class="dashboard-muted">
                Welcome to Computer Shop Admin Panel
            </p>
        </div>

        <div class="dashboard-date">
            <i class="bi bi-calendar3"></i>
            {{ now()->format('M d, Y') }}
        </div>

    </div>


    {{-- =====================================================
        TOP STATISTICS
    ====================================================== --}}

    <div class="row dashboard-row">

        {{-- TOTAL ORDERS --}}
        <div class="col-xl-3 col-md-6">

            <div class="dashboard-stat-card">

                <div class="stat-content">

                    <div>

                        <div class="stat-label">
                            Total Orders
                        </div>

                        <div class="stat-number">
                            {{ $totalOrders->total() }}
                        </div>

                    </div>

                    <div class="stat-icon stat-primary">
                        <i class="bi bi-cart-check"></i>
                    </div>

                </div>

                <a
                    href="{{ route('admin.orders.index') }}"
                    class="stat-link"
                >
                    View Orders
                    <i class="bi bi-arrow-right"></i>
                </a>

            </div>

        </div>


        {{-- TOTAL PRODUCTS --}}
        <div class="col-xl-3 col-md-6">

            <div class="dashboard-stat-card">

                <div class="stat-content">

                    <div>

                        <div class="stat-label">
                            Total Products
                        </div>

                        <div class="stat-number">
                            {{ $totalProducts }}
                        </div>

                    </div>

                    <div class="stat-icon stat-success">
                        <i class="bi bi-laptop"></i>
                    </div>

                </div>

                <a
                    href="{{ route('admin.products.index') }}"
                    class="stat-link stat-link-success"
                >
                    View Products
                    <i class="bi bi-arrow-right"></i>
                </a>

            </div>

        </div>


        {{-- TOTAL PURCHASE COST --}}
        <div class="col-xl-3 col-md-6">

            <div class="dashboard-stat-card">

                <div class="stat-content">

                    <div>

                        <div class="stat-label">
                            Purchase Cost
                        </div>

                        <div class="stat-number purchase-cost-number">
                            ${{ number_format($totalPurchaseCost ?? 0, 2) }}
                        </div>

                    </div>

                    <div class="stat-icon stat-warning">
                        <i class="bi bi-cash-stack"></i>
                    </div>

                </div>

                <a
                    href="{{ route('admin.products.index') }}"
                    class="stat-link stat-link-warning"
                >
                    View Products
                    <i class="bi bi-arrow-right"></i>
                </a>

            </div>

        </div>


        {{-- TOTAL CUSTOMERS --}}
        <div class="col-xl-3 col-md-6">

            <div class="dashboard-stat-card">

                <div class="stat-content">

                    <div>

                        <div class="stat-label">
                            Total Customers
                        </div>

                        <div class="stat-number">
                            {{ $totalCustomers }}
                        </div>

                    </div>

                    <div class="stat-icon stat-warning">
                        <i class="bi bi-people"></i>
                    </div>

                </div>

                <a
                    href="{{ route('admin.customers.index') }}"
                    class="stat-link stat-link-warning"
                >
                    View Customers
                    <i class="bi bi-arrow-right"></i>
                </a>

            </div>

        </div>


        {{-- TOTAL CATEGORIES --}}
        <div class="col-xl-3 col-md-6">

            <div class="dashboard-stat-card">

                <div class="stat-content">

                    <div>

                        <div class="stat-label">
                            Total Categories
                        </div>

                        <div class="stat-number">
                            {{ $totalCategories }}
                        </div>

                    </div>

                    <div class="stat-icon stat-danger">
                        <i class="bi bi-grid"></i>
                    </div>

                </div>

                <a
                    href="{{ route('admin.categories.index') }}"
                    class="stat-link stat-link-danger"
                >
                    View Categories
                    <i class="bi bi-arrow-right"></i>
                </a>

            </div>

        </div>

    </div>


    {{-- =====================================================
        SALES
    ====================================================== --}}

    <div class="row dashboard-row">

        {{-- TODAY SALE --}}
        <div class="col-xl-6">

            <div class="sale-card">

                <div class="sale-left">

                    <div class="sale-icon sale-green">
                        <i class="bi bi-cash-stack"></i>
                    </div>

                    <div>

                        <div class="sale-label">
                            Today Sale
                        </div>

                        <div class="sale-number">
                            ${{ number_format($todaySale ?? 0, 2) }}
                        </div>

                        <div class="sale-description">
                            Paid orders today
                        </div>

                    </div>

                </div>

                <div class="sale-right">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>

            </div>

        </div>


        {{-- MONTHLY SALE --}}
        <div class="col-xl-6">

            <div class="sale-card">

                <div class="sale-left">

                    <div class="sale-icon sale-blue">
                        <i class="bi bi-calendar-check"></i>
                    </div>

                    <div>

                        <div class="sale-label">
                            Monthly Sale
                        </div>

                        <div class="sale-number">
                            ${{ number_format($monthlySale ?? 0, 2) }}
                        </div>

                        <div class="sale-description">
                            Paid orders this month
                        </div>

                    </div>

                </div>

                <div class="sale-right">
                    <i class="bi bi-bar-chart-line"></i>
                </div>

            </div>

        </div>

    </div>


    {{-- =====================================================
        MAIN DASHBOARD
    ====================================================== --}}

    <div class="row dashboard-row main-dashboard">

        {{-- SALES CHART --}}
        <div class="col-xl-7">

            <div class="dashboard-card chart-card">

                <div class="card-header-custom">

                    <div>

                        <h5>
                            <i class="bi bi-graph-up"></i>
                            Sales Overview
                        </h5>

                        <p>
                            Sales performance for the last 7 days
                        </p>

                    </div>

                    <span class="chart-period">
                        <i class="bi bi-calendar3"></i>
                        7 Days
                    </span>

                </div>

                <div class="chart-body">

                    <div id="salesChart"></div>

                </div>

            </div>

        </div>


        {{-- RECENT ORDERS --}}
        <div class="col-xl-5">

            <div class="dashboard-card recent-card">

                <div class="card-header-custom">

                    <div>

                        <h5>
                            <i class="bi bi-clock-history"></i>
                            Recent Orders
                        </h5>

                        <p>
                            Latest customer orders
                        </p>

                    </div>

                    <a
                        href="{{ route('admin.orders.index') }}"
                        class="view-all"
                    >
                        View All
                    </a>

                </div>


                <div class="recent-orders">

                    @forelse($recentOrders as $order)

                        <a
                            href="{{ route('admin.orders.show', $order->id) }}"
                            class="recent-order-item"
                        >

                            {{-- CUSTOMER AVATAR --}}
                            <div class="recent-avatar">

                                {{
                                    strtoupper(
                                        substr(
                                            optional($order->customer)->name ?? 'C',
                                            0,
                                            1
                                        )
                                    )
                                }}

                            </div>


                            {{-- ORDER INFO --}}
                            <div class="recent-info">

                                <div class="recent-top">

                                    <strong>
                                        #{{ $order->id }}
                                    </strong>

                                    <span class="recent-amount">
                                        ${{ number_format($order->total_amount ?? 0, 2) }}
                                    </span>

                                </div>

                                <div class="recent-customer">

                                    {{ optional($order->customer)->name ?? 'Unknown Customer' }}

                                </div>

                                <div class="recent-date">

                                    <i class="bi bi-calendar3"></i>

                                    {{
                                        $order->order_date
                                            ? \Carbon\Carbon::parse($order->order_date)->format('M d, Y')
                                            : '-'
                                    }}

                                </div>

                            </div>


                            {{-- STATUS --}}
                            <div class="recent-status">

                                @if($order->status === 'pending')

                                    <span class="mini-status pending">
                                        Pending
                                    </span>

                                @elseif($order->status === 'confirmed')

                                    <span class="mini-status confirmed">
                                        Confirmed
                                    </span>

                                @elseif($order->status === 'delivered')

                                    <span class="mini-status delivered">
                                        Delivered
                                    </span>

                                @elseif($order->status === 'cancelled')

                                    <span class="mini-status cancelled">
                                        Cancelled
                                    </span>

                                @else

                                    <span class="mini-status pending">
                                        {{ ucfirst($order->status ?? 'Pending') }}
                                    </span>

                                @endif

                            </div>


                            <i class="bi bi-chevron-right recent-arrow"></i>

                        </a>

                    @empty

                        <div class="empty-orders">

                            <i class="bi bi-cart-x"></i>

                            <h6>
                                No Orders Found
                            </h6>

                            <p>
                                There are no orders yet.
                            </p>

                        </div>

                    @endforelse

                </div>

            </div>

        </div>

    </div>


    {{-- =====================================================
        STORE OVERVIEW
    ====================================================== --}}

    <div class="dashboard-card overview-card">

        <div class="overview-content">


            {{-- ORDERS --}}
            <div class="overview-item">

                <div class="overview-icon overview-primary">
                    <i class="bi bi-cart-check"></i>
                </div>

                <div>

                    <div class="overview-number">
                        {{ $totalOrders }}
                    </div>

                    <div class="overview-label">
                        Orders
                    </div>

                </div>

            </div>


            {{-- PRODUCTS --}}
            <div class="overview-item">

                <div class="overview-icon overview-success">
                    <i class="bi bi-laptop"></i>
                </div>

                <div>

                    <div class="overview-number">
                        {{ $totalProducts }}
                    </div>

                    <div class="overview-label">
                        Products
                    </div>

                </div>

            </div>


            {{-- CUSTOMERS --}}
            <div class="overview-item">

                <div class="overview-icon overview-warning">
                    <i class="bi bi-people"></i>
                </div>

                <div>

                    <div class="overview-number">
                        {{ $totalCustomers }}
                    </div>

                    <div class="overview-label">
                        Customers
                    </div>

                </div>

            </div>


            {{-- CATEGORIES --}}
            <div class="overview-item">

                <div class="overview-icon overview-danger">
                    <i class="bi bi-grid"></i>
                </div>

                <div>

                    <div class="overview-number">
                        {{ $totalCategories }}
                    </div>

                    <div class="overview-label">
                        Categories
                    </div>

                </div>

            </div>


        </div>

    </div>

</div>

@endsection



{{-- =========================================================
    APEXCHARTS
========================================================= --}}

@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<script>

document.addEventListener('DOMContentLoaded', function () {

    const chartElement = document.querySelector('#salesChart');

    if (!chartElement) {
        return;
    }


    const labels = @json($chartLabels ?? []);

    const sales = @json($chartSales ?? []);


    const isDarkMode =
        document.documentElement.getAttribute('data-theme') === 'dark';


    const textColor =
        isDarkMode
            ? '#cbd5e1'
            : '#64748b';


    const gridColor =
        isDarkMode
            ? '#334155'
            : '#e2e8f0';


    const options = {

        chart: {

            type: 'area',

            height: 245,

            toolbar: {
                show: false
            },

            zoom: {
                enabled: false
            },

            animations: {

                enabled: true,

                easing: 'easeinout',

                speed: 600

            }

        },


        series: [

            {
                name: 'Sales',
                data: sales
            }

        ],


        xaxis: {

            categories: labels,

            labels: {

                style: {

                    colors: textColor,

                    fontSize: '11px'

                }

            },

            axisBorder: {
                show: false
            },

            axisTicks: {
                show: false
            }

        },


        yaxis: {

            labels: {

                style: {

                    colors: textColor,

                    fontSize: '11px'

                },

                formatter: function (value) {

                    return '$' +
                        Number(value).toLocaleString(
                            undefined,
                            {
                                minimumFractionDigits: 0,
                                maximumFractionDigits: 0
                            }
                        );

                }

            }

        },


        stroke: {

            curve: 'smooth',

            width: 3

        },


        fill: {

            type: 'gradient',

            gradient: {

                shadeIntensity: 1,

                opacityFrom: 0.40,

                opacityTo: 0.04,

                stops: [
                    0,
                    90,
                    100
                ]

            }

        },


        dataLabels: {
            enabled: false
        },


        grid: {

            borderColor: gridColor,

            strokeDashArray: 4,

            xaxis: {

                lines: {
                    show: false
                }

            }

        },


        tooltip: {

            theme: isDarkMode
                ? 'dark'
                : 'light',

            y: {

                formatter: function (value) {

                    return '$' +
                        Number(value).toLocaleString(
                            undefined,
                            {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            }
                        );

                }

            }

        },


        markers: {

            size: 3,

            hover: {
                size: 6
            }

        },


        responsive: [

            {

                breakpoint: 1200,

                options: {

                    chart: {
                        height: 250
                    }

                }

            },


            {

                breakpoint: 768,

                options: {

                    chart: {
                        height: 280
                    }

                }

            }

        ]

    };


    const salesChart =
        new ApexCharts(
            chartElement,
            options
        );


    salesChart.render();

});

</script>

@endpush



{{-- =========================================================
    CSS
========================================================= --}}

@push('styles')

<style>

/* =========================================================
   DASHBOARD
========================================================= */

.dashboard-page {

    color: var(--text-main);

    padding-top: 18px !important;

    padding-bottom: 18px !important;

    animation: dashboardFade .4s ease both;

}


@keyframes dashboardFade {

    from {

        opacity: 0;

        transform: translateY(8px);

    }

    to {

        opacity: 1;

        transform: translateY(0);

    }

}


/* =========================================================
   HEADER
========================================================= */

.dashboard-header {

    display: flex;

    align-items: center;

    justify-content: space-between;

    margin-bottom: 16px;

}


.dashboard-title {

    margin: 0;

    color: var(--text-main);

    font-size: 23px;

    font-weight: 700;

}


.dashboard-title i {

    margin-right: 5px;

    color: var(--primary);

}


.dashboard-muted {

    margin: 3px 0 0;

    color: var(--text-muted);

    font-size: 12px;

}


.dashboard-date {

    display: inline-flex;

    align-items: center;

    gap: 6px;

    padding: 7px 11px;

    border: 1px solid var(--border-color);

    border-radius: 7px;

    background: var(--bg-card);

    color: var(--text-muted);

    font-size: 11px;

}


/* =========================================================
   ROW
========================================================= */

.dashboard-row {

    margin-left: -6px;

    margin-right: -6px;

}


.dashboard-row > div {

    padding-left: 6px;

    padding-right: 6px;

    margin-bottom: 12px;

}


/* =========================================================
   STAT CARD
========================================================= */

.dashboard-stat-card {

    height: 100%;

    overflow: hidden;

    border: 1px solid var(--border-color);

    border-radius: 10px;

    background: var(--bg-card);

    box-shadow: 0 3px 12px rgba(15, 23, 42, .035);

    transition:
        transform .25s ease,
        box-shadow .25s ease;

}


.dashboard-stat-card:hover {

    transform: translateY(-2px);

    box-shadow:
        0 8px 20px rgba(15, 23, 42, .08);

}


.stat-content {

    min-height: 92px;

    display: flex;

    align-items: center;

    justify-content: space-between;

    padding: 15px 17px;

}


.stat-label {

    margin-bottom: 4px;

    color: var(--text-muted);

    font-size: 12px;

    font-weight: 500;

}


.stat-number {

    color: var(--text-main);

    font-size: 25px;

    font-weight: 700;

    line-height: 1;

}


.purchase-cost-number {

    font-size: 21px;

}


.stat-icon {

    width: 48px;

    height: 48px;

    display: flex;

    align-items: center;

    justify-content: center;

    flex-shrink: 0;

    border-radius: 12px;

}


.stat-icon i {

    font-size: 22px;

}


.stat-primary {

    background: rgba(79, 70, 229, .10);

    color: #4f46e5;

}


.stat-success {

    background: rgba(34, 197, 94, .10);

    color: #16a34a;

}


.stat-warning {

    background: rgba(245, 158, 11, .12);

    color: #d97706;

}


.stat-danger {

    background: rgba(239, 68, 68, .10);

    color: #dc2626;

}


.stat-link {

    display: flex;

    align-items: center;

    justify-content: space-between;

    padding: 9px 17px;

    border-top: 1px solid var(--border-color);

    color: #4f46e5;

    font-size: 11px;

    font-weight: 600;

    text-decoration: none;

}


.stat-link-success {

    color: #16a34a;

}


.stat-link-warning {

    color: #d97706;

}


.stat-link-danger {

    color: #dc2626;

}


.stat-link i {

    transition: transform .2s ease;

}


.stat-link:hover i {

    transform: translateX(3px);

}


/* =========================================================
   SALES CARD
========================================================= */

.sale-card {

    min-height: 98px;

    display: flex;

    align-items: center;

    justify-content: space-between;

    padding: 15px 18px;

    border: 1px solid var(--border-color);

    border-radius: 10px;

    background: var(--bg-card);

    box-shadow: 0 3px 12px rgba(15, 23, 42, .035);

    transition:
        transform .25s ease,
        box-shadow .25s ease;

}


.sale-card:hover {

    transform: translateY(-2px);

    box-shadow:
        0 8px 20px rgba(15, 23, 42, .08);

}


.sale-left {

    display: flex;

    align-items: center;

    gap: 13px;

}


.sale-icon {

    width: 48px;

    height: 48px;

    display: flex;

    align-items: center;

    justify-content: center;

    flex-shrink: 0;

    border-radius: 11px;

}


.sale-icon i {

    font-size: 23px;

}


.sale-green {

    background: rgba(34, 197, 94, .10);

    color: #16a34a;

}


.sale-blue {

    background: rgba(59, 130, 246, .10);

    color: #2563eb;

}


.sale-label {

    margin-bottom: 2px;

    color: var(--text-muted);

    font-size: 11px;

    font-weight: 500;

}


.sale-number {

    color: var(--text-main);

    font-size: 22px;

    font-weight: 700;

    line-height: 1.1;

}


.sale-description {

    color: var(--text-muted);

    font-size: 10px;

}


.sale-right {

    color: var(--text-muted);

    opacity: .25;

}


.sale-right i {

    font-size: 38px;

}


/* =========================================================
   DASHBOARD CARD
========================================================= */

.dashboard-card {

    height: 100%;

    overflow: hidden;

    border: 1px solid var(--border-color);

    border-radius: 10px;

    background: var(--bg-card);

    box-shadow: 0 3px 12px rgba(15, 23, 42, .035);

}


/* =========================================================
   CARD HEADER
========================================================= */

.card-header-custom {

    min-height: 57px;

    display: flex;

    align-items: center;

    justify-content: space-between;

    padding: 11px 16px;

    border-bottom: 1px solid var(--border-color);

}


.card-header-custom h5 {

    display: flex;

    align-items: center;

    gap: 6px;

    margin: 0;

    color: var(--text-main);

    font-size: 14px;

    font-weight: 700;

}


.card-header-custom h5 i {

    color: var(--primary);

}


.card-header-custom p {

    margin: 2px 0 0;

    color: var(--text-muted);

    font-size: 10px;

}


.chart-period {

    display: inline-flex;

    align-items: center;

    gap: 5px;

    padding: 5px 8px;

    border-radius: 6px;

    background: var(--primary-soft);

    color: var(--primary);

    font-size: 9px;

    font-weight: 600;

}


/* =========================================================
   CHART
========================================================= */

.chart-body {

    padding: 4px 12px 8px;

}


#salesChart {

    width: 100%;

}


/* =========================================================
   RECENT ORDERS
========================================================= */

.recent-card {

    min-height: 100%;

}


.view-all {

    color: var(--primary);

    font-size: 10px;

    font-weight: 600;

    text-decoration: none;

}


.view-all:hover {

    text-decoration: underline;

}


.recent-orders {

    padding: 2px 0;

}


.recent-order-item {

    min-height: 51px;

    display: flex;

    align-items: center;

    gap: 9px;

    position: relative;

    padding: 7px 13px;

    border-bottom: 1px solid var(--border-color);

    color: inherit;

    text-decoration: none;

    transition: background .2s ease;

}


.recent-order-item:last-child {

    border-bottom: 0;

}


.recent-order-item:hover {

    background: var(--primary-soft);

}


.recent-avatar {

    width: 31px;

    height: 31px;

    display: flex;

    align-items: center;

    justify-content: center;

    flex-shrink: 0;

    border-radius: 50%;

    background: var(--primary-soft);

    color: var(--primary);

    font-size: 10px;

    font-weight: 700;

}


.recent-info {

    min-width: 0;

    flex: 1;

}


.recent-top {

    display: flex;

    align-items: center;

    justify-content: space-between;

}


.recent-top strong {

    color: var(--primary);

    font-size: 10px;

}


.recent-amount {

    color: var(--text-main);

    font-size: 10px;

    font-weight: 700;

}


.recent-customer {

    overflow: hidden;

    color: var(--text-main);

    font-size: 10px;

    font-weight: 600;

    text-overflow: ellipsis;

    white-space: nowrap;

}


.recent-date {

    color: var(--text-muted);

    font-size: 8px;

}


.recent-date i {

    margin-right: 2px;

}


.recent-status {

    flex-shrink: 0;

}


.mini-status {

    display: inline-block;

    padding: 3px 6px;

    border-radius: 10px;

    font-size: 8px;

    font-weight: 600;

}


.mini-status.pending {

    background: rgba(245, 158, 11, .12);

    color: #d97706;

}


.mini-status.confirmed {

    background: rgba(59, 130, 246, .10);

    color: #2563eb;

}


.mini-status.delivered {

    background: rgba(34, 197, 94, .10);

    color: #16a34a;

}


.mini-status.cancelled {

    background: rgba(239, 68, 68, .10);

    color: #dc2626;

}


.recent-arrow {

    color: var(--text-muted);

    font-size: 9px;

}


/* =========================================================
   EMPTY ORDERS
========================================================= */

.empty-orders {

    padding: 25px 10px;

    text-align: center;

}


.empty-orders i {

    color: var(--text-muted);

    font-size: 30px;

}


.empty-orders h6 {

    margin: 7px 0 2px;

    color: var(--text-main);

    font-size: 12px;

}


.empty-orders p {

    margin: 0;

    color: var(--text-muted);

    font-size: 10px;

}


/* =========================================================
   STORE OVERVIEW
========================================================= */

.overview-card {

    margin-top: 0;

}


.overview-content {

    min-height: 68px;

    display: grid;

    grid-template-columns: repeat(4, 1fr);

}


.overview-item {

    display: flex;

    align-items: center;

    justify-content: center;

    gap: 10px;

    border-right: 1px solid var(--border-color);

}


.overview-item:last-child {

    border-right: 0;

}


.overview-icon {

    width: 35px;

    height: 35px;

    display: flex;

    align-items: center;

    justify-content: center;

    border-radius: 9px;

}


.overview-icon i {

    font-size: 16px;

}


.overview-primary {

    background: rgba(79, 70, 229, .10);

    color: #4f46e5;

}


.overview-success {

    background: rgba(34, 197, 94, .10);

    color: #16a34a;

}


.overview-warning {

    background: rgba(245, 158, 11, .12);

    color: #d97706;

}


.overview-danger {

    background: rgba(239, 68, 68, .10);

    color: #dc2626;

}


.overview-number {

    color: var(--text-main);

    font-size: 18px;

    font-weight: 700;

    line-height: 1;

}


.overview-label {

    margin-top: 3px;

    color: var(--text-muted);

    font-size: 9px;

}


/* =========================================================
   DARK MODE
========================================================= */

[data-theme="dark"] .dashboard-stat-card,
[data-theme="dark"] .sale-card,
[data-theme="dark"] .dashboard-card {

    background: #1e293b;

    border-color: #334155;

    box-shadow:
        0 3px 12px rgba(0, 0, 0, .15);

}


[data-theme="dark"] .dashboard-date {

    background: #1e293b;

    border-color: #334155;

}


[data-theme="dark"] .stat-primary {

    background: rgba(99, 102, 241, .15);

    color: #818cf8;

}


[data-theme="dark"] .stat-success {

    background: rgba(34, 197, 94, .15);

    color: #4ade80;

}


[data-theme="dark"] .stat-warning {

    background: rgba(245, 158, 11, .15);

    color: #fbbf24;

}


[data-theme="dark"] .stat-danger {

    background: rgba(239, 68, 68, .15);

    color: #f87171;

}


[data-theme="dark"] .sale-green {

    background: rgba(34, 197, 94, .15);

    color: #4ade80;

}


[data-theme="dark"] .sale-blue {

    background: rgba(59, 130, 246, .15);

    color: #60a5fa;

}


[data-theme="dark"] .stat-link-success {

    color: #4ade80;

}


[data-theme="dark"] .stat-link-warning {

    color: #fbbf24;

}


[data-theme="dark"] .stat-link-danger {

    color: #f87171;

}


[data-theme="dark"] .mini-status.pending {

    background: rgba(245, 158, 11, .15);

    color: #fbbf24;

}


[data-theme="dark"] .mini-status.confirmed {

    background: rgba(59, 130, 246, .15);

    color: #60a5fa;

}


[data-theme="dark"] .mini-status.delivered {

    background: rgba(34, 197, 94, .15);

    color: #4ade80;

}


[data-theme="dark"] .mini-status.cancelled {

    background: rgba(239, 68, 68, .15);

    color: #f87171;

}


/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 1199px) {

    .dashboard-page {

        padding-top: 15px !important;

    }

}


@media (max-width: 991px) {

    .main-dashboard > div {

        margin-bottom: 12px;

    }


    .overview-content {

        grid-template-columns: repeat(2, 1fr);

    }


    .overview-item {

        min-height: 60px;

        border-bottom: 1px solid var(--border-color);

    }


    .overview-item:nth-child(2) {

        border-right: 0;

    }


    .overview-item:nth-child(3),
    .overview-item:nth-child(4) {

        border-bottom: 0;

    }

}


@media (max-width: 767px) {

    .dashboard-page {

        padding-left: 10px !important;

        padding-right: 10px !important;

    }


    .dashboard-header {

        align-items: flex-start;

        flex-direction: column;

        gap: 8px;

    }


    .dashboard-title {

        font-size: 20px;

    }


    .dashboard-date {

        display: none;

    }


    .sale-card {

        min-height: 90px;

    }


    .sale-right {

        display: none;

    }


    .card-header-custom {

        padding: 10px 13px;

    }


    .chart-body {

        padding: 5px;

    }


    .recent-order-item {

        padding-left: 10px;

        padding-right: 10px;

    }

}


@media (max-width: 575px) {

    .stat-content {

        min-height: 85px;

        padding: 13px;

    }


    .stat-number {

        font-size: 22px;

    }


    .purchase-cost-number {

        font-size: 18px;

    }


    .stat-icon {

        width: 43px;

        height: 43px;

    }


    .stat-icon i {

        font-size: 19px;

    }


    .overview-content {

        grid-template-columns: 1fr;

    }


    .overview-item {

        justify-content: flex-start;

        padding-left: 25px;

        border-right: 0 !important;

        border-bottom: 1px solid var(--border-color);

    }


    .overview-item:last-child {

        border-bottom: 0;

    }


    .recent-status {

        display: none;

    }

}


/* =========================================================
   REDUCE MOTION
========================================================= */

@media (prefers-reduced-motion: reduce) {

    .dashboard-page,
    .dashboard-stat-card,
    .sale-card {

        animation: none;

        transition: none;

    }

}

</style>

@endpush