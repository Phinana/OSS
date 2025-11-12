@extends('layouts.app', ['title' => 'Ajukan Pembuatan Toko'])

@section('content')
<div class="max-w-2xl mx-auto bg-white shadow-lg rounded-lg p-6 mt-6">

    <h1 class="text-2xl font-semibold mb-4 text-gray-800 flex items-center gap-2">
        🛍️ Ajukan Pembuatan Toko
    </h1>

    {{-- Flash message --}}
    @if(session('success'))
    <div class="mb-4 bg-green-100 text-green-700 px-4 py-2 rounded border border-green-300">
        {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="mb-4 bg-red-100 text-red-700 px-4 py-2 rounded border border-red-300">
        {{ session('error') }}
    </div>
    @endif

    <form method="POST" action="{{ route('store.create.process') }}">
        @csrf

        {{-- Nama toko --}}
        <div class="mb-5">
            <label class="block mb-1 font-medium text-gray-700">Nama Toko</label>
            <input
                type="text"
                name="name"
                value="{{ old('name') }}"
                required
                class="w-full border border-gray-300 rounded-lg px-3 py-2">
            @error('name')
            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Lokasi (Dropdown Kota) --}}
        <div class="mb-5">
            <label class="block mb-1 font-medium text-gray-700">Lokasi</label>
            <select
                name="location"
                required
                class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-white">
                <option value="">-- Pilih Kota --</option>
                @foreach($cities as $city)
                <option value="{{ $city->name }}" {{ old('location') == $city->name ? 'selected' : '' }}>
                    {{ $city->name }} ({{ $city->province }})
                </option>
                @endforeach
            </select>
            @error('location')
            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>


        {{-- Deskripsi --}}
        <div class="mb-6">
            <label class="block mb-1 font-medium text-gray-700">Deskripsi</label>
            <textarea
                name="description"
                rows="4"
                required
                class="w-full border border-gray-300 rounded-lg px-3 py-2">{{ old('description') }}</textarea>
            @error('description')
            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Tombol kirim --}}
        <div class="text-right">
            <button
                type="submit"
                class="bg-emerald-600 hover:bg-emerald-700 text-white font-medium px-6 py-2 rounded-lg transition-all">
                Kirim Pengajuan
            </button>
        </div>
    </form>
</div>
@endsection