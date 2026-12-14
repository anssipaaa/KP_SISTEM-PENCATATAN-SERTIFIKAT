<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_profile_page(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this
            ->actingAs($admin)
            ->get('/profile');

        $response->assertOk();
    }

    public function test_super_admin_can_view_profile_page(): void
    {
        $superAdmin = User::factory()->create(['role' => 'super_admin']);

        $response = $this
            ->actingAs($superAdmin)
            ->get('/profile');

        $response->assertOk();
    }

    public function test_regular_user_cannot_access_profile_page(): void
    {
        $user = User::factory()->create(['role' => 'mahasiswa']);

        $response = $this
            ->actingAs($user)
            ->get('/profile');

        $response->assertRedirect('/dashboard');
    }

    public function test_profile_information_can_be_updated_by_admin(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this
            ->actingAs($admin)
            ->patch('/profile', [
                'name' => 'Admin Updated',
                'email' => 'admin_updated@example.com',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $admin->refresh();

        $this->assertSame('Admin Updated', $admin->name);
        $this->assertSame('admin_updated@example.com', $admin->email);
        $this->assertNull($admin->email_verified_at);
    }

    public function test_regular_user_cannot_update_profile(): void
    {
        $user = User::factory()->create(['role' => 'mahasiswa']);

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Hacker Name',
                'email' => 'hacker@example.com',
            ]);

        $response->assertRedirect('/dashboard');
    }

    public function test_admin_can_delete_their_account(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this
            ->actingAs($admin)
            ->delete('/profile', [
                'password' => 'password',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/');

        $this->assertGuest();
        $this->assertNull($admin->fresh());
    }
}
