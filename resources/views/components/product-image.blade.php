@props(['product', 'class' => 'product-img'])

@php
    $src = $product->image_url;
    $version = $product->updated_at?->timestamp ?? time();
    if ($src) {
        $src .= (str_contains($src, '?') ? '&' : '?') . 'v=' . $version;
    }
@endphp

<div {{ $attributes->merge(['class' => $class]) }}>
    @if($src)
        <img
            src="{{ $src }}"
            alt="{{ $product->name }}"
            loading="lazy"
            class="product-photo"
        >
    @else
        <div class="product-photo-placeholder" role="img" aria-label="{{ $product->name }}"></div>
    @endif
</div>
