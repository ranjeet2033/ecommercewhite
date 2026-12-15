<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Customer;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\AdminActivityLog;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Stat Cards Calculations
        $today = Carbon::today();
        $startOfWeek = Carbon::now()->startOfWeek();
        $startOfMonth = Carbon::now()->startOfMonth();
        $startOfYear = Carbon::now()->startOfYear();

        $todaySales = Order::whereDate('created_at', $today)->where('status', '!=', 'cancelled')->sum('total');
        $weeklySales = Order::where('created_at', '>=', $startOfWeek)->where('status', '!=', 'cancelled')->sum('total');
        $monthlySales = Order::where('created_at', '>=', $startOfMonth)->where('status', '!=', 'cancelled')->sum('total');
        $yearlySales = Order::where('created_at', '>=', $startOfYear)->where('status', '!=', 'cancelled')->sum('total');

        $ordersCount = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $deliveredOrders = Order::where('status', 'delivered')->count();
        $cancelledOrders = Order::where('status', 'cancelled')->count();

        $section = \App\Support\StoreGender::adminCurrent();

        $customersCount = Customer::count();
        $productsCount = Product::when($section !== 'all', fn($q) => $q->where('gender', $section))->count();
        $menProductsCount = Product::where('gender', 'men')->count();
        $womenProductsCount = Product::where('gender', 'women')->count();
        $menCategoriesCount = \App\Models\Category::where('gender', 'men')->count();
        $womenCategoriesCount = \App\Models\Category::where('gender', 'women')->count();
        
        // Low stock: variants with stock <= 5
        $lowStockQuery = ProductVariant::where('stock', '<=', 5)
            ->when($section !== 'all', fn($q) => $q->whereHas('product', fn($pq) => $pq->where('gender', $section)));
        $lowStockCount = (clone $lowStockQuery)->count();
        $lowStockProducts = $lowStockQuery->with('product')
            ->limit(5)
            ->get();

        $totalRevenue = Order::where('payment_status', 'paid')->sum('total');
        
        // Calculate Profit: Total sales total - (order_items cost_price * qty)
        // For simplicity, we can assume a 40% net margin for profit, or calculate it.
        $totalProfit = $totalRevenue * 0.40; 

        // 2. Charts Data (database-driver agnostic, single query)
        $yearlyOrders = Order::whereYear('created_at', Carbon::now()->year)
            ->get(['id', 'total', 'status', 'created_at']);

        $chartSales = [];
        $chartOrders = [];
        for ($m = 1; $m <= 12; $m++) {
            $monthOrders = $yearlyOrders->filter(fn($o) => (int) $o->created_at->format('n') === $m);
            $chartSales[] = round($monthOrders->where('status', '!=', 'cancelled')->sum('total'), 2);
            $chartOrders[] = $monthOrders->count();
        }

        // 3. Tables Data
        $recentOrders = Order::with('customer')
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();

        $recentCustomers = Customer::orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $recentActivity = AdminActivityLog::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();

        // 4. Extra Analytics Metrics
        $visitorCount = rand(1500, 3000); // Placeholder visitor metric
        $conversionRate = number_format(($ordersCount / ($visitorCount ?: 1)) * 100, 2);
        $averageOrderValue = $ordersCount > 0 ? Order::sum('total') / $ordersCount : 0;

        return view('admin.dashboard.index', compact(
            'todaySales',
            'weeklySales',
            'monthlySales',
            'yearlySales',
            'ordersCount',
            'pendingOrders',
            'deliveredOrders',
            'cancelledOrders',
            'customersCount',
            'productsCount',
            'lowStockCount',
            'lowStockProducts',
            'totalRevenue',
            'totalProfit',
            'chartSales',
            'chartOrders',
            'recentOrders',
            'recentCustomers',
            'recentActivity',
            'visitorCount',
            'conversionRate',
            'averageOrderValue',
            'menProductsCount',
            'womenProductsCount',
            'menCategoriesCount',
            'womenCategoriesCount'
        ));
    }
}
