<?php

namespace Database\Seeders;

use App\Models\Alamat;
use Illuminate\Database\Seeder;

class AlamatSeeder extends Seeder
{
    public function run(): void
    {
        if (Alamat::query()->exists()) {
            return;
        }

        $data = [
            [
                'label'          => 'Rumah',
                'penerima'       => 'Budi Santoso',
                'alamat_lengkap' => 'Jl. Telekomunikasi No. 1, Terusan Buah Batu',
                'kota'           => 'Bandung',
                'kodepos'        => '40257',
                'is_utama'       => 1,
            ],
            [
                'label'          => 'Kantor',
                'penerima'       => 'Budi Santoso',
                'alamat_lengkap' => 'Jl. Gatot Subroto Kav. 5',
                'kota'           => 'Jakarta',
                'kodepos'        => '12940',
                'is_utama'       => 0,
            ],
            [
                'label'          => 'Rumah Nenek',
                'penerima'       => 'Siti Aminah',
                'alamat_lengkap' => 'Jl. Pemuda No. 20',
                'kota'           => 'Banjar',
                'kodepos'        => '46311',
                'is_utama'       => 0,
            ],
        ];

        foreach ($data as $item) {
            Alamat::create($item);
        }
    }
}
