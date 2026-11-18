<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            // Tambahkan kolom NIK di sini
            $table->string('nik')->unique(); // ← kolom NIK untuk login

            $table->string('username')->unique();
            $table->string('password');
            $table->string('role')->default('WARGA');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
