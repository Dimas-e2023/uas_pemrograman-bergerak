<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'nama'     => ['required', 'string'],
            'nip'      => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $admin = Admin::where('nip', $credentials['nip'])->first();

        $namaCocok = $admin && strcasecmp(trim($admin->nama), trim($credentials['nama'])) === 0;
        $passwordCocok = $admin && $admin->password && Hash::check($credentials['password'], $admin->password);

        if (!$namaCocok || !$passwordCocok) {
            return back()
                ->withErrors(['nip' => 'Nama, NIP, atau password salah.'])
                ->onlyInput('nama');
        }

        Auth::guard('admin')->login($admin);
        $request->session()->regenerate();

        return redirect()->route('admin.dashboard');
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
