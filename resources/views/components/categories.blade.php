@props([
    'title' => 'Jelajahi Kategori Kami',
    'subtitle' => 'Dari hidangan utama hingga minuman segar khas Minang',
])

<section class="py-20 lg:py-32 bg-white relative overflow-hidden">
    <div class="absolute inset-0 minang-pattern"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 text-xs font-semibold tracking-widest uppercase text-primary bg-primary/5 rounded-full mb-4">
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                </svg>
                Kategori
            </span>
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-dark-brown mb-4">
                {{ $title }}
            </h2>
            <p class="text-text-light text-lg leading-relaxed">
                {{ $subtitle }}
            </p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">
            @php
                $categories = [
                    [
                        'name' => 'Rendang & Gulai',
                        'count' => '3 Hidangan',
                        'icon' => 'chef_hat',
                        'desc' => 'Rendang, Gulai Tunjang, Gulai Kepala Ikan',
                        'gradient' => 'from-primary/20 to-primary/5',
                        'border' => 'border-primary/20',
                        'delay' => '0',
                    ],
                    [
                        'name' => 'Ayam & Ikan',
                        'count' => '2 Hidangan',
                        'icon' => 'drumstick',
                        'desc' => 'Ayam Pop, Gulai Kepala Ikan',
                        'gradient' => 'from-secondary/20 to-secondary/5',
                        'border' => 'border-secondary/20',
                        'delay' => '100',
                    ],
                    [
                        'name' => 'Sambal & Sayur',
                        'count' => '1 Hidangan',
                        'icon' => 'chili_pepper',
                        'desc' => 'Dendeng Balado, Sambal Ijo',
                        'gradient' => 'from-red-500/20 to-red-500/5',
                        'border' => 'border-red-500/20',
                        'delay' => '200',
                    ],
                    [
                        'name' => 'Minuman Segar',
                        'count' => 'Segera Hadir',
                        'icon' => 'drink',
                        'desc' => 'Es Teh, Teh Talua, Es Kelapa Muda',
                        'gradient' => 'from-green-500/20 to-green-500/5',
                        'border' => 'border-green-500/20',
                        'delay' => '300',
                    ],
                ];
            @endphp

            @foreach($categories as $category)
                <a href="#menu"
                    class="group relative p-8 rounded-2xl bg-gradient-to-br {{ $category['gradient'] }} border {{ $category['border'] }} hover:bg-gradient-to-br hover:from-primary hover:to-primary-dark hover:border-primary transition-all duration-500 cursor-pointer"
                    x-data="{ loaded: false }"
                    x-init="setTimeout(() => loaded = true, {{ $category['delay'] }})"
                    :class="loaded ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'"
                    x-transition:enter="transition-all duration-700"
                >
                    <div class="text-4xl mb-4 group-hover:scale-110 transition-transform duration-500 inline-block">
                        @if($category['icon'] == 'chef_hat')
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09ZM18.259 8.715 18 9.75l-.259-1.035a3.375 3.375 0 0 0-2.476-2.476L14.25 6l1.035-.259a3.375 3.375 0 0 0 2.476-2.476L18 2.25l.259 1.035a3.375 3.375 0 0 0 2.476 2.476L21.75 6l-1.035.259a3.375 3.375 0 0 0-2.476 2.476Z"/>
                            </svg>
                        @elseif($category['icon'] == 'drumstick')
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487a2.25 2.25 0 0 1 3.182 0l.47.47a2.25 2.25 0 0 1 0 3.182l-6.364 6.364a2.25 2.25 0 0 1-3.182 0l-.47-.47a2.25 2.25 0 0 1 0-3.182l6.364-6.364Zm-10.75 10.75a2.25 2.25 0 0 1 3.182 0l.47.47a2.25 2.25 0 0 1 0 3.182l-6.364 6.364a2.25 2.25 0 0 1-3.182 0l-.47-.47a2.25 2.25 0 0 1 0-3.182l6.364-6.364Z"/>
                            </svg>
                        @elseif($category['icon'] == 'chili_pepper')
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0-10.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.75c0 5.592 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.57-.598-3.75h-.152A11.96 11.96 0 0 1 12 2.714ZM12 2.714A11.959 11.959 0 0 1 20.402 6"/>
                            </svg>
                        @elseif($category['icon'] == 'drink')
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a5.969 5.969 0 0 1-.474-.065 4.48 4.48 0 0 0 .978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z"/>
                            </svg>
                        @endif
                    </div>

                    <h3 class="text-xl font-bold text-dark-brown group-hover:text-white transition-colors duration-300 mb-2">
                        {{ $category['name'] }}
                    </h3>

                    <p class="text-sm text-text-light group-hover:text-white/70 transition-colors duration-300 mb-3">
                        {{ $category['desc'] }}
                    </p>

                    <span class="inline-flex items-center gap-1 text-xs font-semibold text-primary group-hover:text-secondary transition-colors duration-300">
                        {{ $category['count'] }}
                        <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </span>
                    </a>
            @endforeach
        </div>
    </div>
</section>
