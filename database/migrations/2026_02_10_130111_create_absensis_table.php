<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('absensi', function (Blueprint $table) {
            $table->integer('absensi_id', true, true);
            $table->integer('santri_id')->unsigned();
            $table->integer('jadwal_id')->unsigned();
            $table->date('tanggal');
            $table->enum('status_kehadiran', ['Hadir', 'Izin', 'Sakit', 'Alpha']);
            $table->text('keterangan')->nullable();
            $table->integer('user_id')->unsigned(); // Pengajar yang input
            $table->timestamps();

            $table->foreign('santri_id')->references('santri_id')->on('santri')->onDelete('cascade');
            $table->foreign('jadwal_id')->references('jadwal_id')->on('jadwal')->onDelete('cascade');
            $table->foreign('user_id')->references('user_id')->on('users')->onDelete('cascade');

            // Unique constraint: satu santri tidak bisa absen 2x di jadwal yang sama di tanggal yang sama
            $table->unique(['santri_id', 'jadwal_id', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('absensi');
    }
};
