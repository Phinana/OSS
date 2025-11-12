<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // FORM LOGIN
    public function showLogin()
    {
        return view('auth.login');
    }

    // FORM REGISTER
    public function showRegister()
    {
        // List kota dari tabel cities
        $cities = \App\Models\City::orderBy('name')->pluck('name');

        return view('auth.register', compact('cities'));
    }

    // ACTION REGISTER
    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'email'    => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'min:6', 'confirmed'],
            'location' => ['required', 'string', 'max:150'],
        ]);

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'role'     => 'customer',
            'location' => $data['location'],
        ]);

        Auth::login($user);

        return redirect()->route('dashboard')->with('success', 'Registrasi berhasil. Selamat datang!');
    }

    // ACTION LOGIN
    public function login(Request $request)
    {
        $cred = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (auth::attempt($cred, $request->boolean('remember'))) {
            $request->session()->regenerate();

            switch (auth::user()->role) {
                case 'admin':
                    return redirect()->route('admin.dashboard')->with('success', 'Selamat datang Admin!');
                case 'vendor':
                    return redirect()->route('vendor.products')->with('success', 'Selamat datang Vendor!');
                default:
                    return redirect()->route('dashboard')->with('success', 'Login berhasil!');
            }
        }

        return back()->with('error', 'Email atau password salah.');
    }

    // LOGOUT
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Kamu sudah logout.');
    }
}
