<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('donasi_onlines', function (Blueprint $table) {
            if (! Schema::hasColumn('donasi_onlines', 'program_donasi_id')) {
                $table->foreignId('program_donasi_id')
                    ->nullable()
                    ->after('id')
                    ->constrained('program_donasis')
                    ->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('donasi_onlines', function (Blueprint $table) {
            if (Schema::hasColumn('donasi_onlines', 'program_donasi_id')) {
                $table->dropConstrainedForeignId('program_donasi_id');
            }
        });
    }
};