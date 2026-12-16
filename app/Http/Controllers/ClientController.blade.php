<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invitation;
use Illuminate\Support\Facades\Storage;
use Illuminate\Routing\Controller;

class ClientAreaController extends Controller
{
    // 1. Tampilkan Form Edit
    public function edit($slug)
    {
        $invitation = Invitation::where('slug', $slug)->firstOrFail();
        return view('client.edit-photos', compact('invitation'));
    }

    // 2. Proses Simpan Foto
    public function update(Request $request, $slug)
    {
        $invitation = Invitation::where('slug', $slug)->firstOrFail();

        // Validasi input harus berupa gambar
        $request->validate([
            'sampul_foto' => 'image|mimes:jpeg,png,jpg|max:2048', // Max 2MB
            'pria_foto'   => 'image|mimes:jpeg,png,jpg|max:2048',
            'wanita_foto' => 'image|mimes:jpeg,png,jpg|max:2048',
            'galeri_1'    => 'image|mimes:jpeg,png,jpg|max:2048',
            // tambahkan validasi lain sesuai kebutuhan
        ]);

        // List kolom database yang menangani foto
        $photoFields = ['sampul_foto', 'pria_foto', 'wanita_foto', 'galeri_1', 'galeri_2', 'galeri_3', 'galeri_4'];

        foreach ($photoFields as $field) {
            if ($request->hasFile($field)) {
                // A. Hapus foto lama jika ada (Hemat penyimpanan)
                if ($invitation->$field && Storage::exists('public/uploads/' . $invitation->$field)) {
                    Storage::delete('public/uploads/' . $invitation->$field);
                }

                // B. Upload foto baru
                // Format nama file: slug-jenis-timestamp.jpg (biar unik)
                $filename = $slug . '-' . $field . '-' . time() . '.' . $request->file($field)->getClientOriginalExtension();
                
                // Simpan ke folder: storage/app/public/uploads
                $request->file($field)->storeAs('public/uploads', $filename);

                // C. Update database
                $invitation->$field = $filename;
            }
        }

        $invitation->save();

        return back()->with('success', 'Foto berhasil diperbarui! Silakan cek undangan Anda.');
    }
}