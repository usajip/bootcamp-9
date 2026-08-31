<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ProductCard extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(
        public string $title = 'Product Title',
        public string $description = 'Product Description',
        public string $image = 'https://via.placeholder.com/150',
        public string $price = '0',
        public string $slug = '#'
    )
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        // format price to IDR
        $this->price = number_format($this->price, 0, ',', '.');
        return view('components.product-card');
    }
}
