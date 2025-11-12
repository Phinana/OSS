<?php

namespace App\Http\Controllers;

use App\Models\Store;
use App\Models\City;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StoreController extends Controller
{
    // ... (method lain tetap sama)

    public function showCreateForm()
    {
        $user = auth::user();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu untuk membuat toko.');
        }

        if ($user->store) {
            return redirect()->route('vendor.products')
                ->with('info', 'Anda sudah memiliki toko: ' . $user->store->name);
        }

        $cities = City::orderBy('name')->get();

        return view('vendor.store-create', compact('cities'));
    }

    public function createStore(Request $request)
    {
        $user = auth::user();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        if ($user->store) {
            return redirect()->route('vendor.products')->with('info', 'Anda sudah memiliki toko.');
        }

        $data = $request->validate([
            'name'        => ['required', 'string', 'max:150'],
            'location'    => ['required', 'exists:cities,name'],
            'description' => ['required', 'string'],
        ]);

        $store = Store::create([
            'user_id'     => $user->id,
            'name'        => $data['name'],
            'location'    => $data['location'],
            'description' => $data['description'],
            'status'      => 'pending',
        ]);

        return redirect()->route('dashboard')->with('success', 'Pengajuan toko berhasil dikirim.');
    }
}
