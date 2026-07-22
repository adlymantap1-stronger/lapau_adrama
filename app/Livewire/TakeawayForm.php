<?php

namespace App\Livewire;

use App\Models\TakeawayOrder;
use Livewire\Component;

class TakeawayForm extends Component
{
    public $name = '';
    public $phone = '';
    public $pickup_time = '';
    public $notes = '';
    public $success = false;

    public function mount()
    {
        $this->pickup_time = now()->addHour()->format('H:i');
    }

    public function submit()
    {
        $this->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'pickup_time' => 'required',
            'notes' => 'nullable|string|max:500',
        ]);

        $items = session('cart', []);
        $total = collect($items)->sum(fn($i) => $i['price'] * $i['quantity']);

        TakeawayOrder::create([
            'name' => $this->name,
            'phone' => $this->phone,
            'pickup_time' => $this->pickup_time,
            'notes' => $this->notes,
            'items' => $items,
            'total' => $total,
        ]);

        $this->success = true;
        session()->forget('cart');
    }

    public function render()
    {
        return view('livewire.takeaway-form');
    }
}
