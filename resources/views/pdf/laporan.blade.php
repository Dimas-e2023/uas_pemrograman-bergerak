<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>
    body { font-family: Helvetica, Arial, sans-serif; font-size: 10px; color: #000; }

    /* ── Header PT PLN + logo ─────────────────────────────────────────── */
    table.header-table { width: 100%; border-collapse: collapse; border: 1px solid #000; }
    table.header-table td { vertical-align: middle; padding: 6px; }
    .header-logo-cell { width: 55px; text-align: center; }
    .header-title { font-size: 10px; font-weight: bold; }
    .header-sub { font-size: 8px; }
    .header-right-logos { width: 95px; text-align: right; white-space: nowrap; }
    .header-right-logos img { height: 32px; margin-left: 4px; }

    /* ── Judul formulir + tabel meta dokumen ──────────────────────────── */
    table.judul-table { width: 100%; border-collapse: collapse; margin-top: 6px; border: 1px solid #000; }
    table.judul-table td { border: 1px solid #000; padding: 0; }
    .judul-title-cell { width: 65%; text-align: center; font-size: 13px; font-weight: bold; padding: 10px 6px; }
    table.meta-table { width: 100%; border-collapse: collapse; }
    table.meta-table td { border: 1px solid #000; font-size: 7.5px; padding: 3px 5px; }
    .meta-label { width: 45%; }

    /* ── Sub judul ─────────────────────────────────────────────────────── */
    .subjudul { border: 1px solid #000; border-top: none; text-align: center; font-size: 12px; font-weight: bold; padding: 6px 0; }

    /* ── Field Hari/Tanggal & Lokasi ───────────────────────────────────── */
    .field-row { font-size: 10px; margin: 6px 0 0 4px; }
    .field-no { display: inline-block; width: 16px; }
    .field-label { display: inline-block; width: 150px; }

    /* ── Tabel temuan ──────────────────────────────────────────────────── */
    table.findings-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    table.findings-table th, table.findings-table td { border: 1px solid #000; padding: 5px; font-size: 9px; vertical-align: top; }
    table.findings-table th { background: #eee; text-align: center; font-weight: bold; }
    td.no-col { text-align: center; width: 26px; }
    td.who-col, td.when-col { text-align: center; }

    /* ── Catatan Temuan ────────────────────────────────────────────────── */
    .catatan-title { font-size: 10px; font-weight: bold; margin-top: 14px; }
    .catatan-box { border: 1px solid #000; min-height: 60px; padding: 8px; font-size: 9.5px; margin-top: 4px; }

    /* ── Footer: Keterangan + Tanda tangan ────────────────────────────── */
    table.footer-table { width: 100%; margin-top: 16px; border-collapse: collapse; }
    table.footer-table td { vertical-align: top; }
    .keterangan-title { font-weight: bold; font-size: 8px; margin-bottom: 4px; }
    .keterangan-item { font-size: 7.5px; margin-bottom: 4px; }
    .keterangan-item b { font-size: 7.5px; }

    .ttd-col { text-align: center; width: 220px; }
    .ttd-manajemen { font-weight: bold; font-size: 10px; }
    .ttd-unit { font-size: 9px; }
    .ttd-img-box { display: block; margin: 8px auto 4px; max-height: 55px; max-width: 140px; }
    .ttd-name-box { border-top: 1px solid #000; width: 150px; margin: 4px auto 0; padding-top: 4px; }
    .ttd-name { font-weight: bold; font-size: 9px; }
    .ttd-jabatan { font-size: 8.5px; }
</style>
</head>
<body>

    {{-- ══════════════ HEADER: LOGO PLN + JUDUL UNIT + LOGO SMK3/ISO ══════════════ --}}
    <table class="header-table">
        <tr>
            <td class="header-logo-cell">
                @if(file_exists(public_path('images/logo_pln.png')))
                    <img src="{{ public_path('images/logo_pln.png') }}" width="42" height="42">
                @endif
            </td>
            <td>
                <div class="header-title">PT PLN (PERSERO)</div>
                <div class="header-sub">UNIT INDUK TRANSMISI JAWA BAGIAN TIMUR DAN BALI</div>
            </td>
            <td class="header-right-logos">
                @if(file_exists(public_path('images/logo_smk3.png')))
                    <img src="{{ public_path('images/logo_smk3.png') }}">
                @endif
                @if(file_exists(public_path('images/logo_iso.png')))
                    <img src="{{ public_path('images/logo_iso.png') }}">
                @endif
            </td>
        </tr>
    </table>

    {{-- ══════════════ JUDUL FORMULIR + META DOKUMEN ══════════════ --}}
    <table class="judul-table">
        <tr>
            <td class="judul-title-cell">FORMULIR INSPEKSI MANAJEMEN</td>
            <td style="width: 220px;">
                <table class="meta-table">
                    <tr><td class="meta-label">No. Dokumen</td><td>FK3.TJBTB.22.00.02</td></tr>
                    <tr><td class="meta-label">Edisi / Revisi</td><td>00/00</td></tr>
                    <tr><td class="meta-label">Berlaku Efektif</td><td>01 MEI 2019</td></tr>
                    <tr><td class="meta-label">Halaman</td><td>1 dari 1</td></tr>
                </table>
            </td>
        </tr>
    </table>

    <div class="subjudul">MANAJEMEN UNIT PELAKSANA</div>

    {{-- ══════════════ HARI/TANGGAL & LOKASI ══════════════ --}}
    <div class="field-row">
        <span class="field-no">1.</span><span class="field-label">Hari/Tanggal</span> :
        {{ \Carbon\Carbon::parse($inspection->tanggal_inspeksi)->locale('id')->translatedFormat('l, d F Y') }}
    </div>
    <div class="field-row">
        <span class="field-no">2.</span><span class="field-label">Lokasi Inspeksi K3</span> :
        {{ $inspection->gi->nama }}
    </div>

    {{-- ══════════════ TABEL TEMUAN (SELALU 5 BARIS) ══════════════ --}}
    <table class="findings-table">
        <thead>
            <tr>
                <th rowspan="2" style="width: 26px;">NO</th>
                <th>WHAT</th>
                <th>WHO</th>
                <th>WHEN</th>
            </tr>
            <tr>
                <th>(Temuan)</th>
                <th>(Penanggung Jawab)</th>
                <th>(Selesai Ditindaklanjuti)</th>
            </tr>
        </thead>
        <tbody>
            @php
                $totalRows = max(5, $inspection->findings->count());
            @endphp
            @for($i = 0; $i < $totalRows; $i++)
                @php $f = $inspection->findings->get($i); @endphp
                <tr>
                    <td class="no-col">{{ $i + 1 }}.</td>
                    <td>{{ $f?->what }}</td>
                    <td class="who-col">{{ $f && !empty($f->who) ? implode(', ', $f->who) : '' }}</td>
                    <td class="when-col">{{ $f?->when_date ? \Carbon\Carbon::parse($f->when_date)->locale('id')->translatedFormat('d F Y') : '' }}</td>
                </tr>
            @endfor
        </tbody>
    </table>

    {{-- ══════════════ CATATAN TEMUAN ══════════════ --}}
    <div class="catatan-title">Catatan Temuan :</div>
    <div class="catatan-box">
        @php
            $barisCatatan = collect(explode("\n", $inspection->catatan_temuan ?? ''))
                ->map(fn($b) => trim($b))
                ->filter();
        @endphp
        @foreach($barisCatatan as $idx => $baris)
            <div>{{ $idx + 1 }}. {{ $baris }}</div>
        @endforeach
    </div>

    {{-- ══════════════ FOOTER: KETERANGAN + TANDA TANGAN ══════════════ --}}
    <table class="footer-table">
        <tr>
            <td>
                <div class="keterangan-title">Keterangan :</div>
                <div class="keterangan-item">1. <b>Kolom "What" :</b><br>Temuan yang didapatkan oleh Manajer Unit Pelaksana</div>
                <div class="keterangan-item">2. <b>Kolom "Who" :</b><br>Penanggung Jawab yang mendapatkan disposisi dari Manajer Unit Pelaksana</div>
                <div class="keterangan-item">3. <b>Kolom "When" :</b><br>Tanggal temuan selesai ditindaklanjuti</div>
                <div class="keterangan-item">4. <b>Catatan temuan :</b><br>Catatan Manajer Unit Pelaksana atas temuan saat melaksanakan Inspeksi</div>
            </td>
            <td class="ttd-col">
                <div class="ttd-manajemen">MANAJEMEN</div>
                <div class="ttd-unit">PT. PLN (Persero) UIT JBM</div>

                @if($inspection->ttd_path && file_exists(storage_path('app/public/' . $inspection->ttd_path)))
                    <img class="ttd-img-box" src="{{ storage_path('app/public/' . $inspection->ttd_path) }}">
                @else
                    <div style="height: 55px;"></div>
                @endif

                <div class="ttd-name-box">
                    <div class="ttd-name">{{ $inspection->nama_penandatangan }}</div>
                </div>
            </td>
        </tr>
    </table>

</body>
</html>
