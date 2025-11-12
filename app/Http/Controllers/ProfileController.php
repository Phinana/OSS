<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\User;

class ProfileController extends Controller
{
    // ✅ Tampilkan halaman profil user
    public function index()
    {
        $user = Auth::user();
        $cities = \App\Models\City::orderBy('name')->pluck('name');
        return view('profile.index', compact('user', 'cities'));
    }

    // ✅ Update profil user
    public function update(Request $request)
    {
        $user = User::findOrFail(Auth::id()); 

        $data = $request->validate([
            'name'     => ['required', 'string', 'max:150'],
            'phone'    => ['nullable', 'string', 'max:20'],
            'location' => ['required', 'string', 'max:150'],
        ]);

        $user->update($data);

        // Sinkron lokasi toko & produk jika vendor
        if ($user->role === 'vendor' && $user->store) {
            $user->store->update(['location' => $data['location']]);
            Product::where('store_id', $user->store->id)
                ->update(['location' => $data['location']]);
        }

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
