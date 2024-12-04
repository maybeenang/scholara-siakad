<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\MenuLocation;
use App\Models\MenuStatus;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // create many menu statuses

        MenuStatus::insert([
            [
                'name' => 'Aktif',
            ],
            [
                'name' => 'Tidak Aktif',
            ]
        ]);

        // create many menu locations
        MenuLocation::insert([
            [
                'name' => 'home',
            ],
            [
                'name' => 'dashboard',
            ],
        ]);

        // create many menus
        $menus = [
            [
                'label' => 'Beranda',
                'route' => 'home.index',
                'icon' => 'fas fa-home',
                'menu_status_id' => 1,
                'menu_location_id' => 1,
            ],
            [
                'label' => 'Galeri',
                'route' => 'gallery.index',
                'icon' => 'fas fa-images',
                'menu_status_id' => 1,
                'menu_location_id' => 1,
            ],
            [
                'label' => 'Kalender',
                'route' => 'calendar.index',
                'icon' => 'fas fa-calendar-alt',
                'menu_status_id' => 1,
                'menu_location_id' => 1,
            ],
            [
                'label' => 'PPDB',
                'route' => 'ppdb.index',
                'icon' => 'fas fa-school',
                'menu_status_id' => 1,
                'menu_location_id' => 1,
            ]
        ];

        Menu::insert($menus);
    }
}
