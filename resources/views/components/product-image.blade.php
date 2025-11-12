@props(['src', 'alt' => 'Gambar Produk', 'height' => 'h-56'])

<div class="w-full bg-white border rounded overflow-hidden flex items-center justify-center">
    <img
        src="{{ $src ? asset('storage/'.$src) : asset('images/no-image.png') }}"
        onerror="this.src='{{ asset('images/no-image.png') }}'"
        class="w-full {{ $height }} object-contain p-2"
        alt="{{ $alt }}">
</div>