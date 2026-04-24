<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('izins', function (Blueprint $table) {
            $table->id();
            // Menghubungkan izin ke user/siswa
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('jenis_izin'); // Keluar Sekolah atau Keluar Kelas
            $table->time('jam_keluar');
            $table->time('jam_kembali');
            $table->text('alasan');
            $table->string('status')->default('pending'); // Ini kolom yang bikin error tadi
            $table->string('qr_code')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('izins');
    }
};