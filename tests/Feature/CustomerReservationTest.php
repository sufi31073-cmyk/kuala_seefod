<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Table;
use App\Models\User;
use App\Models\Reservation;

class CustomerReservationTest extends TestCase
{
    use RefreshDatabase;

    private $table;
    private $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->table = Table::create([
            'table_number' => 'Meja 1',
            'capacity' => 4,
            'status' => 'available'
        ]);

        $this->user = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@test.com',
            'phone' => '081234567890',
            'password' => bcrypt('password123'),
            'role' => 'customer'
        ]);
    }

    /** @test */
    public function page_reservasi_renders_correctly()
    {
        $this->actingAs($this->user);

        $response = $this->get('/reservation');

        $response->assertStatus(200);
        $response->assertSee('Reservasi Meja Restoran');
    }

    /** @test */
    public function customer_can_make_reservation()
    {
        $this->actingAs($this->user);

        $response = $this->post('/reservation/store', [
            'table_id' => $this->table->id,
            'reservation_date' => now()->addDays(2)->toDateString(),
            'reservation_time' => '19:00',
            'guest_count' => 3
        ]);

        $reservation = Reservation::first();
        $this->assertNotNull($reservation);
        $this->assertEquals($this->user->id, $reservation->user_id);
        $this->assertEquals('pending', $reservation->status);

        $response->assertRedirect('/customer/reservations');
    }

    /** @test */
    public function customer_can_view_reservation_status()
    {
        $this->actingAs($this->user);

        $reservation = Reservation::create([
            'user_id' => $this->user->id,
            'table_id' => $this->table->id,
            'reservation_code' => 'RESV-TEST-999',
            'reservation_date' => now()->addDays(2)->toDateString(),
            'reservation_time' => '19:00:00',
            'guest_count' => 3,
            'status' => 'pending'
        ]);

        $response = $this->get('/customer/reservations');

        $response->assertStatus(200);
        $response->assertSee('RESV-TEST-999');
        $response->assertSee('Menunggu Konfirmasi');
    }
}
