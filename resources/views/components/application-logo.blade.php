@props(['class' => 'h-8 w-auto'])

<img
  src="{{ asset('image/logo.png') }}"
  alt="{{ config('app.name') }} logo"
  {{ $attributes->merge(['class' => $class]) }}
/>
