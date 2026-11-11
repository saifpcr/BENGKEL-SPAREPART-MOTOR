<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'category' => 'Oli Mesin',
                'name' => 'Oli Castrol Power1 10W-40',
                'slug' => 'oli-castrol-power1-10w40',
                'sku' => 'OLI001',
                'description' => 'Oli mesin motor untuk perlindungan dan performa mesin.',
                'price' => 65000,
                'stock' => 20,
            ],
            [
                'category' => 'Kampas Rem',
                'name' => 'Kampas Rem Honda Beat',
                'slug' => 'kampas-rem-honda-beat',
                'sku' => 'REM001',
                'description' => 'Kampas rem untuk motor Honda Beat.',
                'price' => 35000,
                'stock' => 15,
            ],
            [
                'category' => 'Busi',
                'name' => 'Busi NGK CPR6EA-9',
                'slug' => 'busi-ngk-cpr6ea9',
                'sku' => 'BUS001',
                'description' => 'Busi motor untuk membantu proses pembakaran.',
                'price' => 25000,
                'stock' => 25,
            ],
            [
                'category' => 'Rantai Motor',
                'name' => 'Rantai Motor Honda Supra',
                'slug' => 'rantai-motor-honda-supra',
                'sku' => 'RAN001',
                'description' => 'Rantai penggerak untuk motor Honda Supra.',
                'price' => 85000,
                'stock' => 10,
            ],
            [
                'category' => 'Aki',
                'name' => 'Aki Motor GS Astra',
                'slug' => 'aki-motor-gs-astra',
                'sku' => 'AKI001',
                'description' => 'Aki motor untuk kebutuhan kelistrikan.',
                'price' => 180000,
                'stock' => 8,
            ],
            [
                'category' => 'Ban Motor',
                'name' => 'Ban Tubeless 80/90-14',
                'slug' => 'ban-tubeless-80-90-14',
                'sku' => 'BAN001',
                'description' => 'Ban tubeless untuk motor dengan ukuran 80/90-14.',
                'price' => 220000,
                'stock' => 12,
            ],
        ];

        foreach ($products as $item) {
            $category = Category::where('name', $item['category'])->first();

            if (!$category) {
                continue;
            }

            Product::updateOrCreate(
                ['sku' => $item['sku']],
                [
                    'category_id' => $category->id,
                    'name' => $item['name'],
                    'slug' => $item['slug'],
                    'description' => $item['description'],
                    'price' => $item['price'],
                    'stock' => $item['stock'],
                    'is_active' => true,
                ]
            );
        }
    }
}
