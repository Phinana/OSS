@extends('layouts.app', ['title' => 'Pengaturan Akun'])

@section('content')
<div class="max-w-3xl mx-auto bg-white shadow rounded-lg p-6">
    <h1 class="text-2xl font-semibold mb-4 text-gray-800">⚙️ Pengaturan Akun</h1>

    @if(session('success'))
    <div class="mb-4 bg-green-100 text-green-700 px-4 py-2 rounded">
        {{ session('success') }}
    </div>
    @endif

    <form method="POST" action="{{ route('profile.update') }}">
        @csrf

        {{-- Nama --}}
        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-1">Nama</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            @error('name') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
        </div>

        {{-- Email (read only) --}}
        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-1">Email</label>
            <input type="email" value="{{ $user->email }}" readonly
                class="w-full border border-gray-200 bg-gray-50 rounded-lg px-3 py-2 text-gray-600">
        </div>

        {{-- Nomor Telepon --}}
        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-1">Nomor Telepon</label>
            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            @error('phone') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
        </div>

        {{-- Lokasi --}}
        <div class="mb-6">
            <label class="block text-gray-700 font-medium mb-1">Lokasi (Kota)</label>
            <select name="location" required
                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                @foreach($cities as $city)
                <option value="{{ $city }}" {{ old('location', $user->location) == $city ? 'selected' : '' }}>
                    {{ $city }}
                </option>
                @endforeach
            </select>
            @error('location') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
        </div>

        <div class="text-right">
            <button type="submit"
                class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-2 rounded-lg font-medium">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection