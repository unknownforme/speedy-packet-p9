@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-medium text-sm text-autumn-cream/60']) }}>
    {{ $value ?? $slot }}
</label>
