<?php
// database/migrations/2025_11_08_000001_create_siswa_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('siswa', function (Blueprint $table) {
            $table->id();
            $table->enum('tipe', ['regular', 'mandiri']);
            $table->string('nis')->nullable()->unique(); // untuk siswa mandiri
            $table->string('password')->nullable()->unique(); // untuk siswa regular
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('siswa');
    }
};
