<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderPaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function __construct(
        private OrderPaymentService $paymentService
    ) {}

    public function show(Order $order): RedirectResponse|View
    {
        $this->authorize('view', $order);

        if ($order->status !== Order::STATUS_PENDING) {
            return redirect()
                ->route('orders.show', $order)
                ->with('info', 'This order has already been processed.');
        }

        $order->load(['items.product', 'user']);

        return view('orders.payment', compact('order'));
    }

    public function store(Order $order): RedirectResponse
    {
        $this->authorize('update', $order);

        try {
            $this->paymentService->confirmPayment($order);

            return redirect()
                ->route('orders.show', $order)
                ->with('success', 'Payment confirmed! Your items are on their way.');
        } catch (\RuntimeException $e) {
            return back()->withErrors([
                'payment' => $e->getMessage(),
            ]);
        }
    }
}
