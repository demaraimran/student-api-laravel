<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();                    // Nomor urut otomatis
            $table->string('nama');          // Nama mahasiswa
            $table->string('nim')->unique(); // NIM (unik, gak boleh sama)
            $table->string('email');         // Email
            $table->string('jurusan');       // Jurusan
            $table->timestamps();            // Tanggal dibuat/diedit
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
