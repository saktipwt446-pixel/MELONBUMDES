<?php

namespace Database\Seeders;

use App\Models\Melon;
use App\Models\MelonComment;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class MelonCommentSeeder extends Seeder
{
    public function run(): void
    {
        $golden = Melon::query()->where('nama', 'Melon Golden Aroma')->first();
        $honey = Melon::query()->where('nama', 'Melon Honey Globe')->first();
        $comments = [
            ['Naufal Azfa Rais Pandia', '2026-12-10', 'Melonnya sangat manis dan segar, beneran baru dipanen dari greenhouse. Tekstur dagingnya renyah.'],
            ['Widyan Faiz Rabbani', '2026-12-08', 'Kualitas Grade A memang terbukti. Manisnya pas dan aromanya harum.'],
            ['Tri Wahyu Nur Sakti', '2026-12-05', 'Sudah langganan di BUMDes Berseri, pengirimannya cepat dan buahnya sampai dalam kondisi sangat segar.'],
            ['Febiola Azka Putri Chesa Dila', '2026-12-02', 'Buahnya segar, pelayanan ramah, recommended.'],
        ];

        foreach ([$golden, $honey] as $melon) {
            if (! $melon) {
                continue;
            }

            foreach ($comments as [$author, $date, $body]) {
                MelonComment::query()->firstOrCreate(
                    ['melon_id' => $melon->id, 'author_name' => $author, 'body' => $body],
                    ['commented_at' => Carbon::parse($date.' 12:00:00')],
                );
            }
        }
    }
}
