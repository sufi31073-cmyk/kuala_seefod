<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuPhotoSeeder extends Seeder
{
    /**
     * Assign generated food photos to existing menu items.
     */
    public function run(): void
    {
        $photos = [
            'Kepiting Saus Padang'     => 'menus/kepiting_saus_padang.jpg',
            'Udang Goreng Mentega'     => 'menus/udang_goreng_mentega.jpg',
            'Cumi Goreng Tepung'       => 'menus/cumi_goreng_tepung.jpg',
            'Ikan Gurame Asam Manis'   => 'menus/ikan_gurame_asam_manis.jpg',
            'Kerang Dara Rebus'        => 'menus/kerang_dara_rebus.jpg',
            'Kepiting Soka Telur Asin' => 'menus/kepiting_soka_telur_asin.jpg',
            'Lobster Bakar Madu'       => 'menus/lobster_bakar_madu.jpg',
            'Kentang Goreng Krispi'    => 'menus/kentang_goreng_krispi.jpg',
            'Otak-Otak Bakar'          => 'menus/otak_otak_bakar.jpg',
            'Cumi Ring Krispi'         => 'menus/cumi_ring_krispi.jpg',
            'Es Kelapa Muda Batok'     => 'menus/es_kelapa_muda_batok.jpg',
            'Es Jeruk Peras'           => 'menus/es_jeruk_peras.jpg',
            'Es Teh Manis'             => 'menus/es_teh_manis.jpg',
        ];

        foreach ($photos as $name => $path) {
            $updated = Menu::where('name', $name)->update(['image' => $path]);
            $this->command->info($updated ? "✓ Updated: {$name}" : "✗ Not found: {$name}");
        }

        $this->command->info('Menu photo seeding complete.');
    }
}
