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
        if ($request->filled('bulan')) {
            $query->whereYear('tanggal_inspeksi', '=', substr($request->bulan, 0, 4))
                  ->whereMonth('tanggal_inspeksi', '=', substr($request->bulan, 5, 2));
        }

        $laporan = $query->orderBy('id', 'desc')->paginate(15)->withQueryString();
        $gis = Gi::getSorted();

        return view('admin.laporan.index', compact('laporan', 'gis'));
    }

    public function exportCsv(Request $request)
    {
        $query = Inspection::with(['gi', 'petugas', 'findings'])
            ->where('status', 'terkirim');

        if ($request->filled('gi_id')) {
            $query->where('gi_id', $request->gi_id);
        }
        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal_inspeksi', $request->tanggal);
        }
        if ($request->filled('bulan')) {
            $query->whereYear('tanggal_inspeksi', '=', substr($request->bulan, 0, 4))
                  ->whereMonth('tanggal_inspeksi', '=', substr($request->bulan, 5, 2));
        }

        $laporan = $query->orderBy('id', 'desc')->get();

        \App\Models\ActivityLog::create([
            'admin_name' => auth('admin')->user()->username ?? 'Admin',
            'action' => 'Ekspor Laporan CSV',
            'description' => 'Mengunduh rekap data laporan bulanan/filter (Bulan: ' . ($request->bulan ?? 'Semua') . ')'
        ]);

        $filename = 'Rekap-Inspeksi-K3-' . date('Y-m-d') . '.csv';

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use ($laporan) {
            $file = fopen('php://output', 'w');
            // Add UTF-8 BOM for Excel compatibility
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Header row
            fputcsv($file, ['ID', 'Gardu Induk', 'UPT', 'Tanggal Inspeksi', 'Nama Pengisi', 'Jabatan Pengisi', 'Jumlah Temuan']);

            foreach ($laporan as $l) {
                fputcsv($file, [
                    $l->id,
                    optional($l->gi)->nama,
                    optional($l->gi)->upt,
                    $l->tanggal_inspeksi,
                    $l->nama_pengisi ?? optional($l->petugas)->nama,
                    $l->jabatan_pengisi ?? optional($l->petugas)->jabatan,
                    $l->findings->count()
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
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

    // Admin bisa melihat/pratinjau PDF laporan langsung di browser
    public function streamPdf(Inspection $laporan)
    {
        $laporan->load(['gi', 'petugas', 'findings']);

        $pdf = Pdf::loadView('pdf.laporan', ['inspection' => $laporan]);

        $namaFile = 'Laporan-K3-' . str_replace(' ', '-', $laporan->gi->nama) . '-' . $laporan->tanggal_inspeksi . '.pdf';

        return $pdf->stream($namaFile);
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

        \App\Models\ActivityLog::create([
            'admin_name' => auth('admin')->user()->username ?? 'Admin',
            'action' => 'Hapus Laporan',
            'description' => 'Menghapus laporan inspeksi ID #' . $laporan->id . ' (GI: ' . optional($laporan->gi)->nama . ')'
        ]);

        return redirect()->route('admin.laporan.index', ['deleted' => 1]);
    }
}
