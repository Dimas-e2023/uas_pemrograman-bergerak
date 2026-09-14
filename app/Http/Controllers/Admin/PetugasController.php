<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Petugas;
use App\Models\Gi;
use Illuminate\Http\Request;

class PetugasController extends Controller
{
    // Halaman ini sekarang menampilkan 1 QR Universal (bukan daftar per-petugas).
    // Method store/toggle di bawah masih ada untuk kompatibilitas sistem lama,
    // tapi tidak lagi dipakai lewat tampilan admin.
    public function index()
    {
        return view('admin.petugas.index');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'    => ['required', 'string', 'max:255'],
            'jabatan' => ['required', 'string', 'max:255'],
            'gi_id'   => ['nullable', 'exists:gis,id'],
        ]);

        Petugas::create($data);

        return back()->with('success', 'Petugas berhasil ditambahkan. QR sudah bisa dicetak di bawah.');
    }

    public function toggle(Petugas $petugas)
    {
        $petugas->update(['aktif' => !$petugas->aktif]);

        return back();
    }
}
