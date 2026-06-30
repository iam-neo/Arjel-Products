<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Article;
use App\Models\SiteSetting;
use Illuminate\Http\Response;

class PageController extends Controller
{
    public function home()
    {
        $featuredProducts = Product::active()->featured()->take(4)->get();
        $categories = Category::active()->ordered()->get();
        $latestArticles = Article::published()->recent()->take(3)->get();

        // Get homepage settings
        $heroTitle = SiteSetting::get('hero_title', 'Clean, Dermatologist-Tested Skincare Formulated for Nepalese Skin');
        $heroSubtitle = SiteSetting::get('hero_subtitle', 'Target skin concerns effectively with clean, active formulations made locally in Nepal.');
        $heroCtaText = SiteSetting::get('hero_cta_text', 'Shop The Collection');
        $heroCtaLink = SiteSetting::get('hero_cta_link', '/products');
        $heroImage = SiteSetting::get('hero_image', '/images/hero-banner.jpg');

        return view('pages.home', compact(
            'featuredProducts',
            'categories',
            'latestArticles',
            'heroTitle',
            'heroSubtitle',
            'heroCtaText',
            'heroCtaLink',
            'heroImage'
        ));
    }

    public function about()
    {
        return view('pages.about');
    }

    public function contact()
    {
        $phone = SiteSetting::get('store_phone', '+977 1 4567890');
        $email = SiteSetting::get('store_email', 'info@arjelproducts.com');
        $address = SiteSetting::get('store_address', 'Baneshwor, Kathmandu, Nepal');
        $whatsapp = SiteSetting::get('store_whatsapp', 'https://wa.me/9779800000000');

        return view('pages.contact', compact('phone', 'email', 'address', 'whatsapp'));
    }

    public function shippingPolicy()
    {
        $flatRate = SiteSetting::get('shipping_flat_rate', '150.00');
        $freeThreshold = SiteSetting::get('shipping_free_threshold', '2000.00');
        return view('pages.shipping-policy', compact('flatRate', 'freeThreshold'));
    }

    public function privacyPolicy()
    {
        return view('pages.privacy-policy');
    }

    public function terms()
    {
        return view('pages.terms');
    }

    public function robots()
    {
        $content = "User-agent: *\n";
        $content .= "Allow: /\n";
        $content .= "Disallow: /cart\n";
        $content .= "Disallow: /checkout\n";
        $content .= "Disallow: /admin\n\n";
        $content .= "Sitemap: " . url('/sitemap.xml') . "\n";

        return response($content, 200)
            ->header('Content-Type', 'text/plain');
    }

    public function sitemap()
    {
        $sitemapContent = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $sitemapContent .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        // Static Pages
        $staticUrls = [
            '/', '/products', '/learn', '/about', '/contact', '/shipping-policy', '/privacy-policy', '/terms'
        ];
        foreach ($staticUrls as $url) {
            $sitemapContent .= '  <url>' . "\n";
            $sitemapContent .= '    <loc>' . url($url) . '</loc>' . "\n";
            $sitemapContent .= '    <changefreq>daily</changefreq>' . "\n";
            $sitemapContent .= '    <priority>' . ($url === '/' ? '1.0' : '0.8') . '</priority>' . "\n";
            $sitemapContent .= '  </url>' . "\n";
        }

        // Categories
        $categories = Category::active()->get();
        foreach ($categories as $category) {
            $sitemapContent .= '  <url>' . "\n";
            $sitemapContent .= '    <loc>' . route('products.category', $category->slug) . '</loc>' . "\n";
            $sitemapContent .= '    <changefreq>weekly</changefreq>' . "\n";
            $sitemapContent .= '    <priority>0.7</priority>' . "\n";
            $sitemapContent .= '  </url>' . "\n";
        }

        // Products
        $products = Product::active()->get();
        foreach ($products as $product) {
            $sitemapContent .= '  <url>' . "\n";
            $sitemapContent .= '    <loc>' . route('products.show', [$product->category->slug, $product->slug]) . '</loc>' . "\n";
            $sitemapContent .= '    <changefreq>weekly</changefreq>' . "\n";
            $sitemapContent .= '    <priority>0.9</priority>' . "\n";
            $sitemapContent .= '  </url>' . "\n";
        }

        // Articles
        $articles = Article::published()->get();
        foreach ($articles as $article) {
            $sitemapContent .= '  <url>' . "\n";
            $sitemapContent .= '    <loc>' . route('articles.show', $article->slug) . '</loc>' . "\n";
            $sitemapContent .= '    <changefreq>monthly</changefreq>' . "\n";
            $sitemapContent .= '    <priority>0.6</priority>' . "\n";
            $sitemapContent .= '  </url>' . "\n";
        }

        $sitemapContent .= '</urlset>';

        return response($sitemapContent, 200)
            ->header('Content-Type', 'application/xml');
    }
}
