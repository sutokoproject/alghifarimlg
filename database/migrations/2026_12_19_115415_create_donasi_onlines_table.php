<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donasi_onlines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_donasi_id')
                ->nullable()
                ->constrained('program_donasis')
                ->nullOnDelete();
            $table->string('nama');
            $table->string('no_handphone', 30);
            $table->string('alamat')->nullable();
            $table->unsignedBigInteger('nominal_donasi');
            $table->date('tanggal');
            $table->enum('status', ['draft', 'done'])->default('draft');
            $table->boolean('sembunyikan_nama')->default(false);
            $table->timestamps();

            $table->index(['tanggal', 'status']);
            $table->index('nominal_donasi');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donasi_onlines');
    }
};