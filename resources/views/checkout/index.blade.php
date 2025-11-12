@extends('layouts.app', ['title' => 'Checkout'])

@section('content')
<div class="max-w-4xl mx-auto bg-white shadow rounded-lg p-6">

    <h1 class="text-2xl font-semibold mb-6">💳 Checkout Pesanan</h1>

    @if(session('error'))
    <div class="mb-4 bg-red-100 text-red-700 px-4 py-2 rounded">{{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ route('checkout.process') }}">
        @csrf

        {{-- Daftar Produk --}}
        <div class="mb-6">
            <h2 class="text-lg font-medium mb-2">🛍️ Produk dalam Keranjang</h2>
            <table class="w-full text-sm border rounded">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-2 text-left">Produk</th>
                        <th class="p-2 text-center">Qty</th>
                        <th class="p-2 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $item)
                    <tr class="border-t">
                        <td class="p-2 flex items-center gap-3">
                            <img src="{{ $item->product->image ? asset('storage/'.$item->product->image) : asset('images/no-image.png') }}"
                                class="w-12 h-12 object-cover rounded border">
                            <span>{{ $item->product->name }}</span>
                        </td>
                        <td class="p-2 text-center">{{ $item->quantity }}</td>
                        <td class="p-2 text-right">Rp {{ number_format($item->quantity * $item->product->price, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Total --}}
        <div class="text-right text-lg font-semibold mb-6">
            Total: Rp {{ number_format($total, 0, ',', '.') }}
        </div>

        {{-- Alamat --}}
        <div class="mb-6">
            <label class="block mb-1 font-medium text-gray-700">Alamat Pengiriman</label>
            <textarea name="address" rows="3" required
                class="w-full border-gray-600 rounded-lg px-3 py-2 ">{{ old('address') }}</textarea>
            @error('address')
            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Metode Pembayaran --}}
        <div class="mb-6">
            <label class="block mb-2 font-medium text-gray-700">Metode Pembayaran</label>

            <div class="space-y-2">
                {{-- Prepaid --}}
                <label class="flex items-start gap-3 cursor-pointer">
                    <input type="radio" name="payment_method" value="prepaid" class="mt-1" required>
                    <div>
                        <span class="font-medium">💳 Prepaid (Kartu Debit / Kredit / PayPal)</span>
                        <p class="text-sm text-gray-600">
                            Pembayaran dilakukan <strong>sebelum pengiriman</strong>.
                        </p>
                    </div>
                </label>

                {{-- Postpaid --}}
                <label class="flex items-start gap-3 cursor-pointer">
                    <input type="radio" name="payment_method" value="postpaid" class="mt-1">
                    <div>
                        <span class="font-medium">🚚 Postpaid (Bayar di Tempat / COD)</span>
                        <p class="text-sm text-gray-600">
                            Metode ini hanya tersedia <strong>bagi pelanggan yang berada di kota yang sama</strong> dengan lokasi toko.
                            Pembayaran dilakukan saat pesanan tiba di alamat pelanggan.
                        </p>
                    </div>
                </label>
            </div>

            @error('payment_method')
            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Tombol Kirim --}}
        <div class="text-right">
            <button type="submit"
                class="bg-emerald-600 hover:bg-emerald-700 text-white font-medium px-6 py-2 rounded-lg">
                Konfirmasi & Buat Pesanan
            </button>
        </div>
    </form>
</div>
@endsection