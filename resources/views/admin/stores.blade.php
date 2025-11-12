@extends('layouts.app', ['title' => 'Kelola Toko'])

@section('content')
<h1 class="text-2xl font-semibold mb-6">Daftar Toko</h1>

<table class="w-full bg-white shadow rounded overflow-hidden">
    <thead class="bg-gray-100">
        <tr>
            <th class="p-3 text-left">Nama Toko</th>
            <th class="p-3 text-left">Pemilik</th>
            <th class="p-3 text-center">Status</th>
            <th class="p-3 text-center">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($stores as $store)
        <tr class="border-b">
            <td class="p-3">{{ $store->name }}</td>
            <td class="p-3">{{ $store->user->name }}</td>
            <td class="p-3 text-center">
                <span class="px-3 py-1 rounded text-white text-xs
                    @if($store->status === 'approved') bg-green-600
                    @elseif($store->status === 'rejected')
                    @else @endif">
                    {{ ucfirst($store->status) }}
                </span>
            </td>
            <td class="p-3 text-center">
                @if($store->status === 'pending')
                <form action="{{ route('admin.stores.approve', $store->id) }}" method="POST" class="inline">
                    @csrf
                    <button class="bg-green-600 text-white px-3 py-1 rounded text-xs hover:bg-green-700">
                        Approve
                    </button>
                </form>
                <form action="{{ route('admin.stores.reject', $store->id) }}" method="POST" class="inline">
                    @csrf
                    <button class="bg-red-600 text-white px-3 py-1 rounded text-xs hover:bg-red-700">
                        Reject
                    </button>
                </form>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="mt-4">
    {{ $stores->links() }}
</div>
@endsection