<?php

namespace App\Livewire\Admin;

use App\Models\TakeawayOrder;
use App\Models\DeliveryOrder;
use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.admin')]
class OrderManager extends Component
{
    public $tab = 'takeaway';
    public $editingId = null;
    public $editStatus = '';

    public function switchTab($tab)
    {
        $this->tab = $tab;
    }

    public function edit($id)
    {
        $this->editingId = $id;
        $order = $this->tab === 'takeaway'
            ? TakeawayOrder::findOrFail($id)
            : DeliveryOrder::findOrFail($id);
        $this->editStatus = $order->status;
    }

    public function save()
    {
        $allowedStatuses = $this->tab === 'takeaway'
            ? ['pending', 'processed', 'completed', 'cancelled']
            : ['pending', 'preparing', 'delivering', 'completed', 'cancelled'];

        $this->validate(['editStatus' => 'required|in:' . implode(',', $allowedStatuses)]);

        $model = $this->tab === 'takeaway' ? TakeawayOrder::class : DeliveryOrder::class;
        $model::findOrFail($this->editingId)->update(['status' => $this->editStatus]);
        $this->editingId = null;
    }

    public function cancelEdit()
    {
        $this->editingId = null;
    }

    public function render()
    {
        $takeawayOrders = TakeawayOrder::latest()->paginate(10, ['*'], 'takeawayPage');
        $deliveryOrders = DeliveryOrder::latest()->paginate(10, ['*'], 'deliveryPage');

        return view('livewire.admin.order-manager', compact('takeawayOrders', 'deliveryOrders'));
    }
}
