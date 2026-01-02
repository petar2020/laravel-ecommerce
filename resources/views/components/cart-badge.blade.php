@props(['count' => null])

@php
    $displayCount = $count ?? ($cartItemCount ?? 0);
    $hasItems = $displayCount > 0;
@endphp

<a href="{{ route('cart.index') }}"
   {{ $attributes->merge([
       'class' => 'relative inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50'
   ]) }}>
    <span>Cart</span>

    <span class="inline-flex items-center justify-center min-w-[28px] h-6 px-2 rounded-full text-xs font-semibold
                {{ $hasItems ? 'bg-gray-900 text-white' : 'bg-gray-100 text-gray-500' }}">
        {{ $displayCount }}
    </span>
</a>
