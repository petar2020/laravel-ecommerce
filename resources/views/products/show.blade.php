{{-- resources/views/products/show.blade.php --}}

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ $product->name }}
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Detailed view with pricing and stock information.
                </p>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('products.index') }}"
                   class="text-sm font-medium text-gray-900 hover:underline">
                    ← Back to products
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
                    <div class="font-medium">Please fix the following:</div>
                    <ul class="list-disc ml-5 mt-2 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 bg-white shadow rounded-xl p-6 space-y-4">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-xs uppercase tracking-wide text-gray-500">Product</p>
                            <p class="text-2xl font-semibold text-gray-900">{{ $product->name }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-xs uppercase tracking-wide text-gray-500">Price</p>
                            <p class="text-3xl font-bold text-gray-900">
                                <x-currency :amount="$product->price"/>
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        @php
                            $isLowStock = $product->stock_quantity < $product->low_stock_threshold;
                            $isOutOfStock = $product->stock_quantity <= 0;
                        @endphp

                        <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-sm font-semibold
                                    {{ $isOutOfStock ? 'bg-red-100 text-red-800' : ($isLowStock ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-4 w-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-3-3v6m-6 6a9 9 0 110-18 9 9 0 010 18z" />
                            </svg>
                            {{ $product->stock_quantity }} in stock
                        </span>
                        @if($isLowStock && ! $isOutOfStock)
                            <span class="text-sm text-amber-700">Low stock — order soon.</span>
                        @elseif($isOutOfStock)
                            <span class="text-sm text-red-700">Currently unavailable.</span>
                        @endif
                    </div>

                    <div class="border rounded-lg p-4 bg-gray-50 text-sm text-gray-700 leading-relaxed">
                        <p>Review the details and add this product to your cart. Quantity will be validated against available stock.</p>
                    </div>
                </div>

                <div class="bg-white shadow rounded-xl p-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs uppercase tracking-wide text-gray-500">Price</p>
                            <p class="text-xl font-semibold text-gray-900">
                                <x-currency :amount="$product->price"/>
                            </p>
                        </div>
                        <div class="text-right">
                            <p class="text-xs uppercase tracking-wide text-gray-500">Stock</p>
                            <p class="text-lg font-semibold text-gray-900">{{ $product->stock_quantity }}</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('cart.store', $product) }}" class="space-y-3">
                        @csrf

                        <label class="block text-sm font-medium text-gray-700">
                            Quantity
                            <input
                                type="number"
                                name="quantity"
                                min="1"
                                max="{{ $product->stock_quantity }}"
                                value="1"
                                class="mt-1 w-full rounded-lg border-gray-300 text-sm focus:border-gray-900 focus:ring-gray-900"
                                {{ $product->stock_quantity <= 0 ? 'disabled' : '' }}
                            />
                        </label>

                        <button
                            type="submit"
                            class="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-gray-900 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-gray-800 disabled:opacity-60"
                            {{ $product->stock_quantity <= 0 ? 'disabled' : '' }}>
                            Add to cart
                        </button>
                    </form>

                    <a href="{{ route('cart.index') }}"
                       class="block text-center text-sm font-medium text-gray-900 hover:underline">
                        View cart →
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
