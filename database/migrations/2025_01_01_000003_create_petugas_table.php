<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('petugas', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('jabatan'); // Manajer, Petugas K3, Asmen, dll
            $table->foreignId('gi_id')->nullable()->constrained('gis')->nullOnDelete();
            $table->string('token', 64)->unique();
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('petugas');
    }
};
