<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Kain',
                'description' => 'Sisa kain, kain perca, dan bahan tekstil.'
            ],
            [
                'name' => 'Kayu',
                'description' => 'Potongan kayu dan material olahan kayu.'
            ],
            [
                'name' => 'Plastik',
                'description' => 'Botol plastik, kemasan, dan material plastik.'
            ],
            [
                'name' => 'Kardus',
                'description' => 'Kardus bekas dan kertas kemasan.'
            ],
            [
                'name' => 'Logam',
                'description' => 'Sisa besi, aluminium, dan material logam.'
            ],
            [
                'name' => 'Kaca',
                'description' => 'Botol kaca, toples, dan material kaca.'
            ],
            [
                'name' => 'Kertas',
                'description' => 'Kertas bekas dan bahan kerajinan kertas.'
            ],
            [
                'name' => 'Lainnya',
                'description' => 'Material lain yang masih bisa dimanfaatkan.'
            ],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['name' => $category['name']],
                ['description' => $category['description']]
            );
        }
    }
}
