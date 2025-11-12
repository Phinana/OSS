<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ $title ?? 'OSS Kesehatan' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</head>

<body class="min-h-screen bg-gray-100 antialiased">

    {{-- ✅ Sticky Navbar --}}
    <nav class="bg-white shadow-sm border-b fixed top-0 left-0 right-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex items-center justify-between">

            {{-- LOGO --}}
            <a href="{{ route('dashboard') }}" class="font-bold text-lg text-emerald-700">
                🛍️ OSS Kesehatan
            </a>

            {{-- NAVIGATION --}}
            <div class="flex items-center gap-6 text-sm">

                {{-- ================= GUEST ================= --}}
                @guest
                <a href="{{ route('login') }}" class="hover:text-emerald-600">Keranjang</a>
                <a href="{{ route('login') }}" class="hover:text-emerald-600">Pesanan</a>
                <a href="{{ route('login') }}" class="hover:text-emerald-600">Login</a>
                <a href="{{ route('register') }}" class="hover:text-emerald-600">Register</a>
                @endguest


                {{-- ================= AUTH (ADMIN / CUSTOMER / VENDOR) ================= --}}
                @auth
                @php
                // Definisikan variabel store lebih awal (supaya tidak undefined)
                $store = \App\Models\Store::where('user_id', auth()->id())->first();
                @endphp

                {{-- ✅ ADMIN --}}
                @if(auth()->user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="hover:text-emerald-600 font-medium">⚙️ Admin</a>
                @endif

                {{-- ✅ CUSTOMER / VENDOR --}}
                @if(in_array(auth()->user()->role, ['customer', 'vendor']))

                {{-- Keranjang --}}
                <a href="{{ route('cart.page') }}" class="flex items-center gap-1 hover:text-emerald-600">
                    🛒 Keranjang
                    @php $cartCount = \App\Models\Cart::where('user_id', auth()->id())->count(); @endphp
                    @if($cartCount > 0)
                    <span class="bg-red-600 text-white text-xs px-2 py-0.5 rounded-full">
                        {{ $cartCount }}
                    </span>
                    @endif
                </a>

                {{-- Pesanan --}}
                <a href="{{ route('orders.index') }}" class="hover:text-emerald-600">Pesanan</a>
                @endif

                {{-- ✅ DROPDOWN PROFIL --}}
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open"
                        class="flex items-center gap-1 text-gray-700 hover:text-emerald-600 focus:outline-none">
                        👤 {{ auth()->user()->name }}
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    {{-- Dropdown Menu --}}
                    <div x-show="open" @click.away="open = false"
                        x-transition
                        class="absolute right-0 mt-2 w-48 bg-white border rounded-lg shadow-lg py-2 z-50">

                        {{-- Setting --}}
                        <a href="{{ route('profile.index') }}"
                            class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                            ⚙️ Setting
                        </a>

                        {{-- Halaman Vendor / Buat Toko --}}
                        @if(auth()->user()->role === 'vendor')
                        <a href="{{ route('vendor.products') }}"
                            class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                            🏪 Halaman Vendor
                        </a>
                        @elseif(auth()->user()->role === 'customer')
                        @if($store)
                        <a href="{{ route('vendor.products') }}"
                            class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                            🏪 Halaman Vendor
                        </a>
                        @else
                        <a href="{{ route('store.create.form') }}"
                            class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                            ➕ Buat Toko
                        </a>
                        @endif
                        @endif

                        <hr class="my-1">

                        {{-- Logout --}}
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                🚪 Logout
                            </button>
                        </form>
                    </div>
                </div>

                @endauth
            </div>
        </div>
    </nav>

    {{-- Spacer untuk Navbar Fixed --}}
    <div class="pt-20"></div>

    {{-- MAIN CONTENT --}}
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        @if(session('success'))
        <div class="mb-4 rounded bg-green-50 text-green-700 px-4 py-3 text-sm">
            {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div class="mb-4 rounded bg-red-50 text-red-600 px-4 py-3 text-sm">
            {{ session('error') }}
        </div>
        @endif

        @yield('content')
    </main>

</body>

</html>