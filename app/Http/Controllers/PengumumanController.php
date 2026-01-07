<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengumuman;

class PengumumanController extends Controller
{
    public function index()
    {
        return Pengumuman::latest()->get();
    }

    public function show(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'isi'   => 'required',
            'file'  => 'required|file|mimes:pdf,doc,docx'
        ]);

        $file = $request->file('file')->store('pengumuman', 'public');

        Pengumuman::create([
            'judul' => $request->judul,
            'isi'   => $request->isi,
            'file'  => $file
        ]);

        return back();
    }
}
