<div>
    @if($showQtySelector && $product->is_in_stock)
    <div style="display: flex; gap: var(--space-4); align-items: center; flex-wrap: wrap;">
        <div class="qty-controls">
            <button wire:click="decrement" type="button" aria-label="Decrease quantity">−</button>
            <span class="qty-controls__value">{{ $quantity }}</span>
            <button wire:click="increment" type="button" aria-label="Increase quantity">+</button>
        </div>
        <button wire:click="addToCart" class="btn btn--primary" wire:loading.attr="disabled">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z"/></svg>
            <span wire:loading.remove>Add to Cart</span>
            <span wire:loading>Adding...</span>
        </button>
    </div>
    @elseif(!$product->is_in_stock)
    <button class="btn btn--secondary" disabled>Out of Stock</button>
    @else
    <button wire:click="addToCart" class="btn btn--primary btn--sm" wire:loading.attr="disabled">
        <span wire:loading.remove>Add to Cart</span>
        <span wire:loading>...</span>
    </button>
    @endif
</div>
