<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{

    public function index(): View
    {
        $user = auth()->user();

        $productsCount = Product::count();

        $cartItemsCount = $user->cart?->items()->sum('quantity') ?? 0;

        $orderAggregates = $user->orders()
            ->selectRaw('COUNT(*) as total_orders')
            ->selectRaw("COALESCE(SUM(CASE WHEN status = ? THEN total ELSE 0 END), 0) as total_spent", [Order::STATUS_PAID])
            ->first();

        $ordersCount = (int) ($orderAggregates->total_orders ?? 0);

        $recentOrders = $user->orders()
            ->with('items.product')
            ->latest()
            ->take(5)
            ->get();

        // Total spent by THIS user (sum of order totals, stored in cents)
        $totalSpent = (int) ($orderAggregates->total_spent ?? 0);

        return view('dashboard', compact(
            'productsCount',
            'cartItemsCount',
            'ordersCount',
            'recentOrders',
            'totalSpent'
        ));
    }
}
