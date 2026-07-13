<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            [
                'jenis' => 'Makanan',
                'nama' => 'Nasi Goreng',
                'harga' => 18000,
                'gambar' => 'menu_images/1714727905_nasi_goreng_kedai_mdp.jpg',
            ],
            [
                'jenis' => 'Makanan',
                'nama' => 'Nasi Ayam',
                'harga' => 17000,
                'gambar' => 'menu_images/1714908948_nasi_ayam.jpg',
            ],
            [
                'jenis' => 'Makanan',
                'nama' => 'Mie Goreng',
                'harga' => 15000,
                'gambar' => 'menu_images/1714908971_mie_goreng.jpg',
            ],
            [
                'jenis' => 'Makanan',
                'nama' => 'Nasi Goreng Magelangan',
                'harga' => 20000,
                'gambar' => 'menu_images/1714908917_magelangan.jpg',
            ],
            [
                'jenis' => 'Minuman',
                'nama' => 'Jeruk Peras',
                'harga' => 7000,
                'gambar' => 'menu_images/1714909025_jeruk.jpg',
            ],
            [
                'jenis' => 'Minuman',
                'nama' => 'Susu',
                'harga' => 8000,
                'gambar' => 'menu_images/1714909067_susu.jpg',
            ],
            [
                'jenis' => 'Minuman',
                'nama' => 'Teh Hangat',
                'harga' => 5000,
                'gambar' => 'menu_images/1715667187_teh.jpg',
            ],
        ];

        foreach ($menus as $menu) {
            DB::table('menus')->updateOrInsert(
                ['nama' => $menu['nama']],
                [
                    'jenis' => $menu['jenis'],
                    'harga' => $menu['harga'],
                    'gambar' => $menu['gambar'],
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}
