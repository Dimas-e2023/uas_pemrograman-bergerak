<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PenanggungJawab;
use Illuminate\Http\Request;

class PenanggungJawabController extends Controller
{
    // Master data WHO (penanggung jawab) yang muncul sebagai tag pilihan
    // di form input petugas. HANYA admin yang bisa tambah/hapus di sini.
    public function index()
    {
        $whoList = PenanggungJawab::orderBy('kode')->get();

        return view('admin.who.index', compact('whoList'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode' => ['required', 'string', 'max:100', 'unique:penanggung_jawabs,kode'],
        ]);

        PenanggungJawab::create($data);

        return back()->with('success', 'Penanggung jawab "' . $data['kode'] . '" berhasil ditambahkan.');
    }

    public function destroy(PenanggungJawab $who)
    {
        $who->delete();

        return back()->with('success', 'Penanggung jawab berhasil dihapus.');
    }
}
