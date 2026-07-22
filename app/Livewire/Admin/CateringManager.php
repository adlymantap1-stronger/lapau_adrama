<?php

namespace App\Livewire\Admin;

use App\Models\CateringRequest;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;

#[Layout('layouts.admin')]
class CateringManager extends Component
{
    use WithPagination;

    public $editingId = null;
    public $editStatus = '';
    public $editAdminNotes = '';

    public function edit($id)
    {
        $req = CateringRequest::findOrFail($id);
        $this->editingId = $id;
        $this->editStatus = $req->status;
        $this->editAdminNotes = $req->admin_notes ?? '';
    }

    public function save()
    {
        $this->validate(['editStatus' => 'required|in:pending,reviewed,confirmed,cancelled']);
        CateringRequest::findOrFail($this->editingId)->update([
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
        return view('livewire.admin.catering-manager', [
            'requests' => CateringRequest::latest()->paginate(10),
        ]);
    }
}
