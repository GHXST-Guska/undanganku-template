<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Invitation;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        \App\Models\Invitation::create([
            'slug' => 'Wedding-of-Guska-Ari',
            'judul_undangan' => 'The Wedding of',
            
            // Pria
            'pria_nama' => 'Gusti Putu Bagus Eka Prastanto',
            'pria_panggilan' => 'Guska',
            'pria_ortu' => 'Putra pertama dari Bpk. I Gusti Made & Ibu Ni Ketut',
            'pria_foto' => 'guska.jpg', 
            
            // Wanita
            'wanita_nama' => 'Putu Ari Krisnayani',
            'wanita_panggilan' => 'Ari',
            'wanita_ortu' => 'Putri pertama dari Bpk. I Wayan & Ibu Ni Nyoman',
            'wanita_foto' => 'ari.jpg',
            
            // Acara
            'tanggal_acara' => '2025-12-24',
            'jam_acara' => '13:00:00',
            'lokasi_nama' => 'Jl. A. Yani V No. 2, Abiantuwung, Kediri, Tabanan',
            'lokasi_gmaps' => 'https://maps.app.goo.gl/bDTkw2pUw8z6Nss76',
            
            // Aset & Quote
            'salam_pembuka' => 'Atas Asung Kertha Wara Nugraha Ida Sang Hyang Widhi Wasa...',
            'quote' => '"Grbhnāmi te saubhagatvāya hastam..." (Rgveda X.85.36)',
            'music_file' => 'music.mp3',
            'sampul_foto' => 'wedding-bg.jpg',
            
            // Bank
            'nama_bank' => 'BCA',
            'no_rekening' => '7700527641',
            'atas_nama_rekening' => 'Putu Ari Krisnayani'
        ]);
    }
}