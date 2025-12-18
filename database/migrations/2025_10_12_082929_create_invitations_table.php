<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('invitations', function (Blueprint $table) {
            $table->id();
            
            // 1. Identitas Halaman
            $table->string('slug')->unique(); // contoh: guska-ari
            $table->string('judul_undangan')->default('The Wedding of'); // Judul di cover
            
            // 2. Data Mempelai Pria
            $table->string('pria_nama'); // Nama Lengkap
            $table->string('pria_panggilan'); // Nama Panggilan (Agus)
            $table->text('pria_ortu'); // Nama Orang Tua (Bisa panjang)
            $table->string('pria_foto')->nullable(); // Foto Pria (agus.jpg)
            
            // 3. Data Mempelai Wanita
            $table->string('wanita_nama');
            $table->string('wanita_panggilan');
            $table->text('wanita_ortu');
            $table->string('wanita_foto')->nullable(); // Foto Wanita (ayuk.jpg)
            
            // 4. Acara (Resepsi/Pawiwahan)
            $table->date('tanggal_acara'); // 2025-10-24
            $table->time('jam_acara'); // 13:00:00
            $table->text('lokasi_nama'); // Alamat lengkap lokasi
            $table->text('lokasi_gmaps'); // Link Google Maps
            
            // 5. Kutipan & Teks Tambahan (Optional)
            $table->text('salam_pembuka')->nullable(); // Om Swastyastu...
            $table->text('quote')->nullable(); // Kutipan Rgveda/Ayat Suci
            
            // 6. Aset Digital
            $table->string('music_file')->nullable(); // music.mp3
            $table->string('sampul_foto')->nullable(); // background-cover.jpg
            
            // 7. Amplop Digital (Gift)
            $table->string('nama_bank')->nullable(); // BCA / BRI / Mandiri
            $table->string('no_rekening')->nullable(); // 1234567890
            $table->string('atas_nama_rekening')->nullable(); // a.n Pengantin

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('invitations');
    }
};