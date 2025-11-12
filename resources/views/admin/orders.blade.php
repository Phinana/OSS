@extends('layouts.app', ['title' => 'Kelola Pesanan'])

@section('content')
<div class="max-w-7xl mx-auto">

    <h1 class="text-2xl font-semibold mb-6">📦 Kelola Semua Pesanan</h1>

    {{-- Flash message --}}
    @if(session('success'))
    <div class="mb-4 bg-green-100 text-green-700 px-4 py-2 rounded">
        {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="mb-4 bg-red-100 text-red-700 px-4 py-2 rounded">
        {{ session('error') }}
    </div>
    @endif

    {{-- Jika tidak ada pesanan --}}
    @if($orders->isEmpty())
    <div class="bg-white shadow p-6 rounded text-center text-gray-600">
        Belum ada pesanan yang masuk.
    </div>
    @else
    <div class="overflow-x-auto bg-white shadow rounded">
        <table class="w-full text-sm">
            <thead class="bg-gray-100 text-gray-700 uppercase text-xs">
                <tr>
                    <th class="p-3 text-left">Order ID</th>
                    <th class="p-3 text-left">Customer</th>
                    <th class="p-3 text-right">Total</th>
                    <th class="p-3 text-center">Metode</th>
                    <th class="p-3 text-center">Pembayaran</th>
                    <th class="p-3 text-center">Status Pesanan</th>
                    <th class="p-3 text-center">Tanggal</th>
                    <th class="p-3 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($orders as $order)
                <tr class="border-b hover:bg-gray-50">
                    <td class="p-3 font-mono text-gray-700">#{{ $order->id }}</td>
                    <td class="p-3">{{ $order->user->name ?? '-' }}</td>
                    <td class="p-3 text-right font-semibold text-emerald-700">
                        Rp {{ number_format($order->total_price, 0, ',', '.') }}
                    </td>
                    <td class="p-3 text-center">{{ ucfirst($order->payment_method) }}</td>

                    {{-- Status Pembayaran --}}
                    <td class="p-3 text-center">
                        <form method="POST" action="{{ route('admin.orders.updatePayment', $order->id) }}" class="flex items-center justify-center gap-2">
                            @csrf
                            <select name="payment_status" class="border rounded px-2 py-1 text-xs">
                                <option value="pending" {{ $order->payment_status === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="paid" {{ $order->payment_status === 'paid' ? 'selected' : '' }}>Paid</option>
                                <option value="failed" {{ $order->payment_status === 'failed' ? 'selected' : '' }}>Failed</option>
                                <option value="refunded" {{ $order->payment_status === 'refunded' ? 'selected' : '' }}>Refunded</option>
                                <option value="unpaid" {{ $order->payment_status === 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                            </select>
                            <button type="submit" class="bg-emerald-600 text-white px-3 py-1 rounded text-xs hover:bg-emerald-700">
                                Update
                            </button>
                        </form>
                    </td>

                    {{-- Status Pesanan --}}
                    <td class="p-3 text-center">
                        <form action="{{ route('admin.orders.update', $order->id) }}" method="POST" class="inline-flex items-center gap-2">
                            @csrf
                            @method('PUT')
                            <select name="order_status" class="border rounded px-2 py-1 text-xs">
                                <option value="processing" {{ $order->order_status === 'processing' ? 'selected' : '' }}>Processing</option>
                                <option value="shipped" {{ $order->order_status === 'shipped' ? 'selected' : '' }}>Shipped</option>
                                <option value="delivered" {{ $order->order_status === 'delivered' ? 'selected' : '' }}>Delivered</option>
                                <option value="cancelled" {{ $order->order_status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>

                            <button type="submit"
                                class="bg-blue-600 text-white px-3 py-1 rounded text-xs hover:bg-blue-700">
                                Update
                            </button>
                        </form>
                    </td>

                    <td class="p-3 text-center text-gray-600">
                        {{ $order->created_at->format('d M Y') }}
                    </td>

                    <td class="p-3 text-center">
                        <a href="{{ route('orders.detail', $order->id) }}"
                            class="text-blue-600 hover:underline text-xs">Detail</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-4">
        {{ $orders->links() }}
    </div>
    @endif
</div>
@endsection