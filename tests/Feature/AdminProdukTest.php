<?php

namespace Tests\Feature;

use App\Models\Melon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminProdukTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_product_pages_load_bootstrap_without_inline_javascript(): void
    {
        $melon = Melon::query()->create($this->productData([
            'gambar' => 'melon-golden-aroma.png',
        ]));

        $this->get(route('admin.produk.index'))
            ->assertOk()
            ->assertSee('Greenhouse 01')
            ->assertSee('07 Des 2026')
            ->assertSee('Rp39.000')
            ->assertSee(route('admin.produk.index', ['confirm_delete' => $melon->id]), false)
            ->assertDontSee('role="dialog"', false)
            ->assertSee('https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js', false)
            ->assertDontSee('onclick=', false);

        $this->get(route('admin.produk.create'))
            ->assertOk()
            ->assertSee('name="tingkat_manis"', false)
            ->assertSee('name="gambar"', false)
            ->assertSee('https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js', false)
            ->assertDontSee('onclick=', false);

        $this->get(route('admin.products.create'))
            ->assertOk()
            ->assertSee('Tambah Produk &amp; Jadwal Panen', false);

        $this->get(route('admin.products.edit', $melon))
            ->assertOk()
            ->assertSee(route('admin.produk.destroy', $melon), false)
            ->assertSee('name="_method" value="DELETE"', false)
            ->assertSee('Jadwal Mendatang')
            ->assertDontSee('value="Habis"', false)
            ->assertSee('https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js', false)
            ->assertDontSee('onclick=', false);
    }

    public function test_product_delete_confirmation_is_rendered_from_query_and_submits_server_side(): void
    {
        $melon = Melon::query()->create($this->productData([
            'gambar' => 'melon-golden-aroma.png',
        ]));

        $this->get(route('admin.produk.index', ['confirm_delete' => $melon->id]))
            ->assertOk()
            ->assertSee('role="dialog"', false)
            ->assertSee('Hapus Data Ini?')
            ->assertSee('Data yang dipilih akan dihapus permanen dan tidak dapat dikembalikan.')
            ->assertSee(route('admin.produk.destroy', $melon), false)
            ->assertSee('name="_method" value="DELETE"', false)
            ->assertSee(route('admin.produk.index'), false)
            ->assertSee('https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js', false)
            ->assertDontSee('onclick=', false);
    }

    public function test_admin_can_create_update_and_delete_a_product(): void
    {
        $newProduct = $this->productData([
            'nama' => 'Melon Admin Baru',
            'tingkat_manis' => '14,5° Brix',
            'estimasi_berat' => '1,4 – 1,8 kg',
        ]);
        unset($newProduct['jenis']);

        $this->post(route('admin.produk.store'), $newProduct)
            ->assertRedirect(route('admin.produk.index'));

        $melon = Melon::query()->where('nama', 'Melon Admin Baru')->firstOrFail();
        $this->assertSame('images/melon-golden-aroma.jpg', $melon->gambar);
        $this->assertSame(39000, $melon->harga_per_kg);
        $this->assertSame(39000, $melon->harga);
        $this->assertSame('Admin Baru', $melon->jenis);
        $this->assertSame('14,5° Brix', $melon->tingkat_manis);
        $this->assertSame('1,4 – 1,8 kg', $melon->estimasi_berat);

        $this->put(route('admin.produk.update', $melon), $this->productData([
            'nama' => 'Melon Admin Diperbarui',
            'harga_per_kg' => 41000,
        ]))->assertRedirect(route('admin.produk.index'));

        $melon->refresh();
        $this->assertSame('Melon Admin Diperbarui', $melon->nama);
        $this->assertSame(41000, $melon->harga_per_kg);
        $this->assertSame(41000, $melon->harga);

        $this->delete(route('admin.produk.destroy', $melon))
            ->assertRedirect(route('admin.produk.index'));

        $this->assertDatabaseMissing('melons', ['id' => $melon->id]);
    }

    public function test_admin_product_validation_rejects_negative_stock(): void
    {
        $this->from(route('admin.produk.create'))
            ->post(route('admin.produk.store'), $this->productData([
                'stok_kg' => -1,
            ]))
            ->assertSessionHasErrors('stok_kg');
    }

    public function test_habis_is_rejected_as_a_harvest_status(): void
    {
        $this->from(route('admin.produk.create'))
            ->post(route('admin.produk.store'), $this->productData([
                'status' => 'Habis',
            ]))
            ->assertSessionHasErrors('status');
    }

    private function productData(array $overrides = []): array
    {
        return array_merge([
            'nama' => 'Melon Admin',
            'jenis' => 'Golden Aroma',
            'greenhouse' => 'Greenhouse 01',
            'jadwal_panen' => '2026-12-07',
            'harga_per_kg' => 39000,
            'harga' => 39000,
            'stok_kg' => 25,
            'status' => 'Panen Aktif',
            'tingkat_manis' => '14.5',
            'brix' => 14.5,
            'estimasi_berat' => '1.5',
            'kualitas' => 'Premium',
            'deskripsi' => 'Melon segar dari greenhouse.',
        ], $overrides);
    }
}
