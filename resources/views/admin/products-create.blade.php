@extends('layouts.app', ['title' => 'Tambah Produk'])

@section('content')
<div class="max-w-lg mx-auto bg-white shadow p-6 rounded">

    <h1 class="text-xl font-semibold mb-4">Tambah Produk Baru</h1>

    <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
        @csrf

        <label class="block mb-2">Nama Produk</label>
        <input type="text" name="name" class="w-full border rounded p-2 mb-3" required>

        <label class="block mb-2">Harga</label>
        <input type="number" name="price" class="w-full border rounded p-2 mb-3" required>

        <label class="block mb-2">Stok</label>
        <input type="number" name="stock" class="w-full border rounded p-2 mb-3" required>

        <label class="block mb-2">Lokasi</label>
        <input type="text" name="location" class="w-full border rounded p-2 mb-3">

        <label class="block mb-2">Deskripsi</label>
        <textarea name="description" class="w-full border rounded p-2 mb-3"></textarea>

        <label class="block mb-2">Gambar Produk</label>
        <input type="file" name="image" class="mb-3">

        <button class="bg-emerald-600 text-white px-4 py-2 rounded hover:bg-emerald-700">Simpan</button>
    </form>
</div>
@endsection