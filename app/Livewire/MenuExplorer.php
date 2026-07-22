<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Menu;
use Livewire\Component;

class MenuExplorer extends Component
{
    public $selectedCategory = null;

    public function mount()
    {
        $this->selectedCategory = request()->query('category', null);
    }

    public function selectCategory($slug)
    {
        $this->selectedCategory = $this->selectedCategory === $slug ? null : $slug;
    }

    public function addToCart($menuId)
    {
        $menu = Menu::findOrFail($menuId);
        $cart = session('cart', []);

        if (isset($cart[$menuId])) {
            $cart[$menuId]['quantity']++;
        } else {
            $cart[$menuId] = [
                'id' => $menu->id,
                'name' => $menu->name,
                'price' => $menu->price,
                'quantity' => 1,
            ];
        }

        session(['cart' => $cart]);

        $totalCount = collect($cart)->sum('quantity');
        $this->js("window.dispatchEvent(new CustomEvent('cart-changed', { detail: { count: $totalCount } }))");
    }

    public function getMenus()
    {
        $query = Menu::where('is_available', true);

        if ($this->selectedCategory) {
            $query->whereHas('category', fn($q) => $q->where('slug', $this->selectedCategory));
        }

        return $query->orderBy('order')->get()->groupBy(fn($menu) => $menu->category->name);
    }

    public function render()
    {
        return view('livewire.menu-explorer', [
            'categories' => Category::where('is_active', true)->orderBy('order')->get(),
            'groupedMenus' => $this->getMenus(),
        ]);
    }
}
