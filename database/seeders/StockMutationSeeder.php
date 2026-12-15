<?php

namespace Database\Seeders;

use App\Models\Melon;
use Illuminate\Database\Seeder;

class StockMutationSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            [
                'jenis' => 'Honey Globe',
                'tanggal_panen' => '2026-12-06',
                'tipe' => 'MASUK',
                'jumlah_stok' => 45,
                'catatan' => 'Panen Batch 2',
                'greenhouse' => 'Greenhouse 02',
                'saldo_sebelum' => 40,
                'sisa_stok' => 85,
            ],
            [
                'jenis' => 'Golden Aroma',
                'tanggal_panen' => '2026-12-07',
                'tipe' => 'MASUK',
                'jumlah_stok' => 60,
                'catatan' => 'Panen Pagi',
                'greenhouse' => 'Greenhouse 01',
                'saldo_sebelum' => 60,
                'sisa_stok' => 120,
            ],
            [
                'jenis' => 'Golden Aroma',
                'tanggal_panen' => '2026-12-07',
                'tipe' => 'KELUAR',
                'jumlah_stok' => 3,
                'catatan' => 'Pesanan Tri Wahyudi',
                'greenhouse' => 'Greenhouse 01',
                'saldo_sebelum' => 120,
                'sisa_stok' => 117,
            ],
        ] as $row) {
            $melon = Melon::query()->where('jenis', $row['jenis'])->firstOrFail();

            $melon->stockMutations()->firstOrCreate(
                [
                    'tanggal_panen' => $row['tanggal_panen'],
                    'tipe' => $row['tipe'],
                    'jumlah_stok' => $row['jumlah_stok'],
                    'catatan' => $row['catatan'],
                    'greenhouse' => $row['greenhouse'],
                ],
                [
                    'saldo_sebelum' => $row['saldo_sebelum'],
                    'sisa_stok' => $row['sisa_stok'],
                ],
            );
        }

        Melon::query()->each(function (Melon $melon): void {
            $latestBalance = $melon->stockMutations()->orderByDesc('id')->value('sisa_stok');

            if ($latestBalance !== null) {
                $melon->update(['stok_kg' => $latestBalance]);
            }
        });
    }
}
