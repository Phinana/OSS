@extends('layouts.app', ['title' => 'Kelola Pengguna'])

@section('content')
<div class="max-w-7xl mx-auto">

    <h1 class="text-2xl font-semibold mb-6">👥 Kelola Pengguna</h1>

    {{-- Flash message --}}
    @if(session('success'))
    <div class="mb-4 bg-green-100 text-green-700 px-4 py-2 rounded">
        {{ session('success') }}
    </div>
    @endif

    {{-- Tabel daftar user --}}
    <div class="overflow-x-auto bg-white shadow rounded">
        <table class="w-full">
            <thead class="bg-gray-100 text-sm text-gray-600">
                <tr>
                    <th class="p-3 text-left">Nama</th>
                    <th class="p-3 text-left">Email</th>
                    <th class="p-3 text-center">Role</th>
                    <th class="p-3 text-center">Tanggal Daftar</th>
                    <th class="p-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr class="border-b text-sm">
                    <td class="p-3 font-medium">{{ $user->name }}</td>
                    <td class="p-3 text-gray-600">{{ $user->email }}</td>

                    {{-- Role dropdown --}}
                    <td class="p-3 text-center">
                        <form method="POST" action="{{ route('admin.users.updateRole', $user->id) }}">
                            @csrf
                            @method('PUT')
                            <select name="role"
                                onchange="this.form.submit()"
                                class="border rounded px-2 py-1 text-sm
                                        {{ $user->role === 'admin' ? 'bg-yellow-100 text-yellow-700' :
                                           ($user->role === 'vendor' ? 'bg-blue-100 text-blue-700' : 'bg-green-100 text-green-700') }}">
                                <option value="customer" {{ $user->role === 'customer' ? 'selected' : '' }}>Customer</option>
                                <option value="vendor" {{ $user->role === 'vendor' ? 'selected' : '' }}>Vendor</option>
                                <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                            </select>
                        </form>
                    </td>

                    {{-- Tanggal --}}
                    <td class="p-3 text-center text-gray-600">
                        {{ $user->created_at->format('d M Y') }}
                    </td>

                    {{-- Tombol hapus --}}
                    <td class="p-3 text-center">
                        @if(auth()->id() !== $user->id)
                        <form action="{{ route('admin.users.delete', $user->id) }}" method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus user ini?')" class="inline-block">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline text-sm">Hapus</button>
                        </form>
                        @else
                        <span class="text-gray-400 text-xs italic">Tidak bisa hapus diri sendiri</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="p-6 text-center text-gray-500">Belum ada pengguna.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-6">
        {{ $users->links() }}
    </div>

</div>
@endsection