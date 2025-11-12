@extends('layouts.app', ['title' => 'Pesanan Saya'])

@section('content')
<div class="max-w-6xl mx-auto">

    <h1 class="text-2xl font-semibold mb-4">📦 Pesanan Saya</h1>

    {{-- Flash message --}}
    @if(session('success'))
    <div class="mb-4 bg-green-100 text-green-700 px-4 py-2 rounded">
        {{ session('success') }}
    </div>
    @endif

    {{-- Jika belum ada pesanan --}}
    @if($orders->isEmpty())
    <div class="p-6 bg-white shadow rounded text-center text-gray-600">
        Belum ada pesanan.
        <br>
        <a href="{{ route('dashboard') }}" class="text-blue-600 hover:underline">
            Belanja sekarang →
        </a>
    </div>
    @else

    <div class="overflow-x-auto bg-white shadow rounded">
        <table class="w-full text-sm">
            <thead class="bg-gray-100 text-gray-600 uppercase text-xs tracking-wider">
                <tr>
                    <th class="p-3 text-left">Order ID</th>
                    <th class="p-3 text-right">Total</th>
                    <th class="p-3 text-center">Payment</th>
                    <th class="p-3 text-center">Status</th>
                    <th class="p-3 text-center">Tanggal</th>
                    <th class="p-3"></th>
                </tr>
            </thead>

            <tbody>
                @foreach($orders as $order)
                <tr class="border-b hover:bg-gray-50 transition">
                    <td class="p-3 font-mono">#{{ $order->id }}</td>

                    <td class="p-3 text-right font-semibold">
                        Rp {{ number_format($order->total_price, 0, ',', '.') }}
                    </td>

                    {{-- PAYMENT STATUS --}}
                    <td class="p-3 text-center">
                        <span class="px-2 py-1 rounded text-white text-xs
                            @if($order->payment_status === 'paid') bg-green-600
                            @elseif($order->payment_status === 'pending') bg-yellow-500
                            @elseif($order->payment_status === 'unpaid') bg-gray-600
                            @else bg-red-600 @endif">
                            {{ strtoupper($order->payment_status) }}
                        </span>
                    </td>

                    {{-- ORDER STATUS --}}
                    <td class="p-3 text-center">
                        <span class="px-2 py-1 rounded text-white text-xs
                            @if($order->order_status === 'delivered') bg-green-600
                            @elseif($order->order_status === 'shipped') bg-blue-600
                            @elseif($order->order_status === 'processing') bg-yellow-500
                            @else bg-red-600 @endif">
                            {{ strtoupper($order->order_status) }}
                        </span>
                    </td>

                    <td class="p-3 text-center text-gray-600">
                        {{ $order->created_at->format('d M Y - H:i') }}
                    </td>

                    <td class="p-3 text-right">
                        <a href="{{ route('orders.detail', $order->id) }}"
                            class="text-blue-600 hover:underline font-medium">
                            Lihat Detail →
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-6">
        {{ $orders->links() }}
    </div>

    @endif

</div>
@endsection