<?php

namespace App\Livewire;

use Livewire\Component;

class Cart extends Component
{
    public $cartItems = [];
    public $subtotal = 0;

    protected $listeners = ['cartUpdated' => 'loadCart'];

    public function mount()
    {
        $this->loadCart();
    }

    public function loadCart()
    {
        $this->cartItems = session()->get('cart', []);
        $this->calculateTotals();
    }

    public function updateQuantity($productId, $quantity)
    {
        $quantity = (int) $quantity;
        if ($quantity <= 0) {
            $this->removeItem($productId);
            return;
        }

        if (isset($this->cartItems[$productId])) {
            $stock = $this->cartItems[$productId]['stock'];
            if ($quantity > $stock) {
                $quantity = $stock;
                $this->dispatch('notify', ['type' => 'warning', 'message' => "Only {$stock} items in stock!"]);
            }

            $this->cartItems[$productId]['quantity'] = $quantity;
            session()->put('cart', $this->cartItems);
            $this->loadCart();
            $this->dispatch('cartUpdated');
        }
    }

    public function incrementQuantity($productId)
    {
        if (isset($this->cartItems[$productId])) {
            $this->updateQuantity($productId, $this->cartItems[$productId]['quantity'] + 1);
        }
    }

    public function decrementQuantity($productId)
    {
        if (isset($this->cartItems[$productId])) {
            $this->updateQuantity($productId, $this->cartItems[$productId]['quantity'] - 1);
        }
    }

    public function removeItem($productId)
    {
        if (isset($this->cartItems[$productId])) {
            unset($this->cartItems[$productId]);
            session()->put('cart', $this->cartItems);
            $this->loadCart();
            $this->dispatch('cartUpdated');
            $this->dispatch('notify', ['type' => 'info', 'message' => 'Item removed from cart.']);
        }
    }

    public function clearCart()
    {
        session()->forget('cart');
        $this->loadCart();
        $this->dispatch('cartUpdated');
        $this->dispatch('notify', ['type' => 'info', 'message' => 'Cart cleared.']);
    }

    private function calculateTotals()
    {
        $this->subtotal = 0;
        foreach ($this->cartItems as $item) {
            $this->subtotal += $item['price'] * $item['quantity'];
        }
    }

    public function render()
    {
        return view('livewire.cart');
    }
}
