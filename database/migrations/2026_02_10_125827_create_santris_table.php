<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('santri', function (Blueprint $table) {
            $table->integer('santri_id', true, true);
            $table->string('nis', 20)->unique();
            $table->string('nama_lengkap', 50);
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('tempat_lahir', 30);
            $table->date('tanggal_lahir');
            $table->text('alamat')->nullable();
            $table->string('nama_wali', 50)->nullable();
            $table->string('telepon_wali', 15)->nullable();
            $table->integer('kelas_id')->unsigned();
            $table->string('foto', 100)->nullable();
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();

            $table->foreign('kelas_id')->references('kelas_id')->on('kelas')->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('santri');
    }
};
