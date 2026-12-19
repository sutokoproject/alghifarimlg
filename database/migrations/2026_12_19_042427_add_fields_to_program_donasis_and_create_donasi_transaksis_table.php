<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('program_donasis', function (Blueprint $table) {
            $table->string('tipe_program', 30)->default('infaq_sekarang')->after('judul'); // infaq_sekarang | donatur_tetap
            $table->text('deskripsi_program')->nullable()->after('detail_program');
            $table->text('deskripsi_lanjutan')->nullable()->after('deskripsi_program');
            $table->boolean('is_active')->default(true)->after('foto');
        });

        Schema::create('donasi_transaksis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_donasi_id')->constrained('program_donasis')->cascadeOnDelete();
            $table->string('nama_donatur');
            $table->string('no_hp', 30)->nullable();
            $table->string('alamat')->nullable();
            $table->unsignedBigInteger('nominal');
            $table->boolean('sembunyikan_nama')->default(false);
            $table->string('status', 20)->default('verified'); // pending | verified
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donasi_transaksis');

        Schema::table('program_donasis', function (Blueprint $table) {
            $table->dropColumn([
                'tipe_program',
                'deskripsi_program',
                'deskripsi_lanjutan',
                'is_active',
            ]);
        });
    }
};