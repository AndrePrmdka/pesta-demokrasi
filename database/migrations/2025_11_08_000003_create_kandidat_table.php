<?php
// database/migrations/2025_11_08_000003_create_kandidat_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('kandidat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pemilihan_id')->constrained('pemilihan')->onDelete('cascade');
            $table->string('foto');
            $table->string('nama');
            $table->string('no_urut')->nullable();
            $table->string('kelas')->nullable();
            $table->text('visi');
            $table->json('misi');
            $table->string('jargon')->nullable();
            $table->json('pasangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kandidat');
    }
};
