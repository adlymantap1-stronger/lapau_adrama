<div x-data="{ open: false, badge: @js($this->cartCount) }"
     x-on:cart-changed.window="badge = $event.detail.count"
     class="relative">
    <button @click="open = !open; if (open) $wire.loadCart()" class="relative p-2 text-gray-700 hover:text-[#8B1E1E] transition">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
        <template x-if="badge > 0">
            <span class="absolute -top-1 -right-1 bg-[#8B1E1E] text-white text-xs w-5 h-5 rounded-full flex items-center justify-center" x-text="badge"></span>
        </template>
    </button>

    <div x-show="open" @click.outside="open = false" class="absolute right-0 top-12 w-96 bg-white rounded-xl shadow-2xl border z-50" x-transition>
        <div class="p-5">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Keranjang Pesanan</h3>

            @if(count($items) === 0)
                <p class="text-gray-500 text-center py-8">Keranjang masih kosong</p>
            @else
                <div class="space-y-3 max-h-80 overflow-y-auto">
                    @foreach($items as $id => $item)
                        <div class="flex items-center justify-between bg-[#F8F5F0] rounded-lg p-3">
                            <div class="flex-1">
                                <h4 class="font-semibold text-gray-800 text-sm">{{ $item['name'] }}</h4>
                                <p class="text-[#D4A017] font-bold text-sm">Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <button wire:click="updateQuantity({{ $id }}, {{ $item['quantity'] - 1 }})" class="w-7 h-7 rounded-full bg-white border flex items-center justify-center text-gray-600 hover:bg-[#8B1E1E] hover:text-white transition text-sm">-</button>
                                <span class="w-8 text-center font-medium">{{ $item['quantity'] }}</span>
                                <button wire:click="updateQuantity({{ $id }}, {{ $item['quantity'] + 1 }})" class="w-7 h-7 rounded-full bg-white border flex items-center justify-center text-gray-600 hover:bg-[#8B1E1E] hover:text-white transition text-sm">+</button>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="border-t mt-4 pt-4">
                    <div class="flex justify-between items-center mb-4">
                        <span class="font-semibold text-gray-700">Total</span>
                        <span class="text-xl font-bold text-[#8B1E1E]">Rp {{ number_format($this->total, 0, ',', '.') }}</span>
                    </div>
                    <a href="/checkout" class="block w-full bg-[#8B1E1E] text-white text-center py-3 rounded-lg font-semibold hover:bg-[#6B1515] transition">
                        Lanjut ke Checkout
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
