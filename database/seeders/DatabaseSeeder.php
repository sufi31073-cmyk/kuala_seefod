<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Menu;
use App\Models\Table;
use App\Models\QrCode;
use App\Models\Reservation;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        User::truncate();
        Category::truncate();
        Menu::truncate();
        Table::truncate();
        QrCode::truncate();
        Reservation::truncate();
        Order::truncate();
        OrderItem::truncate();
        Payment::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 1. Seed Demo Accounts
        $admin = User::create([
            'name' => 'Administrator Resto',
            'email' => 'admin@kualaseafood.com',
            'phone' => '081234567890',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $kasir = User::create([
            'name' => 'Staf Kasir Kuala',
            'email' => 'kasir@kualaseafood.com',
            'phone' => '081234567891',
            'password' => Hash::make('password'),
            'role' => 'kasir',
        ]);

        $dapur = User::create([
            'name' => 'Chef Dapur Kuala',
            'email' => 'dapur@kualaseafood.com',
            'phone' => '081234567892',
            'password' => Hash::make('password'),
            'role' => 'dapur',
        ]);

        // 2. Seed 4 Categories
        $cat1 = Category::create(['name' => 'Makanan Utama', 'description' => 'Menu hidangan seafood utama yang segar dan lezat', 'status' => 'active']);
        $cat2 = Category::create(['name' => 'Makanan Ringan', 'description' => 'Camilan renyah pelengkap obrolan santai Anda', 'status' => 'active']);
        $cat3 = Category::create(['name' => 'Minuman', 'description' => 'Minuman dingin segar pelepas dahaga', 'status' => 'active']);
        $cat4 = Category::create(['name' => 'Paket Hemat', 'description' => 'Paket lengkap makan beramai-ramai lebih hemat', 'status' => 'active']);

        // 3. Seed 15+ Menus
        // Category 1: Makanan Utama (7 menus)
        $m1 = Menu::create(['category_id' => $cat1->id, 'name' => 'Kepiting Saus Padang', 'description' => 'Kepiting bakau segar dimasak dengan saus padang pedas manis yang kental dan gurih.', 'price' => 125000.00, 'status' => 'active', 'image' => 'menus/kepiting_saus_padang.jpg']);
        $m2 = Menu::create(['category_id' => $cat1->id, 'name' => 'Udang Goreng Mentega', 'description' => 'Udang windu renyah ditumis dengan saus mentega harum dan bawang bombay.', 'price' => 85000.00, 'status' => 'active', 'image' => 'menus/udang_goreng_mentega.jpg']);
        $m3 = Menu::create(['category_id' => $cat1->id, 'name' => 'Cumi Goreng Tepung', 'description' => 'Cumi-cumi segar digoreng krispi dengan balutan tepung bumbu khas Kuala Seafood.', 'price' => 65000.00, 'status' => 'active', 'image' => 'menus/cumi_goreng_tepung.jpg']);
        $m4 = Menu::create(['category_id' => $cat1->id, 'name' => 'Ikan Gurame Asam Manis', 'description' => 'Ikan gurame digoreng garing lalu disiram saus asam manis nanas yang segar.', 'price' => 95000.00, 'status' => 'active', 'image' => 'menus/ikan_gurame_asam_manis.jpg']);
        $m5 = Menu::create(['category_id' => $cat1->id, 'name' => 'Kerang Dara Rebus', 'description' => 'Kerang dara segar direbus dengan rempah serai, disajikan dengan saus cocol nanas pedas.', 'price' => 45000.00, 'status' => 'active', 'image' => 'menus/kerang_dara_rebus.jpg']);
        $m6 = Menu::create(['category_id' => $cat1->id, 'name' => 'Kepiting Soka Telur Asin', 'description' => 'Kepiting cangkang lunak yang digoreng krispi dibalur saus krim telur asin gurih.', 'price' => 110000.00, 'status' => 'active', 'image' => 'menus/kepiting_soka_telur_asin.jpg']);
        $m7 = Menu::create(['category_id' => $cat1->id, 'name' => 'Lobster Bakar Madu', 'description' => 'Lobster laut segar dibakar dengan olesan madu murni dan bumbu rempah pilihan.', 'price' => 180000.00, 'status' => 'active', 'image' => 'menus/lobster_bakar_madu.jpg']);

        // Category 2: Makanan Ringan (3 menus)
        $m8 = Menu::create(['category_id' => $cat2->id, 'name' => 'Kentang Goreng Krispi', 'description' => 'Kentang goreng renyah gurih disajikan dengan saus sambal.', 'price' => 25000.00, 'status' => 'active', 'image' => 'menus/kentang_goreng_krispi.jpg']);
        $m9 = Menu::create(['category_id' => $cat2->id, 'name' => 'Otak-Otak Bakar', 'description' => 'Otak-otak ikan tenggiri dibakar daun pisang, disajikan dengan saus kacang pedas.', 'price' => 30000.00, 'status' => 'active', 'image' => 'menus/otak_otak_bakar.jpg']);
        $m10 = Menu::create(['category_id' => $cat2->id, 'name' => 'Cumi Ring Krispi', 'description' => 'Cincin cumi berbalut tepung roti krispi dengan saus tartar gurih.', 'price' => 35000.00, 'status' => 'active', 'image' => 'menus/cumi_ring_krispi.jpg']);

        // Category 3: Minuman (3 menus)
        $m11 = Menu::create(['category_id' => $cat3->id, 'name' => 'Es Kelapa Muda Batok', 'description' => 'Air dan daging kelapa muda segar disajikan langsung di dalam kelapa utuh.', 'price' => 22000.00, 'status' => 'active', 'image' => 'menus/es_kelapa_muda_batok.jpg']);
        $m12 = Menu::create(['category_id' => $cat3->id, 'name' => 'Es Jeruk Peras', 'description' => 'Perasan jeruk manis asli disajikan dingin segar.', 'price' => 15000.00, 'status' => 'active', 'image' => 'menus/es_jeruk_peras.jpg']);
        $m13 = Menu::create(['category_id' => $cat3->id, 'name' => 'Es Teh Manis', 'description' => 'Teh wangi melati diseduh dengan gula asli dan es batu.', 'price' => 6000.00, 'status' => 'active', 'image' => 'menus/es_teh_manis.jpg']);

        // Category 4: Paket Hemat (2 menus)
        $m14 = Menu::create(['category_id' => $cat4->id, 'name' => 'Paket Berdua Hemat', 'description' => '1 Porsi Udang Mentega, 1 Porsi Cumi Goreng, 2 Nasi Putih, dan 2 Es Teh Manis.', 'price' => 140000.00, 'status' => 'active']);
        $m15 = Menu::create(['category_id' => $cat4->id, 'name' => 'Paket Kepiting Heboh', 'description' => '1 Porsi Kepiting Saus Padang, 1 Porsi Cah Kangkung, 2 Nasi Putih, dan 2 Es Jeruk.', 'price' => 165000.00, 'status' => 'active']);

        // 4. Seed 10 Tables & Generate QrCodes
        for ($i = 1; $i <= 10; $i++) {
            $tableNum = 'Meja ' . sprintf('%02d', $i);
            $capacity = ($i % 3 === 0) ? 6 : (($i % 2 === 0) ? 4 : 2);
            $location = ($i <= 5) ? 'Lantai 1 Utama' : (($i <= 8) ? 'Lantai 2 Outdoor' : 'Ruang VIP');
            
            $table = Table::create([
                'table_number' => $tableNum,
                'capacity' => $capacity,
                'location' => $location,
                'status' => 'available',
            ]);

            // Create QR Code token for the table
            QrCode::create([
                'table_id' => $table->id,
                'token' => 'token-meja-' . sprintf('%02d', $i) . '-' . bin2hex(random_bytes(4)),
                'status' => 'active',
            ]);
        }

        // 5. Seed sample Reservations
        // Confirmed reservation
        $t1 = Table::first();
        Reservation::create([
            'user_id' => $admin->id,
            'table_id' => $t1->id,
            'reservation_code' => 'RESV-' . now()->format('Ymd') . '-001',
            'reservation_date' => now()->addDays(1)->toDateString(),
            'reservation_time' => '19:00:00',
            'guest_count' => 2,
            'status' => 'confirmed',
            'notes' => 'Acara makan malam anniversary pernikahan, tolong siapkan lilin.',
        ]);

        // Pending reservation
        $t2 = Table::skip(1)->first();
        Reservation::create([
            'user_id' => $kasir->id,
            'table_id' => $t2->id,
            'reservation_code' => 'RESV-' . now()->format('Ymd') . '-002',
            'reservation_date' => now()->addDays(3)->toDateString(),
            'reservation_time' => '12:00:00',
            'guest_count' => 4,
            'status' => 'pending',
            'notes' => 'Makan siang keluarga besar.',
        ]);

        // 6. Seed sample Orders & Items & Payments
        // Completed Paid transaction (yesterday)
        $t3 = Table::skip(2)->first();
        $order1 = Order::create([
            'user_id' => $dapur->id,
            'table_id' => $t3->id,
            'order_number' => 'ORD-' . now()->subDay()->format('Ymd') . '-DUM1',
            'subtotal' => 205000.00,
            'tax' => 20500.00,
            'service_charge' => 10250.00,
            'total' => 235750.00,
            'order_status' => 'completed',
            'payment_status' => 'paid',
            'ordered_at' => now()->subDay(),
        ]);

        OrderItem::create([
            'order_id' => $order1->id,
            'menu_id' => $m1->id, // Kepiting Saus Padang
            'quantity' => 1,
            'price' => 125000.00,
            'subtotal' => 125000.00,
        ]);

        OrderItem::create([
            'order_id' => $order1->id,
            'menu_id' => $m2->id, // Udang Mentega
            'quantity' => 1,
            'price' => 85000.00,
            'subtotal' => 85000.00,
        ]);

        Payment::create([
            'order_id' => $order1->id,
            'payment_code' => 'PAY-' . now()->subDay()->format('Ymd') . '-001',
            'payment_method' => 'cash',
            'amount' => 235750.00,
            'paid_at' => now()->subDay(),
            'status' => 'paid',
        ]);

        // Active unpaid transaction (today)
        $t4 = Table::skip(3)->first();
        $t4->update(['status' => 'occupied']);
        
        $order2 = Order::create([
            'user_id' => $admin->id,
            'table_id' => $t4->id,
            'order_number' => 'ORD-' . now()->format('Ymd') . '-DUM2',
            'subtotal' => 140000.00,
            'tax' => 14000.00,
            'service_charge' => 7000.00,
            'total' => 161000.00,
            'order_status' => 'processing',
            'payment_status' => 'unpaid',
            'ordered_at' => now(),
        ]);

        OrderItem::create([
            'order_id' => $order2->id,
            'menu_id' => $m14->id, // Paket Berdua
            'quantity' => 1,
            'price' => 140000.00,
            'subtotal' => 140000.00,
        ]);
    }
}
