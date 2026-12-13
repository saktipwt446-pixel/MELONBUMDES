<?php

namespace Database\Seeders;

use App\Models\Melon;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        foreach ([
            [
                'nama' => 'Melon Golden Aroma',
                'jenis' => 'Golden Aroma',
                'harga' => 37000,
                'stok_kg' => 117,
                'greenhouse' => 'Greenhouse 01',
                'jadwal_panen' => 'Dipanen hari ini',
                'brix' => 14.5,
                'deskripsi' => 'Daging berwarna oranye keemasan yang renyah serta aroma harum kuat.',
                'gambar' => 'melon-golden-aroma.png',
            ],
            [
                'nama' => 'Melon Honey Globe',
                'jenis' => 'Honey Globe',
                'harga' => 40000,
                'stok_kg' => 85,
                'greenhouse' => 'Greenhouse 02',
                'jadwal_panen' => 'Siap kirim besok',
                'brix' => 15.2,
                'deskripsi' => 'Kulit gading mulus dengan rasa manis madu yang tinggi.',
                'gambar' => 'melon-honey-globe.png',
            ],
        ] as $melon) {
            Melon::updateOrCreate(['nama' => $melon['nama']], $melon);
        }
    }
}
