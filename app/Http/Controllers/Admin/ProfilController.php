<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfilController extends Controller
{
    public function index()
    {
        $admin = Auth::guard('admin')->user();

        return view('admin.profil.index', compact('admin'));
    }

    public function updateProfil(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'nip'  => ['required', 'string', 'max:30', Rule::unique('admins', 'nip')->ignore($admin->id)],
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'nip.required'  => 'NIP wajib diisi.',
            'nip.unique'    => 'NIP sudah terdaftar untuk akun lain.',
        ]);

        $admin->update($data);

        return back()->with('success', 'Data profil (Nama & NIP) berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        $data = $request->validate([
            'password_lama'                 => ['required'],
            'password_baru'                 => ['required', 'min:6', 'confirmed'],
        ], [
            'password_lama.required' => 'Password lama wajib diisi.',
            'password_baru.required' => 'Password baru wajib diisi.',
            'password_baru.min'      => 'Password baru minimal 6 karakter.',
            'password_baru.confirmed'=> 'Konfirmasi password baru tidak cocok.',
        ]);

        if (!$admin->password || !Hash::check($data['password_lama'], $admin->password)) {
            return back()->withErrors(['password_lama' => 'Password lama tidak cocok.']);
        }

        $admin->update(['password' => Hash::make($data['password_baru'])]);

        return back()->with('success', 'Password berhasil diubah.');
    }
}
