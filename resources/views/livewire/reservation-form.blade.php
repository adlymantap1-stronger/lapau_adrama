<div>
    @if($success)
        <div class="bg-green-50 border border-green-200 rounded-xl p-6 text-center">
            <svg class="w-16 h-16 text-green-500 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <h4 class="text-xl font-bold text-green-800 mb-2">Reservasi Berhasil!</h4>
            <p class="text-green-600 mb-4">Kami akan menghubungi Anda untuk konfirmasi.</p>
            <button wire:click="$set('success', false)" class="bg-[#8B1E1E] text-white px-6 py-2 rounded-lg hover:bg-[#6B1515] transition">Reservasi Lagi</button>
        </div>
    @else
        <form wire:submit="submit" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-white/80 mb-1">Nama Lengkap</label>
                    <input wire:model="name" type="text" class="w-full rounded-lg bg-white border border-gray-200 text-gray-900 placeholder-gray-400 focus:border-[#8B1E1E] focus:ring-[#8B1E1E] px-4 py-3">
                    @error('name') <p class="text-red-300 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-white/80 mb-1">No. Telepon</label>
                    <input wire:model="phone" type="text" class="w-full rounded-lg bg-white border border-gray-200 text-gray-900 placeholder-gray-400 focus:border-[#8B1E1E] focus:ring-[#8B1E1E] px-4 py-3">
                    @error('phone') <p class="text-red-300 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-white/80 mb-1">Email (opsional)</label>
                    <input wire:model="email" type="email" class="w-full rounded-lg bg-white border border-gray-200 text-gray-900 placeholder-gray-400 focus:border-[#8B1E1E] focus:ring-[#8B1E1E] px-4 py-3">
                </div>
                <div>
                    <label class="block text-sm font-medium text-white/80 mb-1">Jumlah Tamu</label>
                    <select wire:model="guests" class="w-full rounded-lg bg-white border border-gray-200 text-gray-900 focus:border-[#8B1E1E] focus:ring-[#8B1E1E] px-4 py-3">
                        <option value="1">1 Orang</option>
                        <option value="2" selected>2 Orang</option>
                        <option value="3">3 Orang</option>
                        <option value="4">4 Orang</option>
                        <option value="5">5 Orang</option>
                        <option value="6">6 Orang</option>
                        <option value="7">7 Orang</option>
                        <option value="8">8 Orang</option>
                        <option value="10">10 Orang</option>
                        <option value="15">15 Orang</option>
                        <option value="20">20+ Orang</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-white/80 mb-1">Tanggal</label>
                    <input wire:model="date" type="date" class="w-full rounded-lg bg-white border border-gray-200 text-gray-900 focus:border-[#8B1E1E] focus:ring-[#8B1E1E] px-4 py-3">
                </div>
                <div>
                    <label class="block text-sm font-medium text-white/80 mb-1">Waktu</label>
                    <input wire:model="time" type="time" class="w-full rounded-lg bg-white border border-gray-200 text-gray-900 focus:border-[#8B1E1E] focus:ring-[#8B1E1E] px-4 py-3">
                </div>
                <div>
                    <label class="block text-sm font-medium text-white/80 mb-1">Tempat Duduk</label>
                    <select wire:model="seating" class="w-full rounded-lg bg-white border border-gray-200 text-gray-900 focus:border-[#8B1E1E] focus:ring-[#8B1E1E] px-4 py-3">
                        <option value="indoor">Indoor (AC)</option>
                        <option value="outdoor">Outdoor (Teras)</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-white/80 mb-1">Catatan Khusus</label>
                <textarea wire:model="special_requests" rows="3" class="w-full rounded-lg bg-white border border-gray-200 text-gray-900 placeholder-gray-400 focus:border-[#8B1E1E] focus:ring-[#8B1E1E] resize-none px-4 py-3"></textarea>
            </div>
            <button type="submit" class="w-full bg-[#8B1E1E] text-white py-3 rounded-lg font-semibold hover:bg-[#6B1515] transition">Buat Reservasi</button>
        </form>
    @endif
</div>
