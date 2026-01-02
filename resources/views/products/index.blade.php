{{-- resources/views/products/index.blade.php --}}

<x-app-layout>
    {{-- HEADER --}}
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-gray-900">
                    Products
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Browse products and add them to your cart
                </p>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('orders.index') }}"
                   class="text-sm font-medium text-gray-700 hover:text-gray-900">
                    Orders
                </a>

                <a href="{{ route('cart.index') }}"
                   class="inline-flex items-center gap-2 rounded-xl border border-gray-300 bg-white px-4 py-2
                          text-sm font-semibold text-gray-800 hover:bg-gray-100 transition">
                    Cart
                    <span class="inline-flex items-center justify-center rounded-full bg-gray-900 text-black
                                 text-xs font-bold w-6 h-6">
                        {{ $cartItemCount ?? 0 }}
                    </span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- FLASH MESSAGES --}}
            @if (session('success'))
                <div class="rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-red-800">
                    <p class="font-semibold">Please fix the following:</p>
                    <ul class="list-disc ml-5 mt-2 text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- PRODUCTS TABLE CARD --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">

                {{-- CARD HEADER --}}
                <div class="px-6 py-4 border-b flex items-center justify-between">
                    <p class="text-sm text-gray-600">
                        Total products:
                        <span class="font-semibold text-gray-900">
                            {{ $products->count() }}
                        </span>
                    </p>

                    <p class="text-xs text-gray-400">
                        Prices shown in EUR
                    </p>
                </div>

                {{-- TABLE --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-50 text-gray-600 uppercase text-xs tracking-wide">
                        <tr>
                            <th class="px-6 py-4 text-left">Product</th>
                            <th class="px-6 py-4 text-right">Price</th>
                            <th class="px-6 py-4 text-right">Stock</th>
                            <th class="px-6 py-4 text-right w-[160px]">Action</th>
                        </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                        @forelse ($products as $product)
                            @php
                                $isLowStock = $product->stock_quantity < $product->low_stock_threshold;
                                $isOutOfStock = $product->stock_quantity <= 0;
                            @endphp

                            <tr class="hover:bg-gray-50 transition">
                                {{-- PRODUCT --}}
                                <td class="px-6 py-4">
                                    <div class="flex flex-col">
                                        <a href="{{ route('products.show', $product) }}"
                                           class="font-semibold text-gray-900 hover:underline">
                                            {{ $product->name }}
                                        </a>
                                        <span class="text-xs text-gray-500">
                                            Product #{{ $product->id }}
                                        </span>
                                    </div>
                                </td>

                                {{-- PRICE --}}
                                <td class="px-6 py-4 text-right font-semibold text-gray-900 tabular-nums">
                                    <x-currency :amount="$product->price"/>
                                </td>

                                {{-- STOCK --}}
                                <td class="px-6 py-4 text-right">
                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold
                                        {{ $isOutOfStock
                                            ? 'bg-red-100 text-red-700'
                                            : ($isLowStock
                                                ? 'bg-amber-100 text-amber-700'
                                                : 'bg-emerald-100 text-emerald-700') }}">
                                        {{ $product->stock_quantity }}
                                        @if($isOutOfStock)
                                            <span class="opacity-70">Out</span>
                                        @elseif($isLowStock)
                                            <span class="opacity-70">Low</span>
                                        @endif
                                    </span>
                                </td>

                                {{-- ACTION --}}
                                <td class="px-6 py-4 text-right">
                                    <form method="POST"
                                          action="{{ route('cart.store', $product) }}"
                                          class="inline-flex justify-end">
                                        @csrf

                                        <button
                                            type="submit"
                                            {{ $isOutOfStock ? 'disabled' : '' }}
                                            class="inline-flex items-center gap-2 rounded-xl px-4 py-2 text-sm font-semibold
                                                   transition shadow-sm
                                                   {{ $isOutOfStock
                                                       ? 'bg-gray-200 text-gray-400 cursor-not-allowed'
                                                       : 'bg-gray-900 text-black hover:bg-gray-800' }}">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                 class="h-4 w-4"
                                                 fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                      d="M16.5 10.5 19.125 18h-1.527m-11.473 0L8.63 6.75h6.74"/>
                                            </svg>
                                            Add to cart
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-16 text-center text-gray-500">
                                    No products available.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- FOOTER --}}
                <div class="px-6 py-4 border-t bg-gray-50 text-xs text-gray-500">
                    Prices are stored in cents (integer) to avoid floating point issues.
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
