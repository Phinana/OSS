@extends('layouts.app')

@section('content')
<div class="p-6 bg-white shadow rounded">
    <h1 class="text-xl font-bold">Dashboard Vendor</h1>
    <p class="mt-2">Selamat datang, {{ auth()->user()->name }}!</p>

    <div class="mt-4">
        <a href="{{ route('vendor.products') }}" class="px-4 py-2 bg-blue-600 text-white rounded">
            Kelola Produk
        </a>
    </div>
</div>
@endsection