<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    private $admin;
    private $customer;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Manager Kuala',
            'email' => 'admin@kuala.com',
            'phone' => '081234567890',
            'password' => bcrypt('password123'),
            'role' => 'admin'
        ]);

        $this->customer = User::create([
            'name' => 'Customer Kuala',
            'email' => 'customer@kuala.com',
            'phone' => '081234567891',
            'password' => bcrypt('password123'),
            'role' => 'customer'
        ]);
    }

    /** @test */
    public function guests_are_redirected_to_login()
    {
        $response = $this->get('/admin/dashboard');

        $response->assertRedirect('/login');
    }

    /** @test */
    public function admin_login_page_renders_correctly()
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('Login ke Kuala Seafood');
    }

    /** @test */
    public function users_can_login_with_valid_credentials()
    {
        $response = $this->post('/login', [
            'email' => 'admin@kuala.com',
            'password' => 'password123'
        ]);

        $this->assertAuthenticatedAs($this->admin);
        $response->assertRedirect('/admin/dashboard');
    }

    /** @test */
    public function users_cannot_login_with_invalid_credentials()
    {
        $response = $this->post('/login', [
            'email' => 'admin@kuala.com',
            'password' => 'wrongpassword'
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('email');
    }

    /** @test */
    public function role_middleware_prevents_unauthorized_access()
    {
        $this->actingAs($this->customer);

        $response = $this->get('/admin/dashboard');

        $response->assertStatus(403);
    }

    /** @test */
    public function role_middleware_allows_authorized_access()
    {
        $this->actingAs($this->admin);

        $response = $this->get('/admin/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Ringkasan performa restoran');
    }
}
