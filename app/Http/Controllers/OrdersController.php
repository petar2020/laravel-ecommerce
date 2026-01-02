<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\View\View;

class OrdersController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Order::class);

        $orders = auth()->user()
            ->orders()
            ->with('items.product')
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order): View
    {
        $this->authorize('view', $order);

        $order->load(['items.product', 'user']);

        return view('orders.show', compact('order'));
    }
}
