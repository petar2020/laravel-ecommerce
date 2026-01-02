@props(['status'])

@php
    $styles = match ($status) {
        \App\Models\Order::STATUS_PAID => 'bg-emerald-100 text-emerald-700',
        \App\Models\Order::STATUS_PENDING => 'bg-amber-100 text-amber-700',
        \App\Models\Order::STATUS_CANCELLED => 'bg-red-100 text-red-700',
        default => 'bg-gray-100 text-gray-700',
    };

    $labels = [
        \App\Models\Order::STATUS_PAID => 'Paid',
        \App\Models\Order::STATUS_PENDING => 'Pending',
        \App\Models\Order::STATUS_CANCELLED => 'Cancelled',
    ];

    $label = $labels[$status] ?? ucfirst($status);
@endphp

<span {{ $attributes->class("inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold {$styles}") }}>
    {{ $label }}
</span>
