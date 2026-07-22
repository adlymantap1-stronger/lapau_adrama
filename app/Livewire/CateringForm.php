<?php

namespace App\Livewire;

use App\Models\CateringRequest;
use Livewire\Component;

class CateringForm extends Component
{
    public $name = '';
    public $phone = '';
    public $event_date = '';
    public $event_location = '';
    public $estimated_guests = 50;
    public $budget = '';
    public $menu_preference = '';
    public $special_requests = '';
    public $success = false;

    public function mount()
    {
        $this->event_date = now()->addMonth()->format('Y-m-d');
        $this->budget = '';
    }

    public function submit()
    {
        $this->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'event_date' => 'required|date|after:today',
            'event_location' => 'required|string|max:500',
            'estimated_guests' => 'required|integer|min:10|max:5000',
            'budget' => 'nullable|numeric|min:0',
            'menu_preference' => 'nullable|string|max:1000',
            'special_requests' => 'nullable|string|max:1000',
        ]);

        CateringRequest::create([
            'name' => $this->name,
            'phone' => $this->phone,
            'event_date' => $this->event_date,
            'event_location' => $this->event_location,
            'estimated_guests' => $this->estimated_guests,
            'budget' => $this->budget,
            'menu_preference' => $this->menu_preference,
            'special_requests' => $this->special_requests,
        ]);

        $this->success = true;
        $this->reset();
    }

    public function render()
    {
        return view('livewire.catering-form');
    }
}
