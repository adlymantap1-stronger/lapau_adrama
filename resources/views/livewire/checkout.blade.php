<div>
    <div class="bg-[#8B1E1E] text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl font-bold mb-2">Checkout</h1>
            <p class="text-white/70">Lengkapi data pesanan Anda</p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="grid lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow p-6">
                    <div class="flex border-b mb-6">
                        <button wire:click="switchTab('takeaway')" class="px-6 py-3 text-sm font-medium border-b-2 transition {{ $tab === 'takeaway' ? 'border-[#8B1E1E] text-[#8B1E1E]' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
                            Take Away
                        </button>
                        <button wire:click="switchTab('delivery')" class="px-6 py-3 text-sm font-medium border-b-2 transition {{ $tab === 'delivery' ? 'border-[#8B1E1E] text-[#8B1E1E]' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
                            Delivery
                        </button>
                        <button wire:click="switchTab('catering')" class="px-6 py-3 text-sm font-medium border-b-2 transition {{ $tab === 'catering' ? 'border-[#8B1E1E] text-[#8B1E1E]' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
                            Catering
                        </button>
                    </div>

                    @if($tab === 'takeaway')
                        <form wire:submit="submitTakeaway" class="space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                                    <input wire:model="name" type="text" class="w-full rounded-lg border-gray-300 focus:border-[#8B1E1E] focus:ring-[#8B1E1E] px-4 py-3">
                                    @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">No. Telepon</label>
                                    <input wire:model="phone" type="text" class="w-full rounded-lg border-gray-300 focus:border-[#8B1E1E] focus:ring-[#8B1E1E] px-4 py-3">
                                    @error('phone') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Waktu Ambil</label>
                                    <input wire:model="pickup_time" type="time" class="w-full rounded-lg border-gray-300 focus:border-[#8B1E1E] focus:ring-[#8B1E1E] px-4 py-3">
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Catatan</label>
                                <textarea wire:model="notes" rows="3" class="w-full rounded-lg border-gray-300 focus:border-[#8B1E1E] focus:ring-[#8B1E1E] px-4 py-3"></textarea>
                            </div>
                            <button type="submit" class="w-full bg-[#8B1E1E] text-white py-3 rounded-lg font-semibold hover:bg-[#6B1515] transition flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                                Pesan via WhatsApp
                            </button>
                        </form>
                    @endif

                    @if($tab === 'delivery')
                        <form wire:submit="submitDelivery" class="space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                                    <input wire:model="name" type="text" class="w-full rounded-lg border-gray-300 focus:border-[#8B1E1E] focus:ring-[#8B1E1E] px-4 py-3">
                                    @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">No. Telepon</label>
                                    <input wire:model="phone" type="text" class="w-full rounded-lg border-gray-300 focus:border-[#8B1E1E] focus:ring-[#8B1E1E] px-4 py-3">
                                    @error('phone') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap</label>
                                    <textarea wire:model="address" rows="2" class="w-full rounded-lg border-gray-300 focus:border-[#8B1E1E] focus:ring-[#8B1E1E] px-4 py-3"></textarea>
                                    @error('address') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Link Google Maps (opsional)</label>
                                    <input wire:model="maps_link" type="url" class="w-full rounded-lg border-gray-300 focus:border-[#8B1E1E] focus:ring-[#8B1E1E] px-4 py-3">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Waktu Pengantaran</label>
                                    <input wire:model="delivery_time" type="time" class="w-full rounded-lg border-gray-300 focus:border-[#8B1E1E] focus:ring-[#8B1E1E] px-4 py-3">
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Catatan</label>
                                <textarea wire:model="notes" rows="3" class="w-full rounded-lg border-gray-300 focus:border-[#8B1E1E] focus:ring-[#8B1E1E] px-4 py-3"></textarea>
                            </div>
                            <button type="submit" class="w-full bg-[#8B1E1E] text-white py-3 rounded-lg font-semibold hover:bg-[#6B1515] transition flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                                Pesan via WhatsApp
                            </button>
                        </form>
                    @endif

                    @if($tab === 'catering')
                        <form wire:submit="submitCatering" class="space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                                    <input wire:model="name" type="text" class="w-full rounded-lg border-gray-300 focus:border-[#8B1E1E] focus:ring-[#8B1E1E] px-4 py-3">
                                    @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">No. Telepon</label>
                                    <input wire:model="phone" type="text" class="w-full rounded-lg border-gray-300 focus:border-[#8B1E1E] focus:ring-[#8B1E1E] px-4 py-3">
                                    @error('phone') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Acara</label>
                                    <input wire:model="event_date" type="date" class="w-full rounded-lg border-gray-300 focus:border-[#8B1E1E] focus:ring-[#8B1E1E] px-4 py-3">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Estimasi Tamu</label>
                                    <input wire:model="estimated_guests" type="number" min="10" class="w-full rounded-lg border-gray-300 focus:border-[#8B1E1E] focus:ring-[#8B1E1E] px-4 py-3">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Anggaran (opsional)</label>
                                    <input wire:model="budget" type="number" class="w-full rounded-lg border-gray-300 focus:border-[#8B1E1E] focus:ring-[#8B1E1E] px-4 py-3">
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Lokasi Acara</label>
                                <textarea wire:model="event_location" rows="2" class="w-full rounded-lg border-gray-300 focus:border-[#8B1E1E] focus:ring-[#8B1E1E] px-4 py-3"></textarea>
                                @error('event_location') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Preferensi Menu</label>
                                <textarea wire:model="menu_preference" rows="3" class="w-full rounded-lg border-gray-300 focus:border-[#8B1E1E] focus:ring-[#8B1E1E] px-4 py-3" placeholder="Sebutkan menu favorit atau tema hidangan..."></textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Permintaan Khusus</label>
                                <textarea wire:model="special_requests" rows="3" class="w-full rounded-lg border-gray-300 focus:border-[#8B1E1E] focus:ring-[#8B1E1E] px-4 py-3"></textarea>
                            </div>
                            <button type="submit" class="w-full bg-[#8B1E1E] text-white py-3 rounded-lg font-semibold hover:bg-[#6B1515] transition flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                                Kirim via WhatsApp
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow p-6 sticky top-24">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Ringkasan Pesanan</h3>
                    @if(count($items) > 0)
                        <div class="space-y-3 mb-4">
                            @foreach($items as $id => $item)
                                <div class="flex items-center justify-between bg-[#F8F5F0] rounded-lg p-3">
                                    <div class="flex-1 min-w-0">
                                        <p class="font-medium text-gray-800 text-sm truncate">{{ $item['name'] }}</p>
                                        <p class="text-[#D4A017] text-xs">Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
                                    </div>
                                    <div class="flex items-center gap-2 ml-2">
                                        <button wire:click="updateQuantity({{ $id }}, {{ $item['quantity'] - 1 }})" class="w-6 h-6 rounded-full bg-white border flex items-center justify-center text-gray-500 hover:bg-[#8B1E1E] hover:text-white transition text-xs">-</button>
                                        <span class="w-6 text-center text-sm font-medium">{{ $item['quantity'] }}</span>
                                        <button wire:click="updateQuantity({{ $id }}, {{ $item['quantity'] + 1 }})" class="w-6 h-6 rounded-full bg-white border flex items-center justify-center text-gray-500 hover:bg-[#8B1E1E] hover:text-white transition text-xs">+</button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="border-t pt-4">
                            <div class="flex justify-between items-center">
                                <span class="font-semibold text-gray-700">Total</span>
                                <span class="text-xl font-bold text-[#8B1E1E]">Rp {{ number_format($this->total, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-8">Keranjang kosong</p>
                        <a href="/#menu" class="block text-center text-[#8B1E1E] hover:text-[#6B1515] text-sm font-medium">Pesan Menu &rarr;</a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @script
    <script>
        $wire.on('waRedirect', (event) => {
            const message = event.message;
            const phone = '6281383604504';
            const url = `https://wa.me/${phone}?text=${encodeURIComponent(message)}`;
            window.open(url, '_blank');
        });
    </script>
    @endscript
</div>
