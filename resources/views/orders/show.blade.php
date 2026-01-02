{{-- resources/views/orders/show.blade.php --}}

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Order #{{ $order->id }}
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Placed on {{ $order->created_at->format('M d, Y H:i') }}
                </p>
            </div>

            <div class="flex items-center gap-3">
                <x-order-status-badge :status="$order->status"/>
                <a href="{{ route('orders.index') }}"
                   class="text-sm font-medium text-gray-900 hover:underline">
                    ← Back to orders
                </a>
                <x-cart-badge :count="$cartItemCount ?? 0"/>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('info'))
                <div class="rounded-lg border border-blue-200 bg-blue-50 px-4 py-3 text-blue-800">
                    {{ session('info') }}
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 bg-white shadow rounded-xl overflow-hidden">
                    <div class="px-6 py-4 border-b flex items-center justify-between">
                        <div class="flex items-center gap-3 text-sm text-gray-600">
                            <span>{{ $order->items->count() }} line items</span>
                            <span class="text-gray-300">•</span>
                            <x-order-status-badge :status="$order->status"/>
                        </div>
                        <div class="text-sm text-gray-500">
                            Checked out at {{ optional($order->checked_out_at)->format('M d, Y H:i') ?? 'N/A' }}
                        </div>
                    </div>

                    @if ($order->items->isEmpty())
                        <div class="px-6 py-12 text-center text-gray-600 space-y-2">
                            <p class="font-medium">No items found for this order.</p>
                            <a href="{{ route('products.index') }}"
                               class="text-sm font-medium text-gray-900 hover:underline">
                                Shop products →
                            </a>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead class="bg-gray-50 text-gray-700">
                                <tr>
                                    <th class="text-left px-6 py-3 font-medium">Product</th>
                                    <th class="text-right px-6 py-3 font-medium">Unit price</th>
                                    <th class="text-right px-6 py-3 font-medium">Qty</th>
                                    <th class="text-right px-6 py-3 font-medium">Line total</th>
                                </tr>
                                </thead>
                                <tbody class="divide-y">
                                @foreach ($order->items as $item)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4">
                                            <div class="font-semibold text-gray-900">
                                                {{ $item->product->name ?? 'Product removed' }}
                                            </div>
                                            <div class="text-xs text-gray-500">
                                                Product ID: {{ $item->product->id ?? 'N/A' }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <x-currency :amount="$item->unit_price"/>
                                        </td>
                                        <td class="px-6 py-4 text-right text-gray-700">
                                            {{ $item->quantity }}
                                        </td>
                                        <td class="px-6 py-4 text-right font-semibold">
                                            <x-currency :amount="$item->line_total"/>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>

                <div class="bg-white shadow rounded-xl p-6 space-y-4">
                    <div>
                        <p class="text-xs uppercase tracking-wide text-gray-500">Total</p>
                        <p class="text-3xl font-bold text-gray-900">
                            <x-currency :amount="$order->total"/>
                        </p>
                    </div>

                    <div class="space-y-1 text-sm text-gray-700">
                        <div class="flex items-center justify-between">
                            <span>Items</span>
                            <span class="font-medium">{{ $order->items->sum('quantity') }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span>Placed by</span>
                            <span class="font-medium">{{ $order->user->name }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span>Status</span>
                            <x-order-status-badge :status="$order->status"/>
                        </div>
                    </div>

                    @if ($order->status === \App\Models\Order::STATUS_PENDING)
                        <div class="rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                            Payment is still pending. Confirm below to complete your purchase.
                        </div>
                        <a href="{{ route('orders.payment.show', $order) }}"
                           class="inline-flex items-center justify-center gap-2 w-full rounded-lg bg-gray-900 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-gray-800">
                            Go to payment confirmation
                        </a>
                    @else
                        <a href="{{ route('products.index') }}"
                           class="inline-flex items-center justify-center gap-2 w-full rounded-lg bg-gray-900 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-gray-800">
                            Shop more products
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
