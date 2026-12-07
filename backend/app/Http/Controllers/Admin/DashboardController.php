<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
   public function index(Request $request)
    {
            // Date Range Filter
    $period = $request->input('period', 'this_year');

    $startDate = match ($period) {
        'today' => now()->startOfDay(),
        'this_week' => now()->startOfWeek(),
        'this_month' => now()->startOfMonth(),
        'this_year' => now()->startOfYear(),
        default => now()->startOfYear(),
    };

    $endDate = now()->endOfDay();
        $totalProducts = Product::count();
        $lowStockProducts = Product::where('stock', '<=', 5)
    ->orderBy('stock', 'asc')
    ->get();

$lowStockCount = $lowStockProducts->count();

        $totalCustomers = User::where('role', 'customer')->count();

       $totalOrders = Order::whereBetween('created_at', [
    $startDate,
    $endDate
])->count();

        $completedStatuses = [
            'processing',
            'shipped',
            'delivered'
        ];

       $totalRevenue = Order::whereBetween('created_at', [
        $startDate,
        $endDate
    ])
    ->whereIn('status', $completedStatuses)
    ->sum('total_amount');

        $recentOrders = Order::whereBetween('created_at', [
        $startDate,
        $endDate
    ])
    ->latest()
    ->take(5)
    ->get();

        // Monthly analytics for the current year
        $year = now()->year;
        $period = $request->input('period', 'this_year');

$startDate = match ($period) {
    'today' => now()->startOfDay(),
    'this_week' => now()->startOfWeek(),
    'this_month' => now()->startOfMonth(),
    'this_year' => now()->startOfYear(),
    default => now()->startOfYear(),
};

$endDate = now()->endOfDay();

        $monthlyRevenue = array_fill(1, 12, 0);
        $monthlyOrders = array_fill(1, 12, 0);

       $revenueData = Order::selectRaw(
    'MONTH(created_at) as month, SUM(total_amount) as revenue'
)
    ->whereBetween('created_at', [$startDate, $endDate])
    ->whereIn('status', $completedStatuses)
    ->groupByRaw('MONTH(created_at)')
    ->get();

        foreach ($revenueData as $data) {
            $monthlyRevenue[(int) $data->month] =
                (float) $data->revenue;
        }

        $orderData = Order::selectRaw(
    'MONTH(created_at) as month, COUNT(*) as total'
)
    ->whereBetween('created_at', [$startDate, $endDate])
    ->groupByRaw('MONTH(created_at)')
    ->get();

        foreach ($orderData as $data) {
            $monthlyOrders[(int) $data->month] =
                (int) $data->total;
        }

        $monthlyRevenue = array_values($monthlyRevenue);
        $monthlyOrders = array_values($monthlyOrders);

        // Top 5 best-selling products
        $bestSellingProducts = OrderItem::query()
    ->join('orders', 'order_items.order_id', '=', 'orders.id')
    ->whereBetween('orders.created_at', [$startDate, $endDate])
    ->whereIn('orders.status', $completedStatuses)
    ->selectRaw(
        'order_items.product_name, SUM(order_items.quantity) as total_sold'
    )
    ->groupBy('order_items.product_name')
    ->orderByDesc('total_sold')
    ->take(5)
    ->get();

        return view('admin.dashboard', compact(
            'totalProducts',
            'totalCustomers',
            'totalOrders',
            'totalRevenue',
            'recentOrders',
            'monthlyRevenue',
            'monthlyOrders',
            'bestSellingProducts',
            'year',
            'period',
            'lowStockProducts',
            'lowStockCount',
        ));
    }
}
