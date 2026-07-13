<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GaleriSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['gambar' => '/images/1715611796.jpg', 'deskripsi' => 'Tampilan Depan Kedai'],
            ['gambar' => '/images/1715612612.jpg', 'deskripsi' => 'Tampilan Dalam Kedai'],
        ];

        foreach ($items as $item) {
            DB::table('galeri')->updateOrInsert(
                ['gambar' => $item['gambar']],
                [
                    'deskripsi' => $item['deskripsi'],
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}
