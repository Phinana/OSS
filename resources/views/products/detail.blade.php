@extends('layouts.app', ['title' => $product->name])

@section('content')
<div class="max-w-5xl mx-auto bg-white shadow rounded p-6">

    <div class="flex flex-col md:flex-row gap-6">

        {{-- Gambar Produk --}}
        <div class="w-full md:w-1/3 bg-white rounded overflow-hidden shadow">
            <img src="{{ $product->image ? asset('storage/'.$product->image) : asset('images/no-image.png') }}"
                onerror="this.src='{{ asset('images/no-image.png') }}'"
                class="w-full h-72 object-contain">
        </div>

        {{-- Detail Produk --}}
        <div class="flex-1">
            <h1 class="text-2xl font-semibold mb-2 text-gray-800">{{ $product->name }}</h1>

            <p class="text-gray-600 mb-1">
                <span class="font-medium">Kategori:</span> {{ $product->category->name ?? '-' }}
            </p>

            <p class="text-gray-600 mb-1">
                <span class="font-medium">Lokasi:</span> {{ $product->location ?? '-' }}
            </p>

            <p class="text-emerald-600 font-bold text-2xl my-4">
                Rp {{ number_format($product->price, 0, ',', '.') }}
            </p>

            <p class="text-gray-700 leading-relaxed mb-4">{{ $product->description ?? 'Tidak ada deskripsi.' }}</p>

            <p class="text-sm text-gray-500 mb-4">
                Stok tersedia: <span class="font-semibold">{{ $product->stock }}</span>
            </p>

            {{-- Tombol Beli --}}
            <form method="POST" action="{{ route('product.buy', $product->id) }}">
                @csrf
                <button class="w-full md:w-auto bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-2 rounded font-medium transition">
                    Tambah ke Keranjang
                </button>
            </form>

            <a href="{{ route('dashboard') }}"
                class="mt-4 inline-block text-sm text-blue-600 hover:underline">
                ← Kembali ke Katalog
            </a>
        </div>

    </div>
</div>
@endsection