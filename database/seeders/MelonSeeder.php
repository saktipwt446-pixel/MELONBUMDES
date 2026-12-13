<?php

namespace Database\Seeders;

use App\Models\Melon;
use Illuminate\Database\Seeder;

class MelonSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            [
                'nama' => 'Melon Golden Aroma',
                'jenis' => 'Golden Aroma',
                'greenhouse' => 'Greenhouse 01',
                'jadwal_panen' => '2026-12-07',
                'harga_per_kg' => 37000,
                'harga' => 37000,
                'stok_kg' => 117,
                'status' => 'Panen Aktif',
                'tingkat_manis' => 14.5,
                'brix' => 14.5,
                'estimasi_berat' => 1.5,
                'kualitas' => 'Premium',
                'deskripsi' => 'Daging berwarna oranye keemasan yang renyah serta aroma harum kuat.',
                'gambar' => 'melon-golden-aroma.png',
            ],
            [
                'nama' => 'Melon Honey Globe',
                'jenis' => 'Honey Globe',
                'greenhouse' => 'Greenhouse 02',
                'jadwal_panen' => '2026-12-08',
                'harga_per_kg' => 40000,
                'harga' => 40000,
                'stok_kg' => 85,
                'status' => 'Stok Siap',
                'tingkat_manis' => 15.2,
                'brix' => 15.2,
                'estimasi_berat' => 1.8,
                'kualitas' => 'Premium',
                'deskripsi' => 'Kulit gading mulus dengan rasa manis madu yang tinggi.',
                'gambar' => 'melon-honey-globe.png',
            ],
        ] as $melon) {
            Melon::query()->updateOrCreate(['nama' => $melon['nama']], $melon);
        }
    }
}
