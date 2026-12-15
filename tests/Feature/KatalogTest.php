<?php

namespace Tests\Feature;

use App\Models\Melon;
use App\Models\MelonComment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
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
            'detail_badge_label' => 'Panen Hari Ini',
            'tingkat_manis' => '14,5° Brix',
            'estimasi_berat' => '1,4 – 1,8 kg',
            'kualitas' => 'Grade A',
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
            'tingkat_manis' => '15,2° Brix',
            'estimasi_berat' => '1,6 – 2 kg',
            'kualitas' => 'Grade A',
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

    public function test_catalog_filters_on_the_server_and_loads_bootstrap_without_inline_javascript(): void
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
            ->assertSee(route('produk.show', 'honey-globe'), false)
            ->assertDontSee(route('produk.show', 'golden-aroma'), false)
            ->assertSee('https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js', false)
            ->assertDontSee('<dialog', false);
    }

    public function test_storefront_price_queries_use_the_harga_column_only(): void
    {
        Schema::table('melons', function ($table) {
            $table->dropColumn('harga_per_kg');
        });

        $melon = $this->createMelon([
            'nama' => 'Melon Harga Kolom',
            'jenis' => 'Golden Aroma',
            'harga' => 37000,
            'stok_kg' => 25,
            'greenhouse' => 'Greenhouse 01',
            'jadwal_panen' => '2026-12-07',
            'brix' => 14.5,
            'deskripsi' => 'Melon segar dari greenhouse.',
            'gambar' => 'melon-golden-aroma.png',
        ]);

        $this->get(route('katalog.index', ['harga' => 'under-38', 'sort' => 'price-low']))
            ->assertOk()
            ->assertSee('Melon Harga Kolom')
            ->assertSee('Rp37.000');

        $this->get(route('produk.show', 'golden-aroma'))
            ->assertOk()
            ->assertSee('Rp37.000');

        $this->get(route('melon.show', $melon))
            ->assertOk()
            ->assertSee('Rp37.000');

        $this->withSession(['cart' => [$melon->id => 2]])
            ->get(route('cart.index'))
            ->assertOk()
            ->assertSee(sprintf('MG-%04d', $melon->id))
            ->assertSee('2 kg')
            ->assertSee('Rp37.000')
            ->assertSee('Rp74.000');
    }

    public function test_price_sort_and_unchecked_stock_filter_are_applied_on_the_server(): void
    {
        $response = $this->get(route('katalog.index', [
            'sort' => 'price-low',
            'harga' => 'under-38',
            'stok_tersedia' => '0',
        ]));

        $response->assertOk()
            ->assertSee(route('produk.show', 'golden-aroma'), false)
            ->assertSee('Melon Golden Habis');

        $html = $response->getContent();
        $outOfStockPosition = strpos($html, 'Rp35.000');
        $goldenPosition = strpos($html, 'Rp37.000');

        $this->assertIsInt($outOfStockPosition);
        $this->assertIsInt($goldenPosition);
        $this->assertLessThan($goldenPosition, $outOfStockPosition);
    }

    public function test_seeded_catalog_and_detail_use_separate_images_and_descriptions(): void
    {
        $this->seed(\Database\Seeders\MelonSeeder::class);

        $this->get(route('katalog.index'))
            ->assertOk()
            ->assertSee('Panen Aktif')
            ->assertSee('Daging berwarna oranye keemasan yang renyah serta aroma harum kuat. • Stok: 117 kg')
            ->assertSee('Kulit gading mulus dengan rasa manis madu yang tinggi. • Stok: 85 kg')
            ->assertSee('Panen Aktif')
            ->assertSee('Stok Siap')
            ->assertSee('src="'.asset('images/melon-golden-aroma.png').'"', false)
            ->assertSee('src="'.asset('images/melon-honey-globe.png').'"', false)
            ->assertDontSee('images/melon-golden-detail.jpeg');

        $this->get(route('produk.show', 'golden-aroma'))
            ->assertOk()
            ->assertSee('src="'.asset('images/melon-golden-detail.jpeg').'"', false)
            ->assertSee('Melon unggulan hasil budidaya hidroponik Greenhouse 01 BUMDes Berseri Desa Kebocoran.');
    }

    public function test_product_detail_displays_all_requested_specifications(): void
    {
        $this->seed(\Database\Seeders\MelonSeeder::class);
        $this->seed(\Database\Seeders\MelonCommentSeeder::class);

        $this->get(route('produk.show', 'honey-globe'))
            ->assertOk()
            ->assertSee('Katalog Melon')
            ->assertSee('Panen Hari Ini • Greenhouse 02')
            ->assertSee('Jenis Honey Globe')
            ->assertSee('Melon Honey Globe')
            ->assertSee('Rp40.000')
            ->assertSee('85 kg')
            ->assertSee('14,5° Brix')
            ->assertSee('1,4 – 1,8 kg')
            ->assertSee('Grade A')
            ->assertSee('Komentar (4)')
            ->assertSee('Naufal Azfa Rais Pandia')
            ->assertSee('10 Des 2026')
            ->assertSee('Melon unggulan hasil budidaya hidroponik Greenhouse 02 BUMDes Berseri Desa Kebocoran.')
            ->assertSee('src="'.asset('images/melon-honey-globe-detail.jpeg').'"', false)
            ->assertSee('https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js', false)
            ->assertDontSee('onclick=', false)
            ->assertDontSee('onchange=', false);

        $this->get(route('produk.show', ['slug' => 'honey-globe', 'qty' => 3]))
            ->assertOk()
            ->assertSee('Rp120.000');
    }

    public function test_product_detail_renders_seeded_specs_comments_and_quantity_subtotal(): void
    {
        $this->seed(\Database\Seeders\MelonCommentSeeder::class);

        $this->get(route('produk.show', ['slug' => 'golden-aroma', 'qty' => 3]))
            ->assertOk()
            ->assertSee('Melon Golden Aroma')
            ->assertSee('Panen Hari Ini • Greenhouse 01')
            ->assertSee('14,5° Brix')
            ->assertSee('1,4 – 1,8 kg')
            ->assertSee('Grade A')
            ->assertSee('117 kg')
            ->assertSee('Rp111.000')
            ->assertSee('Komentar (4)')
            ->assertSee('Naufal Azfa Rais Pandia')
            ->assertSee('10 Des 2026')
            ->assertSee('Katalog Melon')
            ->assertSee('Keranjang')
            ->assertSee('https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js', false)
            ->assertDontSee('onclick=', false)
            ->assertDontSee('onchange=', false);
    }

    public function test_product_can_be_added_to_session_cart_and_badge_is_updated(): void
    {
        $this->post(route('cart.store'), [
            'melon_id' => $this->golden->id,
            'quantity' => 3,
        ])->assertRedirect(route('produk.show', 'golden-aroma'));

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee('Keranjang, 3 produk', false)
            ->assertSee('3 kg')
            ->assertSee('Rp37.000')
            ->assertSee('Rp111.000')
            ->assertSee('https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js', false);
    }

    public function test_cart_quantity_can_be_updated_and_totals_are_recalculated(): void
    {
        $this->withSession(['cart' => [$this->golden->id => 3]])
            ->patch(route('cart.update', $this->golden), ['quantity' => 5])
            ->assertRedirect(route('cart.index'))
            ->assertSessionHas('cart', [$this->golden->id => 5]);

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee('5 kg')
            ->assertSee('Rp185.000')
            ->assertSee('MG-0001');
    }

    public function test_cart_quantity_update_rejects_quantities_above_stock(): void
    {
        $this->from(route('cart.index'))
            ->withSession(['cart' => [$this->golden->id => 3]])
            ->patch(route('cart.update', $this->golden), ['quantity' => $this->golden->stok_kg + 1])
            ->assertRedirect(route('cart.index'))
            ->assertSessionHasErrors('quantity')
            ->assertSessionHas('cart', [$this->golden->id => 3]);
    }

    public function test_customer_can_remove_a_cart_item(): void
    {
        $this->withSession(['cart' => [
            $this->golden->id => 3,
            $this->honey->id => 2,
        ]])
            ->delete(route('cart.destroy', $this->golden))
            ->assertRedirect(route('cart.index'))
            ->assertSessionHas('cart', [$this->honey->id => 2]);

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertDontSee('SKU: MG-0001')
            ->assertSee('Melon Honey Globe')
            ->assertSee('SKU: MG-0002')
            ->assertSee('2 kg')
            ->assertSee('Rp80.000');
    }

    public function test_honey_globe_can_be_added_to_the_session_cart(): void
    {
        $this->seed(\Database\Seeders\MelonSeeder::class);

        $honey = Melon::query()->where('nama', 'Melon Honey Globe')->firstOrFail();

        $this->post(route('cart.store'), [
            'melon_id' => $honey->id,
            'quantity' => 3,
        ])->assertRedirect(route('produk.show', 'honey-globe'));

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee('Keranjang, 3 produk', false)
            ->assertSee('3 kg')
            ->assertSee('Rp40.000')
            ->assertSee('Rp120.000');
    }

    public function test_customer_can_post_a_comment_and_see_it_rendered(): void
    {
        $body = 'Melonnya segar dan rasanya pas.';

        $this->post(route('produk.comments.store', 'golden-aroma'), ['body' => $body])
            ->assertRedirect(route('produk.show', 'golden-aroma').'#comments');

        $this->get(route('produk.show', 'golden-aroma'))
            ->assertOk()
            ->assertSee('Komentar (1)')
            ->assertSee('Tri Wahyudi')
            ->assertSee($body);

        $this->assertDatabaseHas('melon_comments', [
            'melon_id' => $this->golden->id,
            'author_name' => 'Tri Wahyudi',
            'body' => $body,
        ]);
    }

    public function test_customer_can_post_a_honey_globe_comment(): void
    {
        $this->seed(\Database\Seeders\MelonSeeder::class);
        $this->seed(\Database\Seeders\MelonCommentSeeder::class);

        $body = 'Melon Honey Globe sangat segar.';
        $honey = Melon::query()->where('nama', 'Melon Honey Globe')->firstOrFail();

        $this->post(route('produk.comments.store', 'honey-globe'), ['body' => $body])
            ->assertRedirect(route('produk.show', 'honey-globe').'#comments');

        $this->get(route('produk.show', 'honey-globe'))
            ->assertOk()
            ->assertSee('Komentar (5)')
            ->assertSee($body);

        $this->assertDatabaseHas('melon_comments', [
            'melon_id' => $honey->id,
            'author_name' => 'Tri Wahyudi',
            'body' => $body,
        ]);
    }

    private function createMelon(array $attributes): Melon
    {
        return Melon::query()->create($attributes);
    }
}
