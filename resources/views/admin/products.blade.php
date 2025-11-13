@extends('layouts.app', ['title' => 'Kelola Produk'])

@section('content')
<div class="max-w-7xl mx-auto">

    <h1 class="text-2xl font-semibold mb-6">🛍️ Kelola Produk</h1>

    {{-- Flash message --}}
    @if(session('success'))
    <div class="mb-4 bg-green-100 text-green-700 px-4 py-2 rounded">
        {{ session('success') }}
    </div>
    @endif

    <!-- {{-- Tombol tambah produk --}}
    <div class="mb-4">
        <a href="{{ route('admin.products.create') }}"
            class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded text-sm">
            ➕ Tambah Produk
        </a>
    </div> -->

    {{-- Tabel produk --}}
    <div class="overflow-x-auto bg-white shadow rounded">
        <table class="w-full">
            <thead class="bg-gray-100 text-sm text-gray-600">
                <tr>
                    <th class="p-3 text-left">Produk</th>
                    <th class="p-3 text-center">Harga</th>
                    <th class="p-3 text-center">Stok</th>
                    <th class="p-3 text-center">Toko</th>
                    <th class="p-3 text-center">Lokasi</th>
                    <th class="p-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr class="border-b text-sm">
                    <td class="p-3 flex items-center gap-3">
                        @if($product->image)
                        <img src="{{ asset('storage/'.$product->image) }}" class="w-12 h-12 rounded object-cover">
                        @else
                        <img src="{{ asset('images/no-image.png') }}" class="w-12 h-12 rounded opacity-60">
                        @endif
                        <div>
                            <p class="font-medium">{{ $product->name }}</p>
                            <p class="text-gray-500 text-xs">{{ $product->category->name ?? '-' }}</p>
                        </div>
                    </td>
                    <td class="p-3 text-center text-emerald-600 font-semibold">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </td>
                    <td class="p-3 text-center">{{ $product->stock }}</td>
                    <td class="p-3 text-center">{{ $product->store->name ?? '-' }}</td>
                    <td class="p-3 text-center text-gray-500 text-xs">{{ $product->location ?? '-' }}</td>
                    <td class="p-3 text-center">
                        <a href="{{ route('admin.products.edit', $product->id) }}"
                            class="text-blue-600 hover:underline text-sm">Edit</a>
                        <form action="{{ route('admin.products.delete', $product->id) }}" method="POST" class="inline-block ml-2">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Hapus produk ini?')"
                                class="text-red-600 hover:underline text-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center p-6 text-gray-500">Belum ada produk.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $products->links() }}
    </div>
</div>
@endsection