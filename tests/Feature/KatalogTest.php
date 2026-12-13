<?php

namespace Tests\Feature;

use App\Models\Melon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KatalogTest extends TestCase
{
    use RefreshDatabase;

    private Melon $golden;

    private Melon $honey;

    private Melon $outOfStock;

    protected function setUp(): void
    {
        parent::setUp();

        $this->golden = $this->createMelon([
            'nama' => 'Melon Golden Aroma',
            'jenis' => 'Golden Aroma',
            'harga_per_kg' => 37000,
            'harga' => 37000,
            'stok_kg' => 117,
            'greenhouse' => 'Greenhouse 01',
            'jadwal_panen' => '2026-12-07',
            'status' => 'Panen Aktif',
            'tingkat_manis' => 14.5,
            'estimasi_berat' => 1.5,
            'kualitas' => 'Premium',
            'brix' => 14.5,
            'deskripsi' => 'Aroma harum kuat.',
            'gambar' => 'melon-golden-aroma.png',
        ]);
        $this->honey = $this->createMelon([
            'nama' => 'Melon Honey Globe',
            'jenis' => 'Honey Globe',
            'harga_per_kg' => 40000,
            'harga' => 40000,
            'stok_kg' => 85,
            'greenhouse' => 'Greenhouse 02',
            'jadwal_panen' => '2026-12-08',
            'status' => 'Stok Siap',
            'tingkat_manis' => 15.2,
            'estimasi_berat' => 1.8,
            'kualitas' => 'Premium',
            'brix' => 15.2,
            'deskripsi' => 'Rasa manis madu.',
            'gambar' => 'melon-honey-globe.png',
        ]);
        $this->outOfStock = $this->createMelon([
            'nama' => 'Melon Golden Habis',
            'jenis' => 'Golden Aroma',
            'harga_per_kg' => 35000,
            'harga' => 35000,
            'stok_kg' => 0,
            'greenhouse' => 'Greenhouse 03',
            'jadwal_panen' => '2026-12-09',
            'status' => 'Stok Siap',
            'tingkat_manis' => 14.0,
            'estimasi_berat' => 1.6,
            'kualitas' => 'Premium',
            'brix' => 14.0,
            'deskripsi' => 'Panen berikutnya segera.',
            'gambar' => 'melon-golden-aroma.png',
        ]);
    }

    public function test_catalog_filters_on_the_server_and_renders_without_javascript(): void
    {
        $response = $this->get(route('katalog.index', [
            'search' => 'Honey',
            'jenis' => 'Honey Globe',
            'sort' => 'price-high',
            'harga' => '38-40',
            'stok_tersedia' => '1',
        ]));

        $response->assertOk()
            ->assertSee('Menampilkan 1 jenis Melon siap kirim')
            ->assertSee('value="Honey"', false)
            ->assertSee('value="Honey Globe" selected', false)
            ->assertSee(route('melon.show', $this->honey), false)
            ->assertDontSee(route('melon.show', $this->golden), false)
            ->assertDontSee('<script', false)
            ->assertDontSee('<dialog', false);
    }

    public function test_price_sort_and_unchecked_stock_filter_are_applied_on_the_server(): void
    {
        $response = $this->get(route('katalog.index', [
            'sort' => 'price-low',
            'harga' => 'under-38',
            'stok_tersedia' => '0',
        ]));

        $response->assertOk()
            ->assertSee(route('melon.show', $this->golden), false)
            ->assertSee(route('melon.show', $this->outOfStock), false);

        $html = $response->getContent();
        $outOfStockPosition = strpos($html, 'href="'.route('melon.show', $this->outOfStock).'"');
        $goldenPosition = strpos($html, 'href="'.route('melon.show', $this->golden).'"');

        $this->assertIsInt($outOfStockPosition);
        $this->assertIsInt($goldenPosition);
        $this->assertLessThan($goldenPosition, $outOfStockPosition);
    }

    public function test_product_detail_displays_all_requested_specifications(): void
    {
        $this->get(route('melon.show', $this->honey))
            ->assertOk()
            ->assertSee('Kembali ke Katalog')
            ->assertSee('Honey Globe')
            ->assertSee('Rp40.000')
            ->assertSee('85 kg')
            ->assertSee('Greenhouse 02')
            ->assertSee('08 Des 2026')
            ->assertSee('15,2%')
            ->assertSee('Rasa manis madu.');
    }

    private function createMelon(array $attributes): Melon
    {
        return Melon::query()->create($attributes);
    }
}
