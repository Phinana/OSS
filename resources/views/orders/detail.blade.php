@extends('layouts.app', ['title' => 'Detail Pesanan #'.$order->id])

@section('content')
<div class="max-w-5xl mx-auto">

    <h1 class="text-2xl font-semibold mb-4">📄 Detail Pesanan #{{ $order->id }}</h1>

    {{-- Info Pesanan --}}
    <div class="bg-white shadow rounded p-4 mb-6 space-y-1 text-sm">
        <p><strong>Tanggal:</strong> {{ $order->created_at->format('d M Y H:i') }}</p>
        <p><strong>Alamat Pengiriman:</strong> {{ $order->address }}</p>
        <p><strong>Metode Pembayaran:</strong> {{ ucfirst($order->payment_method) }}</p>

        <p><strong>Status Pembayaran:</strong>
            <span class="px-2 py-1 rounded text-xs text-white
                @if($order->payment_status === 'paid') bg-green-600
                @elseif($order->payment_status === 'pending') bg-yellow-500
                @elseif($order->payment_status === 'refunded') bg-purple-600
                @else bg-gray-600 @endif">
                {{ strtoupper($order->payment_status) }}
            </span>
        </p>

        <p><strong>Status Pesanan:</strong>
            <span class="px-2 py-1 rounded text-xs text-white
                @if($order->order_status === 'delivered') bg-green-600
                @elseif($order->order_status === 'shipped') bg-blue-600
                @elseif($order->order_status === 'processing') bg-yellow-500
                @elseif($order->order_status === 'cancelled') bg-red-600
                @else bg-gray-600 @endif">
                {{ strtoupper($order->order_status) }}
            </span>
        </p>
    </div>


    {{-- Tabel Item Pesanan --}}
    <div class="overflow-x-auto bg-white shadow rounded">
        <table class="w-full text-sm">
            <thead class="bg-gray-100 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="p-3 text-left">Produk</th>
                    <th class="p-3 text-center">Qty</th>
                    <th class="p-3 text-right">Harga</th>
                    <th class="p-3 text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                <tr class="border-b">
                    <td class="p-3 flex items-center gap-3">
                        @php
                        $imagePath = $item->product->image
                        ? asset('storage/'.$item->product->image)
                        : asset('images/no-image.png');
                        @endphp

                        <img src="{{ $imagePath }}" alt="{{ $item->product->name }}"
                            class="w-16 h-16 object-cover rounded border">

                        <span class="font-medium">{{ $item->product->name }}</span>
                    </td>
                    <td class="p-3 text-center">{{ $item->quantity }}</td>
                    <td class="p-3 text-right">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                    <td class="p-3 text-right font-semibold">
                        Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Total --}}
    <div class="text-right mt-4 text-lg font-semibold">
        Total: Rp {{ number_format($order->total_price, 0, ',', '.') }}
    </div>

    {{-- Tombol Batalkan Pesanan --}}
    @if($order->order_status === 'processing')
    <form method="POST" action="{{ route('orders.cancel', $order->id) }}"
        onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')">
        @csrf
        <button class="mt-4 bg-red-600 hover:bg-red-700 text-white px-5 py-2 rounded">
            Batalkan Pesanan
        </button>
    </form>
    @endif

    {{-- Tombol Kembali --}}
    <a href="{{ route('orders.index') }}" class="mt-6 inline-block text-blue-600 hover:underline text-sm">
        ← Kembali ke Riwayat Pesanan
    </a>

</div>
@endsection