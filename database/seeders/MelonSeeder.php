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
                'detail_badge_label' => 'Panen Hari Ini',
                'tingkat_manis' => '14,5° Brix',
                'brix' => 14.5,
                'estimasi_berat' => '1,4 – 1,8 kg',
                'kualitas' => 'Grade A',
                'short_description' => 'Daging berwarna oranye keemasan yang renyah serta aroma harum kuat.',
                'deskripsi' => 'Melon unggulan hasil budidaya hidroponik Greenhouse 01 BUMDes Berseri Desa Kebocoran. Memiliki kulit hijau serta putih berjaring rapat dengan daging buah berwarna oren keemasan yang renyah, berair, dan beraroma wangi yang khas. Dipanen saat tingkat kematangan optimal sebelum dikirim ke alamat Anda.',
                'gambar' => 'images/melon-golden-aroma.png',
                'detail_image_url' => 'images/melon-golden-detail.jpeg',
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
                'detail_badge_label' => 'Panen Hari Ini',
                'tingkat_manis' => '14,5° Brix',
                'brix' => 14.5,
                'estimasi_berat' => '1,4 – 1,8 kg',
                'kualitas' => 'Grade A',
                'short_description' => 'Kulit gading mulus dengan rasa manis madu yang tinggi.',
                'deskripsi' => 'Melon unggulan hasil budidaya hidroponik Greenhouse 02 BUMDes Berseri Desa Kebocoran. Memiliki kulit putih susu yang mulus tanpa jaring dengan daging buah hijau muda yang manis, berair, dan beraroma wangi khas. Dipanen saat tingkat kematangan optimal sebelum dikirim ke alamat Anda.',
                'gambar' => 'melon-honey-globe.png',
                'detail_image_url' => 'images/melon-honey-globe-detail.jpeg',
            ],
        ] as $melon) {
            Melon::query()->updateOrCreate(['nama' => $melon['nama']], $melon);
        }
    }
}
