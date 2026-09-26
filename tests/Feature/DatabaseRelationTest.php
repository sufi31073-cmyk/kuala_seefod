<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Category;
use App\Models\Menu;
use App\Models\Table;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Reservation;

class DatabaseRelationTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_has_correct_categories_and_menus_relationship()
    {
        $category = Category::create([
            'name' => 'Seafood',
            'status' => 'active'
        ]);

        $menu = Menu::create([
            'category_id' => $category->id,
            'name' => 'Kepiting Saus Padang',
            'price' => 120000.00,
            'description' => 'Kepiting segar dengan saus padang pedas manis.',
            'image' => 'kepiting.jpg',
            'status' => 'active'
        ]);

        $this->assertEquals('Seafood', $menu->category->name);
        $this->assertTrue($category->menus->contains($menu));
    }

    /** @test */
    public function it_has_correct_tables_relationship()
    {
        $table = Table::create([
            'table_number' => 'Meja 1',
            'capacity' => 4,
            'status' => 'available'
        ]);

        $this->assertEquals('Meja 1', $table->table_number);
    }

    /** @test */
    public function it_has_correct_orders_and_items_relationship()
    {
        $category = Category::create(['name' => 'Makanan', 'status' => 'active']);
        $menu = Menu::create([
            'category_id' => $category->id,
            'name' => 'Nasi Goreng',
            'price' => 25000.00,
            'status' => 'active'
        ]);

        $table = Table::create([
            'table_number' => 'Meja 2',
            'capacity' => 2,
            'status' => 'available'
        ]);

        $user = User::create([
            'name' => 'Customer Test',
            'email' => 'customer@test.com',
            'phone' => '081234567890',
            'password' => bcrypt('password123'),
            'role' => 'customer'
        ]);

        $order = Order::create([
            'user_id' => $user->id,
            'table_id' => $table->id,
            'order_number' => 'ORD-TEST-001',
            'subtotal' => 50000.00,
            'tax' => 5000.00,
            'service_charge' => 2500.00,
            'total' => 57500.00,
            'order_status' => 'pending',
            'payment_status' => 'unpaid',
            'ordered_at' => now(),
        ]);

        $item = OrderItem::create([
            'order_id' => $order->id,
            'menu_id' => $menu->id,
            'quantity' => 2,
            'price' => 25000.00,
            'subtotal' => 50000.00
        ]);

        $this->assertEquals('ORD-TEST-001', $order->order_number);
        $this->assertEquals($table->id, $order->table->id);
        $this->assertTrue($order->orderItems->contains($item));
        $this->assertEquals('Nasi Goreng', $item->menu->name);
    }

    /** @test */
    public function it_has_correct_reservations_relationship()
    {
        $table = Table::create([
            'table_number' => 'Meja 3',
            'capacity' => 6,
            'status' => 'available'
        ]);

        $user = User::create([
            'name' => 'Customer Test',
            'email' => 'customer@test.com',
            'phone' => '081234567890',
            'password' => bcrypt('password123'),
            'role' => 'customer'
        ]);

        $reservation = Reservation::create([
            'user_id' => $user->id,
            'table_id' => $table->id,
            'reservation_code' => 'RESV-TEST-001',
            'reservation_date' => now()->toDateString(),
            'reservation_time' => '19:00:00',
            'guest_count' => 5,
            'status' => 'pending'
        ]);

        $this->assertEquals('RESV-TEST-001', $reservation->reservation_code);
        $this->assertEquals($table->id, $reservation->table->id);
    }

    /** @test */
    public function it_has_users_with_custom_fields()
    {
        $user = User::create([
            'name' => 'Admin Kuala',
            'email' => 'admin@kuala.com',
            'phone' => '081234567890',
            'password' => bcrypt('password123'),
            'role' => 'admin'
        ]);

        $this->assertEquals('admin@kuala.com', $user->email);
        $this->assertEquals('admin', $user->role);
    }
}
