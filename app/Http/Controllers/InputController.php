<?php

namespace App\Http\Controllers;

use App\Models\Petugas;
use App\Models\Gi;
use App\Models\PenanggungJawab;
use App\Models\Inspection;
use App\Models\Finding;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class InputController extends Controller
{
    // ================== QR UNIVERSAL & PER-GI ==================
    // Halaman input umum — bisa dipanggil tanpa param atau dengan ?gi=ID atau /input/gi/{gi}
    public function showUniversal(Request $request)
    {
        $gis = Gi::getSorted();
        $whoOptions = PenanggungJawab::orderBy('kode')->pluck('kode');
        $selectedGiId = $request->query('gi');

        return view('input.form_umum', compact('gis', 'whoOptions', 'selectedGiId'));
    }

    public function showGi(Gi $gi)
    {
        $gis = Gi::getSorted();
        $whoOptions = PenanggungJawab::orderBy('kode')->pluck('kode');
        $selectedGiId = $gi->id;

        return view('input.form_umum', compact('gis', 'whoOptions', 'selectedGiId'));
    }

    public function storeUniversal(Request $request)
    {
        $data = $request->validate([
            'nama_pengisi'       => ['required', 'string', 'max:255'],
            'jabatan_pengisi'    => ['required', 'string', 'max:255'],
            'tanggal_inspeksi'   => ['required', 'date'],
            'gi_id'              => ['required', 'exists:gis,id'],
            'catatan_temuan'     => ['nullable', 'string'],
            'nama_penandatangan' => ['required', 'string', 'max:255'],
            'ttd_type'           => ['required', 'in:manual,upload'],
            'ttd_data'           => ['nullable', 'string'],
            'ttd_file'           => ['nullable', 'image', 'max:4096'],
            'status'             => ['required', 'in:draft,terkirim'],
            'findings'           => ['required', 'array', 'min:1', 'max:50'],
            'findings.*.what'    => ['nullable', 'string'],
            'findings.*.who'     => ['nullable', 'array'],
            'findings.*.when'    => ['nullable', 'date'],
        ]);

        if ($data['status'] === 'terkirim') {
            $adaTemuanTerisi = collect($data['findings'])->contains(function ($f) {
                return !empty($f['what']) || !empty($f['who']) || !empty($f['when']);
            });

            if (!$adaTemuanTerisi) {
                return back()
                    ->withErrors(['findings' => 'Isi minimal 1 baris temuan sebelum mengirim laporan.'])
                    ->withInput();
            }
        }

        $ttdPath = null;
        if ($data['ttd_type'] === 'manual' && !empty($data['ttd_data'])) {
            $ttdPath = $this->saveBase64Signature($data['ttd_data']);
        } elseif ($data['ttd_type'] === 'upload' && $request->hasFile('ttd_file')) {
            $ttdPath = $request->file('ttd_file')->store('signatures', 'public');
        }

        $inspection = Inspection::create([
            'petugas_id'         => null,
            'nama_pengisi'       => $data['nama_pengisi'],
            'jabatan_pengisi'    => $data['jabatan_pengisi'],
            'gi_id'              => $data['gi_id'],
            'tanggal_inspeksi'   => $data['tanggal_inspeksi'],
            'catatan_temuan'     => $data['catatan_temuan'] ?? null,
            'nama_penandatangan' => $data['nama_penandatangan'],
            'ttd_path'           => $ttdPath,
            'status'             => $data['status'],
        ]);

        foreach (array_values($data['findings']) as $i => $f) {
            $kosong = empty($f['what']) && empty($f['who']) && empty($f['when']);
            if ($kosong) {
                continue;
            }
            Finding::create([
                'inspection_id' => $inspection->id,
                'urutan'        => $i + 1,
                'what'          => $f['what'] ?? null,
                'who'           => $f['who'] ?? [],
                'when_date'     => $f['when'] ?? null,
            ]);
        }

        return redirect()
            ->route('input.universal')
            ->with('success', $data['status'] === 'draft'
                ? 'Draft berhasil disimpan.'
                : 'Laporan berhasil dikirim. Terima kasih, ' . $data['nama_pengisi'] . '.')
            ->with('pdf_kode', $data['status'] === 'terkirim' ? $inspection->kode_akses : null);
    }

    // Unduh PDF tanpa login — dikunci dengan kode_akses acak per laporan.
    // Dipakai untuk tombol "Lihat & Unduh PDF" setelah mengirim laporan.
    public function downloadPdfPublic(string $kode)
    {
        $inspection = Inspection::where('kode_akses', $kode)->first();

        if (!$inspection) {
            abort(404, 'Laporan tidak ditemukan atau link sudah tidak berlaku.');
        }

        $inspection->load(['gi', 'petugas', 'findings']);

        $pdf = Pdf::loadView('pdf.laporan', ['inspection' => $inspection]);

        $namaFile = 'Laporan-K3-' . str_replace(' ', '-', $inspection->gi->nama) . '-' . $inspection->tanggal_inspeksi . '.pdf';

        return $pdf->download($namaFile);
    }

    // Tampilkan/lihat PDF langsung di browser tanpa login.
    public function streamPdfPublic(string $kode)
    {
        $inspection = Inspection::where('kode_akses', $kode)->first();

        if (!$inspection) {
            abort(404, 'Laporan tidak ditemukan atau link sudah tidak berlaku.');
        }

        $inspection->load(['gi', 'petugas', 'findings']);

        $pdf = Pdf::loadView('pdf.laporan', ['inspection' => $inspection]);

        $namaFile = 'Laporan-K3-' . str_replace(' ', '-', $inspection->gi->nama) . '-' . $inspection->tanggal_inspeksi . '.pdf';

        return $pdf->stream($namaFile);
    }

    // ================== (LAMA) input per-token petugas — masih berfungsi untuk kompatibilitas ==================
    // Halaman input, dibuka lewat link/QR unik milik petugas (tanpa login akun)
    public function show(string $token)
    {
        $petugas = Petugas::where('token', $token)->where('aktif', true)->first();

        if (!$petugas) {
            return response()->view('input.token_invalid', [], 404);
        }

        $gis = Gi::getSorted();
        $whoOptions = PenanggungJawab::orderBy('kode')->pluck('kode');

        return view('input.form', compact('petugas', 'gis', 'whoOptions'));
    }

    // Daftar laporan yang PERNAH dikirim oleh petugas ini saja (bukan punya orang lain)
    public function riwayat(string $token)
    {
        $petugas = Petugas::where('token', $token)->where('aktif', true)->first();

        if (!$petugas) {
            return response()->view('input.token_invalid', [], 404);
        }

        $laporan = Inspection::with(['gi', 'findings'])
            ->where('petugas_id', $petugas->id)
            ->where('status', 'terkirim')
            ->orderBy('id', 'desc')
            ->get();

        return view('input.riwayat', compact('petugas', 'laporan', 'token'));
    }

    // Download PDF — hanya untuk laporan milik petugas yang bersangkutan
    public function downloadPdf(string $token, Inspection $inspection)
    {
        $petugas = Petugas::where('token', $token)->where('aktif', true)->first();

        if (!$petugas) {
            return response()->view('input.token_invalid', [], 404);
        }

        abort_if($inspection->petugas_id !== $petugas->id, 403, 'Anda tidak berhak mengunduh laporan ini.');

        $inspection->load(['gi', 'petugas', 'findings']);

        $pdf = Pdf::loadView('pdf.laporan', ['inspection' => $inspection]);

        $namaFile = 'Laporan-K3-' . str_replace(' ', '-', $inspection->gi->nama) . '-' . $inspection->tanggal_inspeksi . '.pdf';

        return $pdf->download($namaFile);
    }

    // Lihat PDF di browser — hanya untuk laporan milik petugas yang bersangkutan
    public function streamPdf(string $token, Inspection $inspection)
    {
        $petugas = Petugas::where('token', $token)->where('aktif', true)->first();

        if (!$petugas) {
            return response()->view('input.token_invalid', [], 404);
        }

        abort_if($inspection->petugas_id !== $petugas->id, 403, 'Anda tidak berhak melihat laporan ini.');

        $inspection->load(['gi', 'petugas', 'findings']);

        $pdf = Pdf::loadView('pdf.laporan', ['inspection' => $inspection]);

        $namaFile = 'Laporan-K3-' . str_replace(' ', '-', $inspection->gi->nama) . '-' . $inspection->tanggal_inspeksi . '.pdf';

        return $pdf->stream($namaFile);
    }

    public function store(Request $request, string $token)
    {
        $petugas = Petugas::where('token', $token)->where('aktif', true)->first();

        if (!$petugas) {
            return response()->view('input.token_invalid', [], 404);
        }

        $data = $request->validate([
            'tanggal_inspeksi'   => ['required', 'date'],
            'gi_id'              => ['required', 'exists:gis,id'],
            'catatan_temuan'     => ['nullable', 'string'],
            'nama_penandatangan' => ['required', 'string', 'max:255'],
            'ttd_type'           => ['required', 'in:manual,upload'],
            'ttd_data'           => ['nullable', 'string'],
            'ttd_file'           => ['nullable', 'image', 'max:4096'],
            'status'             => ['required', 'in:draft,terkirim'],
            'findings'           => ['required', 'array', 'min:1', 'max:50'],
            'findings.*.what'    => ['nullable', 'string'],
            'findings.*.who'     => ['nullable', 'array'],
            'findings.*.when'    => ['nullable', 'date'],
        ]);

        // WAJIB: kalau statusnya "Kirim Laporan" (bukan draft), minimal harus
        // ada 1 baris temuan yang benar-benar diisi — mencegah laporan kosong terkirim.
        if ($data['status'] === 'terkirim') {
            $adaTemuanTerisi = collect($data['findings'])->contains(function ($f) {
                return !empty($f['what']) || !empty($f['who']) || !empty($f['when']);
            });

            if (!$adaTemuanTerisi) {
                return back()
                    ->withErrors(['findings' => 'Isi minimal 1 baris temuan sebelum mengirim laporan.'])
                    ->withInput();
            }
        }

        $ttdPath = null;
        if ($data['ttd_type'] === 'manual' && !empty($data['ttd_data'])) {
            $ttdPath = $this->saveBase64Signature($data['ttd_data']);
        } elseif ($data['ttd_type'] === 'upload' && $request->hasFile('ttd_file')) {
            $ttdPath = $request->file('ttd_file')->store('signatures', 'public');
        }

        $inspection = Inspection::create([
            'petugas_id'         => $petugas->id,
            'gi_id'              => $data['gi_id'],
            'tanggal_inspeksi'   => $data['tanggal_inspeksi'],
            'catatan_temuan'     => $data['catatan_temuan'] ?? null,
            'nama_penandatangan' => $data['nama_penandatangan'],
            'ttd_path'           => $ttdPath,
            'status'             => $data['status'],
        ]);

        foreach (array_values($data['findings']) as $i => $f) {
            $kosong = empty($f['what']) && empty($f['who']) && empty($f['when']);
            if ($kosong) {
                continue;
            }
            Finding::create([
                'inspection_id' => $inspection->id,
                'urutan'        => $i + 1,
                'what'          => $f['what'] ?? null,
                'who'           => $f['who'] ?? [],
                'when_date'     => $f['when'] ?? null,
            ]);
        }

        return redirect()
            ->route('input.show', $token)
            ->with('success', $data['status'] === 'draft'
                ? 'Draft berhasil disimpan.'
                : 'Laporan berhasil dikirim. Terima kasih, ' . $petugas->nama . '.')
            ->with('pdf_kode', $data['status'] === 'terkirim' ? $inspection->kode_akses : null);
    }

    private function saveBase64Signature(string $base64): string
    {
        [$type, $content] = explode(';', $base64);
        [, $content] = explode(',', $content);
        $content = base64_decode($content);
        $filename = 'signatures/' . uniqid('ttd_') . '.png';
        Storage::disk('public')->put($filename, $content);

        return $filename;
    }
}
