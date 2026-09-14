<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inspection;
use App\Models\Gi;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = Inspection::with(['gi', 'petugas', 'findings'])
            ->where('status', 'terkirim');

        if ($request->filled('gi_id')) {
            $query->where('gi_id', $request->gi_id);
        }
        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal_inspeksi', $request->tanggal);
        }

        $laporan = $query->orderBy('id', 'desc')->paginate(15)->withQueryString();
        $gis = Gi::getSorted();

        return view('admin.laporan.index', compact('laporan', 'gis'));
    }

    public function show(Inspection $laporan)
    {
        $laporan->load(['gi', 'petugas', 'findings']);

        return view('admin.laporan.show', ['inspection' => $laporan]);
    }

    // Admin bisa mengunduh PDF laporan apa saja dari GI mana saja
    public function downloadPdf(Inspection $laporan)
    {
        $laporan->load(['gi', 'petugas', 'findings']);

        $pdf = Pdf::loadView('pdf.laporan', ['inspection' => $laporan]);

        $namaFile = 'Laporan-K3-' . str_replace(' ', '-', $laporan->gi->nama) . '-' . $laporan->tanggal_inspeksi . '.pdf';

        return $pdf->download($namaFile);
    }

    // Admin bisa menghapus laporan beserta findings & tanda tangan yang tersimpan
    public function destroy(Inspection $laporan)
    {
        // Hapus temuan terkait
        $laporan->findings()->delete();

        // Hapus file tanda tangan jika disimpan di storage
        if ($laporan->ttd_path) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($laporan->ttd_path);
        }

        // Hapus laporan
        $laporan->delete();

        return redirect()->route('admin.laporan.index', ['deleted' => 1]);
    }
}
