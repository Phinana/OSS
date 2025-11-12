@extends('layouts.app', ['title' => 'Dashboard'])

@section('content')
<div class="mt-10 bg-white shadow rounded p-6">
    <h1 class="text-xl font-semibold mb-2">Halo, {{ auth()->user()->name }} 👋</h1>
    <p class="text-gray-600">Kamu login sebagai <span class="font-medium">{{ auth()->user()->role }}</span>.</p>

    <div class="mt-6 flex gap-3">
        <a href="{{ url('/products') }}" class="px-4 py-2 bg-blue-600 text-white rounded">Lihat Produk (API)</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="px-4 py-2 bg-red-600 text-white rounded">Logout</button>
        </form>
    </div>
</div>
@endsection