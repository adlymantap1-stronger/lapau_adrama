<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.admin')]
class Dashboard extends Component
{
    public function render()
    {
        return view('livewire.admin.dashboard', [
            'reservationsCount' => \App\Models\Reservation::count(),
            'pendingReservations' => \App\Models\Reservation::where('status', 'pending')->count(),
            'pendingTakeaway' => \App\Models\TakeawayOrder::where('status', 'pending')->count(),
            'pendingDelivery' => \App\Models\DeliveryOrder::where('status', 'pending')->count(),
            'pendingCatering' => \App\Models\CateringRequest::where('status', 'pending')->count(),
        ]);
    }
}
