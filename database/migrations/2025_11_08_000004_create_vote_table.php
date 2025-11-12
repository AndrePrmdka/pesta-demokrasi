<?php
// database/migrations/2025_11_08_000004_create_vote_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('vote', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa')->onDelete('cascade');
            $table->foreignId('pemilihan_id')->constrained('pemilihan')->onDelete('cascade');
            $table->foreignId('kandidat_id')->constrained('kandidat')->onDelete('cascade');
            $table->timestamps();

            $table->unique(['siswa_id', 'pemilihan_id']); // 1 siswa hanya bisa 1 vote per pemilihan
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vote');
    }
};
