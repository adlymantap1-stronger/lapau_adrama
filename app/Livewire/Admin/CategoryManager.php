<?php

namespace App\Livewire\Admin;

use App\Models\Category;
use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.admin')]
class CategoryManager extends Component
{
    public $editingId = null;
    public $name, $slug, $description, $is_active = true, $order = 0;

    public function create()
    {
        $this->resetForm();
        $this->editingId = 'new';
    }

    public function edit($id)
    {
        $cat = Category::findOrFail($id);
        $this->editingId = $id;
        $this->name = $cat->name;
        $this->slug = $cat->slug;
        $this->description = $cat->description;
        $this->is_active = $cat->is_active;
        $this->order = $cat->order;
    }

    public function save()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categories,slug,' . ($this->editingId === 'new' ? 'NULL' : $this->editingId),
            'order' => 'nullable|integer|min:0',
        ]);

        $data = $this->only(['name', 'slug', 'description', 'is_active', 'order']);

        if ($this->editingId === 'new') {
            Category::create($data);
        } else {
            Category::findOrFail($this->editingId)->update($data);
        }

        $this->resetForm();
    }

    public function delete($id)
    {
        Category::findOrFail($id)->delete();
    }

    public function resetForm()
    {
        $this->editingId = null;
        $this->name = '';
        $this->slug = '';
        $this->description = '';
        $this->is_active = true;
        $this->order = 0;
    }

    public function render()
    {
        return view('livewire.admin.category-manager', [
            'categories' => Category::orderBy('order')->get(),
        ]);
    }
}
