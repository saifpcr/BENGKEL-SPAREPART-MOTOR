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
                'name' => 'Oli Mesin',
                'slug' => 'oli-mesin',
                'description' => 'Berbagai jenis oli untuk mesin motor.',
            ],
            [
                'name' => 'Kampas Rem',
                'slug' => 'kampas-rem',
                'description' => 'Kampas rem depan dan belakang.',
            ],
            [
                'name' => 'Busi',
                'slug' => 'busi',
                'description' => 'Busi untuk berbagai jenis motor.',
            ],
            [
                'name' => 'Rantai Motor',
                'slug' => 'rantai-motor',
                'description' => 'Rantai dan gear motor.',
            ],
            [
                'name' => 'Aki',
                'slug' => 'aki',
                'description' => 'Aki motor berbagai merek.',
            ],
            [
                'name' => 'Ban Motor',
                'slug' => 'ban-motor',
                'description' => 'Ban luar dan ban dalam motor.',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}
