@extends('layouts.app', ['title' => 'Login'])

@section('content')
<div class="flex items-center justify-center min-h-screen bg-gray-50 py-8">
    <div class="w-full max-w-md bg-white shadow-lg rounded-xl p-8">
        <h1 class="text-2xl font-semibold text-center text-gray-800 mb-6">Masuk ke OSS Kesehatan</h1>

        @if(session('error'))
        <div class="mb-4 bg-red-50 text-red-700 px-4 py-2 rounded">
            {{ session('error') }}
        </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}" class="space-y-5" novalidate>
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-400 @error('email') @enderror"
                    required autofocus>
                @error('email') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>

                <div class="relative">
                    <input id="password" type="password" name="password"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 pr-10 focus:outline-none focus:ring-2 focus:ring-emerald-400 @error('password') @enderror"
                        required>
                </div>

                @error('password') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center justify-between">
                <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                    <input type="checkbox" name="remember" class="rounded border-gray-300">
                    Ingat saya
                </label>

                <a href="{{ route('register') }}" class="text-sm text-emerald-600 hover:underline">Belum punya akun? Daftar</a>
            </div>

            <button class="w-full bg-emerald-600 text-white rounded-lg py-2 font-medium hover:bg-emerald-700 transition">
                Masuk
            </button>
        </form>
    </div>
</div>

<!-- Script toggle password (letakkan di bawah atau push ke stack scripts) -->
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const toggle = document.getElementById('togglePassword');
        const password = document.getElementById('password');
        const eyeOpen = document.getElementById('eyeOpen');
        const eyeClosed = document.getElementById('eyeClosed');

        toggle.addEventListener('click', () => {
            const isPassword = password.getAttribute('type') === 'password';
            password.setAttribute('type', isPassword ? 'text' : 'password');
            eyeOpen.classList.toggle('hidden');
            eyeClosed.classList.toggle('hidden');
            // update aria label
            toggle.setAttribute('aria-pressed', isPassword ? 'true' : 'false');
            toggle.setAttribute('title', isPassword ? 'Sembunyikan password' : 'Tampilkan password');
        });
    });
</script>
@endpush

@endsection