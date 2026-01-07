<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Galeri extends Model
{
    protected $table = 'galeri';
    
    // Sesuaikan fillable dengan kolom di migration (tadi tidak ada deskripsi di migration up kamu)
    protected $fillable = ['judul_kegiatan']; 

    public function fotos()
    {
        // Tambahkan 'galeri_id' sebagai foreign key yang jelas
        return $this->hasMany(GaleriFoto::class, 'galeri_id');
    }
}