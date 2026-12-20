<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donatur_tetap_programs', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->text('deskripsi_1')->nullable();
            $table->string('foto_1')->nullable();
            $table->text('deskripsi_2')->nullable();
            $table->string('foto_2')->nullable();
            $table->text('deskripsi_3')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donatur_tetap_programs');
    }
};