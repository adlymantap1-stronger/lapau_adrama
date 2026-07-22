<?php

namespace App\Livewire;

use App\Models\Menu;
use Livewire\Component;

class Cart extends Component
{
    public $items = [];
    public $cartCount = 0;

    public function mount()
    {
        $this->items = session('cart', []);
        $this->cartCount = collect($this->items)->sum('quantity');
    }

    public function loadCart()
    {
        $this->items = session('cart', []);
        $this->cartCount = collect($this->items)->sum('quantity');
    }

    public function updateQuantity($menuId, $quantity)
    {
        $cart = session('cart', []);

        if ($quantity <= 0) {
            unset($cart[$menuId]);
        } else {
            $cart[$menuId]['quantity'] = $quantity;
        }

        session(['cart' => $cart]);
        $this->items = $cart;
        $this->cartCount = collect($cart)->sum('quantity');
    }

    public function removeItem($menuId)
    {
        $cart = session('cart', []);
        unset($cart[$menuId]);
        session(['cart' => $cart]);
        $this->items = $cart;
        $this->cartCount = collect($cart)->sum('quantity');
    }

    public function getTotalProperty()
    {
        return collect($this->items)->sum(fn($item) => $item['price'] * $item['quantity']);
    }

    public function render()
    {
        return view('livewire.cart');
    }
}
