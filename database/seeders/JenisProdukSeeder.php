<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\JenisProduk;

class JenisProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jenisProduks = [
            [
                'nama' => 'Makanan',
                'deskripsi' => 'Produk makanan dan minuman siap saji'
            ],
            [
                'nama' => 'Minuman',
                'deskripsi' => 'Berbagai jenis minuman segar'
            ],
            [
                'nama' => 'Elektronik',
                'deskripsi' => 'Produk elektronik dan gadget'
            ]
        ];

        foreach ($jenisProduks as $jenisProduk) {
            JenisProduk::updateOrCreate(
                ['nama' => $jenisProduk['nama']],
                $jenisProduk
            );
        }
    }
}
