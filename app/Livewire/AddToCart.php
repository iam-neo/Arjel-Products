<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;

class AddToCart extends Component
{
    public $product;
    public $quantity = 1;
    public $showQtySelector = true;

    public function mount(Product $product, $showQtySelector = true)
    {
        $this->product = $product;
        $this->showQtySelector = $showQtySelector;
    }

    public function increment()
    {
        if ($this->quantity < $this->product->stock) {
            $this->quantity++;
        }
    }

    public function decrement()
    {
        if ($this->quantity > 1) {
            $this->quantity--;
        }
    }

    public function addToCart()
    {
        if ($this->product->stock <= 0) {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Product is out of stock!']);
            return;
        }

        $cart = session()->get('cart', []);

        // Calculate quantity to add
        $qtyToAdd = $this->quantity;
        if (isset($cart[$this->product->id])) {
            $qtyToAdd += $cart[$this->product->id]['quantity'];
        }

        // Limit to available stock
        if ($qtyToAdd > $this->product->stock) {
            $qtyToAdd = $this->product->stock;
            $this->dispatch('notify', ['type' => 'warning', 'message' => 'Cannot add more. Limit reached.']);
        }

        $cart[$this->product->id] = [
            'name' => $this->product->name,
            'slug' => $this->product->slug,
            'category_slug' => $this->product->category->slug,
            'price' => (float) $this->product->effective_price,
            'quantity' => $qtyToAdd,
            'thumbnail' => $this->product->thumbnail,
            'stock' => $this->product->stock,
        ];

        session()->put('cart', $cart);

        // Emit events to update cart icons/views
        $this->dispatch('cartUpdated');
        $this->dispatch('notify', ['type' => 'success', 'message' => 'Added to cart successfully!']);
    }

    public function render()
    {
        return view('livewire.add-to-cart');
    }
}
