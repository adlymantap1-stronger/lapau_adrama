<div>
    @if($success)
        <div class="bg-green-50 border border-green-200 rounded-xl p-6 text-center">
            <svg class="w-16 h-16 text-green-500 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <h4 class="text-xl font-bold text-green-800 mb-2">Permintaan Catering Terkirim!</h4>
            <p class="text-green-600">Tim kami akan menghubungi Anda untuk diskusi lebih lanjut.</p>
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
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Acara</label>
                    <input wire:model="event_date" type="date" class="w-full rounded-lg border-gray-300 focus:border-[#8B1E1E] focus:ring-[#8B1E1E]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Estimasi Tamu</label>
                    <input wire:model="estimated_guests" type="number" min="10" class="w-full rounded-lg border-gray-300 focus:border-[#8B1E1E] focus:ring-[#8B1E1E]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Anggaran (opsional)</label>
                    <input wire:model="budget" type="number" class="w-full rounded-lg border-gray-300 focus:border-[#8B1E1E] focus:ring-[#8B1E1E]">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Lokasi Acara</label>
                <textarea wire:model="event_location" rows="2" class="w-full rounded-lg border-gray-300 focus:border-[#8B1E1E] focus:ring-[#8B1E1E]"></textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Preferensi Menu</label>
                <textarea wire:model="menu_preference" rows="3" class="w-full rounded-lg border-gray-300 focus:border-[#8B1E1E] focus:ring-[#8B1E1E]" placeholder="Sebutkan menu favorit atau tema hidangan yang diinginkan..."></textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Permintaan Khusus</label>
                <textarea wire:model="special_requests" rows="3" class="w-full rounded-lg border-gray-300 focus:border-[#8B1E1E] focus:ring-[#8B1E1E]"></textarea>
            </div>
            <button type="submit" class="w-full bg-[#8B1E1E] text-white py-3 rounded-lg font-semibold hover:bg-[#6B1515] transition">Kirim Permintaan Catering</button>
        </form>
    @endif
</div>
