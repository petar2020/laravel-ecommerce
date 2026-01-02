<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class OrderPaymentService
{
    public function confirmPayment(Order $order): Order
    {
        if ($order->status !== Order::STATUS_PENDING) {
            throw new \RuntimeException('Payment has already been processed for this order.');
        }

        return DB::transaction(function () use ($order) {
            $order = $order->fresh(['items']);

            if ($order->items->isEmpty()) {
                throw new \RuntimeException('Order has no items to process.');
            }

            $productIds = $order->items->pluck('product_id');

            $products = Product::whereIn('id', $productIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($order->items as $item) {
                $product = $products->get($item->product_id);

                if (! $product) {
                    throw new \RuntimeException('A product in this order is no longer available.');
                }

                if ($item->quantity > $product->stock_quantity) {
                    throw new \RuntimeException("Not enough stock for {$product->name}.");
                }
            }

            foreach ($order->items as $item) {
                $product = $products->get($item->product_id);
                $product->decrement('stock_quantity', $item->quantity);
            }

            $order->update([
                'status' => Order::STATUS_PAID,
            ]);

            return $order->fresh(['items.product', 'user']);
        });
    }
}
