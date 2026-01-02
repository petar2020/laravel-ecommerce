<?php
namespace App\Services;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class CartService
{
    public function getOrCreateCart(int $userId): Cart
    {
        return Cart::firstOrCreate(['user_id' => $userId]);
    }

    public function getCart(int $userId): ?Cart
    {
        return Cart::where('user_id', $userId)->first();
    }

    public function addProduct(int $userId, Product $product, int $quantity = 1): array
    {
        return DB::transaction(function () use ($userId, $product, $quantity) {
            $cart = $this->getOrCreateCart($userId);

            $item = $cart->items()
                ->where('product_id', $product->id)
                ->first();

            $requestedQuantity = $item ? $item->quantity + $quantity : $quantity;
            $availableQuantity = max($product->stock_quantity, 0);

            if ($availableQuantity <= 0) {
                throw new RuntimeException("{$product->name} is out of stock.");
            }

            $finalQuantity = min($requestedQuantity, $availableQuantity);
            $wasClamped = $finalQuantity < $requestedQuantity;

            if ($item) {
                $item->update(['quantity' => $finalQuantity]);
            } else {
                $cart->items()->create([
                    'product_id' => $product->id,
                    'quantity'   => $finalQuantity,
                ]);
            }

            return [
                'quantity'   => $finalQuantity,
                'wasClamped' => $wasClamped,
            ];
        });
    }

    public function updateQuantity(int $userId, Product $product, int $quantity): ?array
    {
        $cart = $this->getCart($userId);

        if (! $cart) {
            return null;
        }

        $item = $cart->items()->where('product_id', $product->id)->first();

        if (! $item) {
            return null;
        }

        if ($quantity <= 0) {
            $item->delete();

            return [
                'quantity' => 0,
                'removed'  => true,
            ];
        }

        $availableQuantity = max($product->stock_quantity, 0);

        if ($availableQuantity <= 0) {
            $item->delete();
            throw new RuntimeException("{$product->name} is out of stock.");
        }

        $finalQuantity = min($quantity, $availableQuantity);
        $wasClamped = $finalQuantity < $quantity;

        $item->update(['quantity' => $finalQuantity]);

        return [
            'quantity'   => $finalQuantity,
            'wasClamped' => $wasClamped,
        ];
    }

    public function removeProduct(int $userId, Product $product): void
    {
        $cart = $this->getCart($userId);

        if (! $cart) {
            return;
        }

        $cart->items()->where('product_id', $product->id)->delete();
    }

    public function clearCart(int $userId): void
    {
        $cart = $this->getOrCreateCart($userId);
        $cart->items()->delete();
    }
}
