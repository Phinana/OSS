@extends('layouts.app', ['title' => 'Registrasi Akun'])

@section('content')
<div class="flex items-center justify-center min-h-screen bg-gray-50">
    <div class="w-full max-w-md bg-white shadow-lg rounded-xl p-8">
        <h1 class="text-2xl font-bold text-center mb-6 text-gray-700">📝 Registrasi Akun</h1>

        {{-- Flash message --}}
        @if(session('error'))
        <div class="mb-4 bg-red-100 text-red-700 px-4 py-2 rounded">
            {{ session('error') }}
        </div>
        @endif

        {{-- Form --}}
        <form method="POST" action="{{ route('register.post') }}" class="space-y-5">
            @csrf

            {{-- Nama --}}
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2"
                    placeholder="Masukkan nama lengkap" required>
                @error('name')
                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Email --}}
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2"
                    placeholder="Masukkan email aktif" required>
                @error('email')
                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Nomor HP --}}
            <div>
                <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Nomor HP</label>
                <input id="phone" type="text" name="phone" value="{{ old('phone') }}"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2"
                    placeholder="Contoh: 081234567890" required>
                @error('phone')
                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Lokasi --}}
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-1">Lokasi (Kota)</label>
                <select name="location" required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 ">
                    <option value="">-- Pilih Kota --</option>
                    @foreach($cities as $city)
                    <option value="{{ $city }}" {{ old('location') == $city ? 'selected' : '' }}>
                        {{ $city }}
                    </option>
                    @endforeach
                </select>
                @error('location') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Password --}}
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input id="password" type="password" name="password"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2"
                    placeholder="Minimal 6 karakter" required>
                @error('password')
                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Konfirmasi Password --}}
            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-emerald-500 focus:border-emerald-500"
                    placeholder="Ulangi password" required>
            </div>

            {{-- Tombol daftar --}}
            <button type="submit"
                class="w-full bg-emerald-600 text-white font-semibold rounded-lg py-2 hover:bg-emerald-700 transition duration-200">
                Daftar Sekarang
            </button>

            {{-- Link ke login --}}
            <p class="text-center text-sm text-gray-600 mt-3">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="text-emerald-600 font-medium hover:underline">
                    Masuk di sini
                </a>
            </p>
        </form>
    </div>
</div>
@endsection