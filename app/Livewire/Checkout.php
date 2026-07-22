<?php

namespace App\Livewire;

use Livewire\Component;

class Checkout extends Component
{
    public $items = [];
    public $tab = 'takeaway';

    public $name = '';
    public $phone = '';
    public $pickup_time = '';
    public $notes = '';

    public $address = '';
    public $maps_link = '';
    public $delivery_time = '';

    public $event_date = '';
    public $event_location = '';
    public $estimated_guests = 50;
    public $budget = '';
    public $menu_preference = '';
    public $special_requests = '';

    public function mount()
    {
        $this->items = session('cart', []);
        $this->pickup_time = now()->addHour()->format('H:i');
        $this->delivery_time = now()->addHours(2)->format('H:i');
        $this->event_date = now()->addMonth()->format('Y-m-d');
    }

    public function switchTab($tab)
    {
        $this->tab = $tab;
    }

    public function getTotalProperty()
    {
        return collect($this->items)->sum(fn($item) => $item['price'] * $item['quantity']);
    }

    public function refreshItems()
    {
        $this->items = session('cart', []);
    }

    public function removeItem($menuId)
    {
        $cart = session('cart', []);
        unset($cart[$menuId]);
        session(['cart' => $cart]);
        $this->items = $cart;
    }

    public function updateQuantity($menuId, $quantity)
    {
        $cart = session('cart', []);

        if ($quantity <= 0) {
            unset($cart[$menuId]);
        } else {
            $cart[$menuId]['quantity'] = $quantity;
        }

        session(['cart' => $cart]);
        $this->items = $cart;
    }

    public function submitTakeaway()
    {
        $this->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'pickup_time' => 'required',
        ]);

        $total = $this->total;

        \App\Models\TakeawayOrder::create([
            'name' => $this->name,
            'phone' => $this->phone,
            'pickup_time' => $this->pickup_time,
            'notes' => $this->notes,
            'items' => $this->items,
            'total' => $total,
        ]);

        $message = "Halo LAPAU ADRAMA, saya ingin *Take Away*:\n\n";
        $message .= $this->formatItems();
        $message .= "*Total: Rp " . number_format($total, 0, ',', '.') . "*\n";
        $message .= "Waktu ambil: {$this->pickup_time}\n";
        $message .= "Nama: {$this->name}\n";
        $message .= "No. HP: {$this->phone}\n";
        if ($this->notes) $message .= "Catatan: {$this->notes}\n";

        session()->forget('cart');
        $this->items = [];
        $this->dispatch('cart-cleared');
        $this->js("window.dispatchEvent(new CustomEvent('cart-changed', { detail: { count: 0 } }))");
        $this->dispatch('waRedirect', message: $message);
    }

    public function submitDelivery()
    {
        $this->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'delivery_time' => 'required',
        ]);

        $total = $this->total;

        \App\Models\DeliveryOrder::create([
            'name' => $this->name,
            'phone' => $this->phone,
            'address' => $this->address,
            'maps_link' => $this->maps_link,
            'delivery_time' => $this->delivery_time,
            'notes' => $this->notes,
            'items' => $this->items,
            'total' => $total,
        ]);

        $message = "Halo LAPAU ADRAMA, saya ingin *Delivery*:\n\n";
        $message .= $this->formatItems();
        $message .= "*Total: Rp " . number_format($total, 0, ',', '.') . "*\n";
        $message .= "Waktu antar: {$this->delivery_time}\n";
        $message .= "Nama: {$this->name}\n";
        $message .= "No. HP: {$this->phone}\n";
        $message .= "Alamat: {$this->address}\n";
        if ($this->maps_link) $message .= "Maps: {$this->maps_link}\n";
        if ($this->notes) $message .= "Catatan: {$this->notes}\n";

        session()->forget('cart');
        $this->items = [];
        $this->dispatch('cart-cleared');
        $this->js("window.dispatchEvent(new CustomEvent('cart-changed', { detail: { count: 0 } }))");
        $this->dispatch('waRedirect', message: $message);
    }

    public function submitCatering()
    {
        $this->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'event_date' => 'required|date|after:today',
            'event_location' => 'required|string|max:500',
            'estimated_guests' => 'required|integer|min:10',
        ]);

        \App\Models\CateringRequest::create([
            'name' => $this->name,
            'phone' => $this->phone,
            'event_date' => $this->event_date,
            'event_location' => $this->event_location,
            'estimated_guests' => $this->estimated_guests,
            'budget' => $this->budget ?: null,
            'menu_preference' => $this->menu_preference,
            'special_requests' => $this->special_requests,
        ]);

        $message = "Halo LAPAU ADRAMA, saya ingin *Catering*:\n\n";
        $message .= $this->formatItems();
        $message .= "Tanggal acara: {$this->event_date}\n";
        $message .= "Lokasi: {$this->event_location}\n";
        $message .= "Estimasi tamu: {$this->estimated_guests}\n";
        if ($this->budget) $message .= "Anggaran: Rp " . number_format($this->budget, 0, ',', '.') . "\n";
        $message .= "Nama: {$this->name}\n";
        $message .= "No. HP: {$this->phone}\n";
        if ($this->menu_preference) $message .= "Preferensi menu: {$this->menu_preference}\n";
        if ($this->special_requests) $message .= "Permintaan khusus: {$this->special_requests}\n";

        session()->forget('cart');
        $this->items = [];
        $this->dispatch('cart-cleared');
        $this->js("window.dispatchEvent(new CustomEvent('cart-changed', { detail: { count: 0 } }))");
        $this->dispatch('waRedirect', message: $message);
    }

    private function formatItems()
    {
        $text = "";
        foreach ($this->items as $item) {
            $text .= "- {$item['name']} x{$item['quantity']} = Rp " . number_format($item['price'] * $item['quantity'], 0, ',', '.') . "\n";
        }
        $text .= "\n";
        return $text;
    }

    public function render()
    {
        return view('livewire.checkout');
    }
}
