@extends('layouts.app', ['title' => 'Edit Produk'])

@section('content')
<div class="max-w-lg mx-auto bg-white shadow p-6 rounded">

    <h1 class="text-xl font-semibold mb-4">Edit Produk</h1>

    <form method="POST" action="{{ route('admin.products.update', $product->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label class="block mb-2">Nama Produk</label>
        <input type="text" name="name" value="{{ $product->name }}" class="w-full border rounded p-2 mb-3" required>

        <label class="block mb-2">Harga</label>
        <input type="number" name="price" value="{{ $product->price }}" class="w-full border rounded p-2 mb-3" required>

        <label class="block mb-2">Stok</label>
        <input type="number" name="stock" value="{{ $product->stock }}" class="w-full border rounded p-2 mb-3" required>

        <label class="block mb-2">Lokasi</label>
        <input type="text" name="location" value="{{ $product->location }}" class="w-full border rounded p-2 mb-3">

        <label class="block mb-2">Deskripsi</label>
        <textarea name="description" class="w-full border rounded p-2 mb-3">{{ $product->description }}</textarea>

        <label class="block mb-2">Gambar Produk</label>
        @if($product->image)
        <img src="{{ asset('storage/'.$product->image) }}" class="w-24 h-24 object-cover rounded mb-2">
        @endif
        <input type="file" name="image" class="mb-3">

        <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Update</button>
    </form>
</div>
@endsection