<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Article;
use App\Models\Product;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            [
                'title' => 'How to Treat Hormonal Acne: A Complete Skincare Guide',
                'excerpt' => 'Struggling with painful breakouts along your jawline? Learn what causes hormonal acne and how to treat it effectively with targeted skincare ingredients.',
                'body' => 'Hormonal acne is a common concern that affects many adults, particularly women. It is typically characterized by deep, painful, cystic blemishes concentrated around the chin, jawline, and lower cheeks.

### What Causes Hormonal Acne?
Hormonal breakouts are triggered by fluctuations in hormones, specifically an increase in androgens (male hormones like testosterone). These fluctuations stimulate your sebaceous glands to produce excess sebum (oil). When this excess oil mixes with dead skin cells and bacteria, it blocks pores, leading to inflammation and acne.

### Active Ingredients to Look For
1. **Salicylic Acid (BHA):** As a oil-soluble beta hydroxy acid, salicylic acid can penetrate deep into pores to dissolve clogs and calm inflammation.
2. **Niacinamide:** Helps control sebum production, minimizes pore appearance, and reduces post-acne redness.
3. **Centella Asiatica:** Calms inflamed blemishes and speeds up skin barrier healing.

### A Simple Morning & Evening Routine
- **Cleanse:** Wash with a gentle salicylic acid cleanser.
- **Treat:** Apply a niacinamide serum to regulate oil production.
- **Moisturize:** Use a lightweight, soothing cream containing centella to calm redness.
- **Protect (AM):** Never skip oil-free SPF 50+ sunscreen to prevent acne scars from darkening.',
                'meta_title' => 'How to Treat Hormonal Acne: Skincare Routine Nepal',
                'meta_description' => 'Uncover the root causes of hormonal acne. Read our step-by-step skincare guide featuring Salicylic Acid, Niacinamide, and Centella to clear stubborn breakouts.',
                'product_slugs' => ['salicylic-acid-clearing-wash', 'niacinamide-10-barrier-serum', 'centella-soothing-cream'],
            ],
            [
                'title' => 'Why Sunscreen is Non-Negotiable in Nepal\'s Climate',
                'excerpt' => 'Think sunscreen is only for sunny days at the beach? Learn why daily SPF is essential to prevent premature aging and pigmentation in Nepal.',
                'body' => 'Nepal\'s high elevation and varied climate mean we are exposed to strong UV radiation year-round. Whether you are walking through the streets of Kathmandu, hiking in the mountains, or even sitting near a window indoors, ultraviolet (UV) rays are actively damaging your skin.

### UVA vs UVB: What is the Difference?
- **UVB Rays:** These are responsible for sunburns. They damage the outer layers of your skin and are strongest during sunny summer months.
- **UVA Rays:** These penetrate deep into the dermis, causing long-term damage, wrinkling, loss of elasticity, and hyperpigmentation. UVA rays remain constant throughout the year and can pass through glass and cloud cover.

### The Benefits of Daily Sunscreen
1. **Prevents Hyperpigmentation:** UV exposure triggers melanin production, which darkens existing acne scars and creates dark spots (melasma).
2. **Anti-Aging:** Over 80% of visible skin aging (wrinkles, fine lines) is caused by sun damage.
3. **Reduces Skin Cancer Risk:** Regular sunscreen use significantly reduces your risk of developing skin cancers.

### How to Choose a Sunscreen in Nepal
Look for a broad-spectrum sunscreen with at least SPF 50 and PA+++ rating. If you have oily or combination skin, opt for an ultra-lightweight, matte-finish fluid sunscreen to avoid a greasy feel and white cast.',
                'meta_title' => 'Why Daily Sunscreen is Essential in Nepal | SPF Guide',
                'meta_description' => 'Understand why daily sunscreen protection is vital in Nepal. Learn about UVA/UVB rays and how SPF prevents wrinkles, fine lines, and stubborn hyperpigmentation.',
                'product_slugs' => ['ultra-light-matte-sunscreen-spf-50', 'aqua-sun-gel-spf-50'],
            ],
            [
                'title' => 'The Ultimate Skincare Routine for Dry Skin in Kathmandu',
                'excerpt' => 'Kathmandu\'s dry winter air and dust can leave your skin feeling tight and flaky. Restore your glow with this hydration-focused routine.',
                'body' => 'Dry skin occurs when the skin barrier is compromised, allowing moisture to escape easily (Trans-Epidermal Water Loss). In dry and dusty environments, this problem is amplified, leading to flaking, irritation, tightness, and a dull complexion.

### How to Restore Moisture
To tackle dry skin, you need a combination of **humectants** (which draw water into the skin) and **emollients/occlusives** (which seal that water in).

### The Dry Skin Skincare Routine
1. **Cleanse Gently:** Use a hydrating, non-foaming cream cleanser containing hyaluronic acid to clean skin without stripping oils.
2. **Hydrate Deeply:** While skin is damp, apply a hydrating serum or toner.
3. **Moisturize & Lock In:** Apply a rich, nourishing cream formulated with essential ceramides to repair the skin barrier.
4. **Nourish (PM):** Add a few drops of a pure facial oil like Squalane or Rosehip oil over your moisturizer at night to lock everything in.

### Skincare Habits to Avoid
- Avoid hot water when washing your face; use lukewarm water instead.
- Do not skip moisturizer immediately after washing. Apply it within 60 seconds to lock in moisture.',
                'meta_title' => 'Best Skincare Routine for Dry Skin in Kathmandu',
                'meta_description' => 'Restore flaky, dry skin. Discover the best hydrating cleanser, hyaluronic serum, and ceramide barrier repair moisturizers for Nepalese dry skin.',
                'product_slugs' => ['hydrating-hyaluronic-cleanser', 'ceramides-daily-moisture-cream', 'aqua-sun-gel-spf-50'],
            ],
            [
                'title' => 'How to Use Retinol: A Beginner\'s Guide to Youthful Skin',
                'excerpt' => 'Retinol is the gold standard for anti-aging, but it can cause irritation if used incorrectly. Learn how to incorporate retinol safely into your night routine.',
                'body' => 'Retinol, a derivative of Vitamin A, is widely celebrated as the most effective anti-aging ingredient. It works by accelerating skin cell turnover, boosting collagen production, and unclogging pores. The result? Smoother, firmer, and clearer skin.

### The "Retinoid Ugly Stage"
When first starting retinol, you may experience "purging" (an increase in breakouts), dryness, flaking, or redness. This is completely normal and is a sign of accelerated cell turnover. However, you can minimize these side effects by following a proper application method.

### How to Use Retinol for Beginners
1. **Start Slow:** Use a low-concentration retinol (e.g., 0.5%) twice a week at night.
2. **Apply to Dry Skin:** Wash your face and wait 10-15 minutes until it is completely dry. Applying retinol to damp skin increases absorption, which can lead to irritation.
3. **Use the Pea-Sized Rule:** A pea-sized amount is all you need for your entire face.
4. **The Sandwich Method:** If your skin is sensitive, apply a thin layer of moisturizer first, let it dry, apply your retinol, and follow with another layer of moisturizer.
5. **Always Wear Sunscreen:** Retinol makes your skin more sensitive to the sun. SPF 50+ is mandatory the next morning.',
                'meta_title' => 'How to Use Retinol for Beginners: Safe Skincare Guide',
                'meta_description' => 'Learn how to start using retinol without irritation. Discover the pea-sized rule, sandwich method, and why sunscreen is essential with retinol.',
                'product_slugs' => ['retinol-05-youth-serum', 'ceramides-daily-moisture-cream', 'ultra-light-matte-sunscreen-spf-50'],
            ],
            [
                'title' => '5 Benefits of Niacinamide for Oily, Acne-Prone Skin',
                'excerpt' => 'Niacinamide is one of the most versatile skincare ingredients. Discover how it regulates oil, reduces redness, and smooths skin texture.',
                'body' => 'Niacinamide (Vitamin B3) is a water-soluble vitamin that offers a wide range of benefits for all skin types, but it is particularly beneficial for oily and acne-prone skin. Unlike harsh acne treatments, Niacinamide is gentle and supports overall skin health.

### 1. Regulates Sebum (Oil) Production
Excess oil is a primary cause of acne breakouts. Niacinamide helps normalize sebum excretion, leading to less shine and fewer clogged pores.

### 2. Minimizes the Appearance of Pores
When pores are clogged with sebum and dirt, they stretch and appear larger. By regulating oil production and keeping pores clear, Niacinamide visibly refines and reduces pore size.

### 3. Fades Post-Acne Scars (Hyperpigmentation)
Niacinamide prevents the transfer of pigment (melanin) to skin cells, helping to fade dark spots and red acne marks.

### 4. Strengthens the Skin Barrier
It stimulates the production of ceramides, which are essential lipids that hold the skin barrier together, locking in moisture and keeping irritants out.

### 5. Reduces Inflammation and Redness
Its anti-inflammatory properties soothe irritated skin, making it an excellent choice for treating inflammatory acne, redness, and sensitivity.',
                'meta_title' => 'Benefits of Niacinamide for Oily & Acne-Prone Skin',
                'meta_description' => 'Discover the 5 key benefits of Niacinamide. Learn how 10% Niacinamide regulates sebum, minimizes large pores, and fades stubborn dark spots.',
                'product_slugs' => ['niacinamide-10-barrier-serum', 'salicylic-acid-clearing-wash', 'hyaluronic-aqua-gel'],
            ],
            [
                'title' => 'How to Brighten Dull Skin and Fade Dark Spots Safely',
                'excerpt' => 'hyperpigmentation and dullness are common skin issues. Read about the best vitamins and active ingredients to restore a healthy, radiant glow.',
                'body' => 'Dull skin and hyperpigmentation (dark spots) are caused by factors like UV exposure, pollution, aging, and post-inflammatory pigmentation from acne. To restore radiance, you need ingredients that accelerate cell turnover, inhibit melanin production, and protect against future damage.

### Key Brightening Ingredients
1. **Vitamin C:** A powerful antioxidant that inhibits tyrosinase (the enzyme responsible for producing melanin), thereby fading dark spots and brightening overall skin tone.
2. **Salicylic Acid (BHA):** Exfoliates dead surface skin cells to immediately reveal fresher, brighter skin.
3. **Niacinamide:** Prevents dark pigment from reaching the surface of your skin.

### Step-by-Step Daily Routine
- **Step 1 (Cleanse):** Cleanse with a gentle wash to prep the skin.
- **Step 2 (Treat):** Apply Vitamin C serum in the morning to brighten and protect.
- **Step 3 (Moisturize):** Hydrate with a light gel or cream moisturizer.
- **Step 4 (Protect):** Apply SPF 50+ sunscreen. Melanin is triggered by UV rays, so failing to wear sunscreen makes brightening treatments useless!',
                'meta_title' => 'How to Brighten Dull Skin & Fade Pigmentation',
                'meta_description' => 'Learn how to safely fade dark spots and brighten dull skin in Nepal using Vitamin C, Niacinamide, and proper sun protection.',
                'product_slugs' => ['vitamin-c-15-brightening-serum', 'niacinamide-10-barrier-serum', 'ultra-light-matte-sunscreen-spf-50'],
            ],
        ];

        foreach ($articles as $art) {
            $article = Article::firstOrCreate(
                ['slug' => \Illuminate\Support\Str::slug($art['title'])],
                [
                    'title' => $art['title'],
                    'excerpt' => $art['excerpt'],
                    'body' => $art['body'],
                    'meta_title' => $art['meta_title'],
                    'meta_description' => $art['meta_description'],
                    'featured_image' => '/images/blog/' . \Illuminate\Support\Str::slug($art['title']) . '.jpg',
                    'is_published' => true,
                    'published_at' => now()->subDays(rand(1, 10)),
                ]
            );

            // Connect products to this article
            $products = Product::whereIn('slug', $art['product_slugs'])->get();
            $article->products()->sync($products->pluck('id')->toArray());
        }
    }
}
