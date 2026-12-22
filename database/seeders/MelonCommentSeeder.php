<?php

namespace Database\Seeders;

use App\Models\Melon;
use App\Models\Komentar;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class MelonCommentSeeder extends Seeder
{
    public function run(): void
    {
        $melons = Melon::query()
            ->whereIn('nama', ['Melon Golden Aroma', 'Melon Honey Globe'])
            ->get();
        $comments = [
            ['Naufal Azfa Rais Pandia', '2026-12-10', 'Melonnya sangat manis dan segar, beneran baru dipanen dari greenhouse. Tekstur dagingnya renyah.'],
            ['Widyan Faiz Rabbani', '2026-12-08', 'Kualitas Grade A memang terbukti. Manisnya pas dan aromanya harum.'],
            ['Tri Wahyu Nur Sakti', '2026-12-05', 'Sudah langganan di BUMDes Berseri, pengirimannya cepat dan buahnya sampai dalam kondisi sangat segar.'],
            ['Febiola Azka Putri Chesa Dila', '2026-12-02', 'Buahnya segar, pelayanan ramah, recommended.'],
        ];

        if ($melons->isEmpty()) {
            return;
        }

        foreach ($melons as $melon) {
            foreach ($comments as [$author, $date, $body]) {
                Komentar::query()->firstOrCreate(
                    ['melon_id' => $melon->id, 'author_name' => $author, 'body' => $body],
                    [
                        'commented_at' => Carbon::parse($date.' 12:00:00'),
                        'status' => 'tampil',
                        'reply' => null,
                    ],
                );
            }
        }
    }
}
