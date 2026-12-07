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

    /** @test */
    public function reservation_page_displays_logged_in_customer_reservation_history()
    {
        $this->actingAs($this->user);

        Reservation::create([
            'user_id' => $this->user->id,
            'table_id' => $this->table->id,
            'reservation_code' => 'RESV-HIST-001',
            'reservation_date' => now()->addDays(1)->toDateString(),
            'reservation_time' => '18:30:00',
            'guest_count' => 4,
            'status' => 'confirmed',
            'notes' => 'Dekat jendela'
        ]);

        $response = $this->get('/reservation');

        $response->assertStatus(200);
        $response->assertSee('Riwayat Reservasi');
        $response->assertSee('RESV-HIST-001');
        $response->assertSee('Disetujui Admin');
    }

    /** @test */
    public function guest_can_make_reservation_and_is_redirected_to_reservation_history()
    {
        $response = $this->post('/reservation/store', [
            'table_id' => $this->table->id,
            'reservation_date' => now()->addDays(2)->toDateString(),
            'reservation_time' => '19:00',
            'guest_count' => 3,
            'guest_name' => 'Siti Aminah',
            'guest_phone' => '081299988877',
            'notes' => 'Meja tenang'
        ]);

        $reservation = Reservation::first();
        $this->assertNotNull($reservation);
        $this->assertNull($reservation->user_id);
        $this->assertEquals('Siti Aminah', $reservation->guest_name);
        $this->assertEquals('081299988877', $reservation->guest_phone);
        $this->assertEquals('pending', $reservation->status);

        $response->assertRedirect('/reservations/history');
        $this->assertContains($reservation->id, session('guest_reservation_ids', []));
    }

    /** @test */
    public function guest_can_view_their_reservation_history_from_session()
    {
        $reservation = Reservation::create([
            'user_id' => null,
            'guest_name' => 'Siti Aminah',
            'guest_phone' => '081299988877',
            'table_id' => $this->table->id,
            'reservation_code' => 'RESV-GUEST-001',
            'reservation_date' => now()->addDays(2)->toDateString(),
            'reservation_time' => '19:00:00',
            'guest_count' => 3,
            'status' => 'pending'
        ]);

        $response = $this->withSession(['guest_reservation_ids' => [$reservation->id]])
            ->get('/reservations/history');

        $response->assertStatus(200);
        $response->assertSee('Riwayat Reservasi Meja');
        $response->assertSee('RESV-GUEST-001');
        $response->assertSee('Siti Aminah');
        $response->assertSee('Menunggu Konfirmasi');
    }

    /** @test */
    public function reservation_history_only_shows_current_customer_reservations()
    {
        $otherUser = User::create([
            'name' => 'Pelanggan Lain',
            'email' => 'other@test.com',
            'phone' => '089988776655',
            'password' => bcrypt('password123'),
            'role' => 'customer'
        ]);

        Reservation::create([
            'user_id' => $this->user->id,
            'table_id' => $this->table->id,
            'reservation_code' => 'RESV-MINE-001',
            'reservation_date' => now()->addDays(2)->toDateString(),
            'reservation_time' => '19:00:00',
            'guest_count' => 2,
            'status' => 'pending'
        ]);

        Reservation::create([
            'user_id' => $otherUser->id,
            'table_id' => $this->table->id,
            'reservation_code' => 'RESV-OTHER-002',
            'reservation_date' => now()->addDays(3)->toDateString(),
            'reservation_time' => '20:00:00',
            'guest_count' => 4,
            'status' => 'confirmed'
        ]);

        $this->actingAs($this->user);

        $response = $this->get('/reservations/history');
        $response->assertStatus(200);
        $response->assertSee('RESV-MINE-001');
        $response->assertDontSee('RESV-OTHER-002');
    }

    /** @test */
    public function guest_can_cancel_own_pending_reservation_from_history()
    {
        $reservation = Reservation::create([
            'user_id' => null,
            'guest_name' => 'Siti Aminah',
            'guest_phone' => '081299988877',
            'table_id' => $this->table->id,
            'reservation_code' => 'RESV-CANCEL-001',
            'reservation_date' => now()->addDays(2)->toDateString(),
            'reservation_time' => '19:00:00',
            'guest_count' => 3,
            'status' => 'pending'
        ]);

        $response = $this->withSession(['guest_reservation_ids' => [$reservation->id]])
            ->post('/reservations/' . $reservation->id . '/cancel');

        $response->assertRedirect();
        $this->assertEquals('cancelled', $reservation->fresh()->status);
    }

    /** @test */
    public function guest_can_search_reservation_history_by_code_or_phone()
    {
        Reservation::create([
            'user_id' => null,
            'guest_name' => 'Andi Wijaya',
            'guest_phone' => '085511223344',
            'table_id' => $this->table->id,
            'reservation_code' => 'RESV-FIND-777',
            'reservation_date' => now()->addDays(2)->toDateString(),
            'reservation_time' => '18:00:00',
            'guest_count' => 2,
            'status' => 'confirmed'
        ]);

        $response = $this->get('/reservations/history?search=RESV-FIND-777');

        $response->assertStatus(200);
        $response->assertSee('RESV-FIND-777');
        $response->assertSee('Andi Wijaya');
    }

    /** @test */
    public function navbar_shows_reservation_history_link()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('/reservations/history');
        $response->assertSee('Riwayat Reservasi');
    }

    /** @test */
    public function admin_can_view_guest_reservation_in_admin_panel()
    {
        $admin = User::create([
            'name' => 'Admin Kuala',
            'email' => 'admin@test.com',
            'phone' => '081111111111',
            'password' => bcrypt('password123'),
            'role' => 'admin'
        ]);

        Reservation::create([
            'user_id' => null,
            'guest_name' => 'Siti Aminah',
            'guest_phone' => '081299988877',
            'table_id' => $this->table->id,
            'reservation_code' => 'RESV-ADM-001',
            'reservation_date' => now()->addDays(2)->toDateString(),
            'reservation_time' => '19:00:00',
            'guest_count' => 3,
            'status' => 'pending'
        ]);

        $response = $this->actingAs($admin)->get('/admin/reservations');

        $response->assertStatus(200);
        $response->assertSee('Siti Aminah');
        $response->assertSee('081299988877');
    }

    /** @test */
    public function approving_reservation_marks_table_as_occupied()
    {
        $admin = User::create([
            'name' => 'Admin Kuala',
            'email' => 'admin@test.com',
            'phone' => '081111111111',
            'password' => bcrypt('password123'),
            'role' => 'admin'
        ]);

        $reservation = Reservation::create([
            'user_id' => $this->user->id,
            'table_id' => $this->table->id,
            'reservation_code' => 'RESV-APPR-001',
            'reservation_date' => now()->addDays(2)->toDateString(),
            'reservation_time' => '19:00:00',
            'guest_count' => 2,
            'status' => 'pending'
        ]);

        $response = $this->actingAs($admin)->post('/admin/reservations/' . $reservation->id . '/status', [
            'status' => 'confirmed'
        ]);

        $response->assertRedirect();
        $this->assertEquals('confirmed', $reservation->fresh()->status);
        $this->assertEquals('occupied', $this->table->fresh()->status);
    }

    /** @test */
    public function occupied_table_cannot_be_selected_on_reservation_page_after_admin_approval()
    {
        $admin = User::create([
            'name' => 'Admin Kuala',
            'email' => 'admin@test.com',
            'phone' => '081111111111',
            'password' => bcrypt('password123'),
            'role' => 'admin'
        ]);

        $otherTable = Table::create([
            'table_number' => 'Meja 2',
            'capacity' => 4,
            'status' => 'available'
        ]);

        $reservation = Reservation::create([
            'user_id' => $this->user->id,
            'table_id' => $this->table->id,
            'reservation_code' => 'RESV-LOCK-001',
            'reservation_date' => now()->addDays(1)->toDateString(),
            'reservation_time' => '18:00:00',
            'guest_count' => 2,
            'status' => 'pending'
        ]);

        $this->actingAs($admin)->post('/admin/reservations/' . $reservation->id . '/status', [
            'status' => 'confirmed'
        ]);

        $response = $this->actingAs($this->user)->get('/reservation?' . http_build_query([
            'reservation_date' => now()->addDays(3)->toDateString(),
            'reservation_time' => '12:00',
            'guest_count' => 2,
        ]));

        $response->assertStatus(200);
        $response->assertSee('Meja 2');
        $response->assertDontSee('value="' . $this->table->id . '"', false);
    }

    /** @test */
    public function occupied_table_is_rejected_on_direct_reservation_store_request()
    {
        $this->table->update(['status' => 'occupied']);

        $response = $this->actingAs($this->user)->post('/reservation/store', [
            'table_id' => $this->table->id,
            'reservation_date' => now()->addDays(4)->toDateString(),
            'reservation_time' => '19:00',
            'guest_count' => 2
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertEquals(0, Reservation::count());
    }

    /** @test */
    public function completing_confirmed_reservation_releases_table_back_to_available()
    {
        $admin = User::create([
            'name' => 'Admin Kuala',
            'email' => 'admin@test.com',
            'phone' => '081111111111',
            'password' => bcrypt('password123'),
            'role' => 'admin'
        ]);

        $this->table->update(['status' => 'occupied']);

        $reservation = Reservation::create([
            'user_id' => $this->user->id,
            'table_id' => $this->table->id,
            'reservation_code' => 'RESV-REL-001',
            'reservation_date' => now()->addDays(1)->toDateString(),
            'reservation_time' => '19:00:00',
            'guest_count' => 2,
            'status' => 'confirmed'
        ]);

        $response = $this->actingAs($admin)->post('/admin/reservations/' . $reservation->id . '/status', [
            'status' => 'completed'
        ]);

        $response->assertRedirect();
        $this->assertEquals('completed', $reservation->fresh()->status);
        $this->assertEquals('available', $this->table->fresh()->status);
    }
}
