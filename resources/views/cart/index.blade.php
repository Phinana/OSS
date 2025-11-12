@extends('layouts.app', ['title' => 'Keranjang Belanja'])

@section('content')
<div class="max-w-6xl mx-auto">

    <h1 class="text-2xl font-semibold mb-4">🛒 Keranjang Belanja</h1>

    {{-- Flash message --}}
    @if(session('success'))
    <div class="mb-4 bg-green-100 text-green-700 px-4 py-2 rounded">
        {{ session('success') }}
    </div>
    @endif

    {{-- Jika keranjang kosong --}}
    @if($items->isEmpty())
    <div class="p-6 bg-white shadow rounded text-center text-gray-600">
        Keranjang masih kosong.
        <br>
        <a href="{{ route('dashboard') }}" class="text-blue-600 hover:underline">
            Belanja sekarang →
        </a>
    </div>
    @else

    <div class="overflow-x-auto bg-white shadow rounded">
        <table class="w-full">
            <thead class="bg-gray-100">
                <tr class="text-sm text-gray-700">
                    <th class="p-3 text-left">Produk</th>
                    <th class="p-3 text-center">Qty</th>
                    <th class="p-3 text-right">Harga</th>
                    <th class="p-3 text-right">Subtotal</th>
                    <th class="p-3"></th>
                </tr>
            </thead>

            <tbody>
                @foreach($items as $item)
                <tr class="border-b">
                    <td class="p-3">
                        <div class="flex items-center gap-3">

                            {{-- Gambar Produk --}}
                            <img src="{{ $item->product->image 
                                    ? asset('storage/'.$item->product->image) 
                                    : asset('images/no-image.png') }}"
                                onerror="this.src='{{ asset('images/no-image.png') }}'"
                                class="w-16 h-16 object-contain bg-white border rounded p-1">

                            <div>
                                <p class="font-medium text-gray-800">{{ $item->product->name }}</p>
                                <p class="text-sm text-gray-500">
                                    Rp {{ number_format($item->product->price,0,',','.') }}
                                </p>
                            </div>

                        </div>
                    </td>

                    {{-- Qty Update --}}
                    <td class="p-3 text-center">
                        <form method="POST" action="{{ route('cart.update') }}" class="inline-flex items-center gap-1">
                            @csrf
                            <input type="hidden" name="cart_id" value="{{ $item->id }}">
                            <input type="number" name="quantity" value="{{ $item->quantity }}" min="1"
                                class="w-16 border rounded px-2 py-1 text-center text-sm">
                            <button class="text-xs bg-blue-600 text-white px-2 py-1 rounded">Update</button>
                        </form>
                    </td>

                    <td class="p-3 text-right">
                        Rp {{ number_format($item->product->price,0,',','.') }}
                    </td>

                    <td class="p-3 text-right font-semibold">
                        Rp {{ number_format($item->quantity * $item->product->price,0,',','.') }}
                    </td>

                    {{-- Hapus Item --}}
                    <td class="p-3 text-right">
                        <form method="POST" action="{{ route('cart.remove') }}">
                            @csrf
                            <input type="hidden" name="cart_id" value="{{ $item->id }}">
                            <button class="text-red-600 hover:underline text-sm">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Total & Checkout --}}
    <div class="mt-4 text-right">
        <p class="text-lg font-semibold">
            Total: Rp {{ number_format($total,0,',','.') }}
        </p>

        <form method="POST" action="{{ route('cart.checkout') }}">
            @csrf
            <button class="mt-3 px-6 py-2 bg-emerald-600 text-white rounded hover:bg-emerald-700 transition">
                Checkout
            </button>
        </form>
    </div>

    @endif
</div>
@endsection