<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GaleriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Menghapus data lama agar tidak dobel saat di-seed ulang
        DB::table('galeris')->truncate();

        DB::table('galeris')->insert([
            [
                'judul' => 'Gedung Puskesmas',
                'keterangan' => 'Tampilan depan gedung utama Puskesmas untuk pelayanan umum.',
                'foto' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Kegiatan Posyandu',
                'keterangan' => 'Pelayanan imunisasi dan pemeriksaan balita rutin.',
                'foto' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Ruang Farmasi',
                'keterangan' => 'Tempat pengambilan obat bagi pasien.',
                'foto' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}