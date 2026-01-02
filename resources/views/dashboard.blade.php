<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-gray-900">
                    Welcome back, {{ Auth::user()->name }}
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Your personal shop overview
                </p>
            </div>

            <div class="flex gap-2">
                <a href="{{ route('products.index') }}"
                   class="inline-flex items-center rounded-lg bg-gray-900 px-4 py-2 text-sm font-semibold text-black hover:bg-gray-800 transition">
                    Products
                </a>

                <a href="{{ route('cart.index') }}"
                   class="inline-flex items-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-800 hover:bg-gray-100 transition">
                    Cart
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            {{-- USER CARD --}}
            <div class="bg-white border border-gray-200 rounded-2xl p-6 flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-full bg-gray-900 text-black flex items-center justify-center text-lg font-bold">
                        {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                    </div>

                    <div>
                        <p class="font-semibold text-gray-900">{{ Auth::user()->name }}</p>
                        <p class="text-sm text-gray-500">{{ Auth::user()->email }}</p>
                    </div>
                </div>

                <a href="{{ route('profile.edit') }}"
                   class="text-sm font-medium text-gray-900 hover:underline">
                    Edit profile →
                </a>
            </div>

            {{-- STATS --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

                {{-- CART --}}
                <div class="bg-white border border-gray-200 rounded-2xl p-6 hover:shadow-md transition">
                    <div class="flex items-center justify-between">
                        <p class="text-sm text-gray-500">Items in cart</p>
                        <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-700">
                            Pending
                        </span>
                    </div>

                    <p class="mt-4 text-4xl font-bold text-gray-900">
                        {{ $cartItemsCount }}
                    </p>

                    <p class="mt-2 text-sm text-gray-500">
                        Waiting for checkout
                    </p>
                </div>

                {{-- ORDERS --}}
                <div class="bg-white border border-gray-200 rounded-2xl p-6 hover:shadow-md transition">
                    <div class="flex items-center justify-between">
                        <p class="text-sm text-gray-500">Your orders</p>
                        <span class="px-2 py-1 text-xs rounded-full bg-emerald-100 text-emerald-700">
                            Completed
                        </span>
                    </div>

                    <p class="mt-4 text-4xl font-bold text-gray-900">
                        {{ $ordersCount }}
                    </p>

                    <p class="mt-2 text-sm text-gray-500">
                        Total purchases
                    </p>
                </div>

                {{-- TOTAL SPENT --}}
                <div class="bg-white border border-gray-200 rounded-2xl p-6 hover:shadow-md transition">
                    <div class="flex items-center justify-between">
                        <p class="text-sm text-gray-500">Total spent</p>
                        <span class="px-2 py-1 text-xs rounded-full bg-indigo-100 text-indigo-700">
                            Paid orders
                        </span>
                    </div>

                    <p class="mt-4 text-3xl font-bold text-gray-900">
                        <x-currency :amount="$totalSpent"/>
                    </p>

                    <p class="mt-2 text-sm text-gray-500">
                        Across completed payments
                    </p>
                </div>

                {{-- CTA --}}
                <div class="bg-gradient-to-br from-gray-900 via-gray-800 to-black rounded-2xl p-6 text-black flex flex-col justify-between">
                    <div class="space-y-2">
                        <p class="text-sm text-black-200">
                            Ready to shop?
                        </p>
                        <p class="mt-1 text-xl font-semibold text-black leading-tight">
                            Browse products and checkout in seconds
                        </p>
                        <p class="text-sm text-black-300">
                            Quick links to keep your cart fresh and review your orders.
                        </p>
                    </div>

                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ route('products.index') }}"
                           class="inline-flex justify-center rounded-lg bg-white text-gray-900 px-4 py-2 text-sm font-semibold hover:bg-gray-200 transition">
                            Go to products
                        </a>
                        <a href="{{ route('cart.index') }}"
                           class="inline-flex justify-center rounded-lg border border-gray-200/50 text-gray px-4 py-2 text-sm font-semibold hover:border-white transition">
                            View cart
                        </a>
                        <a href="{{ route('orders.index') }}"
                           class="inline-flex justify-center rounded-lg border border-gray-200/50 text-gray px-4 py-2 text-sm font-semibold hover:border-white transition">
                            View orders
                        </a>
                    </div>
                </div>


            </div>

            {{-- RECENT ORDERS --}}
            <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden">
                <div class="px-6 py-4 border-b">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Recent orders
                    </h3>
                    <p class="text-sm text-gray-500">
                        Your last purchases
                    </p>
                </div>

                @if ($recentOrders->isEmpty())
                    <div class="px-6 py-12 text-center text-gray-500">
                        No orders yet.
                        <br>
                        <a href="{{ route('products.index') }}" class="font-medium underline">
                            Start shopping
                        </a>
                    </div>
                @else
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="text-left px-6 py-3 font-medium">Order</th>
                            <th class="text-left px-6 py-3 font-medium">Status</th>
                            <th class="text-left px-6 py-3 font-medium">Items</th>
                            <th class="text-right px-6 py-3 font-medium">Total</th>
                            <th class="text-right px-6 py-3 font-medium">Date</th>
                        </tr>
                        </thead>
                        <tbody class="divide-y">
                        @foreach ($recentOrders as $order)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 font-medium">
                                    #{{ $order->id }}
                                </td>
                                <td class="px-6 py-4">
                                    <x-order-status-badge :status="$order->status"/>
                                </td>
                                <td class="px-6 py-4">
                                    {{ $order->items->sum('quantity') }} items
                                </td>
                                <td class="px-6 py-4 text-right font-semibold tabular-nums">
                                    <x-currency :amount="$order->total"/>
                                </td>
                                <td class="px-6 py-4 text-right text-gray-500">
                                    {{ $order->created_at->format('d.m.Y') }}
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                @endif
            </div>

            <p class="text-xs text-gray-400">
                Prices are stored in cents (integer) for precision.
            </p>
        </div>
    </div>
</x-app-layout>
