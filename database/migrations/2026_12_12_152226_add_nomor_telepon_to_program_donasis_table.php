<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('program_donasis', function (Blueprint $table) {
            $table->string('nomor_telepon', 20)->nullable()->after('detail_program');
        });
    }

    public function down(): void
    {
        Schema::table('program_donasis', function (Blueprint $table) {
            $table->dropColumn('nomor_telepon');
        });
    }
};