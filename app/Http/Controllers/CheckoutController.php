<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderStatus;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function create(CartService $cartService)
    {
        $cart = $cartService->getCart()->load(['items.product']);

        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Корзина пуста.');
        }

        $user = Auth::user();

        return view('checkout.create', [
            'cart' => $cart,
            'user' => $user,
        ]);
    }

    public function store(Request $request, CartService $cartService)
    {
        $cart = $cartService->getCart()->load(['items.product']);

        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Корзина пуста.');
        }

        $data = $request->validate([
            'customer_name' => 'required|string|max:255',
            'phone'         => 'required|string|max:30',
            'email'         => 'required|email|max:255',
            'address'       => 'required|string|max:500',
            'comment'       => 'nullable|string|max:1000',
        ]);

        foreach ($cart->items as $item) {
            if ($item->product->stock < $item->quantity) {
                return back()->with('error', "Недостаточно «{$item->product->name}» на складе.");
            }
        }

        $status = OrderStatus::where('code', 'pending')->firstOrFail();

        $order = DB::transaction(function () use ($cart, $data, $status, $cartService) {
            $total = 0;

            foreach ($cart->items as $item) {
                $total += $item->subtotal();
            }

            $order = Order::create([
                'user_id'          => Auth::id(),
                'order_status_id'  => $status->id,
                'order_number'     => 'OB-' . strtoupper(Str::random(8)),
                'customer_name'    => $data['customer_name'],
                'phone'            => $data['phone'],
                'email'            => $data['email'],
                'address'          => $data['address'],
                'comment'          => $data['comment'] ?? null,
                'total_amount'     => $total,
            ]);

            foreach ($cart->items as $item) {
                $product = $item->product;
                $lineTotal = $item->subtotal();

                $order->items()->create([
                    'product_id'   => $product->id,
                    'product_name' => $product->name,
                    'unit'         => $product->unit,
                    'price'        => $product->price,
                    'quantity'     => $item->quantity,
                    'line_total'   => $lineTotal,
                ]);

                $product->decrement('stock', $item->quantity);
            }

            $cartService->clear();

            return $order;
        });

        return redirect()->route('orders.show', $order)
            ->with('success', 'Заказ успешно оформлен!')
            ->with('last_order_id', $order->id);
    }
}
