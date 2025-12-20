<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Invitation;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        \App\Models\Invitation::create([
            'slug' => 'Engagement-Andika-Savita',
            'judul_undangan' => 'Undangan "Engagement"',
            
            // Pria
            'pria_nama' => 'I Putu Andika Satyana Putra',
            'pria_panggilan' => 'Andika',
            'pria_ortu' => 'Putra dari pasangan I Nyoman Nelson & Ni Made Utaminingsih G.',
            'pria_foto' => 'andika.jpg', 
            
            // Wanita
            'wanita_nama' => 'Putu Savita Maharani',
            'wanita_panggilan' => 'Savita',
            'wanita_ortu' => 'Putri dari pasangan Kadek Beni Widiarta & Ni Luh Sri Wadi',
            'wanita_foto' => 'savita.jpg',
            
            // Acara
            'tanggal_acara' => '2025-12-31',
            'jam_acara' => '17:00:00',
            'lokasi_nama' => 'Lovina Beach Club',
            'lokasi_gmaps' => 'https://maps.app.goo.gl/WsegxWECpAxVs3Gv5',
            
            // Aset & Quote
            'salam_pembuka' => '',
            'quote' => '"Grbhnāmi te saubhagatvāya hastam..." (Rgveda X.85.36)',
            'music_file' => 'music.mp3',
            'sampul_foto' => 'image-main.jpg',
            
            // Bank
            'nama_bank' => '',
            'no_rekening' => '',
            'atas_nama_rekening' => ''
        ]);
    }
}