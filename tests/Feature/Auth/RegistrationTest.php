<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_url_redirects_to_home_page_form(): void
    {
        $this->get('/register')->assertRedirect(route('home'));
    }

    public function test_new_users_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'phone' => '0700000000',
            'address' => 'Wandegeya, Kampala',
            'role' => 'admin',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
            'phone' => '0700000000',
            'address' => 'Wandegeya, Kampala',
            'role' => 'resident',
        ]);
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_only_an_existing_admin_can_create_admin_accounts(): void
    {
        $resident = User::factory()->create(['role' => 'resident']);
        $this->actingAs($resident)
            ->get(route('admin.users.create'))
            ->assertForbidden();

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)
            ->get(route('admin.users.create'))
            ->assertOk()
            ->assertSee('Create an admin account');

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'name' => 'Operations Admin',
                'email' => 'operations@example.com',
                'phone' => '0700000000',
                'password' => 'password',
                'password_confirmation' => 'password',
                'role' => 'resident',
            ])
            ->assertRedirect(route('admin.users.create'))
            ->assertSessionHas('success', 'Admin account created successfully.');

        $this->assertDatabaseHas('users', [
            'email' => 'operations@example.com',
            'role' => 'admin',
        ]);
    }
}
