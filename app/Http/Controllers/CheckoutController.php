<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Services\CheckoutService;
use Illuminate\Http\RedirectResponse;

class CheckoutController extends Controller
{
    public function __construct(
        private CheckoutService $checkoutService
    ) {}

    public function store(CheckoutRequest $request): RedirectResponse
    {
        try {
            $order = $this->checkoutService->checkout(auth()->id());

            return redirect()
                ->route('orders.payment.show', $order)
                ->with('success', 'Order created. Confirm payment to complete your purchase.');
        } catch (\RuntimeException $e) {
            return back()->withErrors([
                'checkout' => $e->getMessage(),
            ]);
        }
    }
}
