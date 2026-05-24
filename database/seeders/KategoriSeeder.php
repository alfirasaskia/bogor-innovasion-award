<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kategori;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategoris = [
            'Pelajar SMP/MTS/sederajat',
            'Pelajar SMA/SMK/MA/sederajat',
            'Perguruan Tinggi/Lembaga/Pelaku Usaha',
            'Masyarakat',
            'ASN Pemerintah Kota Bogor',
            'Industri',
        ];

        foreach ($kategoris as $kategori) {
            Kategori::create([
                'nama_kategori' => $kategori,
            ]);
        }
    }
}
