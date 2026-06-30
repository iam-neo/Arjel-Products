<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $cleansers = Category::where('slug', 'cleansers')->first();
        $serums = Category::where('slug', 'serums-treatments')->first();
        $moisturizers = Category::where('slug', 'moisturizers')->first();
        $sunscreen = Category::where('slug', 'sun-protection')->first();
        $body = Category::where('slug', 'body-care')->first();

        $products = [
            // Cleansers
            [
                'name' => 'Hydrating Hyaluronic Cleanser',
                'category_id' => $cleansers->id,
                'price' => 850.00,
                'sale_price' => 799.00,
                'stock' => 50,
                'description' => 'A gentle, non-foaming gel cleanser enriched with hyaluronic acid and ceramides to remove dirt and makeup while preserving the skin\'s natural protective barrier.',
                'short_description' => 'Gentle hydrating gel cleanser with Hyaluronic Acid.',
                'how_to_use' => 'Wet face with lukewarm water. Massage cleanser into skin in a gentle, circular motion. Rinse well and pat dry.',
                'ingredients' => 'Aqua, Glycerin, Hyaluronic Acid, Ceramide NP, Ceramide AP, Ceramide EOP, Phytosphingosine, Cholesterol, Xanthan Gum, Phenoxyethanol.',
                'skin_type' => 'dry',
                'is_featured' => true,
            ],
            [
                'name' => 'Salicylic Acid Clearing Wash',
                'category_id' => $cleansers->id,
                'price' => 950.00,
                'sale_price' => null,
                'stock' => 30,
                'description' => 'A foaming cleanser containing 2% Salicylic Acid (BHA) to deep-clean pores, reduce blackheads, and prevent acne breakouts without over-drying the skin.',
                'short_description' => 'Acne-clearing foaming wash with 2% BHA.',
                'how_to_use' => 'Use twice daily. Apply to wet hands and massage onto skin. Rinse thoroughly. Avoid eye area.',
                'ingredients' => 'Aqua, Cocamidopropyl Betaine, Salicylic Acid (2%), Glycerin, Tea Tree Leaf Extract, Sodium Hydroxide, Disodium EDTA, Ethylhexylglycerin.',
                'skin_type' => 'oily',
                'is_featured' => false,
            ],
            [
                'name' => 'Gentle Oatmeal Cleanser',
                'category_id' => $cleansers->id,
                'price' => 750.00,
                'sale_price' => 699.00,
                'stock' => 15,
                'description' => 'Soothe and cleanse sensitive, irritated skin with colloidal oatmeal and aloe. Formulated to reduce redness and restore comfort.',
                'short_description' => 'Soothing cleanser for sensitive skin with Colloidal Oatmeal.',
                'how_to_use' => 'Apply to damp skin, massage gently, and rinse with cool water. Perfect for morning and evening use.',
                'ingredients' => 'Aqua, Colloidal Oatmeal, Aloe Barbadensis Leaf Juice, Glycerin, Decyl Glucoside, Carbomer, Phenoxyethanol, Citric Acid.',
                'skin_type' => 'sensitive',
                'is_featured' => false,
            ],

            // Serums & Treatments
            [
                'name' => 'Vitamin C 15% Brightening Serum',
                'category_id' => $serums->id,
                'price' => 1850.00,
                'sale_price' => 1650.00,
                'stock' => 25,
                'description' => 'A high-potency antioxidant serum with 15% Pure L-Ascorbic Acid, Ferulic Acid, and Vitamin E to brighten skin tone, fade dark spots, and protect against environmental damage.',
                'short_description' => 'Potent brightening serum with 15% L-Ascorbic Acid.',
                'how_to_use' => 'Apply 4-5 drops in the morning to a dry face and neck. Follow with a moisturizer and broad-spectrum sunscreen.',
                'ingredients' => 'L-Ascorbic Acid (15%), Tocopherol (Vitamin E), Ferulic Acid, Hyaluronic Acid, Propylene Glycol, Phenoxyethanol.',
                'skin_type' => 'all',
                'is_featured' => true,
            ],
            [
                'name' => 'Niacinamide 10% Barrier Serum',
                'category_id' => $serums->id,
                'price' => 1250.00,
                'sale_price' => null,
                'stock' => 45,
                'description' => 'Formulated with 10% Niacinamide (Vitamin B3) and 1% Zinc PCA, this serum regulates sebum production, minimizes appearance of pores, and strengthens the skin barrier.',
                'short_description' => 'Pore-refining and barrier-strengthening serum.',
                'how_to_use' => 'Apply a few drops to the entire face morning and evening before heavier creams.',
                'ingredients' => 'Aqua, Niacinamide (10%), Zinc PCA (1%), Pentylene Glycol, Xanthan Gum, Phenoxyethanol, Chlorphenesin.',
                'skin_type' => 'combination',
                'is_featured' => true,
            ],
            [
                'name' => 'Retinol 0.5% Youth Serum',
                'category_id' => $serums->id,
                'price' => 1950.00,
                'sale_price' => 1800.00,
                'stock' => 20,
                'description' => 'A lightweight serum containing encapsulated Retinol to stimulate cell turnover, reduce fine lines, wrinkles, and uneven skin texture.',
                'short_description' => 'Anti-aging nighttime serum with 0.5% Retinol.',
                'how_to_use' => 'Apply a small amount to clean, dry skin at night. Start by using 2-3 times per week, gradually increasing frequency.',
                'ingredients' => 'Aqua, Caprylic/Capric Triglyceride, Retinol (0.5%), Squalane, Tocopheryl Acetate, Polysorbate 20, Phenoxyethanol.',
                'skin_type' => 'all',
                'is_featured' => false,
            ],
            [
                'name' => 'AHA BHA Exfoliating Peel',
                'category_id' => $serums->id,
                'price' => 1400.00,
                'sale_price' => 1250.00,
                'stock' => 0, // Out of stock to test out-of-stock PDP rendering!
                'description' => 'A powerful 10-minute exfoliating wash-off treatment with 10% AHA (Glycolic & Lactic Acids) and 2% BHA (Salicylic Acid) to reveal a brighter, smoother complexion.',
                'short_description' => 'Wash-off weekly exfoliating peel.',
                'how_to_use' => 'Apply evenly to clean, dry face. Leave on for no more than 10 minutes. Rinse thoroughly with lukewarm water. Use once weekly.',
                'ingredients' => 'Glycolic Acid, Lactic Acid, Salicylic Acid, Aloe Vera Juice, Centella Asiatica Extract, Sodium Hydroxide, Phenoxyethanol.',
                'skin_type' => 'combination',
                'is_featured' => false,
            ],

            // Moisturizers
            [
                'name' => 'Ceramides Daily Moisture Cream',
                'category_id' => $moisturizers->id,
                'price' => 1100.00,
                'sale_price' => 999.00,
                'stock' => 40,
                'description' => 'A rich, nourishing daily moisturizer that repairs a damaged skin barrier and provides 24-hour hydration using a blend of 3 essential ceramides and fatty acids.',
                'short_description' => 'Barrier repair cream with 3 essential Ceramides.',
                'how_to_use' => 'Apply liberally to the face and neck as often as needed, or as directed by a dermatologist.',
                'ingredients' => 'Aqua, Ceramide NP, Ceramide AP, Ceramide EOP, Caprylic/Capric Triglyceride, Glycerin, Cetearyl Alcohol, Dimethicone.',
                'skin_type' => 'dry',
                'is_featured' => true,
            ],
            [
                'name' => 'Hyaluronic Aqua Gel',
                'category_id' => $moisturizers->id,
                'price' => 1150.00,
                'sale_price' => null,
                'stock' => 35,
                'description' => 'An ultra-light, oil-free gel moisturizer that absorbs instantly, quenching skin\'s thirst and leaving it plump, fresh, and matte.',
                'short_description' => 'Oil-free gel moisturizer for oily & combination skin.',
                'how_to_use' => 'Apply evenly to face and neck after cleansing and serum application.',
                'ingredients' => 'Aqua, Glycerin, Sodium Hyaluronate, Centella Asiatica Extract, Carbomer, Panthenol, Allantoin, Phenoxyethanol.',
                'skin_type' => 'oily',
                'is_featured' => false,
            ],
            [
                'name' => 'Centella Soothing Cream',
                'category_id' => $moisturizers->id,
                'price' => 1300.00,
                'sale_price' => 1199.00,
                'stock' => 22,
                'description' => 'A calming moisturizer packed with 70% Centella Asiatica extract to soothe sensitive, red, or inflamed skin. Great for acne-prone skin types.',
                'short_description' => 'Calming daily moisturizer for sensitive and acne-prone skin.',
                'how_to_use' => 'Massage a moderate amount into skin until fully absorbed. Can be used morning and night.',
                'ingredients' => 'Centella Asiatica Extract (70%), Aqua, Glycerin, Caprylic/Capric Triglyceride, Cetearyl Alcohol, Panthenol, Madecassoside.',
                'skin_type' => 'sensitive',
                'is_featured' => false,
            ],

            // Sun Protection
            [
                'name' => 'Ultra-Light Matte Sunscreen SPF 50+',
                'category_id' => $sunscreen->id,
                'price' => 1350.00,
                'sale_price' => 1250.00,
                'stock' => 60,
                'description' => 'A broad-spectrum chemical and physical sunscreen that leaves a lightweight, weightless matte finish. No white cast, sweat-resistant, and perfect for warm Nepal climates.',
                'short_description' => 'Broad-spectrum SPF 50+ PA+++ matte sunscreen.',
                'how_to_use' => 'Apply generously as the final step of your morning skincare routine, at least 15 minutes before sun exposure.',
                'ingredients' => 'Aqua, Zinc Oxide, Ethylhexyl Methoxycinnamate, Cyclopentasiloxane, Titanium Dioxide, Silica, Niacinamide, Adenosine.',
                'skin_type' => 'all',
                'is_featured' => true,
            ],
            [
                'name' => 'Aqua Sun Gel SPF 50+',
                'category_id' => $sunscreen->id,
                'price' => 1400.00,
                'sale_price' => null,
                'stock' => 4, // low stock trigger
                'description' => 'An organic sunscreen gel that feels like a hydrating serum. Provides high UV protection, leaving skin glowing, hydrated, and refreshed without oiliness.',
                'short_description' => 'Hydrating sun gel with SPF 50+ PA++++.',
                'how_to_use' => 'Apply liberally to face and exposed skin. Reapply every 2 hours during prolonged sun exposure.',
                'ingredients' => 'Aqua, Ethylhexyl Salicylate, Homosalate, Centella Asiatica Extract, Sodium Hyaluronate, Aloe Leaf Extract, Glycerin.',
                'skin_type' => 'dry',
                'is_featured' => false,
            ],

            // Body Care
            [
                'name' => 'Coffee Exfoliating Body Scrub',
                'category_id' => $body->id,
                'price' => 890.00,
                'sale_price' => 799.00,
                'stock' => 18,
                'description' => 'Buff away dry, flaky skin with freshly ground coffee beans and nourishing sweet almond oil. Leaves body skin incredibly soft, smooth, and firm.',
                'short_description' => 'Firming body scrub with organic coffee and almond oil.',
                'how_to_use' => 'Massage gently onto wet skin in circular motions, focusing on rough areas. Rinse thoroughly. Use 2-3 times per week.',
                'ingredients' => 'Coffea Arabica Seed Powder, Prunus Amygdalus Dulcis (Sweet Almond) Oil, Sucrose, Sodium Chloride, Tocopheryl Acetate.',
                'skin_type' => 'all',
                'is_featured' => false,
            ],
            [
                'name' => 'Ceramide Hydrating Body Lotion',
                'category_id' => $body->id,
                'price' => 990.00,
                'sale_price' => null,
                'stock' => 28,
                'description' => 'A fast-absorbing, non-greasy body lotion with ceramides and shea butter to restore dry skin and maintain daily hydration.',
                'short_description' => 'Nourishing daily body lotion for dry skin.',
                'how_to_use' => 'Apply daily all over body, preferably right after showering to lock in moisture.',
                'ingredients' => 'Aqua, Glycerin, Ceramide NP, Butyrospermum Parkii (Shea) Butter, Caprylic/Capric Triglyceride, Phenoxyethanol.',
                'skin_type' => 'dry',
                'is_featured' => false,
            ]
        ];

        foreach ($products as $p) {
            Product::firstOrCreate(
                ['slug' => \Illuminate\Support\Str::slug($p['name'])],
                [
                    'name' => $p['name'],
                    'category_id' => $p['category_id'],
                    'price' => $p['price'],
                    'sale_price' => $p['sale_price'],
                    'stock' => $p['stock'],
                    'description' => $p['description'],
                    'short_description' => $p['short_description'],
                    'how_to_use' => $p['how_to_use'],
                    'ingredients' => $p['ingredients'],
                    'skin_type' => $p['skin_type'],
                    'is_featured' => $p['is_featured'],
                    'is_active' => true,
                    'meta_title' => $p['name'] . ' | Buy Online in Nepal',
                    'meta_description' => $p['short_description'] . ' Buy original dermatologist-tested skincare from Arjel Products Nepal. Free home delivery above NPR 2000.',
                    'thumbnail' => '/images/products/' . \Illuminate\Support\Str::slug($p['name']) . '.jpg',
                    'gallery' => [
                        '/images/products/' . \Illuminate\Support\Str::slug($p['name']) . '-1.jpg',
                        '/images/products/' . \Illuminate\Support\Str::slug($p['name']) . '-2.jpg',
                    ],
                ]
            );
        }
    }
}
