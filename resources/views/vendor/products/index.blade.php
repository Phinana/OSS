@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto mt-6">

    {{-- Flash Messages --}}
    @if(session('success'))
    <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
        {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
        {{ session('error') }}
    </div>
    @endif

    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Produk Saya</h1>
        <a href="{{ route('vendor.products.create') }}"
            class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
            + Tambah Produk
        </a>
    </div>

    @if($products->count() > 0)
    <div class="overflow-x-auto bg-white shadow-md rounded">
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-gray-100 text-left text-sm">
                    <th class="p-3 border">Gambar</th>
                    <th class="p-3 border">Nama</th>
                    <th class="p-3 border">Harga</th>
                    <th class="p-3 border">Stok</th>
                    <th class="p-3 border">Lokasi</th>
                    <th class="p-3 border w-32">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                <tr class="border-b">
                    <td class="p-3 border">
                        @if($product->image)
                        <img src="{{ asset('storage/'.$product->image) }}" class="w-16 h-16 object-contain rounded">
                        @else
                        <span class="text-gray-400">Tidak ada gambar</span>
                        @endif
                    </td>
                    <td class="p-3 border">{{ $product->name }}</td>
                    <td class="p-3 border">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                    <td class="p-3 border">{{ $product->stock }}</td>
                    <td class="p-3 border">{{ $product->location ?? '-' }}</td>
                    <td class="p-3 border">
                        <a href="{{ route('vendor.products.edit', $product->id) }}"
                            class="px-2 py-1 bg-yellow-500 text-white text-sm rounded hover:bg-yellow-600">
                            Edit
                        </a>

                        <form action="{{ route('vendor.products.delete', $product->id) }}"
                            method="POST" class="inline-block"
                            onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="px-2 py-1 bg-red-600 text-white text-sm rounded hover:bg-red-700">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @else
    <div class="text-center p-6 bg-white rounded shadow">
        <p class="text-gray-600">Belum ada produk. Mulai tambahkan produk pertamamu!</p>
    </div>
    @endif

</div>
@endsection