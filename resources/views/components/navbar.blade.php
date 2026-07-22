@props(['transparent' => true])

<nav
    x-data="{ scrolled: false, mobileOpen: false }"
    @scroll.window="scrolled = window.scrollY > 50"
    class="fixed top-0 left-0 right-0 z-50 transition-all duration-500 ease-out"
    :class="scrolled ? 'bg-white/98 backdrop-blur-md shadow-xl' : 'bg-gradient-to-b from-dark-brown/90 to-transparent'"
>
    <div class="relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20 lg:h-24">
                <a href="/" class="flex items-center gap-3 group">
                    <img src="{{ asset('image/logoweb.png') }}" alt="LAPAU ADRAMA" class="h-16 w-auto">
                    <div class="flex flex-col">
                        <span
                            class="text-xl lg:text-2xl font-bold tracking-tight transition-colors duration-300"
                            :class="scrolled ? 'text-dark-brown' : 'text-white'"
                        >
                            LAPAU <span class="text-secondary">ADRAMA</span>
                        </span>
                        <span
                            class="text-[10px] tracking-[0.3em] uppercase font-medium transition-colors duration-300"
                            :class="scrolled ? 'text-primary/60' : 'text-white/60'"
                        >
                            Rumah Makan Padang
                        </span>
                    </div>
                </a>

                <div class="hidden lg:flex items-center gap-8">
                    @php
                        $navItems = [
                            ['label' => 'Beranda', 'href' => '#home'],
                            ['label' => 'Tentang', 'href' => '#about'],
                            ['label' => 'Menu', 'href' => '#menu'],
                            ['label' => 'Galeri', 'href' => '#gallery'],
                            ['label' => 'Kontak', 'href' => '#contact'],
                        ];
                    @endphp

                    @foreach($navItems as $item)
                        <a
                            href="{{ $item['href'] }}"
                            class="text-sm font-medium tracking-wide transition-colors duration-300 hover:text-secondary relative group"
                            :class="scrolled ? 'text-dark-brown/80 hover:text-primary' : 'text-white/80 hover:text-secondary'"
                        >
                            {{ $item['label'] }}
                            <span class="absolute -bottom-1 left-0 right-0 h-0.5 bg-secondary scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-left"></span>
                        </a>
                    @endforeach

                    <livewire:cart />

                    <a
                        href="#reservation"
                        class="inline-flex items-center px-6 py-2.5 bg-secondary text-dark-brown rounded-full text-sm font-bold tracking-wide uppercase transition-all duration-300 hover:bg-secondary-light hover:shadow-xl hover:shadow-secondary/20 hover:scale-105"
                    >
                        Reservasi
                    </a>
                </div>

                <button
                    @click="mobileOpen = !mobileOpen"
                    class="lg:hidden relative w-10 h-10 flex items-center justify-center rounded-lg transition-colors duration-300"
                    :class="scrolled ? 'text-dark-brown hover:bg-dark-brown/5' : 'text-white hover:bg-white/10'"
                    aria-label="Toggle menu"
                >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path x-show="!mobileOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path x-show="mobileOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <div
            x-show="scrolled"
            x-transition:enter="transition-all duration-500"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            class="h-0.5 songket-border-dark"
        ></div>
    </div>

    <div
        x-show="mobileOpen"
        x-cloak
        @click.away="mobileOpen = false"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 -translate-y-4"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-4"
        class="lg:hidden bg-dark-brown shadow-2xl rounded-2xl mx-4 mt-2 overflow-hidden border border-white/10"
    >
        <div class="py-4 px-2 space-y-1">
            @foreach($navItems as $item)
                <a
                    href="{{ $item['href'] }}"
                    @click="mobileOpen = false"
                    class="block px-4 py-3 rounded-xl text-sm font-medium text-white/80 hover:bg-white/10 hover:text-secondary transition-colors duration-200"
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
            <hr class="my-2 border-white/10">
            <a
                href="#reservation"
                @click="mobileOpen = false"
                class="block mx-2 mt-3 px-6 py-3 bg-secondary text-dark-brown text-center rounded-xl text-sm font-bold hover:bg-secondary-light transition-colors duration-200"
            >
                Reservasi
            </a>
        </div>
    </div>
</nav>
