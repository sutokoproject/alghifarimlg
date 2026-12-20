<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('program_donasis', function (Blueprint $table) {
            $table->id();
            $table->string('tipe_program')->default('infaq_sekarang')->index(); // infaq_sekarang | donatur_tetap
            $table->string('judul');
            $table->string('slug')->unique();
            $table->unsignedBigInteger('jumlah_kebutuhan')->default(0);
            $table->unsignedBigInteger('saldo_masuk')->default(0);
            $table->string('detail_program')->nullable(); // dipisah koma: "Kajian Rutin, Buka Puasa, Operasional"
            $table->text('deskripsi')->nullable();
            $table->text('deskripsi_lanjutan')->nullable();
            $table->json('foto')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('program_donasis');
    }
};