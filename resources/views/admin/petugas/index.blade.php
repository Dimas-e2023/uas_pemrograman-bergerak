@extends('layouts.admin')
@section('header', 'QR Universal Input')
@section('content')
<div class="bg-white rounded-xl shadow p-6 text-center space-y-3">
    <p class="text-sm text-gray-600">
        QR / link ini berlaku untuk <strong>semua petugas dan semua GI</strong> —
        tidak ada nama atau lokasi yang tertanam di dalamnya. Siapa saja yang
        scan bisa langsung mengisi nama, jabatan, dan memilih GI-nya sendiri
        di dalam form.
    </p>

    <div id="qrUniversal" class="w-56 h-56 mx-auto"></div>

    <div class="text-sm break-all text-blue-600">
        <a href="{{ route('input.universal') }}" target="_blank">{{ route('input.universal') }}</a>
    </div>

    <button type="button" onclick="unduhQRUniversal()" class="bg-blue-600 text-white rounded-lg px-4 py-2 text-sm">
        Unduh QR (PNG)
    </button>

    <p class="text-xs text-gray-400 pt-2">
        Cetak QR ini dan tempel di lokasi GI, atau bagikan gambarnya lewat
        WhatsApp/email ke semua petugas, manajer, dan asmen — cukup 1 gambar
        untuk semuanya, tidak perlu cetak QR terpisah per orang atau per GI.
    </p>
</div>

<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script>
new QRCode(document.getElementById('qrUniversal'), {
    text: "{{ route('input.universal') }}",
    width: 300,
    height: 300
});

document.querySelectorAll('#qrUniversal canvas, #qrUniversal img').forEach(el => {
    el.style.width = '100%';
    el.style.height = '100%';
});

function unduhQRUniversal() {
    const canvas = document.querySelector('#qrUniversal canvas');
    if (!canvas) {
        alert('QR belum siap, coba lagi sebentar.');
        return;
    }
    const link = document.createElement('a');
    link.download = 'QR-Universal-Inspeksi-K3.png';
    link.href = canvas.toDataURL('image/png');
    link.click();
}
</script>
@endsection