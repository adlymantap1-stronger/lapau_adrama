<?php

namespace App\Livewire;

use App\Models\DeliveryOrder;
use Livewire\Component;

class DeliveryForm extends Component
{
    public $name = '';
    public $phone = '';
    public $address = '';
    public $maps_link = '';
    public $delivery_time = '';
    public $notes = '';
    public $success = false;

    public function mount()
    {
        $this->delivery_time = now()->addHours(2)->format('H:i');
    }

    public function submit()
    {
        $this->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'maps_link' => 'nullable|url|max:500',
            'delivery_time' => 'required',
            'notes' => 'nullable|string|max:500',
        ]);

        $items = session('cart', []);
        $total = collect($items)->sum(fn($i) => $i['price'] * $i['quantity']);

        DeliveryOrder::create([
            'name' => $this->name,
            'phone' => $this->phone,
            'address' => $this->address,
            'maps_link' => $this->maps_link,
            'delivery_time' => $this->delivery_time,
            'notes' => $this->notes,
            'items' => $items,
            'total' => $total,
        ]);

        $this->success = true;
        session()->forget('cart');
    }

    public function render()
    {
        return view('livewire.delivery-form');
    }
}
