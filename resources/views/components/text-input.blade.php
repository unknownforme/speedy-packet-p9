@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'bg-autumn-bg border-autumn-brown text-autumn-cream focus:border-autumn-orange focus:ring-autumn-orange rounded-none shadow-sm']) }}>
