<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderStatus;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['status', 'user'])->latest();

        if ($statusId = $request->input('status_id')) {
            $query->where('order_status_id', $statusId);
        }

        $orders = $query->paginate(20)->withQueryString();
        $statuses = OrderStatus::orderBy('id')->get();

        return view('admin.orders.index', compact('orders', 'statuses'));
    }

    public function show(Order $order)
    {
        $order->load(['items', 'status', 'user']);
        $statuses = OrderStatus::orderBy('id')->get();

        return view('admin.orders.show', compact('order', 'statuses'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'order_status_id' => 'required|exists:order_statuses,id',
        ]);

        $order->update(['order_status_id' => $data['order_status_id']]);

        return back()->with('success', 'Статус заказа обновлён.');
    }
}
