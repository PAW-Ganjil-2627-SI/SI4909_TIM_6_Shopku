<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VoucherSeeder extends Seeder
{
    public function run(): void
    {
        // Memeriksa apakah tabel master_voucher masih kosong
        if (DB::table('master_voucher')->exists()) {
            return;
        }

        // Memasukkan data voucher awal
        DB::table('master_voucher')->insert([
            [
                'nama_voucher' => 'Voucher Diskon 10%',
                'potongan_harga' => 10000,
                'minimal_belanja' => 50000,
                'status_voucher' => 'Tersedia',
            ],
            [
                'nama_voucher' => 'Voucher Hemat 20%',
                'potongan_harga' => 20000,
                'minimal_belanja' => 100000,
                'status_voucher' => 'Tersedia',
            ],
            [
                'nama_voucher' => 'Voucher Spesial',
                'potongan_harga' => 15000,
                'minimal_belanja' => 75000,
                'status_voucher' => 'Sudah Klaim',
            ],
        ]);
    }
}
