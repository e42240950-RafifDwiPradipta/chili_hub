<?php

namespace App\Http\Controllers;

use App\Models\Petani;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function formMasuk()
    {
        if (Auth::guard('web')->check()) {
            return Auth::guard('web')->user()->role === 'admin'
                ? redirect()->route('admin.dasbor')
                : redirect()->route('admin.setoran');
        }
        if (Auth::guard('petani')->check()) {
            return redirect()->route('petani.beranda');
        }

        return view('auth.masuk');
    }

    public function prosesMasuk(Request $request)
    {
        $request->validate([
            'nomor_hp' => 'required|string',
            'pin' => 'required|digits:6',
        ], [
            'nomor_hp.required' => 'Nomor HP wajib diisi.',
            'pin.required' => 'PIN 6 digit wajib diisi.',
            'pin.digits' => 'PIN harus terdiri dari 6 angka.',
        ]);

        // 1. Cek apakah akun Tim ChiliHub (Admin / Staf Lapangan)
        $user = User::where('nomor_hp', $request->nomor_hp)->first();
        if ($user && Hash::check($request->pin, $user->pin)) {
            Auth::guard('web')->login($user);
            $request->session()->regenerate();

            return $user->role === 'admin'
                ? redirect()->route('admin.dasbor')
                : redirect()->route('admin.setoran');
        }

        // 2. Cek apakah akun Petani Mitra
        $petani = Petani::where('nomor_hp', $request->nomor_hp)->where('status', 'aktif')->first();
        if ($petani && Hash::check($request->pin, $petani->pin)) {
            Auth::guard('petani')->login($petani);
            $request->session()->regenerate();

            return redirect()->route('petani.beranda');
        }

        return back()->withErrors([
            'nomor_hp' => 'Nomor HP atau PIN 6 digit tidak sesuai.',
        ])->onlyInput('nomor_hp');
    }

    public function keluar(Request $request)
    {
        Auth::guard('web')->logout();
        Auth::guard('petani')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('beranda');
    }
}