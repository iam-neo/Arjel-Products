<div>
    @if(empty($cartItems))
    <div style="text-align:center; padding: var(--space-16) 0;">
        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="var(--color-warm-gray-300)" stroke-width="1"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z"/></svg>
        <h3 style="margin-top:var(--space-6); color:var(--color-warm-gray-500);">Your cart is empty</h3>
        <p class="text-muted mt-4">Explore our collection and find something you love.</p>
        <a href="{{ route('products.index') }}" class="btn btn--primary mt-6">Browse Products</a>
    </div>
    @else
    <div style="display:grid; grid-template-columns: 1.5fr 1fr; gap: var(--space-10); align-items:start;">
        {{-- Cart Items --}}
        <div>
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:var(--space-6);">
                <h2 style="font-size:1.5rem;">Shopping Cart</h2>
                <button wire:click="clearCart" class="btn btn--secondary btn--sm" wire:confirm="Are you sure you want to clear your cart?">Clear All</button>
            </div>

            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cartItems as $id => $item)
                    <tr>
                        <td>
                            <div class="cart-table__product">
                                <div class="cart-table__thumb">
                                    @if(!empty($item['thumbnail']))
                                    <img src="{{ asset('storage/' . $item['thumbnail']) }}" alt="{{ $item['name'] }}">
                                    @else
                                    <div style="width:100%;height:100%;background:var(--color-warm-gray-100);display:flex;align-items:center;justify-content:center;color:var(--color-warm-gray-300);">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Z"/></svg>
                                    </div>
                                    @endif
                                </div>
                                <div>
                                    <a href="{{ route('products.show', [$item['category_slug'] ?? 'products', $item['slug']]) }}" style="font-weight:600; color:var(--color-warm-gray-800); text-decoration:none;">
                                        {{ $item['name'] }}
                                    </a>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="price--current">NPR {{ number_format($item['price'], 2) }}</span>
                        </td>
                        <td>
                            <div class="qty-controls">
                                <button wire:click="decrementQuantity({{ $id }})" type="button">−</button>
                                <span class="qty-controls__value">{{ $item['quantity'] }}</span>
                                <button wire:click="incrementQuantity({{ $id }})" type="button">+</button>
                            </div>
                        </td>
                        <td>
                            <strong>NPR {{ number_format($item['price'] * $item['quantity'], 2) }}</strong>
                        </td>
                        <td>
                            <button wire:click="removeItem({{ $id }})" class="btn btn--icon" style="background:var(--color-rose-50); color:var(--color-rose-500);" title="Remove item">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Cart Summary --}}
        <div class="order-summary">
            <h3 style="margin-bottom:var(--space-6);">Order Summary</h3>
            <div class="order-summary__item">
                <span>Subtotal ({{ array_sum(array_column($cartItems, 'quantity')) }} items)</span>
                <span>NPR {{ number_format($subtotal, 2) }}</span>
            </div>
            <div class="order-summary__item">
                <span>Shipping</span>
                <span class="text-muted">Calculated at checkout</span>
            </div>
            <div class="order-summary__total">
                <span>Subtotal</span>
                <span>NPR {{ number_format($subtotal, 2) }}</span>
            </div>
            <div style="margin-top:var(--space-6);">
                <a href="{{ route('checkout.index') }}" class="btn btn--primary w-full btn--lg">Proceed to Checkout</a>
            </div>
            <div style="margin-top:var(--space-4);">
                <a href="{{ route('products.index') }}" class="btn btn--secondary w-full">Continue Shopping</a>
            </div>
        </div>
    </div>
    @endif
</div>
