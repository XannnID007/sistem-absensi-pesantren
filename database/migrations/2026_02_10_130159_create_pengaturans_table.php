<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaturan', function (Blueprint $table) {
            $table->integer('pengaturan_id', true, true);
            $table->string('nama_pesantren', 100);
            $table->text('alamat')->nullable();
            $table->string('telepon', 15)->nullable();
            $table->string('email', 50)->nullable();
            $table->string('logo', 100)->nullable();
            $table->string('tahun_ajaran', 10); // Contoh: 2024/2025
            $table->enum('semester', ['Ganjil', 'Genap'])->default('Ganjil');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaturan');
    }
};
