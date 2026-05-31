<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(CartService $cart)
    {
        $cartModel = $cart->getCart()->load(['items.product.category']);

        return view('cart.index', ['cart' => $cartModel]);
    }

    public function store(Request $request, CartService $cart, Product $product)
    {
        $data = $request->validate([
            'quantity' => 'nullable|integer|min:1|max:999',
            'return_to' => 'nullable|string|max:1000',
        ]);

        try {
            $cart->add($product, (int) ($data['quantity'] ?? 1));
        } catch (\InvalidArgumentException $e) {
            return redirect()->to($data['return_to'] ?? url()->previous())
                ->with('error', $e->getMessage());
        }

        return redirect()->to($data['return_to'] ?? url()->previous())
            ->with('success', 'Товар добавлен в корзину.');
    }

    public function update(Request $request, CartService $cart, CartItem $item)
    {
        $data = $request->validate(['quantity' => 'required|integer|min:0|max:999']);

        try {
            $cart->updateQuantity($item, (int) $data['quantity']);
        } catch (\InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Корзина обновлена.');
    }

    public function destroy(CartService $cart, CartItem $item)
    {
        $cart->remove($item);

        return back()->with('success', 'Товар удалён из корзины.');
    }
}
