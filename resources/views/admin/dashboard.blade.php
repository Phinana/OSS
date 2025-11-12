@extends('layouts.app', ['title' => 'Admin Dashboard'])

@section('content')
<div class="max-w-6xl mx-auto">

    <h1 class="text-2xl font-semibold mb-6">⚙️ Admin Dashboard</h1>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white p-5 shadow rounded text-center">
            <h2 class="text-gray-600">Total Pesanan</h2>
            <p class="text-2xl font-bold text-emerald-600">{{ $totalOrders }}</p>
        </div>
        <div class="bg-white p-5 shadow rounded text-center">
            <h2 class="text-gray-600">Toko Pending</h2>
            <p class="text-2xl font-bold text-yellow-500">{{ $pendingStores }}</p>
        </div>
        <div class="bg-white p-5 shadow rounded text-center">
            <h2 class="text-gray-600">Total Produk</h2>
            <p class="text-2xl font-bold text-blue-600">{{ $totalProducts }}</p>
        </div>
        <div class="bg-white p-5 shadow rounded text-center">
            <h2 class="text-gray-600">Total User</h2>
            <p class="text-2xl font-bold text-purple-600">{{ $totalUsers }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <a href="{{ route('admin.orders') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white py-3 px-4 rounded text-center">
            Kelola Pesanan
        </a>
        <a href="{{ route('admin.stores') }}" class="bg-yellow-500 hover:bg-yellow-600 text-white py-3 px-4 rounded text-center">
            Kelola Toko
        </a>
        <a href="{{ route('admin.products') }}" class="bg-blue-600 hover:bg-blue-700 text-white py-3 px-4 rounded text-center">
            Kelola Produk
        </a>
        <a href="{{ route('admin.users') }}" class="bg-purple-600 hover:bg-purple-700 text-white py-3 px-4 rounded text-center">
            Kelola Pengguna
        </a>
    </div>

</div>
@endsection