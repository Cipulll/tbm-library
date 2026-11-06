<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LogoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_logout_ends_the_authenticated_session_and_redirects_to_the_landing_page(): void
    {
        $role = Role::create([
            'nama' => 'Administrator',
            'slug' => 'admin',
        ]);
        $admin = User::create([
            'nama' => 'Administrator',
            'username' => 'admin',
            'password' => 'password',
            'role_id' => $role->id,
        ]);

        $this->actingAs($admin)
            ->post(route('logout'))
            ->assertRedirect(route('home'))
            ->assertSessionHas('success', 'Anda telah berhasil logout.');

        $this->assertGuest();
    }
}
