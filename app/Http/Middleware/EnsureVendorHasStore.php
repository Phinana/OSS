<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureVendorHasStore
{
    public function handle(Request $request, Closure $next)
    {
        $user = auth::user();

        if ($user->role !== 'vendor') {
            abort(403, 'Akses khusus untuk vendor.');
        }

        if (!$user->store) {
            return redirect()->route('vendor.store.apply')->with('error', 'Anda perlu mengajukan toko terlebih dahulu.');
        }

        if ($user->store->status === 'pending') {
            return redirect()->route('vendor.store.status')->with('info', 'Pengajuan toko Anda sedang menunggu persetujuan admin.');
        }

        if ($user->store->status === 'rejected') {
            return redirect()->route('vendor.store.apply')->with('error', 'Pengajuan toko Anda ditolak, silakan ajukan ulang.');
        }

        return $next($request);
    }
}
