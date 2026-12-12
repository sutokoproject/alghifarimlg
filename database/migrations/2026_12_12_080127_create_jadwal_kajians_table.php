
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_kajians', function (Blueprint $table) {
            $table->id();
            $table->string('hari');
            $table->string('kategori');
            $table->string('nama_kajian');
            $table->string('nama_ustadz');
            $table->json('pekan');
            $table->timestamps();

            $table->index(['hari', 'kategori']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_kajians');
    }
};
