{{-- resources/views/orders/index.blade.php --}}

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Orders
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Review your past purchases and their details.
                </p>
            </div>

            <x-cart-badge :count="$cartItemCount ?? 0"/>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white shadow rounded-xl overflow-hidden">
                <div class="px-6 py-4 border-b flex items-center justify-between">
                    <div class="text-sm text-gray-600">
                        Total orders:
                        <span class="font-semibold text-gray-900">{{ $orders->total() }}</span>
                    </div>

                    <a href="{{ route('products.index') }}"
                       class="text-sm font-medium text-gray-900 hover:underline">
                        Continue shopping →
                    </a>
                </div>

                @if ($orders->isEmpty())
                    <div class="px-6 py-12 text-center text-gray-600 space-y-4">
                        <div class="mx-auto w-12 h-12 rounded-full bg-gray-100 flex items-center justify-center text-gray-500">
                            🧾
                        </div>
                        <p class="font-medium">No orders yet.</p>
                        <p class="text-sm text-gray-500">Browse products to place your first order.</p>
                        <a href="{{ route('products.index') }}"
                           class="inline-flex items-center justify-center rounded-lg bg-gray-900 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-800 transition">
                            Shop products
                        </a>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 text-gray-700">
                            <tr>
                                <th class="text-left px-6 py-3 font-medium">Order</th>
                                <th class="text-left px-6 py-3 font-medium">Status</th>
                                <th class="text-left px-6 py-3 font-medium">Items</th>
                                <th class="text-right px-6 py-3 font-medium">Total</th>
                                <th class="text-right px-6 py-3 font-medium">Date</th>
                                <th class="text-right px-6 py-3 font-medium"></th>
                            </tr>
                            </thead>
                            <tbody class="divide-y">
                            @foreach ($orders as $order)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 font-semibold text-gray-900">
                                        #{{ $order->id }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <x-order-status-badge :status="$order->status"/>
                                    </td>
                                    <td class="px-6 py-4 text-gray-700">
                                        {{ $order->items->sum('quantity') }} items
                                    </td>
                                    <td class="px-6 py-4 text-right font-semibold">
                                        <x-currency :amount="$order->total"/>
                                    </td>
                                    <td class="px-6 py-4 text-right text-gray-500">
                                        {{ $order->created_at->format('M d, Y') }}
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <a href="{{ route('orders.show', $order) }}"
                                           class="text-sm font-medium text-gray-900 hover:underline">
                                            View details →
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="px-6 py-4 border-t bg-gray-50">
                        {{ $orders->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
