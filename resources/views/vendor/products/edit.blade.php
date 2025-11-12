@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-6 rounded shadow">
    <h1 class="text-2xl font-bold mb-4">Edit Produk</h1>

    <form action="{{ route('vendor.products.update', $product) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- NAMA PRODUK --}}
        <div class="mb-4">
            <label class="font-medium">Nama Produk</label>
            <input type="text" name="name" class="w-full border rounded p-2"
                value="{{ old('name', $product->name) }}" required>
        </div>

        {{-- HARGA --}}
        <div class="mb-4">
            <label class="font-medium">Harga (Rp)</label>
            <input type="number" name="price" class="w-full border rounded p-2"
                value="{{ old('price', $product->price) }}" required>
        </div>

        {{-- STOK --}}
        <div class="mb-4">
            <label class="font-medium">Stok</label>
            <input type="number" name="stock" class="w-full border rounded p-2"
                value="{{ old('stock', $product->stock) }}" required>
        </div>

        {{-- KATEGORI --}}
        <div class="mb-4">
            <label class="font-medium">Kategori</label>
            <select name="category_id" class="w-full border rounded p-2" required>
                @foreach(\App\Models\Category::all() as $c)
                <option value="{{ $c->id }}" @selected($c->id == $product->category_id)>
                    {{ $c->name }}
                </option>
                @endforeach
            </select>
        </div>

        {{-- LOKASI PRODUK --}}
        <div class="mb-4">
            <label class="font-medium">Lokasi Produk</label>
            <input type="text" name="location" class="w-full border rounded p-2"
                value="{{ old('location', $product->location) }}">
        </div>

        {{-- DESKRIPSI --}}
        <div class="mb-4">
            <label class="font-medium">Deskripsi Produk</label>
            <textarea name="description" class="w-full border rounded p-2"
                rows="4">{{ old('description', $product->description) }}</textarea>
        </div>

        {{-- GAMBAR TERSEDIA --}}
        @if($product->image)
        <div class="mb-4">
            <p class="font-medium">Gambar Saat Ini:</p>
            <img src="{{ asset('storage/' . $product->image) }}" class="h-32 mb-2 border">
        </div>
        @endif

        {{-- UPDATE GAMBAR --}}
        <div class="mb-4">
            <label class="font-medium block">Ganti Gambar (Opsional)</label>
            <input type="file" name="image" accept="image/*" class="border p-2">
        </div>

        {{-- BUTTON --}}
        <div class="flex gap-3">
            <button class="bg-green-600 text-white px-4 py-2 rounded">
                Perbarui Produk
            </button>

            <a href="{{ route('vendor.products') }}" class="px-4 py-2 bg-gray-400 text-white rounded">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection