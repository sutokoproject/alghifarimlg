<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendaftar_donatur_tetaps', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('no_handphone', 30);
            $table->text('alamat')->nullable();
            $table->unsignedBigInteger('nominal_komitmen')->default(0);
            $table->string('status', 30)->default('draft');
            $table->boolean('is_active')->default(true);
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->index(['status', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaftar_donatur_tetaps');
    }
};