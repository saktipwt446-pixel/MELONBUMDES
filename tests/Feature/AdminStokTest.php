<?php

namespace Tests\Feature;

use App\Models\Melon;
use App\Models\StockMutation;
use Database\Seeders\MelonSeeder;
use Database\Seeders\StockMutationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminStokTest extends TestCase
{
    use RefreshDatabase;

    public function test_stock_page_shows_seeded_mutations_and_real_actions(): void
    {
        $this->seed(MelonSeeder::class);
        $this->seed(StockMutationSeeder::class);

        $this->get(route('admin.stok.index'))
            ->assertOk()
            ->assertSee('Catat Stok Masuk Hasil Panen')
            ->assertSee('07 Des 2026')
            ->assertSee('Pesanan Tri Wahyudi')
            ->assertSee('Panen Pagi')
            ->assertSee('· Greenhouse 01')
            ->assertSee('+60 kg')
            ->assertSee('name="_method" value="DELETE"', false)
            ->assertSee('Ubah Mutasi Stok')
            ->assertSee('data-edit-mutation', false)
            ->assertSee(route('admin.stok.update', StockMutation::query()->first()), false);
    }

    public function test_stock_entry_updates_the_mutation_history_and_melon_inventory(): void
    {
        $this->seed(MelonSeeder::class);
        $this->seed(StockMutationSeeder::class);
        $melon = Melon::query()->where('jenis', 'Golden Aroma')->firstOrFail();

        $this->post(route('admin.stok.store'), [
            'jenis_melon' => $melon->id,
            'asal_greenhouse' => 'Greenhouse 01',
            'jumlah_stok' => 45,
            'tanggal_panen' => '2026-07-12',
            'catatan_panen' => 'Panen Sore',
        ])->assertRedirect(route('admin.stok.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('stock_mutations', [
            'melon_id' => $melon->id,
            'tipe' => 'MASUK',
            'jumlah_stok' => 45,
            'catatan' => 'Panen Sore',
            'greenhouse' => 'Greenhouse 01',
            'sisa_stok' => 162,
        ]);
        $this->assertSame(162, $melon->fresh()->stok_kg);
    }

    public function test_stock_mutations_can_be_updated_and_deleted_with_balances_recalculated(): void
    {
        $this->seed(MelonSeeder::class);
        $this->seed(StockMutationSeeder::class);
        $mutation = StockMutation::query()->where('catatan', 'Panen Batch 2')->firstOrFail();
        $melon = $mutation->melon;

        $this->put(route('admin.stok.update', $mutation), [
            'tanggal_panen' => '2026-12-06',
            'jumlah_stok' => 50,
            'catatan_panen' => 'Panen Batch 2 Revisi',
        ])->assertRedirect(route('admin.stok.index'));

        $mutation->refresh();
        $this->assertSame(90, $mutation->sisa_stok);
        $this->assertSame(90, $melon->fresh()->stok_kg);

        $this->delete(route('admin.stok.destroy', $mutation))
            ->assertRedirect(route('admin.stok.index'));

        $this->assertDatabaseMissing('stock_mutations', ['id' => $mutation->id]);
        $this->assertSame(40, $melon->fresh()->stok_kg);
    }

    public function test_stock_mutation_update_can_change_variety_and_type_and_recalculate_both_inventories(): void
    {
        $this->seed(MelonSeeder::class);
        $this->seed(StockMutationSeeder::class);
        $mutation = StockMutation::query()->where('catatan', 'Pesanan Tri Wahyudi')->firstOrFail();
        $golden = $mutation->melon;
        $honey = Melon::query()->where('jenis', 'Honey Globe')->firstOrFail();

        $this->put(route('admin.stok.update', $mutation), [
            'jenis_melon' => $honey->id,
            'tipe' => 'MASUK',
            'tanggal_panen' => $mutation->tanggal_panen->toDateString(),
            'jumlah_stok' => 10,
            'catatan_panen' => 'Penyesuaian stok',
        ])->assertRedirect(route('admin.stok.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('stock_mutations', [
            'id' => $mutation->id,
            'melon_id' => $honey->id,
            'tipe' => 'MASUK',
            'jumlah_stok' => 10,
            'greenhouse' => $honey->greenhouse,
            'sisa_stok' => 95,
        ]);
        $this->assertSame(120, $golden->fresh()->stok_kg);
        $this->assertSame(95, $honey->fresh()->stok_kg);
    }

    public function test_stock_entry_requires_a_positive_integer_quantity_and_valid_greenhouse(): void
    {
        $this->seed(MelonSeeder::class);
        $melon = Melon::query()->where('jenis', 'Golden Aroma')->firstOrFail();

        $this->from(route('admin.stok.index'))
            ->post(route('admin.stok.store'), [
                'jenis_melon' => $melon->id,
                'asal_greenhouse' => 'Greenhouse 99',
                'jumlah_stok' => 0,
                'tanggal_panen' => '2026-12-14',
            ])
            ->assertSessionHasErrors(['asal_greenhouse', 'jumlah_stok']);
    }
}
