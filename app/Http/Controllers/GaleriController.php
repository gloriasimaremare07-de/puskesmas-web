<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Galeri;
use App\Models\GaleriFoto;

class GaleriController extends Controller
{
    // Untuk Menampilkan Halaman Galeri
    public function index()
    {
        // Pastikan path view sesuai folder kamu, misal: 'User.galeri.index' atau 'Admin.galeri.index'
        return view('User.galeri.index', [
            'galeri' => Galeri::with('fotos')->latest()->get()
        ]);
    }

    // Untuk Menyimpan Data Baru (Hanya jalankan ini saat submit form)
    public function store(Request $request)
    {
        $request->validate([
            'judul_kegiatan' => 'required',
            'foto.*' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $galeri = Galeri::create([
            'judul_kegiatan' => $request->judul_kegiatan
        ]);

        if ($request->hasFile('foto')) {
            foreach ($request->file('foto') as $foto) {
                $path = $foto->store('galeri', 'public');

                GaleriFoto::create([
                    'galeri_id' => $galeri->id,
                    'foto' => $path
                ]);
            }
        }

        return back()->with('success', 'Galeri berhasil ditambahkan!');
    }
}