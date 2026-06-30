<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Review;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            AdminSeeder::class,
            CategorySeeder::class,
            ProductSeeder::class,
            ArticleSeeder::class,
            SettingsSeeder::class,
        ]);

        // Add some product reviews
        $products = Product::all();
        $reviewers = ['Nirmal R.', 'Aarav S.', 'Sujata K.', 'Priya D.', 'Deepak B.', 'Bishnu M.'];
        $comments = [
            'Absolutely love this! It cleared up my breakouts in just two weeks.',
            'Best skincare brand in Nepal. Very premium feel and gentle on my sensitive skin.',
            'Highly recommend! My dermatologist suggested this formulation and it works wonders.',
            'Lightweight, absorbs quickly, and doesn\'t leave any greasy feeling.',
            'Excellent product. Fast delivery and clean ingredients.',
        ];

        foreach ($products as $product) {
            // Seed 2-4 reviews per product
            $numReviews = rand(2, 4);
            for ($i = 0; $i < $numReviews; $i++) {
                Review::create([
                    'product_id' => $product->id,
                    'customer_name' => $reviewers[array_rand($reviewers)],
                    'rating' => rand(4, 5), // High ratings for seeded bestsellers
                    'comment' => $comments[array_rand($comments)],
                    'is_approved' => true,
                ]);
            }
        }
    }
}
