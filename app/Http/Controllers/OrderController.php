<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('status')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $user = Auth::user();

        $canView = ($order->user_id && $order->user_id === $user->id)
            || $user->isAdmin();

        if (!$canView) {
            abort(403);
        }

        $order->load(['items', 'status']);

        return view('orders.show', compact('order'));
    }

    public function exportPdf(Order $order)
    {
        $user = Auth::user();

        $canView = ($order->user_id && $order->user_id === $user->id)
            || $user->isAdmin();

        if (!$canView) {
            abort(403);
        }

        $order->load(['items', 'status']);

        $pdf = Pdf::loadView('orders.invoice-pdf', compact('order'))
            ->setPaper('a4', 'portrait');

        return $pdf->download("invoice-{$order->order_number}.pdf");
    }
}
