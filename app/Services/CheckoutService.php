<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\DB;

class CheckoutService
{
    public function checkout(int $userId): Order
    {
        return DB::transaction(function () use ($userId) {
            $cart = \App\Models\Cart::where('user_id', $userId)
                ->with('items.product')
                ->first();

            if (! $cart || $cart->items->isEmpty()) {
                throw new \RuntimeException('Cart is empty');
            }

            // 1) Provera zaliha + total
            $total = 0;

            foreach ($cart->items as $item) {
                $product = $item->product;

                if ($item->quantity > $product->stock_quantity) {
                    throw new \RuntimeException("Not enough stock for {$product->name}");
                }

                $total += $item->quantity * $product->price;
            }

            // 2) Kreiraj order
            $order = Order::create([
                'user_id'        => $userId,
                'total'          => $total,
                'checked_out_at' => now(),
                'status'         => Order::STATUS_PENDING,
            ]);

            // 3) Kreiraj order items (stock is reduced on payment confirmation)
            foreach ($cart->items as $item) {
                $product = $item->product;

                $order->items()->create([
                    'product_id' => $product->id,
                    'unit_price' => $product->price,
                    'quantity'   => $item->quantity,
                    'line_total' => $item->quantity * $product->price,
                ]);
            }

            // 4) Ocisti cart
            $cart->items()->delete();

            return $order->load('items.product');
        });
    }
}
