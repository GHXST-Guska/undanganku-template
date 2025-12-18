<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('wishes', function (Blueprint $table) {
            $table->id();
            
            // PENTING: Kolom ini wajib ada untuk relasi ke tabel invitations
            $table->foreignId('invitation_id')
                  ->constrained('invitations') // Menyambung ke tabel invitations
                  ->onDelete('cascade');       // Jika undangan dihapus, ucapan ikut terhapus
            
            $table->string('nama');
            $table->text('ucapan');
            $table->enum('kehadiran', ['Hadir', 'Tidak Hadir', 'Masih Ragu']);
            
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('wishes');
    }
};