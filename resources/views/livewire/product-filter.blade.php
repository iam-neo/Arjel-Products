<div>
    <div class="catalog-layout">
        {{-- Sidebar Filters --}}
        <aside class="filter-sidebar">
            <div class="filter-sidebar__section">
                <h4 class="filter-sidebar__title">Search</h4>
                <input type="text" wire:model.live.debounce.400ms="searchQuery" class="form-input" placeholder="Search products...">
            </div>

            <div class="filter-sidebar__section">
                <h4 class="filter-sidebar__title">Categories</h4>
                <label class="filter-option {{ !$selectedCategory ? 'active' : '' }}">
                    <input type="radio" wire:model.live="selectedCategory" value="" name="category"> All Categories
                </label>
                @foreach($categories as $cat)
                <label class="filter-option {{ $selectedCategory == $cat->id ? 'active' : '' }}">
                    <input type="radio" wire:model.live="selectedCategory" value="{{ $cat->id }}" name="category">
                    {{ $cat->name }} ({{ $cat->products_count ?? $cat->products()->count() }})
                </label>
                @endforeach
            </div>

            <div class="filter-sidebar__section">
                <h4 class="filter-sidebar__title">Skin Type</h4>
                <label class="filter-option {{ !$selectedSkinType ? 'active' : '' }}">
                    <input type="radio" wire:model.live="selectedSkinType" value="" name="skin_type"> All Types
                </label>
                @foreach(['All Skin Types', 'Oily', 'Dry', 'Combination', 'Sensitive', 'Normal'] as $type)
                <label class="filter-option {{ $selectedSkinType === $type ? 'active' : '' }}">
                    <input type="radio" wire:model.live="selectedSkinType" value="{{ $type }}" name="skin_type"> {{ $type }}
                </label>
                @endforeach
            </div>

            <div>
                <button wire:click="resetFilters" class="btn btn--secondary btn--sm w-full">Reset Filters</button>
            </div>
        </aside>

        {{-- Product Grid --}}
        <div>
            <div class="sort-bar">
                <span class="sort-bar__count">{{ $products->total() }} product{{ $products->total() !== 1 ? 's' : '' }}</span>
                <select wire:model.live="sortBy" class="sort-bar__select">
                    <option value="featured">Featured</option>
                    <option value="latest">Newest</option>
                    <option value="price_asc">Price: Low to High</option>
                    <option value="price_desc">Price: High to Low</option>
                </select>
            </div>

            <div wire:loading.class="loading" class="product-grid">
                @forelse($products as $product)
                    @include('partials.product-card', ['product' => $product])
                @empty
                <div style="grid-column: 1/-1; text-align:center; padding: var(--space-16) 0;">
                    <p style="font-size:1.1rem; color: var(--color-warm-gray-400);">No products found matching your criteria.</p>
                    <button wire:click="resetFilters" class="btn btn--secondary mt-6">Clear Filters</button>
                </div>
                @endforelse
            </div>

            @if($products->hasPages())
            <div class="pagination mt-8">
                {{ $products->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
