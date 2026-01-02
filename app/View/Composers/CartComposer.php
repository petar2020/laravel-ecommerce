<?php

namespace App\View\Composers;

use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CartComposer
{
    protected ?int $cartItemCount = null;

    public function compose(View $view): void
    {
        $view->with('cartItemCount', $this->cartItems());
    }

    protected function cartItems(): int
    {
        if (! Auth::check()) {
            return 0;
        }

        if ($this->cartItemCount !== null) {
            return $this->cartItemCount;
        }

        $cart = Auth::user()
            ->cart()
            ->with('items')
            ->first();

        return $this->cartItemCount = $cart?->items->sum('quantity') ?? 0;
    }
}
