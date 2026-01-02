{{-- resources/views/orders/payment.blade.php --}}

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Confirm payment for Order #{{ $order->id }}
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Review your order and confirm payment to finalize the purchase.
                </p>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('orders.show', $order) }}"
                   class="text-sm font-medium text-gray-900 hover:underline">
                    View order
                </a>
                <x-cart-badge :count="$cartItemCount ?? 0"/>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-red-800">
                    <div class="font-medium">Payment could not be processed:</div>
                    <ul class="list-disc ml-5 mt-2 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 bg-white shadow rounded-xl overflow-hidden">
                    <div class="px-6 py-4 border-b flex items-center justify-between">
                        <div class="text-sm text-gray-600">
                            {{ $order->items->count() }} line items
                        </div>
                        <x-order-status-badge :status="$order->status"/>
                    </div>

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
                </div>

                <div class="bg-white shadow rounded-xl p-6 space-y-4">
                    <div class="space-y-1">
                        <p class="text-xs uppercase tracking-wide text-gray-500">Order total</p>
                        <p class="text-3xl font-bold text-gray-900">
                            <x-currency :amount="$order->total"/>
                        </p>
                        <p class="text-sm text-gray-500">
                            Prices are stored in cents for precision.
                        </p>
                    </div>

                    <div class="space-y-2 text-sm text-gray-700">
                        <div class="flex items-center justify-between">
                            <span>Items</span>
                            <span class="font-medium">{{ $order->items->sum('quantity') }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span>Placed on</span>
                            <span class="font-medium">{{ $order->created_at->format('M d, Y H:i') }}</span>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('orders.payment.store', $order) }}" class="space-y-2">
                        @csrf
                        <button
                            class="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-gray-900 px-4 py-2 text-sm font-semibold text-black shadow-sm transition hover:bg-gray-800">
                            Confirm payment
                        </button>
                        <p class="text-xs text-gray-500 text-center">
                            No real charges. Stock is reserved once you confirm.
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
