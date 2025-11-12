@extends('layouts.app', ['title' => 'Dashboard Produk'])

@section('content')
<div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8">

    {{-- Judul --}}
    <h1 class="text-2xl font-semibold mb-6">🛍️ Semua Produk</h1>

    {{-- 🔎 Search & Filter --}}
    <form method="GET" action="{{ route('dashboard') }}" class="bg-white p-4 rounded shadow mb-6 grid grid-cols-1 md:grid-cols-4 gap-4">

        {{-- Search Bar --}}
        <div class="col-span-1 md:col-span-2">
            <label class="block text-sm text-gray-600 mb-1">Cari Produk</label>
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Masukkan nama produk..."
                class="w-full border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
        </div>

        {{-- Filter Kategori --}}
        <div>
            <label class="block text-sm text-gray-600 mb-1">Kategori</label>
            <select name="category_id"
                class="w-full border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                    {{ $cat->name }}
                </option>
                @endforeach
            </select>
        </div>

        {{-- Filter Lokasi --}}
        <div>
            <label class="block text-sm text-gray-600 mb-1">Lokasi</label>
            <select name="location"
                class="w-full border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                <option value="">Semua Lokasi</option>
                @foreach($locations as $loc)
                <option value="{{ $loc }}" {{ request('location') == $loc ? 'selected' : '' }}>
                    {{ $loc }}
                </option>
                @endforeach
            </select>
        </div>

        {{-- Tombol Cari --}}
        <div class="md:col-span-4 text-right">
            <button type="submit"
                class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-2 rounded-lg font-medium">
                🔍 Cari
            </button>
        </div>
    </form>


    {{-- Flash Message --}}
    @if(session('success'))
    <div class="mb-4 bg-green-100 text-green-700 px-4 py-2 rounded">
        {{ session('success') }}
    </div>
    @endif

    {{-- Grid Produk --}}
    @if($products->isEmpty())
    <div class="bg-white p-6 shadow rounded text-center text-gray-600">
        Produk tidak ditemukan.
    </div>
    @else
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach ($products as $product)
        <div class="bg-white shadow rounded overflow-hidden hover:shadow-lg transition flex flex-col h-full">
            {{-- Gambar (kotak dengan tinggi tetap, gambar mempertahankan rasio asli) --}}
            <div class="w-full h-48 bg-gray-50 flex items-center justify-center overflow-hidden">
                <img
                    src="{{ $product->image ? asset('storage/'.$product->image) : asset('images/no-image.png') }}"
                    alt="{{ $product->name }}"
                    class="w-auto max-h-full">
            </div>

            <div class="p-4 flex flex-col flex-1">
                <h2 class="font-semibold text-lg leading-tight mb-1">{{ $product->name }}</h2>

                <p class="text-emerald-600 font-bold mt-1">
                    Rp {{ number_format($product->price, 0, ',', '.') }}
                </p>

                <p class="text-gray-500 text-sm mt-2">
                    🏷️ {{ $product->category->name ?? '-' }}
                </p>
                <p class="text-gray-500 text-sm mt-1 mb-3">
                    📍 {{ $product->location ?? '-' }}
                </p>

                <a href="{{ route('product.detail', $product->id) }}"
                    class="mt-auto inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 text-sm text-center">
                    Lihat Detail
                </a>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Pagination --}}
    <div class="mt-6">
        {{ $products->withQueryString()->links() }}
    </div>
    @endif

</div>
@endsection