@props(['class' => 'h-6 w-6'])

<img
  src="{{ asset('image/logo.png') }}"
  alt="{{ config('app.name') }} mark"
  {{ $attributes->merge(['class' => $class.' object-contain']) }}
/>
