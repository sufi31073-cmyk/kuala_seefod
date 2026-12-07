<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Category;
use App\Models\Menu;
use App\Models\Table;
use App\Models\QrCode;
use App\Models\User;
use App\Models\Order;

class CustomerMenuTest extends TestCase
{
    use RefreshDatabase;

    private $table;
    private $qrCode;
    private $category;
    private $menu;
    private $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->table = Table::create([
            'table_number' => 'Meja 1',
            'capacity' => 4,
            'status' => 'available'
        ]);

        $this->qrCode = QrCode::create([
            'table_id' => $this->table->id,
            'token' => 'token-meja-01-abc',
            'status' => 'active'
        ]);

        $this->category = Category::create([
            'name' => 'Makanan Utama',
            'status' => 'active'
        ]);

        $this->menu = Menu::create([
            'category_id' => $this->category->id,
            'name' => 'Nasi Goreng Seafood',
            'price' => 35000.00,
            'description' => 'Nasi goreng dengan udang dan cumi.',
            'status' => 'active'
        ]);

        $this->user = User::create([
            'name' => 'Customer Test',
            'email' => 'customer@test.com',
            'phone' => '081234567890',
            'password' => bcrypt('password123'),
            'role' => 'customer'
        ]);
    }

    /** @test */
    public function scanning_qr_code_sets_table_session()
    {
        $response = $this->get('/menu/table/' . $this->qrCode->token);

        $response->assertRedirect('/menu');
        $response = $this->followingRedirects()->get('/menu/table/' . $this->qrCode->token);
        
        $response->assertSessionHas('table_id', $this->table->id);
        $response->assertSee('Meja 1');
        $response->assertSee('Nasi Goreng Seafood');
    }

    /** @test */
    public function page_menu_lists_menus_by_category()
    {
        $response = $this->get('/menu');

        $response->assertStatus(200);
        $response->assertSee('Makanan Utama');
        $response->assertSee('Nasi Goreng Seafood');
    }

    /** @test */
    public function can_add_item_to_cart_via_session()
    {
        $this->actingAs($this->user);

        // Set session table_id
        $this->withSession(['table_id' => $this->table->id]);

        $response = $this->post('/cart/add', [
            'menu_id' => $this->menu->id,
            'quantity' => 2
        ]);

        $response->assertRedirect('/menu');
        
        // Assert that session has the cart
        $cart = session('cart', []);
        $this->assertArrayHasKey($this->menu->id, $cart);
        $this->assertEquals(2, $cart[$this->menu->id]['quantity']);
    }

    /** @test */
    public function can_checkout_and_create_order()
    {
        $this->actingAs($this->user);

        $this->withSession([
            'table_id' => $this->table->id,
            'cart' => [
                $this->menu->id => [
                    'menu_id' => $this->menu->id,
                    'name' => $this->menu->name,
                    'price' => $this->menu->price,
                    'quantity' => 2,
                    'subtotal' => 70000.00
                ]
            ]
        ]);

        $response = $this->post('/checkout/store', [
            'notes' => 'Tanpa kecap'
        ]);

        $order = Order::first();
        $this->assertNotNull($order);
        $this->assertEquals($this->user->id, $order->user_id);
        $this->assertEquals($this->table->id, $order->table_id);
        $this->assertEquals(70000.00, $order->subtotal);
        $this->assertCount(1, $order->orderItems);

        $response->assertRedirect('/customer/orders/' . $order->id);
    }

    /** @test */
    public function can_view_order_status()
    {
        $this->actingAs($this->user);

        $order = Order::create([
            'user_id' => $this->user->id,
            'table_id' => $this->table->id,
            'order_number' => 'ORD-TEST-002',
            'subtotal' => 70000.00,
            'tax' => 7000.00,
            'service_charge' => 3500.00,
            'total' => 80500.00,
            'order_status' => 'processing',
            'payment_status' => 'unpaid',
            'ordered_at' => now()
        ]);

        $response = $this->get('/customer/orders/' . $order->id);

        $response->assertStatus(200);
        $response->assertSee('Diproses');
    }

    /** @test */
    public function paid_qr_order_stays_pending_and_does_not_immediately_become_processing()
    {
        $order = Order::create([
            'user_id' => $this->user->id,
            'table_id' => $this->table->id,
            'order_number' => 'ORD-QR-PAID-001',
            'subtotal' => 70000.00,
            'tax' => 7000.00,
            'service_charge' => 3500.00,
            'total' => 80500.00,
            'order_status' => 'pending',
            'payment_status' => 'unpaid',
            'ordered_at' => now()
        ]);

        $midtransService = app(\App\Services\MidtransService::class);
        $midtransService->syncOrderStatus($order, (object) [
            'transaction_status' => 'settlement',
            'payment_type' => 'qris',
            'transaction_id' => 'MID-TEST-001',
        ]);

        $freshOrder = $order->fresh();
        $this->assertEquals('paid', $freshOrder->payment_status);
        $this->assertEquals('pending', $freshOrder->order_status);
        $this->assertNotEquals('processing', $freshOrder->order_status);
    }

    /** @test */
    public function order_track_does_not_say_cooking_when_paid_order_is_still_pending()
    {
        $this->actingAs($this->user);

        $order = Order::create([
            'user_id' => $this->user->id,
            'table_id' => $this->table->id,
            'order_number' => 'ORD-QR-TRACK-001',
            'subtotal' => 70000.00,
            'tax' => 7000.00,
            'service_charge' => 3500.00,
            'total' => 80500.00,
            'order_status' => 'pending',
            'payment_status' => 'paid',
            'ordered_at' => now()
        ]);

        $response = $this->get('/customer/orders/' . $order->id);

        $response->assertStatus(200);
        $response->assertSee('Pembayaran Berhasil');
        $response->assertDontSee('sedang memasak');
    }

    /** @test */
    public function paid_pending_order_is_moved_to_processing_only_by_kitchen()
    {
        $kitchen = User::create([
            'name' => 'Chef Kuala',
            'email' => 'dapur@kuala.com',
            'phone' => '081200001111',
            'password' => bcrypt('password123'),
            'role' => 'dapur'
        ]);

        $order = Order::create([
            'user_id' => $this->user->id,
            'table_id' => $this->table->id,
            'order_number' => 'ORD-KITCHEN-001',
            'subtotal' => 70000.00,
            'tax' => 7000.00,
            'service_charge' => 3500.00,
            'total' => 80500.00,
            'order_status' => 'pending',
            'payment_status' => 'paid',
            'ordered_at' => now()
        ]);

        $dashboard = $this->actingAs($kitchen)->get('/dapur/dashboard');
        $dashboard->assertStatus(200);
        $dashboard->assertSee('ORD-KITCHEN-001');
        $dashboard->assertSee('Terima & Konfirmasi', false);

        $this->actingAs($kitchen)->post('/dapur/orders/' . $order->id . '/status', [
            'order_status' => 'confirmed',
        ])->assertRedirect('/dapur/dashboard');
        $this->assertEquals('confirmed', $order->fresh()->order_status);

        $this->actingAs($kitchen)->post('/dapur/orders/' . $order->id . '/status', [
            'order_status' => 'processing',
        ])->assertRedirect('/dapur/dashboard');
        $this->assertEquals('processing', $order->fresh()->order_status);
    }
}
