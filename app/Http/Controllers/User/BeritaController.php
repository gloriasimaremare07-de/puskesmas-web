<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\Request;

class BeritaController extends Controller
{
    public function index()
    {
        // Ambil data terbaru
        $beritas = Berita::latest()->get();
        // Menggunakan folder 'user' kecil
        return view('user.berita.index', compact('beritas'));
    }

    public function show($id)
    {
        $berita = Berita::findOrFail($id);
        return view('user.berita.show', compact('berita'));
    }
}