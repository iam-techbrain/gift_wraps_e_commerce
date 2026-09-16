<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminReportController extends Controller
{
    /**
     * Display comprehensive Admin Order & Sales Reports dashboard.
     */
    public function index(Request $request)
    {
        $dateRange = $request->get('date_range', 'all');
        $statusFilter = $request->get('status', 'all');
        $paymentStatusFilter = $request->get('payment_status', 'all');
        $paymentMethodFilter = $request->get('payment_method', 'all');
        $search = $request->get('search');

        // Base Query
        $query = Order::query();

        // Apply Date Range Filter
        $startDate = null;
        $endDate = null;

        if ($dateRange === 'today') {
            $startDate = Carbon::today()->startOfDay();
            $endDate = Carbon::today()->endOfDay();
        } elseif ($dateRange === 'this_week') {
            $startDate = Carbon::now()->startOfWeek();
            $endDate = Carbon::now()->endOfWeek();
        } elseif ($dateRange === 'this_month') {
            $startDate = Carbon::now()->startOfMonth();
            $endDate = Carbon::now()->endOfMonth();
        } elseif ($dateRange === 'this_year') {
            $startDate = Carbon::now()->startOfYear();
            $endDate = Carbon::now()->endOfYear();
        } elseif ($dateRange === 'custom' && $request->filled('start_date') && $request->filled('end_date')) {
            $startDate = Carbon::parse($request->start_date)->startOfDay();
            $endDate = Carbon::parse($request->end_date)->endOfDay();
        }

        if ($startDate && $endDate) {
            $query->whereBetween('created_at', [$startDate, $endDate]);
        }

        // Apply Status Filters
        if ($statusFilter !== 'all') {
            $query->where('order_status', $statusFilter);
        }

        if ($paymentStatusFilter !== 'all') {
            $query->where('payment_status', $paymentStatusFilter);
        }

        if ($paymentMethodFilter !== 'all') {
            $query->where('payment_method', $paymentMethodFilter);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_email', 'like', "%{$search}%")
                  ->orWhere('customer_phone', 'like', "%{$search}%");
            });
        }

        // Calculate KPI Metrics (based on date range query)
        $kpiQuery = (clone $query);
        $ordersList = (clone $query)->with(['items.product'])->latest()->paginate(15)->withQueryString();

        $totalOrdersCount = (clone $kpiQuery)->count();
        $totalRevenue = (clone $kpiQuery)->where('order_status', '!=', 'cancelled')->sum('total_amount');
        $avgOrderValue = $totalOrdersCount > 0 ? round($totalRevenue / $totalOrdersCount, 2) : 0;

        // Order Status Counts
        $statusCounts = [
            'pending' => (clone $kpiQuery)->where('order_status', 'pending')->count(),
            'processing' => (clone $kpiQuery)->where('order_status', 'processing')->count(),
            'shipped' => (clone $kpiQuery)->where('order_status', 'shipped')->count(),
            'delivered' => (clone $kpiQuery)->where('order_status', 'delivered')->count(),
            'cancelled' => (clone $kpiQuery)->where('order_status', 'cancelled')->count(),
        ];

        // Payment Breakdown
        $paymentCounts = [
            'cod' => (clone $kpiQuery)->where('payment_method', 'cod')->count(),
            'stripe' => (clone $kpiQuery)->where('payment_method', 'stripe')->count(),
            'razorpay' => (clone $kpiQuery)->where('payment_method', 'razorpay')->count(),
            'paypal' => (clone $kpiQuery)->where('payment_method', 'paypal')->count(),
        ];

        // Top Selling Products Report
        $topProducts = OrderItem::select('product_id', 'product_name', DB::raw('SUM(quantity) as total_sold'), DB::raw('SUM(subtotal) as total_sales'))
            ->whereHas('order', function ($q) use ($startDate, $endDate) {
                $q->where('order_status', '!=', 'cancelled');
                if ($startDate && $endDate) {
                    $q->whereBetween('created_at', [$startDate, $endDate]);
                }
            })
            ->groupBy('product_id', 'product_name')
            ->orderByDesc('total_sold')
            ->take(5)
            ->get();

        // Monthly / Daily Sales Chart Data
        $salesTrend = Order::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as count'),
                DB::raw('SUM(total_amount) as revenue')
            )
            ->where('order_status', '!=', 'cancelled')
            ->when($startDate && $endDate, function ($q) use ($startDate, $endDate) {
                $q->whereBetween('created_at', [$startDate, $endDate]);
            })
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date', 'asc')
            ->take(30)
            ->get();

        $chartDates = $salesTrend->pluck('date')->toArray();
        $chartRevenues = $salesTrend->pluck('revenue')->toArray();
        $chartOrderCounts = $salesTrend->pluck('count')->toArray();

        $allReportOrders = (clone $query)->with(['items.product'])->latest()->get();

        return view('admin.reports.index', compact(
            'ordersList',
            'allReportOrders',
            'totalOrdersCount',
            'totalRevenue',
            'avgOrderValue',
            'statusCounts',
            'paymentCounts',
            'topProducts',
            'chartDates',
            'chartRevenues',
            'chartOrderCounts',
            'dateRange',
            'statusFilter',
            'paymentStatusFilter',
            'paymentMethodFilter',
            'search'
        ));
    }

    /**
     * Update order status quickly from admin report table.
     */
    public function updateOrderStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'order_status' => 'required|in:pending,processing,shipped,delivered,cancelled',
            'payment_status' => 'nullable|in:pending,paid,failed',
        ]);

        $previousStatus = $order->order_status;
        $newStatus = $validated['order_status'];

        // If cancelling order and was not previously cancelled, restore stock
        if ($newStatus === 'cancelled' && $previousStatus !== 'cancelled') {
            foreach ($order->items as $item) {
                if ($item->product) {
                    $item->product->increment('stock_quantity', $item->quantity);
                }
            }
        }

        // If un-cancelling order, deduct stock
        if ($previousStatus === 'cancelled' && $newStatus !== 'cancelled') {
            foreach ($order->items as $item) {
                if ($item->product) {
                    $item->product->decrement('stock_quantity', $item->quantity);
                }
            }
        }

        // Auto mark as paid if status changed to delivered and payment_status not set
        if ($newStatus === 'delivered' && empty($validated['payment_status'])) {
            $validated['payment_status'] = 'paid';
        }

        $order->update(array_filter($validated, fn($value) => !is_null($value)));

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Order #' . $order->order_number . ' status updated to ' . ucfirst($newStatus) . '!',
                'order' => $order->fresh()
            ]);
        }

        return redirect()->back()->with('success', 'Order #' . $order->order_number . ' status updated to ' . ucfirst($newStatus) . '!');
    }
}
