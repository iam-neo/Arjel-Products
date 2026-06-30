<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::active()->ordered()->get();
        return view('products.index', compact('categories'));
    }

    public function category(Category $category)
    {
        if (!$category->is_active) {
            abort(404);
        }

        $categories = Category::active()->ordered()->get();
        return view('products.category', compact('category', 'categories'));
    }

    public function show(string $categorySlug, string $productSlug)
    {
        $product = Product::active()->where('slug', $productSlug)->firstOrFail();

        // SEO canonical URL matching
        $actualCategorySlug = $product->category->slug;
        if ($categorySlug !== $actualCategorySlug) {
            return redirect()->route('products.show', [
                'category' => $actualCategorySlug,
                'product' => $productSlug
            ], 301); // 301 Permanent redirect for SEO consolidation
        }

        $relatedProducts = Product::active()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        $reviews = $product->approvedReviews()->latest()->get();

        return view('products.show', compact('product', 'relatedProducts', 'reviews'));
    }
}
