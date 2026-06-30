<div class="product-card">
    <a href="{{ route('products.show', [$product->category->slug, $product->slug]) }}" class="product-card__image">
        @if($product->thumbnail)
        <img src="{{ asset('storage/' . $product->thumbnail) }}" alt="{{ $product->name }}" loading="lazy">
        @else
        <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg, var(--color-blush-light), var(--color-rose-50));">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="var(--color-warm-gray-300)" stroke-width="1"><path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Z"/></svg>
        </div>
        @endif
        <div class="product-card__badges">
            @if($product->is_on_sale)
            <span class="badge badge--sale">-{{ $product->discount_percentage }}%</span>
            @endif
            @if($product->is_featured)
            <span class="badge badge--featured">Featured</span>
            @endif
            @if(!$product->is_in_stock)
            <span class="badge badge--out-of-stock">Sold Out</span>
            @endif
        </div>
    </a>
    <div class="product-card__body">
        <div class="product-card__category">{{ $product->category->name }}</div>
        <h3 class="product-card__name">
            <a href="{{ route('products.show', [$product->category->slug, $product->slug]) }}">{{ $product->name }}</a>
        </h3>

        @if($product->review_count > 0)
        <div class="product-card__rating">
            <span class="stars">
                @for($i = 1; $i <= 5; $i++)
                <svg viewBox="0 0 20 20" class="{{ $i <= round($product->avg_rating) ? 'star--filled' : 'star--empty' }}">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                </svg>
                @endfor
            </span>
            <span>({{ $product->review_count }})</span>
        </div>
        @endif

        <div class="product-card__price">
            <span class="price--current">NPR {{ number_format($product->effective_price, 2) }}</span>
            @if($product->is_on_sale)
            <span class="price--original">NPR {{ number_format($product->price, 2) }}</span>
            @endif
        </div>

        @livewire('add-to-cart', ['product' => $product, 'showQtySelector' => false], key('atc-'.$product->id))
    </div>
</div>
