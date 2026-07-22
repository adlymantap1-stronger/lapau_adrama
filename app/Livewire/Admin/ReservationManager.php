<?php

namespace App\Livewire\Admin;

use App\Models\Reservation;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;

#[Layout('layouts.admin')]
class ReservationManager extends Component
{
    use WithPagination;

    public $statusFilter = '';
    public $editingId = null;
    public $editStatus = '';
    public $editAdminNotes = '';

    public function filterByStatus($status)
    {
        $this->statusFilter = $status;
        $this->resetPage();
    }

    public function edit($id)
    {
        $reservation = Reservation::findOrFail($id);
        $this->editingId = $id;
        $this->editStatus = $reservation->status;
        $this->editAdminNotes = $reservation->admin_notes;
    }

    public function save()
    {
        $this->validate(['editStatus' => 'required|in:pending,confirmed,completed,cancelled']);
        Reservation::findOrFail($this->editingId)->update([
            'status' => $this->editStatus,
            'admin_notes' => $this->editAdminNotes,
        ]);
        $this->editingId = null;
    }

    public function cancelEdit()
    {
        $this->editingId = null;
    }

    public function render()
    {
        $query = Reservation::query();
        if ($this->statusFilter) {
            $query->where('status', $this->statusFilter);
        }
        return view('livewire.admin.reservation-manager', [
            'reservations' => $query->latest()->paginate(10),
        ]);
    }
}
