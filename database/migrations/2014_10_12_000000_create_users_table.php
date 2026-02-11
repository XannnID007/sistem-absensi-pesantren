<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->integer('user_id', true, true); // Primary key, auto increment, unsigned
            $table->string('nama', 50);
            $table->string('email', 50)->unique();
            $table->string('username', 30)->unique();
            $table->string('password', 255);
            $table->enum('role', ['pengurus', 'pengajar']);
            $table->string('foto', 100)->nullable();
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};