<div>
    @if($success)
        <div class="bg-green-50 border border-green-200 rounded-xl p-6 text-center">
            <svg class="w-16 h-16 text-green-500 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <h4 class="text-xl font-bold text-green-800 mb-2">Pesanan Delivery Berhasil!</h4>
            <p class="text-green-600">Pesanan akan segera diantar ke alamat Anda.</p>
        </div>
    @else
        <form wire:submit="submit" class="space-y-5">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                    <input wire:model="name" type="text" class="w-full rounded-lg border-gray-300 focus:border-[#8B1E1E] focus:ring-[#8B1E1E]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">No. Telepon</label>
                    <input wire:model="phone" type="text" class="w-full rounded-lg border-gray-300 focus:border-[#8B1E1E] focus:ring-[#8B1E1E]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap</label>
                    <textarea wire:model="address" rows="2" class="w-full rounded-lg border-gray-300 focus:border-[#8B1E1E] focus:ring-[#8B1E1E]"></textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Link Google Maps (opsional)</label>
                    <input wire:model="maps_link" type="url" class="w-full rounded-lg border-gray-300 focus:border-[#8B1E1E] focus:ring-[#8B1E1E]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Waktu Pengantaran</label>
                    <input wire:model="delivery_time" type="time" class="w-full rounded-lg border-gray-300 focus:border-[#8B1E1E] focus:ring-[#8B1E1E]">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Catatan</label>
                <textarea wire:model="notes" rows="3" class="w-full rounded-lg border-gray-300 focus:border-[#8B1E1E] focus:ring-[#8B1E1E]"></textarea>
            </div>
            <button type="submit" class="w-full bg-[#8B1E1E] text-white py-3 rounded-lg font-semibold hover:bg-[#6B1515] transition">Pesan Delivery</button>
        </form>
    @endif
</div>
