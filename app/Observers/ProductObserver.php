<?php

namespace App\Observers;

use App\Models\Product;
use App\Jobs\SendLowStockNotificationJob;

class ProductObserver
{
    public function updated(Product $product): void
    {
        if (
            $product->stock_quantity < $product->low_stock_threshold &&
            $product->low_stock_notified_at === null
        ) {
            SendLowStockNotificationJob::dispatch($product);
        }
    }
}

