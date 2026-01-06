<?php

namespace App\Http\Controllers;

use App\Models\LaundryService;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class CustomerController extends Controller
{
    public function index()
    {
        $activeOrders = Order::where('user_id', Auth::id())
            ->whereNotIn('status', ['completed', 'cancelled'])
            ->latest()
            ->get();

        $historyOrders = Order::where('user_id', Auth::id())
            ->whereIn('status', ['completed', 'cancelled'])
            ->latest()
            ->take(5)
            ->get();

        return view('customer.dashboard', compact('activeOrders', 'historyOrders'));
    }

    public function createOrder()
    {
        // Fetch all services to allow specific selection
        $services = LaundryService::all();
        return view('customer.order', compact('services'));
    }

    public function storeOrder(Request $request)
    {
        $request->validate([
            'pickup_address' => 'required|string',
            'service_id' => 'required|exists:laundry_services,id', // Validates specific service choice
        ]);

        try {
            DB::beginTransaction();

            // Fetch selected service details for readable notes
            $service = LaundryService::find($request->service_id);
            $serviceDescription = $service->name . " (" . number_format($service->price) . "/" . $service->unit_type . ")";

            // Create Order
            // We save the specific Service ID in a structured way within the notes
            // format: "SID:{id} - {Description}"
            // This allows the Admin UI to regex parse "SID:{id}" and auto-select it.

            $notes = $request->notes ? $request->notes . "\n" : "";
            $notes .= "[Pilihan: $serviceDescription] [SID:{$service->id}]";

            $order = Order::create([
                'user_id' => Auth::id(),
                'order_number' => 'ORD-' . date('Ymd') . '-' . rand(1000, 9999),
                'pickup_address' => $request->pickup_address,
                'delivery_address' => $request->delivery_address ?? $request->pickup_address,
                'service_type' => str_contains(strtolower($service->name), 'express') ? 'express' : 'regular', // Auto-detect type
                'notes' => $notes,
                'status' => 'pending',
                'payment_status' => 'unpaid',
            ]);

            OrderStatusLog::create([
                'order_id' => $order->id,
                'status' => 'pending',
                'description' => 'Pesanan berhasil dibuat. Layanan: ' . $service->name,
            ]);

            DB::commit();

            return redirect()->route('customer.tracking')->with('success', 'Pesanan berhasil dibuat! Kurir akan segera menjemput.');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function tracking(Request $request)
    {
        $activeOrder = Order::where('user_id', Auth::id())
            ->whereNotIn('status', ['completed', 'cancelled'])
            ->with(['logs', 'items.service'])
            ->latest()
            ->first();

        // AJAX Response for Real-time Polling
        if ($request->ajax()) {
            if (!$activeOrder) {
                return response()->json(['status' => 'no_order']);
            }
            return response()->json([
                'status' => $activeOrder->status,
                'logs' => $activeOrder->logs,
                'html_timeline' => view('customer.partials.timeline_logs', ['logs' => $activeOrder->logs])->render()
            ]);
        }

        return view('customer.tracking', compact('activeOrder'));
    }

    public function showOrder(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }
        $order->load(['logs', 'items.service']);
        return view('customer.show', compact('order'));
    }

    public function profile()
    {
        return view('customer.profile');
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'password' => 'nullable|confirmed|min:8',
        ]);

        $user->name = $request->name;
        $user->phone = $request->phone;
        $user->address = $request->address;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return back()->with('success', 'Profil berhasil diperbarui!');
    }
}
