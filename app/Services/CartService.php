<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class CartService
{
    public function getCart(): Cart
    {
        if (Auth::check()) {
            return Cart::firstOrCreate(['user_id' => Auth::id()]);
        }

        $sessionId = Session::getId();

        return Cart::firstOrCreate(['session_id' => $sessionId]);
    }

    public function add(Product $product, int $quantity = 1): void
    {
        $quantity = max(1, $quantity);

        if ($product->stock < $quantity) {
            throw new \InvalidArgumentException('Недостаточно товара на складе.');
        }

        $cart = $this->getCart();

        $item = $cart->items()->where('product_id', $product->id)->first();

        if ($item) {
            $newQty = $item->quantity + $quantity;
            if ($product->stock < $newQty) {
                throw new \InvalidArgumentException('Недостаточно товара на складе.');
            }
            $item->update(['quantity' => $newQty]);
        } else {
            $cart->items()->create([
                'product_id' => $product->id,
                'quantity'   => $quantity,
            ]);
        }
    }

    public function updateQuantity(CartItem $item, int $quantity): void
    {
        $cart = $this->getCart();

        if ($item->cart_id !== $cart->id) {
            abort(403);
        }

        if ($quantity < 1) {
            $item->delete();
            return;
        }

        if ($item->product->stock < $quantity) {
            throw new \InvalidArgumentException('Недостаточно товара на складе.');
        }

        $item->update(['quantity' => $quantity]);
    }

    public function remove(CartItem $item): void
    {
        $cart = $this->getCart();

        if ($item->cart_id !== $cart->id) {
            abort(403);
        }

        $item->delete();
    }

    public function clear(): void
    {
        $this->getCart()->items()->delete();
    }

    public function count(): int
    {
        $cart = $this->getCart()->load('items');

        return $cart->itemCount();
    }

    public function mergeGuestCartOnLogin(): void
    {
        if (!Auth::check()) {
            return;
        }

        $sessionId = Session::getId();
        $guestCart = Cart::where('session_id', $sessionId)->with('items')->first();

        if (!$guestCart || $guestCart->items->isEmpty()) {
            return;
        }

        $userCart = Cart::firstOrCreate(['user_id' => Auth::id()]);

        DB::transaction(function () use ($guestCart, $userCart) {
            foreach ($guestCart->items as $guestItem) {
                $existing = $userCart->items()->where('product_id', $guestItem->product_id)->first();

                if ($existing) {
                    $qty = min(
                        $guestItem->product->stock,
                        $existing->quantity + $guestItem->quantity
                    );
                    $existing->update(['quantity' => $qty]);
                } else {
                    $userCart->items()->create([
                        'product_id' => $guestItem->product_id,
                        'quantity'   => min($guestItem->quantity, $guestItem->product->stock),
                    ]);
                }
            }

            $guestCart->items()->delete();
            $guestCart->delete();
        });
    }
}
