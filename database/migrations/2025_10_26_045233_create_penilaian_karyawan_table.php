<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('penilaian_karyawan', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 50);
            $table->float('disiplin');
            $table->float('produktivitas');
            $table->float('kerjasama');
            $table->string('hasil_fuzzy', 20)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penilaian_karyawan');
    }
};
