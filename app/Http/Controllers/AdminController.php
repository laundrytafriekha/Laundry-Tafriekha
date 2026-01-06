<?php

namespace App\Http\Controllers;

use App\Models\LaundryService;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function index()
    {
        $stats = [
            'total_orders' => Order::count(),
            'active_orders' => Order::whereNotIn('status', ['completed', 'cancelled', 'pending'])->count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'completed_orders' => Order::where('status', 'completed')->count(),
            'total_revenue' => Order::where('payment_status', 'paid')->sum('total_amount'),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    public function orders()
    {
        $orders = Order::with('user')->latest()->simplePaginate(10);
        return view('admin.orders.index', compact('orders'));
    }

    public function showOrder(Order $order)
    {
        $order->load(['items.service', 'logs', 'user']);
        $services = LaundryService::all(); // Now contains all 19 variants
        return view('admin.orders.show', compact('order', 'services'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required',
            'description' => 'required|string',
        ]);

        try {
            DB::beginTransaction();

            // Update Order
            $order->status = $request->status;
            if ($request->status === 'completed') {
                $order->payment_status = 'paid'; // Auto set paid if completed (optional logic)
            }
            $order->save();

            // Log Status
            OrderStatusLog::create([
                'order_id' => $order->id,
                'status' => $request->status,
                'description' => $request->description,
            ]);

            DB::commit();

            return back()->with('success', 'Status updated successfully!');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Failed to update status.');
        }
    }

    public function updateOrderDetails(Request $request, Order $order)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.service_id' => 'required|exists:laundry_services,id',
            'items.*.quantity' => 'required|numeric|min:0.1',
        ]);

        try {
            DB::beginTransaction();

            // 1. Delete existing items
            $order->items()->delete();

            $totalAmount = 0;

            // 2. Insert new items
            foreach ($request->items as $item) {
                $service = LaundryService::find($item['service_id']);

                // Use the exact price from the selected variant
                // No more manual surcharge calculation because we have specific services for Express
                $price = $service->price;

                // If the logic still requires some manual overriding, we could add it here, 
                // but for now we trust the Service List.

                $subtotal = $price * $item['quantity'];
                $totalAmount += $subtotal;

                OrderItem::create([
                    'order_id' => $order->id,
                    'service_id' => $service->id,
                    'quantity' => $item['quantity'],
                    'price_per_unit' => $price,
                    'subtotal' => $subtotal,
                ]);
            }

            // 3. Update Order Total
            $order->total_amount = $totalAmount + $order->delivery_fee;
            $order->save();

            DB::commit();

            return back()->with('success', 'Order details updated and price recalculated!');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Failed to update order details: ' . $e->getMessage());
        }
    }

    public function customers()
    {
        $customers = User::where('role', 'customer')->withCount('orders')->simplePaginate(10);
        return view('admin.customers.index', compact('customers'));
    }
}
