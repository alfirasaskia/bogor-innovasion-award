<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BidangLomba;

class BidangLombaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $bidangLombas = [
            'Energi Terbarukan',
            'Transportasi ramah lingkungan',
            'Pangan dan agribisnis',
            'Teknologi informasi dan komunikasi',
            'Lingkungan hidup',
            'Pendidikan',
            'Kesehatan dan obat-obatan',
            'Kerajinan rumah tangga',
            'Sosial',
            'Ekonomi kreatif',
        ];

        foreach ($bidangLombas as $bidang) {
            BidangLomba::create([
                'nama_bidang' => $bidang,
            ]);
        }
    }
}
