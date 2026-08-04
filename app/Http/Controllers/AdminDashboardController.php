<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function AdminDashboard()
    {
        // Metric Counts
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $totalOrders = Order::count();
        $totalSales = Order::where('order_status', '!=', 'cancelled')->sum('total_amount');
        $totalUsers = User::count();
        
        // Order Status Counts
        $pendingOrders = Order::where('order_status', 'pending')->count();
        $processingOrders = Order::where('order_status', 'processing')->count();
        $shippedOrders = Order::where('order_status', 'shipped')->count();
        $deliveredOrders = Order::where('order_status', 'delivered')->count();
        $cancelledOrders = Order::where('order_status', 'cancelled')->count();

        // Payment Status Counts
        $paidOrders = Order::where('payment_status', 'paid')->count();
        $pendingPayments = Order::where('payment_status', 'pending')->count();

        // Average Order Value
        $avgOrderValue = $totalOrders > 0 ? round($totalSales / $totalOrders, 2) : 0;

        // Recent Orders
        $recentOrders = Order::with('user')->latest()->take(6)->get();

        // Top Selling Products
        $topProducts = OrderItem::select(
                'product_id', 
                'product_name', 
                DB::raw('SUM(quantity) as total_sold'), 
                DB::raw('SUM(subtotal) as total_revenue')
            )
            ->whereHas('order', function ($q) {
                $q->where('order_status', '!=', 'cancelled');
            })
            ->groupBy('product_id', 'product_name')
            ->orderByDesc('total_sold')
            ->take(5)
            ->get();

        // Recent Registered Users
        $recentUsers = User::latest()->take(5)->get();

        return view('admin.admin_dashboard', compact(
            'totalProducts',
            'totalCategories',
            'totalOrders',
            'totalSales',
            'totalUsers',
            'pendingOrders',
            'processingOrders',
            'shippedOrders',
            'deliveredOrders',
            'cancelledOrders',
            'paidOrders',
            'pendingPayments',
            'avgOrderValue',
            'recentOrders',
            'topProducts',
            'recentUsers'
        ));
    }
}
