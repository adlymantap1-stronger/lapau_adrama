<?php

namespace App\Livewire;

use App\Models\Reservation;
use Livewire\Component;

class ReservationForm extends Component
{
    public $name = '';
    public $phone = '';
    public $email = '';
    public $guests = 2;
    public $date = '';
    public $time = '';
    public $seating = 'indoor';
    public $special_requests = '';
    public $success = false;

    public function mount()
    {
        $this->date = now()->format('Y-m-d');
        $this->time = '19:00';
    }

    public function submit()
    {
        $this->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:100',
            'guests' => 'required|integer|min:1|max:50',
            'date' => 'required|date|after_or_equal:today',
            'time' => 'required',
            'seating' => 'required|in:indoor,outdoor',
            'special_requests' => 'nullable|string|max:500',
        ]);

        Reservation::create($this->only(['name', 'phone', 'email', 'guests', 'date', 'time', 'seating', 'special_requests']));

        $this->success = true;
        $this->reset(['name', 'phone', 'email', 'guests', 'date', 'time', 'seating', 'special_requests']);
        $this->date = now()->format('Y-m-d');
        $this->time = '19:00';
    }

    public function render()
    {
        return view('livewire.reservation-form');
    }
}
