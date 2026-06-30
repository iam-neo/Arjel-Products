<div>
    <div class="search-bar" @click.outside="$wire.showSuggestions = false">
        <span class="search-bar__icon">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
        </span>
        <input
            type="text"
            wire:model.live.debounce.300ms="query"
            wire:keydown.enter="search"
            class="search-bar__input"
            placeholder="Search products..."
            aria-label="Search products"
        >
        @if($showSuggestions && count($results) > 0)
        <div class="search-bar__results">
            @foreach($results as $product)
            <a href="{{ route('products.show', [$product->category->slug, $product->slug]) }}" class="search-bar__result-item" wire:navigate>
                <div class="search-bar__result-thumb">
                    @if($product->thumbnail)
                    <img src="{{ asset('storage/' . $product->thumbnail) }}" alt="{{ $product->name }}">
                    @endif
                </div>
                <div>
                    <div style="font-weight:600; font-size:0.88rem;">{{ $product->name }}</div>
                    <div style="font-size:0.78rem; color:var(--color-warm-gray-400);">NPR {{ number_format($product->effective_price, 2) }}</div>
                </div>
            </a>
            @endforeach
        </div>
        @elseif($showSuggestions && strlen($query) >= 2 && count($results) === 0)
        <div class="search-bar__results" style="padding: var(--space-4); text-align:center; color: var(--color-warm-gray-400); font-size:0.88rem;">
            No products found for "{{ $query }}"
        </div>
        @endif
    </div>
</div>
