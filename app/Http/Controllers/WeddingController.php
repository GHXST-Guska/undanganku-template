<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invitation;
use App\Models\Wish;
use Illuminate\Routing\Controller;

class WeddingController extends Controller
{
    public function show($url_slug)
    {
        // 1. Tentukan pemisah (separator)
        $separator = '-to=';

        // 2. Cek apakah URL mengandung pemisah tersebut (Case Insensitive agar aman)
        // stripos() mencari posisi string tanpa peduli huruf besar/kecil
        if (stripos($url_slug, $separator) !== false) {
            
            // Pecah string berdasarkan separator
            // explode() membagi string jadi array
            $parts = explode($separator, $url_slug);

            // Bagian pertama adalah SLUG DATABASE (Wedding-of-Guska-Ari)
            $dbSlug = $parts[0]; 

            // Bagian kedua adalah NAMA TAMU (Bapak-Budi-dan-Keluarga)
            // Gunakan isset() untuk jaga-jaga jika bagian belakang kosong
            $guestRaw = isset($parts[1]) ? $parts[1] : 'Tamu Undangan';

            // Ubah tanda "-" atau "+" jadi spasi agar rapi
            $guestName = str_replace(['-', '+'], ' ', $guestRaw);
            
            // Opsional: Huruf besar di awal kata (Title Case)
            $guestName = ucwords($guestName);

        } else {
            // Jika tidak ada "-to=", anggap seluruh URL adalah slug
            $dbSlug = $url_slug;
            $guestName = "Tamu Undangan";
        }

        // 3. Cari Undangan di Database
        // Menggunakan $dbSlug yang sudah "dibersihkan"
        $invitation = Invitation::where('slug', $dbSlug)->firstOrFail();

        // 4. Ambil data lainnya
        $wishes = $invitation->wishes()->latest()->get();
        
        // Format tanggal untuk Javascript
        $targetDate = $invitation->tanggal_acara . ' ' . $invitation->jam_acara;

        return view('undangan', compact('invitation', 'wishes', 'guestName', 'targetDate'));
    }

    // Simpan Ucapan
    public function storeWish(Request $request, $slug)
    {
        $invitation = Invitation::where('slug', $slug)->firstOrFail();

        $request->validate([
            'nama' => 'required',
            'ucapan' => 'required',
            'kehadiran' => 'required'
        ]);

        // Simpan dengan menyertakan ID undangan
        Wish::create([
            'invitation_id' => $invitation->id,
            'nama' => $request->nama,
            'kehadiran' => $request->kehadiran,
            'ucapan' => $request->ucapan
        ]);

        return back()->with('success', 'Ucapan terkirim!');
    }
}