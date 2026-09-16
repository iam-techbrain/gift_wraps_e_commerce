<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    /**
     * Display Admin Order Management page with filter tabs and quick action buttons.
     */
    public function index(Request $request)
    {
        $status = $request->get('status', 'all');
        $search = $request->get('search');
        $paymentStatus = $request->get('payment_status', 'all');

        $query = Order::with(['items.product'])->latest();

        if ($status !== 'all') {
            $query->where('order_status', $status);
        }

        if ($paymentStatus !== 'all') {
            $query->where('payment_status', $paymentStatus);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_email', 'like', "%{$search}%")
                  ->orWhere('customer_phone', 'like', "%{$search}%");
            });
        }

        $orders = $query->paginate(15)->withQueryString();
        $allOrders = Order::with(['items.product'])->latest()->get();

        // Status Counts for Tabs
        $counts = [
            'all' => Order::count(),
            'pending' => Order::where('order_status', 'pending')->count(),
            'processing' => Order::where('order_status', 'processing')->count(),
            'shipped' => Order::where('order_status', 'shipped')->count(),
            'delivered' => Order::where('order_status', 'delivered')->count(),
            'cancelled' => Order::where('order_status', 'cancelled')->count(),
        ];

        return view('admin.orders.index', compact('orders', 'allOrders', 'counts', 'status', 'search', 'paymentStatus'));
    }

    /**
     * Quick status update action for Admin (Confirm, Ship, Deliver, Cancel, etc.)
     */
    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'order_status' => 'required|in:pending,processing,shipped,delivered,cancelled',
            'payment_status' => 'nullable|in:pending,paid,failed',
        ]);

        $previousStatus = $order->order_status;
        $newStatus = $validated['order_status'];

        // Stock Restoration when Cancelling Order
        if ($newStatus === 'cancelled' && $previousStatus !== 'cancelled') {
            foreach ($order->items as $item) {
                if ($item->product) {
                    $item->product->increment('stock_quantity', $item->quantity);
                }
            }
        }

        // Stock Deduction when Un-cancelling Order
        if ($previousStatus === 'cancelled' && $newStatus !== 'cancelled') {
            foreach ($order->items as $item) {
                if ($item->product) {
                    $item->product->decrement('stock_quantity', $item->quantity);
                }
            }
        }

        // Auto mark as paid if status changed to delivered and payment status not explicitly provided
        if ($newStatus === 'delivered' && empty($validated['payment_status'])) {
            $validated['payment_status'] = 'paid';
        }

        $updateData = ['order_status' => $newStatus];
        if (!empty($validated['payment_status'])) {
            $updateData['payment_status'] = $validated['payment_status'];
        }

        $order->update($updateData);

        $statusMessages = [
            'processing' => 'Order #' . $order->order_number . ' CONFIRMED successfully!',
            'shipped' => 'Order #' . $order->order_number . ' marked as SHIPPED!',
            'delivered' => 'Order #' . $order->order_number . ' marked as DELIVERED / SUCCESSFUL!',
            'cancelled' => 'Order #' . $order->order_number . ' CANCELLED and stock restored!',
            'pending' => 'Order #' . $order->order_number . ' reset to PENDING!',
        ];

        $message = $statusMessages[$newStatus] ?? 'Order status updated successfully!';

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'order' => $order->fresh(['items.product']),
            ]);
        }

        return redirect()->back()->with('success', $message);
    }

    /**
     * Delete order permanently (Admin feature).
     */
    public function destroy(Order $order)
    {
        $orderNumber = $order->order_number;
        $order->items()->delete();
        $order->delete();

        if (request()->wantsJson() || request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Order #' . $orderNumber . ' deleted permanently.'
            ]);
        }

        return redirect()->back()->with('success', 'Order #' . $orderNumber . ' deleted permanently.');
    }
}
