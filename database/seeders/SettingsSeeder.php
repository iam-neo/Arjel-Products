<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SiteSetting;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        // 1. General Config
        SiteSetting::set('store_name', 'Arjel Products', 'general');
        SiteSetting::set('store_email', 'info@arjelproducts.com', 'general');
        SiteSetting::set('store_phone', '+977 1 4567890', 'general');
        SiteSetting::set('store_whatsapp', 'https://wa.me/9779800000000', 'general');
        SiteSetting::set('store_address', 'Baneshwor, Kathmandu, Nepal', 'general');

        // 2. Shipping Configuration
        SiteSetting::set('shipping_flat_rate', '150.00', 'shipping');
        SiteSetting::set('shipping_free_threshold', '2000.00', 'shipping');
        SiteSetting::set('shipping_cities', json_encode([
            'Kathmandu' => 100.00,
            'Lalitpur' => 100.00,
            'Bhaktapur' => 100.00,
            'Pokhara' => 150.00,
            'Butwal' => 150.00,
            'Chitwan' => 150.00,
            'Biratnagar' => 200.00,
            'Dharan' => 200.00,
            'Others' => 200.00,
        ]), 'shipping');

        // 3. Homepage Hero Banner Configuration
        SiteSetting::set('hero_title', 'Clean, Dermatologist-Tested Skincare Formulated for Nepalese Skin', 'homepage');
        SiteSetting::set('hero_subtitle', 'Target skin concerns effectively with clean, active formulations made locally in Nepal.', 'homepage');
        SiteSetting::set('hero_cta_text', 'Shop The Collection', 'homepage');
        SiteSetting::set('hero_cta_link', '/products', 'homepage');
        SiteSetting::set('hero_image', '/images/hero-banner.jpg', 'homepage');
    }
}
