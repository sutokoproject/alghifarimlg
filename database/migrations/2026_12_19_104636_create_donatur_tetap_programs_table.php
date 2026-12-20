<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('program_donasis')) {
            Schema::create('program_donasis', function (Blueprint $table) {
                $table->id();
                $table->string('tipe_program')->default('infaq_sekarang')->index();
                $table->string('judul');
                $table->string('slug')->unique();
                $table->unsignedBigInteger('jumlah_kebutuhan')->default(0);
                $table->unsignedBigInteger('saldo_masuk')->default(0);
                $table->string('detail_program')->nullable();
                $table->text('deskripsi')->nullable();
                $table->text('deskripsi_lanjutan')->nullable();
                $table->json('foto')->nullable();
                $table->boolean('is_active')->default(true)->index();
                $table->timestamps();
            });

            return;
        }

        Schema::table('program_donasis', function (Blueprint $table) {
            if (! Schema::hasColumn('program_donasis', 'tipe_program')) {
                $table->string('tipe_program')->default('infaq_sekarang')->index()->after('id');
            }
            if (! Schema::hasColumn('program_donasis', 'slug')) {
                $table->string('slug')->nullable()->after('judul');
            }
            if (! Schema::hasColumn('program_donasis', 'detail_program')) {
                $table->string('detail_program')->nullable()->after('saldo_masuk');
            }
            if (! Schema::hasColumn('program_donasis', 'deskripsi')) {
                $table->text('deskripsi')->nullable()->after('detail_program');
            }
            if (! Schema::hasColumn('program_donasis', 'deskripsi_lanjutan')) {
                $table->text('deskripsi_lanjutan')->nullable()->after('deskripsi');
            }
            if (! Schema::hasColumn('program_donasis', 'foto')) {
                $table->json('foto')->nullable()->after('deskripsi_lanjutan');
            }
        });
    }

    public function down(): void
    {
        // Sengaja dikosongkan agar tidak menghapus tabel produksi/eksisting
    }
};