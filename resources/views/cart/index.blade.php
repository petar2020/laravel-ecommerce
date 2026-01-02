{{-- resources/views/cart/index.blade.php --}}

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Cart
            </h2>

            <div class="flex items-center gap-3">
                <a href="{{ route('products.index') }}"
                   class="text-sm font-medium text-gray-900 hover:underline">
                    ← Back to products
                </a>
                <x-cart-badge :count="$cartItemCount ?? 0"/>
            </div>
        </div>
    </x-slot>

    @php
        $items = $cart?->items ?? collect();
        $total = $items->sum(fn($i) => $i->quantity * $i->product->price);
    @endphp

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-green-800 space-y-1">
                    <p>{{ session('success') }}</p>
                    @if (session('order_id'))
                        <a href="{{ route('orders.show', session('order_id')) }}" class="inline-flex items-center gap-1 text-sm font-semibold text-green-900 underline decoration-dotted">
                            View order #{{ session('order_id') }}
                        </a>
                    @endif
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

            <div data-cart-live-message class="hidden rounded-lg border px-4 py-3 text-sm"></div>

            @if ($items->isEmpty())
                <div class="bg-white shadow rounded-xl p-8 text-center space-y-4">
                    <div class="mx-auto w-14 h-14 rounded-full bg-gray-100 flex items-center justify-center text-gray-500">
                        🛒
                    </div>
                    <div class="space-y-1">
                        <p class="font-semibold text-gray-900">Your cart is empty</p>
                        <p class="text-sm text-gray-600">Browse products and add items to get started.</p>
                    </div>
                    <div class="flex justify-center">
                        <a href="{{ route('products.index') }}"
                           class="inline-flex items-center justify-center gap-2 rounded-lg bg-gray-900 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-gray-800 transition">
                            Shop products
                        </a>
                    </div>
                </div>
            @else
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <div class="lg:col-span-2 bg-white shadow rounded-xl overflow-hidden">
                        <div class="px-6 py-4 border-b flex items-center justify-between">
                            <div class="text-sm text-gray-600">
                                Items: <span class="font-semibold text-gray-900">{{ $items->count() }}</span>
                            </div>
                            <a href="{{ route('products.index') }}" class="text-sm font-medium text-gray-900 hover:underline">
                                Continue shopping →
                            </a>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead class="bg-gray-50 text-gray-700">
                                <tr>
                                    <th class="text-left px-6 py-3 font-medium">Product</th>
                                    <th class="text-right px-6 py-3 font-medium">Unit</th>
                                    <th class="text-right px-6 py-3 font-medium">Qty</th>
                                    <th class="text-right px-6 py-3 font-medium">Line</th>
                                    <th class="text-right px-6 py-3 font-medium"></th>
                                </tr>
                                </thead>
                                <tbody class="divide-y" data-cart-body>
                                @foreach ($items as $item)
                                    <tr class="hover:bg-gray-50" data-cart-row="{{ $item->product_id }}">
                                        <td class="px-6 py-4">
                                            <div class="font-semibold text-gray-900">
                                                {{ $item->product->name }}
                                            </div>
                                            <div class="text-xs text-gray-500">ID: {{ $item->product->id }}</div>
                                        </td>

                                        <td class="px-6 py-4 text-right">
                                            <x-currency :amount="$item->product->price"/>
                                        </td>

                                        <td class="px-6 py-4 text-right">
                                            <form method="POST" action="{{ route('cart.update', $item->product) }}" class="inline-flex items-center gap-2" data-cart-form>
                                                @csrf
                                                @method('PATCH')

                                                <input
                                                    type="number"
                                                    name="quantity"
                                                    min="0"
                                                    max="{{ $item->product->stock_quantity }}"
                                                    value="{{ $item->quantity }}"
                                                    class="w-20 rounded-md border-gray-300 text-sm focus:border-gray-900 focus:ring-gray-900"
                                                    data-cart-quantity
                                                />

                                                <button type="submit"
                                                        class="text-xs text-gray-500 hover:text-gray-900 underline decoration-dotted">
                                                    Update now
                                                </button>
                                            </form>
                                        </td>

                                        <td class="px-6 py-4 text-right font-semibold">
                                            <span data-line-total data-amount="{{ $item->quantity * $item->product->price }}">
                                                <x-currency :amount="$item->quantity * $item->product->price"/>
                                            </span>
                                        </td>

                                        <td class="px-6 py-4 text-right">
                                            <form method="POST" action="{{ route('cart.destroy', $item->product) }}">
                                                @csrf
                                                @method('DELETE')

                                                <button class="text-sm font-medium text-red-600 hover:underline">
                                                    Remove
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="bg-white shadow rounded-xl p-6 space-y-4 sticky top-24 self-start">
                        <div class="flex items-center justify-between">
                            <p class="text-sm text-gray-600">Subtotal</p>
                            <p class="text-xl font-semibold text-gray-900" data-cart-total data-amount="{{ $total }}">
                                <x-currency :amount="$total"/>
                            </p>
                        </div>
                        <p class="text-sm text-gray-500">
                            Taxes and shipping are calculated at checkout.
                        </p>

                        <form method="POST" action="{{ route('checkout.store') }}" class="space-y-2">
                            @csrf
                            <button
                                class="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-gray-900 px-4 py-2 text-sm font-semibold text-black shadow-sm transition hover:bg-gray-800">
                                Proceed to checkout
                            </button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const formatCurrency = (amount = 0) => new Intl.NumberFormat('en-US', {
                style: 'currency',
                currency: 'EUR',
            }).format((amount ?? 0) / 100);

            const flashEl = document.querySelector('[data-cart-live-message]');
            const cartTotalEl = document.querySelector('[data-cart-total]');
            const cartBody = document.querySelector('[data-cart-body]');

            const extractError = (error) => {
                if (error?.errors) {
                    const first = Object.values(error.errors)[0];
                    if (first && first.length) {
                        return first[0];
                    }
                }

                return error?.message;
            };

            const showFlash = (message, type = 'success') => {
                if (!flashEl || !message) return;

                const styles = type === 'error'
                    ? 'border-red-200 bg-red-50 text-red-800'
                    : 'border-green-200 bg-green-50 text-green-800';

                flashEl.className = `rounded-lg border px-4 py-3 text-sm ${styles}`;
                flashEl.textContent = message;
            };

            const updateTotals = (amount) => {
                if (!cartTotalEl) return;
                cartTotalEl.dataset.amount = amount;
                cartTotalEl.textContent = formatCurrency(amount);
            };

            const updateLineTotal = (row, amount) => {
                const lineEl = row?.querySelector('[data-line-total]');
                if (!lineEl) return;
                lineEl.dataset.amount = amount;
                lineEl.textContent = formatCurrency(amount);
            };

            document.querySelectorAll('[data-cart-form]').forEach((form) => {
                const input = form.querySelector('[data-cart-quantity]');
                let debounceId;

                if (input) {
                    input.addEventListener('input', () => {
                        clearTimeout(debounceId);
                        debounceId = setTimeout(() => form.requestSubmit(), 450);
                    });
                }

                form.addEventListener('submit', (event) => {
                    event.preventDefault();

                    const formData = new FormData(form);
                    fetch(form.action, {
                        method: 'POST',
                        headers: { 'Accept': 'application/json' },
                        body: formData,
                    })
                        .then(async (response) => {
                            const data = await response.json().catch(() => null);
                            if (!response.ok) {
                                throw data;
                            }
                            return data;
                        })
                        .then((data) => {
                            const row = form.closest('[data-cart-row]');

                            if (data.removed && row) {
                                row.remove();
                            } else if (row) {
                                updateLineTotal(row, data.line_total ?? 0);
                                if (input && typeof data.quantity !== 'undefined') {
                                    input.value = data.quantity;
                                }
                            }

                            if (typeof data.cart_total !== 'undefined') {
                                updateTotals(data.cart_total);
                            }

                            showFlash(data.message || 'Quantity updated.');

                            if (data.removed && cartBody && cartBody.children.length === 0) {
                                window.location.reload();
                            }
                        })
                        .catch((error) => {
                            const message = extractError(error);
                            if (message) {
                                showFlash(message, 'error');
                                return;
                            }

                            form.submit();
                        });
                });
            });
        });
    </script>
</x-app-layout>
