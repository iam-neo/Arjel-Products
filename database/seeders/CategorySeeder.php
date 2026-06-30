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
                'name' => 'Cleansers',
                'description' => 'Gentle and effective cleansers for all skin types, designed to remove impurities without stripping moisture.',
                'sort_order' => 1,
            ],
            [
                'name' => 'Serums & Treatments',
                'description' => 'Concentrated active formulations targeting specific skin concerns like acne, aging, and hyperpigmentation.',
                'sort_order' => 2,
            ],
            [
                'name' => 'Moisturizers',
                'description' => 'Hydrating creams, gels, and lotions that lock in moisture and support the skin barrier.',
                'sort_order' => 3,
            ],
            [
                'name' => 'Sun Protection',
                'description' => 'Broad-spectrum sunscreens formulated to protect Nepalese skin from UV damage without a white cast.',
                'sort_order' => 4,
            ],
            [
                'name' => 'Body Care',
                'description' => 'Nourishing lotions, oils, and washes designed to keep the skin on your body soft and hydrated.',
                'sort_order' => 5,
            ],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(
                ['slug' => \Illuminate\Support\Str::slug($cat['name'])],
                [
                    'name' => $cat['name'],
                    'description' => $cat['description'],
                    'sort_order' => $cat['sort_order'],
                    'meta_title' => $cat['name'] . ' | Dermatologist-Tested Skincare Nepal',
                    'meta_description' => 'Shop our ' . strtolower($cat['name']) . ' range. Formulated locally in Nepal for optimal skin health and targeted skin-concern treatment.',
                ]
            );
        }
    }
}
