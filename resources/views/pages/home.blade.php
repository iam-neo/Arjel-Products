@extends('layouts.app')

@section('title', $heroTitle . ' — Arjel Products')

@section('content')
{{-- Hero Section --}}
<section class="hero">
    <div class="container">
        <div class="hero__content">
            <span class="hero__label">✨ Dermatologist-Tested Skincare</span>
            <h1 class="hero__title">
                Clean, <em>Effective</em> Skincare Formulated for Nepalese Skin
            </h1>
            <p class="hero__text">
                {{ $heroSubtitle }}
            </p>
            <div class="hero__actions">
                <a href="{{ $heroCtaLink }}" class="btn btn--primary btn--lg">{{ $heroCtaText }}</a>
                <a href="{{ route('articles.index') }}" class="btn btn--secondary btn--lg">Learn More</a>
            </div>
        </div>
    </div>
</section>

{{-- Trust Strip --}}
<section class="section" style="padding: var(--space-10) 0;">
    <div class="container">
        <div class="trust-strip">
            <div class="trust-item">
                <div class="trust-item__icon">🧪</div>
                <span class="trust-item__label">Derma Tested</span>
                <span class="trust-item__desc">Clinically validated</span>
            </div>
            <div class="trust-item">
                <div class="trust-item__icon">🌿</div>
                <span class="trust-item__label">Clean Formulas</span>
                <span class="trust-item__desc">No harmful chemicals</span>
            </div>
            <div class="trust-item">
                <div class="trust-item__icon">🇳🇵</div>
                <span class="trust-item__label">Made in Nepal</span>
                <span class="trust-item__desc">Local formulation</span>
            </div>
            <div class="trust-item">
                <div class="trust-item__icon">🚚</div>
                <span class="trust-item__label">Free Shipping</span>
                <span class="trust-item__desc">Orders over NPR 2,000</span>
            </div>
        </div>
    </div>
</section>

{{-- Featured Products --}}
@if($featuredProducts->count())
<section class="section section--alt">
    <div class="container">
        <div class="section-title">
            <h2>Featured Products</h2>
            <p>Our most loved formulations, curated for real results.</p>
        </div>
        <div class="product-grid">
            @foreach($featuredProducts as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
        <div class="text-center mt-8">
            <a href="{{ route('products.index') }}" class="btn btn--secondary">View All Products</a>
        </div>
    </div>
</section>
@endif

{{-- Categories --}}
@if($categories->count())
<section class="section">
    <div class="container">
        <div class="section-title">
            <h2>Shop by Category</h2>
            <p>Find the perfect products for your skincare routine.</p>
        </div>
        <div class="category-grid">
            @php
                $categoryIcons = ['🧴', '✨', '☀️', '🌙', '💧', '🌸', '💆', '🧖'];
            @endphp
            @foreach($categories as $index => $category)
            <a href="{{ route('products.category', $category->slug) }}" class="category-card">
                <div class="category-card__icon">{{ $categoryIcons[$index % count($categoryIcons)] }}</div>
                <h3 class="category-card__name">{{ $category->name }}</h3>
                <p class="category-card__count">{{ $category->products_count ?? $category->products()->count() }} products</p>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Learn / Articles --}}
@if($latestArticles->count())
<section class="section section--blush">
    <div class="container">
        <div class="section-title">
            <h2>The Arjel Journal</h2>
            <p>Expert skincare tips, ingredient guides, and beauty science.</p>
        </div>
        <div class="article-grid">
            @foreach($latestArticles as $article)
            <div class="article-card">
                <div class="article-card__image">
                    @if($article->featured_image)
                    <img src="{{ asset('storage/' . $article->featured_image) }}" alt="{{ $article->title }}" loading="lazy">
                    @else
                    <div style="width:100%;height:100%;background:linear-gradient(135deg, var(--color-blush), var(--color-rose-gold-light));display:flex;align-items:center;justify-content:center;">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="var(--color-white)" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25"/></svg>
                    </div>
                    @endif
                </div>
                <div class="article-card__body">
                    <div class="article-card__meta">
                        <span>{{ $article->published_at?->format('M d, Y') ?? 'Draft' }}</span>
                        <span>{{ $article->reading_time }} min read</span>
                    </div>
                    <h3 class="article-card__title">
                        <a href="{{ route('articles.show', $article->slug) }}">{{ $article->title }}</a>
                    </h3>
                    <p class="article-card__excerpt">{{ $article->excerpt }}</p>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-8">
            <a href="{{ route('articles.index') }}" class="btn btn--secondary">Read More Articles</a>
        </div>
    </div>
</section>
@endif
@endsection
