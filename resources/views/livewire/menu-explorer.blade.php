<div>
    <div class="text-center max-w-3xl mx-auto mb-10">
        <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-3">
            Jelajahi <span class="text-[#D4A017]">Menu</span> Kami
        </h2>
        <p class="text-gray-500">Berbagai hidangan autentik Minangkabau siap memanjakan lidah Anda</p>
    </div>

    {{-- Best Seller --}}
    @php
        $bestSellers = $groupedMenus->flatten()->filter(fn($m) => $m->is_best_seller);
    @endphp
    @if($bestSellers->isNotEmpty() && is_null($selectedCategory))
    <div class="mb-10">
        <div class="flex items-center gap-2.5 mb-5">
            <span class="bg-[#D4A017] text-white text-[11px] px-2.5 py-0.5 rounded-full font-semibold">Best Seller</span>
            <h3 class="text-lg font-bold text-gray-900">Paling Laris</h3>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 items-stretch">
            @foreach($bestSellers as $menu)
                @php
                    $bestImages = [
                        'Rendang Daging' => 'rendang.webp',
                        'Ayam Pop' => 'ayampop.png',
                        'Sate Padang' => 'satepadang.jpeg',
                        'Dendeng Balado' => 'dendengbalado.jpg',
                        'Gulai Tunjang' => 'gulaitunjang.webp',
                        'Sambal Ijo' => 'sambalijo.avif',
                        'Gulai Kepala Ikan' => 'gulaikepalaikan.jpg',
                        'Teh Talua' => 'tehtalua.jpg',
                    ];
                    $img = $bestImages[$menu->name] ?? ($menu->image ?? '');
                @endphp
                <div class="flex flex-col h-full bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition-all duration-300 group ring-1 ring-[#D4A017]/25">
                    <div class="relative aspect-[4/3] bg-[#F8F5F0] overflow-hidden shrink-0">
                        <img src="{{ asset('image/' . $img) }}"
                             alt="{{ $menu->name }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        <div class="absolute top-2.5 right-2.5 flex gap-1.5">
                            <span class="bg-[#D4A017] text-white text-[11px] px-2 py-0.5 rounded-full font-semibold">Best Seller</span>
                        </div>
                    </div>
                    <div class="p-4 flex flex-col flex-1">
                        <h4 class="text-sm font-bold text-gray-800 mb-1">{{ $menu->name }}</h4>
                        <span class="text-[#D4A017] font-bold text-sm mb-2">Rp{{ number_format($menu->price, 0, ',', '.') }}</span>
                        <p class="text-xs text-gray-400 leading-relaxed line-clamp-2 mb-3">{{ $menu->description }}</p>
                        <div class="mt-auto flex items-center justify-between">
                            @if($menu->is_spicy)
                                <span class="text-red-500 text-[11px] font-medium">Pedas 🌶️</span>
                            @else
                                <span></span>
                            @endif
                            <button wire:click="addToCart({{ $menu->id }})"
                                    class="bg-[#8B1E1E] text-white px-3.5 py-1.5 rounded-lg text-xs font-semibold hover:bg-[#6B1515] transition">
                                + Tambah
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Filter --}}
    <div class="flex flex-wrap gap-3 mb-10 justify-center">
        <button wire:click="selectCategory(null)"
                class="px-6 py-2.5 rounded-full text-sm font-medium transition-all duration-300
                       {{ is_null($selectedCategory) ? 'bg-[#8B1E1E] text-white shadow-lg shadow-[#8B1E1E]/20' : 'bg-white text-gray-600 hover:bg-[#8B1E1E]/5 hover:text-[#8B1E1E] border border-gray-200' }}">
            Semua Menu
        </button>
        @foreach($categories as $category)
            <button wire:click="selectCategory('{{ $category->slug }}')"
                    class="px-6 py-2.5 rounded-full text-sm font-medium transition-all duration-300
                           {{ $selectedCategory === $category->slug ? 'bg-[#8B1E1E] text-white shadow-lg shadow-[#8B1E1E]/20' : 'bg-white text-gray-600 hover:bg-[#8B1E1E]/5 hover:text-[#8B1E1E] border border-gray-200' }}">
                {{ $category->name }}
            </button>
        @endforeach
    </div>

    {{-- Semua Menu --}}
    <div>
        @forelse($groupedMenus as $categoryName => $menus)
            <div class="{{ !$loop->first ? 'mt-12' : '' }}">
                <h3 class="text-xl font-bold text-[#8B1E1E] mb-5 pb-2 border-b border-[#D4A017]/30">
                    {{ $categoryName }}
                    <span class="text-sm text-gray-400 font-normal ml-2">({{ $menus->count() }})</span>
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 items-stretch">
                    @foreach($menus as $menu)
                        @php
                            $menuImages = [
                                'Rendang Daging' => 'rendang.webp',
                                'Rendang Ayam' => 'rendangayam.jpg',
                                'Rendang Jeroan' => 'rendangjeroan.jpg',
                                'Ayam Pop' => 'ayampop.png',
                                'Ayam Bakar' => 'ayambakar.avif',
                                'Ayam Gulai' => 'ayampop.png',
                                'Sate Padang' => 'satepadang.jpeg',
                                'Gulai Tunjang' => 'gulaitunjang.webp',
                                'Gulai Nangka' => 'gulainangka.jpeg',
                                'Gulai Daun Singkong' => 'gulaidaunsingkong.jpg',
                                'Dendeng Balado' => 'dendengbalado.jpg',
                                'Dendeng Batokok' => 'dendengbatokok.jpg',
                                'Gulai Kepala Ikan' => 'gulaikepalaikan.jpg',
                                'Ikan Bakar' => 'Ikan-Bakar-Padang.jpg',
                                'Udang Balado' => 'udangbalado.webp',
                                'Sambal Ijo' => 'sambalijo.avif',
                                'Sambal Balado' => 'sambalado.avif',
                                'Sayur Pakis' => 'sambalijo.avif',
                                'Teh Talua' => 'tehtalua.jpg',
                                'Es Kelapa Muda' => 'eskelapamuda.jpeg',
                                'Es Teh Manis' => 'estehmanis.jpg',
                                'Kopi Sanger' => 'kopisanger.webp',
                            ];
                            $img = $menuImages[$menu->name] ?? ($menu->image ?? '');
                        @endphp
                        <div class="flex flex-col h-full bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition-all duration-300 group">
                            <div class="relative aspect-[4/3] {{ $menu->name === 'Kopi Sanger' ? 'bg-white' : 'bg-[#F8F5F0]' }} overflow-hidden shrink-0">
                                <img src="{{ asset('image/' . $img) }}"
                                     alt="{{ $menu->name }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                <div class="absolute top-2.5 right-2.5 flex gap-1.5">
                                    @if($menu->is_best_seller)
                                        <span class="bg-[#D4A017] text-white text-[11px] px-2 py-0.5 rounded-full font-semibold">Best Seller</span>
                                    @endif
                                    @if($menu->is_new)
                                        <span class="bg-green-500 text-white text-[11px] px-2 py-0.5 rounded-full font-semibold">Baru</span>
                                    @endif
                                </div>
                            </div>
                            <div class="p-4 flex flex-col flex-1">
                                <h4 class="text-sm font-bold text-gray-800 mb-1">{{ $menu->name }}</h4>
                                <span class="text-[#D4A017] font-bold text-sm mb-2">Rp{{ number_format($menu->price, 0, ',', '.') }}</span>
                                <p class="text-xs text-gray-400 leading-relaxed line-clamp-2 mb-3">{{ $menu->description }}</p>
                                <div class="mt-auto flex items-center justify-between">
                                    @if($menu->is_spicy)
                                        <span class="text-red-500 text-[11px] font-medium">Pedas 🌶️</span>
                                    @else
                                        <span></span>
                                    @endif
                                    <button wire:click="addToCart({{ $menu->id }})"
                                            class="bg-[#8B1E1E] text-white px-3.5 py-1.5 rounded-lg text-xs font-semibold hover:bg-[#6B1515] transition">
                                        + Tambah
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <div class="text-center py-16">
                <p class="text-gray-400">Tidak ada menu yang ditemukan.</p>
            </div>
        @endforelse
    </div>
</div>
