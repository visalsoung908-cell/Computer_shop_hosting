<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Model\Order;
use App\Model\Product;
use App\Model\User;
use App\Model\Category;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Display admin dashboard.
     */
    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | BASIC COUNTS
        |--------------------------------------------------------------------------
        */

        // Total paid orders: return a number, not a paginator
        $totalOrders = Order::where('payment_status', 'paid')
            ->count();

        // Total Products
        $totalProducts = Product::count();

        // Total Customers
        $totalCustomers = User::where('role', 'user')->count();

        // Total Categories
        $totalCategories = Category::count();

        /*
        |--------------------------------------------------------------------------
        | TOTAL PRODUCT PURCHASE COST
        |--------------------------------------------------------------------------
        */

        $totalPurchaseCost = Product::selectRaw(
            'SUM(cost_price * stock) as total'
        )->value('total') ?? 0;

        /*
        |--------------------------------------------------------------------------
        | TODAY SALE
        |--------------------------------------------------------------------------
        */

        $todaySale = Order::where('payment_status', 'paid')
            ->whereDate('order_date', today())
            ->sum('total_amount');

        /*
        |--------------------------------------------------------------------------
        | MONTHLY SALE
        |--------------------------------------------------------------------------
        */

        $monthlySale = Order::where('payment_status', 'paid')
            ->whereYear('order_date', now()->year)
            ->whereMonth('order_date', now()->month)
            ->sum('total_amount');

        /*
        |--------------------------------------------------------------------------
        | RECENT ORDERS
        |--------------------------------------------------------------------------
        */

        $recentOrders = Order::with('customer')
            ->latest('order_date')
            ->take(5)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | SALES CHART - LAST 7 DAYS
        |--------------------------------------------------------------------------
        */

        $chartLabels = [];
        $chartSales = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);

            $sale = Order::where('payment_status', 'paid')
                ->whereDate('order_date', $date)
                ->sum('total_amount');

            $chartLabels[] = $date->format('M d');
            $chartSales[] = (float) $sale;
        }

        /*
        |--------------------------------------------------------------------------
        | RETURN DASHBOARD
        |--------------------------------------------------------------------------
        */

        return view('admin.Dashboard', compact(
            'totalOrders',
            'totalProducts',
            'totalCustomers',
            'totalCategories',
            'totalPurchaseCost',
            'todaySale',
            'monthlySale',
            'recentOrders',
            'chartLabels',
            'chartSales'
        ));
    }
}
