<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Product;
use App\Models\Category;

class ProductFilter extends Component
{
    use WithPagination;

    public $selectedCategory = null;
    public $selectedSkinType = null;
    public $sortBy = 'featured'; // featured, latest, price_asc, price_desc
    public $searchQuery = '';

    protected $queryString = [
        'selectedCategory' => ['except' => null, 'as' => 'category'],
        'selectedSkinType' => ['except' => null, 'as' => 'skin_type'],
        'sortBy' => ['except' => 'featured', 'as' => 'sort'],
        'searchQuery' => ['except' => '', 'as' => 'q'],
    ];

    public function mount($category = null)
    {
        if ($category) {
            $this->selectedCategory = $category->id;
        }
        $this->searchQuery = request()->query('q', '');
    }

    public function updating($name, $value)
    {
        $this->resetPage();
    }

    public function resetFilters()
    {
        $this->reset(['selectedCategory', 'selectedSkinType', 'sortBy', 'searchQuery']);
        $this->resetPage();
    }

    public function render()
    {
        $query = Product::active();

        if ($this->selectedCategory) {
            $query->where('category_id', $this->selectedCategory);
        }

        if ($this->selectedSkinType) {
            $query->where('skin_type', $this->selectedSkinType);
        }

        if ($this->searchQuery) {
            $query->search($this->searchQuery);
        }

        // Apply Sorting
        switch ($this->sortBy) {
            case 'latest':
                $query->latest();
                break;
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            default: // featured
                $query->orderBy('is_featured', 'desc')->latest();
                break;
        }

        $products = $query->paginate(9);
        $categories = Category::active()->ordered()->get();

        return view('livewire.product-filter', [
            'products' => $products,
            'categories' => $categories,
        ]);
    }
}
