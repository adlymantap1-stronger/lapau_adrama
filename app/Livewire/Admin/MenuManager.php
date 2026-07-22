<?php

namespace App\Livewire\Admin;

use App\Models\Menu;
use App\Models\Category;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;

#[Layout('layouts.admin')]
class MenuManager extends Component
{
    use WithFileUploads;

    public $editingId = null;
    public $category_id, $name, $slug, $description, $price;
    public $is_best_seller = false, $is_new = false, $is_spicy = false, $is_available = true, $order = 0;

    public function create()
    {
        $this->resetForm();
        $this->editingId = 'new';
    }

    public function edit($id)
    {
        $menu = Menu::findOrFail($id);
        $this->editingId = $id;
        $this->category_id = $menu->category_id;
        $this->name = $menu->name;
        $this->slug = $menu->slug;
        $this->description = $menu->description;
        $this->price = $menu->price;
        $this->is_best_seller = $menu->is_best_seller;
        $this->is_new = $menu->is_new;
        $this->is_spicy = $menu->is_spicy;
        $this->is_available = $menu->is_available;
        $this->order = $menu->order;
    }

    public function save()
    {
        $this->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:menus,slug,' . ($this->editingId === 'new' ? 'NULL' : $this->editingId),
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'order' => 'nullable|integer|min:0',
        ]);

        $data = $this->only(['category_id', 'name', 'slug', 'description', 'price', 'is_best_seller', 'is_new', 'is_spicy', 'is_available', 'order']);

        if ($this->editingId === 'new') {
            Menu::create($data);
        } else {
            Menu::findOrFail($this->editingId)->update($data);
        }

        $this->resetForm();
    }

    public function delete($id)
    {
        Menu::findOrFail($id)->delete();
    }

    public function resetForm()
    {
        $this->editingId = null;
        $this->category_id = '';
        $this->name = '';
        $this->slug = '';
        $this->description = '';
        $this->price = '';
        $this->is_best_seller = false;
        $this->is_new = false;
        $this->is_spicy = false;
        $this->is_available = true;
        $this->order = 0;
    }

    public function render()
    {
        return view('livewire.admin.menu-manager', [
            'menus' => Menu::with('category')->orderBy('order')->get(),
            'categories' => Category::all(),
        ]);
    }
}
