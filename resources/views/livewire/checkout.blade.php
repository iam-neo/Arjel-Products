<div>
    <div class="checkout-grid">
        {{-- Checkout Form --}}
        <div>
            <h2 style="margin-bottom:var(--space-8);">Checkout</h2>

            <form wire:submit="placeOrder">
                {{-- Customer Details --}}
                <div style="background:var(--color-white); border-radius:var(--radius-xl); padding:var(--space-8); box-shadow:var(--shadow-card); margin-bottom:var(--space-8);">
                    <h3 style="margin-bottom:var(--space-6); font-size:1.15rem;">Contact & Delivery Details</h3>

                    <div class="form-group">
                        <label class="form-label" for="customer_name">Full Name *</label>
                        <input type="text" wire:model="customer_name" id="customer_name" class="form-input" placeholder="Your full name" required>
                        @error('customer_name') <p class="form-error">{{ $message }}</p> @enderror
                    </div>

                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:var(--space-4);">
                        <div class="form-group">
                            <label class="form-label" for="customer_phone">Phone Number *</label>
                            <input type="tel" wire:model="customer_phone" id="customer_phone" class="form-input" placeholder="98xxxxxxxx" required>
                            @error('customer_phone') <p class="form-error">{{ $message }}</p> @enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="customer_email">Email (optional)</label>
                            <input type="email" wire:model="customer_email" id="customer_email" class="form-input" placeholder="your@email.com">
                            @error('customer_email') <p class="form-error">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="city">City *</label>
                        <select wire:model.live="city" id="city" class="form-select" required>
                            @foreach($cities as $c)
                            <option value="{{ $c }}">{{ $c }}</option>
                            @endforeach
                        </select>
                        @error('city') <p class="form-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="shipping_address">Delivery Address *</label>
                        <textarea wire:model="shipping_address" id="shipping_address" class="form-textarea" placeholder="Full delivery address with landmark" rows="3" required></textarea>
                        @error('shipping_address') <p class="form-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="notes">Order Notes (optional)</label>
                        <textarea wire:model="notes" id="notes" class="form-textarea" placeholder="Special instructions..." rows="2"></textarea>
                    </div>
                </div>

                {{-- Payment Method --}}
                <div style="background:var(--color-white); border-radius:var(--radius-xl); padding:var(--space-8); box-shadow:var(--shadow-card); margin-bottom:var(--space-8);">
                    <h3 style="margin-bottom:var(--space-6); font-size:1.15rem;">Payment Method</h3>

                    <div class="payment-methods">
                        <label class="payment-method {{ $payment_method === 'cod' ? 'selected' : '' }}">
                            <input type="radio" wire:model.live="payment_method" value="cod">
                            <div class="payment-method__info">
                                <div class="payment-method__name">💵 Cash on Delivery</div>
                                <div class="payment-method__desc">Pay when you receive your order</div>
                            </div>
                        </label>

                        <label class="payment-method {{ $payment_method === 'esewa' ? 'selected' : '' }}">
                            <input type="radio" wire:model.live="payment_method" value="esewa">
                            <div class="payment-method__info">
                                <div class="payment-method__name">📱 eSewa</div>
                                <div class="payment-method__desc">Pay with your eSewa digital wallet</div>
                            </div>
                        </label>

                        <label class="payment-method {{ $payment_method === 'khalti' ? 'selected' : '' }}">
                            <input type="radio" wire:model.live="payment_method" value="khalti">
                            <div class="payment-method__info">
                                <div class="payment-method__name">💜 Khalti</div>
                                <div class="payment-method__desc">Pay with Khalti digital wallet</div>
                            </div>
                        </label>
                    </div>
                    @error('payment_method') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <button type="submit" class="btn btn--primary btn--lg w-full" wire:loading.attr="disabled">
                    <span wire:loading.remove>
                        @if($payment_method === 'cod')
                            Place Order — NPR {{ number_format($total, 2) }}
                        @else
                            Pay NPR {{ number_format($total, 2) }} with {{ ucfirst($payment_method) }}
                        @endif
                    </span>
                    <span wire:loading>Processing...</span>
                </button>
            </form>
        </div>

        {{-- Order Summary Sidebar --}}
        <div class="order-summary">
            <h3 style="margin-bottom:var(--space-6);">Order Summary</h3>

            @foreach($cartItems as $id => $item)
            <div style="display:flex; gap:var(--space-3); margin-bottom:var(--space-4); padding-bottom:var(--space-4); border-bottom:1px solid var(--color-warm-gray-100);">
                <div style="width:56px;height:56px;border-radius:var(--radius-sm);overflow:hidden;background:var(--color-warm-gray-100);flex-shrink:0;">
                    @if(!empty($item['thumbnail']))
                    <img src="{{ asset('storage/' . $item['thumbnail']) }}" alt="{{ $item['name'] }}" style="width:100%;height:100%;object-fit:cover;">
                    @endif
                </div>
                <div style="flex:1;">
                    <div style="font-weight:600; font-size:0.85rem;">{{ $item['name'] }}</div>
                    <div class="text-xs text-muted">Qty: {{ $item['quantity'] }}</div>
                </div>
                <div style="font-weight:600; font-size:0.88rem; white-space:nowrap;">
                    NPR {{ number_format($item['price'] * $item['quantity'], 2) }}
                </div>
            </div>
            @endforeach

            <div class="order-summary__item">
                <span>Subtotal</span>
                <span>NPR {{ number_format($subtotal, 2) }}</span>
            </div>
            <div class="order-summary__item">
                <span>Shipping ({{ $city }})</span>
                <span>{{ $shippingFee > 0 ? 'NPR ' . number_format($shippingFee, 2) : 'Free' }}</span>
            </div>
            <div class="order-summary__total">
                <span>Total</span>
                <span>NPR {{ number_format($total, 2) }}</span>
            </div>

            @if($shippingFee == 0 && $subtotal > 0)
            <div style="margin-top:var(--space-4); padding:var(--space-3); background:var(--color-sage-light); border-radius:var(--radius-md); font-size:0.82rem; text-align:center; color:var(--color-warm-gray-700);">
                🎉 You qualify for free shipping!
            </div>
            @endif
        </div>
    </div>
</div>
