<?php

namespace Tests\Feature;

use App\Models\Melon;
use Database\Seeders\MelonSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_empty_cart_is_redirected_back_to_cart(): void
    {
        $this->get(route('checkout.show'))
            ->assertRedirect(route('cart.index'))
            ->assertSessionHas('status', 'Keranjang masih kosong. Tambahkan produk sebelum checkout.');
    }

    public function test_checkout_form_displays_cart_summary_and_shipping_options(): void
    {
        $this->seed(MelonSeeder::class);
        $melon = Melon::query()->where('nama', 'Melon Golden Aroma')->firstOrFail();

        $this->withSession(['cart' => [$melon->id => 5]])
            ->get(route('checkout.show'))
            ->assertOk()
            ->assertSee('Data Penerima')
            ->assertSee('Nomor WhatsApp')
            ->assertSee('Metode Pengiriman')
            ->assertSee('Catatan Pesanan')
            ->assertSee('Ringkasan Pesanan')
            ->assertSee('5 kg')
            ->assertSee('Rp185.000')
            ->assertSee('Rp15.000')
            ->assertSee('Rp200.000')
            ->assertDontSee('Belum bisa lanjut ke WhatsApp')
            ->assertSee(route('checkout.store'), false);
    }

    public function test_invalid_checkout_shows_banner_and_field_errors(): void
    {
        $this->seed(MelonSeeder::class);
        $melon = Melon::query()->where('nama', 'Melon Golden Aroma')->firstOrFail();

        $this->from(route('checkout.show'))
            ->withSession(['cart' => [$melon->id => 2]])
            ->post(route('checkout.store'), [])
            ->assertRedirect(route('checkout.show'))
            ->assertSessionHasErrors(['name', 'whatsapp', 'address', 'village', 'city', 'shipping_method']);

        $this->get(route('checkout.show'))
            ->assertOk()
            ->assertSee('Belum bisa lanjut ke WhatsApp')
            ->assertSee('aria-invalid="true"', false)
            ->assertSee('checkout-name-error', false);
    }

    public function test_valid_checkout_builds_whatsapp_order_details_and_link(): void
    {
        $this->seed(MelonSeeder::class);
        $melon = Melon::query()->where('nama', 'Melon Golden Aroma')->firstOrFail();
        config(['services.whatsapp.admin_number' => '+62 812-3456-7890']);

        $this->withSession(['cart' => [$melon->id => 5]])
            ->post(route('checkout.store'), [
                'name' => 'Tri Wahyudi',
                'whatsapp' => '081234567890',
                'address' => 'Jalan Melon No. 5',
                'village' => 'Kebocoran, Kedungbanteng',
                'city' => 'Banyumas',
                'shipping_method' => 'delivery',
                'notes' => 'Mohon hubungi sebelum dikirim.',
            ])
            ->assertOk()
            ->assertViewIs('checkout.whatsapp')
            ->assertSee('Lanjutkan Pesanan ke WhatsApp')
            ->assertSee('Tri Wahyudi')
            ->assertSee('Kirim ke Alamat')
            ->assertSee('Lewat WhatsApp')
            ->assertSee('Menunggu Konfirmasi WhatsApp')
            ->assertSee('Rp200.000')
            ->assertSee('Chat Admin via WhatsApp')
            ->assertSee('https://wa.me/6281234567890?text=', false)
            ->assertViewHas('whatsappUrl', function (string $url): bool {
                $parts = parse_url($url);
                parse_str($parts['query'] ?? '', $query);

                return ($parts['scheme'] ?? null) === 'https'
                    && ($parts['host'] ?? null) === 'wa.me'
                    && ($parts['path'] ?? null) === '/6281234567890'
                    && str_contains($query['text'] ?? '', 'Penerima: Tri Wahyudi')
                    && str_contains($query['text'] ?? '', 'Total Bayar: Rp200.000');
            })
            ->assertSee('Mohon hubungi sebelum dikirim.');
    }

    public function test_pickup_checkout_has_no_delivery_fee(): void
    {
        $this->seed(MelonSeeder::class);
        $melon = Melon::query()->where('nama', 'Melon Honey Globe')->firstOrFail();
        config(['services.whatsapp.admin_number' => '6281234567890']);

        $this->withSession(['cart' => [$melon->id => 2]])
            ->post(route('checkout.store'), [
                'name' => 'Tri Wahyudi',
                'whatsapp' => '081234567890',
                'address' => 'Jalan Melon No. 5',
                'village' => 'Kebocoran',
                'city' => 'Banyumas',
                'shipping_method' => 'pickup',
            ])
            ->assertOk()
            ->assertSee('Ambil di Greenhouse')
            ->assertSee('Rp80.000');
    }

    public function test_checkout_rejects_cart_quantities_that_exceed_current_stock(): void
    {
        $this->seed(MelonSeeder::class);
        $melon = Melon::query()->where('nama', 'Melon Golden Aroma')->firstOrFail();

        $this->from(route('checkout.show'))
            ->withSession(['cart' => [$melon->id => $melon->stok_kg + 1]])
            ->post(route('checkout.store'), [])
            ->assertRedirect(route('checkout.show'))
            ->assertSessionHasErrors('stock');
    }

    public function test_whatsapp_button_is_disabled_until_admin_number_is_configured(): void
    {
        $this->seed(MelonSeeder::class);
        $melon = Melon::query()->where('nama', 'Melon Golden Aroma')->firstOrFail();
        config(['services.whatsapp.admin_number' => '']);

        $this->withSession(['cart' => [$melon->id => 1]])
            ->post(route('checkout.store'), [
                'name' => 'Tri Wahyudi',
                'whatsapp' => '081234567890',
                'address' => 'Jalan Melon No. 5',
                'village' => 'Kebocoran',
                'city' => 'Banyumas',
                'shipping_method' => 'pickup',
            ])
            ->assertOk()
            ->assertSee('Chat Admin via WhatsApp')
            ->assertSee('disabled', false)
            ->assertSee('WHATSAPP_ADMIN_NUMBER');
    }
}
