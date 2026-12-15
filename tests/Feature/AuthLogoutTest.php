<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthLogoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_storefront_header_submits_logout_with_csrf(): void
    {
        $user = User::factory()->create(['name' => 'Pembeli Melon']);

        $this->actingAs($user)
            ->get(route('katalog.index'))
            ->assertOk()
            ->assertSee('Halo,')
            ->assertSee('Pembeli Melon')
            ->assertSee('action="'.route('logout').'"', false)
            ->assertSee('name="_token"', false)
            ->assertSee('Keluar');
    }

    public function test_logout_invalidates_authenticated_session_and_redirects_to_login(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->withSession(['logout_test_value' => 'present'])
            ->post(route('logout'))
            ->assertRedirect(route('login'))
            ->assertSessionMissing('logout_test_value');

        $this->assertGuest();
    }
}
