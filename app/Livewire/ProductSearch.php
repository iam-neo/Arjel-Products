<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;

class ProductSearch extends Component
{
    public $query = '';
    public $results = [];
    public $showSuggestions = false;

    public function updatedQuery()
    {
        if (strlen($this->query) < 2) {
            $this->results = [];
            $this->showSuggestions = false;
            return;
        }

        $this->results = Product::active()
            ->search($this->query)
            ->take(5)
            ->get();

        $this->showSuggestions = true;
    }

    public function search()
    {
        if (strlen($this->query) >= 2) {
            return redirect()->route('products.index', ['q' => $this->query]);
        }
    }

    public function render()
    {
        return view('livewire.product-search');
    }
}
