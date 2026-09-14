<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('findings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inspection_id')->constrained('inspections')->cascadeOnDelete();
            $table->unsignedTinyInteger('urutan'); // 1-5
            $table->text('what')->nullable();       // Temuan
            $table->json('who')->nullable();        // ["JARGI","ULTG"]
            $table->date('when_date')->nullable();  // target selesai
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('findings');
    }
};
