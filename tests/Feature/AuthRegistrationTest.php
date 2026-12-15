<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_page_uses_standalone_auth_styles_and_expected_content(): void
    {
        $this->get(route('register'))
            ->assertOk()
            ->assertSee('css/auth.css')
            ->assertDontSee('@vite')
            ->assertSee('Panen segar langsung dari Greenhouse BUMDes Berseri')
            ->assertSee('BUMDes Berseri')
            ->assertSee('Buat Akun Baru')
            ->assertSee('Daftar untuk memesan hasil panen melon segar langsung dari greenhouse.')
            ->assertSee('Konfirmasi Kata Sandi')
            ->assertSee('Daftar Akun')
            ->assertSee(route('login'), false)
            ->assertSee(route('katalog.index'), false);
    }

    public function test_register_validation_errors_are_rendered_on_the_matching_fields(): void
    {
        $this->from(route('register'))
            ->post(route('register.process'), [
                'name' => 'Pembeli Melon',
                'email' => 'pembeli@example.com',
                'password' => 'password-satu',
                'password_confirmation' => 'password-dua',
            ])
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors('password');

        $this->get(route('register'))
            ->assertOk()
            ->assertSee('Periksa kembali data pendaftaran Anda.')
            ->assertSee('aria-invalid="true"', false)
            ->assertSee('password-error', false)
            ->assertSee('password-confirmation-error', false);
    }
}
