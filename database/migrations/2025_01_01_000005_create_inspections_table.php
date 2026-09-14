<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('inspections', function (Blueprint $table) {
            $table->id();
            // Kode acak rahasia, dipakai sebagai "kunci" link unduh PDF
            // tanpa perlu login — hanya yang punya link ini yang bisa buka.
            $table->string('kode_akses', 40)->unique();
            // Opsional sekarang — laporan lewat QR Universal tidak terikat
            // ke petugas terdaftar tertentu.
            $table->foreignId('petugas_id')->nullable()->constrained('petugas')->nullOnDelete();
            // Diisi manual oleh pengisi lewat QR Universal
            $table->string('nama_pengisi')->nullable();
            $table->string('jabatan_pengisi')->nullable();
            $table->foreignId('gi_id')->constrained('gis');
            $table->date('tanggal_inspeksi');
            $table->text('catatan_temuan')->nullable();
            $table->string('nama_penandatangan');
            $table->string('ttd_path')->nullable();
            $table->enum('status', ['draft', 'terkirim'])->default('draft');
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('inspections');
    }
};
