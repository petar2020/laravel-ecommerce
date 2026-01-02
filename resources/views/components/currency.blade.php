@props(['amount'])

<span {{ $attributes->merge(['class' => 'tabular-nums']) }}>
    {{ \App\Support\Currency::format($amount) }}
</span>
