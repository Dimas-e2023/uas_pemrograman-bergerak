<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('penanggung_jawabs', function (Blueprint $table) {
            $table->id();
            $table->string('kode'); // JARGI, K3KAM, K3LINGK, dst
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('penanggung_jawabs');
    }
};
