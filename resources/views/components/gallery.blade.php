@props([
    'title' => 'Galeri Kuliner',
    'subtitle' => 'Nikmati keindahan hidangan dan suasana LAPAU ADRAMA',
])

<section id="gallery" class="py-20 lg:py-32 bg-white relative overflow-hidden">
    <div class="absolute inset-0 minang-pattern"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 text-xs font-semibold tracking-widest uppercase text-primary bg-primary/5 rounded-full mb-4">
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                Galeri
            </span>
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-dark-brown mb-4">
                {{ $title }}
            </h2>
            <p class="text-text-light text-lg leading-relaxed">
                {{ $subtitle }}
            </p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" x-data="galleryLightbox()">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6">
            @php
                $galleryItems = [
                    ['src' => asset('image/rendang.webp'), 'span' => 'row-span-2', 'label' => 'Rendang Daging', 'delay' => '0'],
                    ['src' => asset('image/ayampop.png'), 'span' => '', 'label' => 'Ayam Pop', 'delay' => '100'],
                    ['src' => asset('image/dendengbalado.jpg'), 'span' => '', 'label' => 'Dendeng Balado', 'delay' => '200'],
                    ['src' => asset('image/gulaitunjang.webp'), 'span' => '', 'label' => 'Gulai Tunjang', 'delay' => '300'],
                    ['src' => asset('image/satepadang.jpeg'), 'span' => '', 'label' => 'Sate Padang', 'delay' => '400'],
                    ['src' => asset('image/rendangayam.jpg'), 'span' => '', 'label' => 'Rendang Ayam', 'delay' => '500'],
                    ['src' => asset('image/gulaikepalaikan.jpg'), 'span' => 'row-span-2', 'label' => 'Gulai Kepala Ikan', 'delay' => '600'],
                    ['src' => asset('image/sambalijo.avif'), 'span' => '', 'label' => 'Sambal Ijo', 'delay' => '700'],
                    ['src' => asset('image/dendengbatokok.jpg'), 'span' => '', 'label' => 'Dendeng Batokok', 'delay' => '800'],
                    ['src' => asset('image/Ikan-Bakar-Padang.jpg'), 'span' => '', 'label' => 'Ikan Bakar', 'delay' => '900'],
                    ['src' => asset('image/ayambakar.avif'), 'span' => '', 'label' => 'Ayam Bakar', 'delay' => '1000'],
                    ['src' => asset('image/tehtalua.jpg'), 'span' => '', 'label' => 'Teh Talua', 'delay' => '1100'],
                ];
            @endphp

            @foreach($galleryItems as $index => $item)
                <div
                    class="relative overflow-hidden rounded-xl group cursor-pointer {{ $item['span'] }}"
                    x-data="{ loaded: false }"
                    x-init="setTimeout(() => loaded = true, {{ $item['delay'] }})"
                    :class="loaded ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'"
                    x-transition:enter="transition-all duration-700"
                    @click="open({{ $index }})"
                >
                    <img
                        src="{{ $item['src'] }}"
                        alt="{{ $item['label'] }}"
                        class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                        loading="lazy"
                    >
                    <div class="absolute inset-0 bg-gradient-to-t from-dark-brown/80 via-dark-brown/30 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex items-end p-6">
                        <div class="transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                            <span class="text-white font-bold text-lg block">{{ $item['label'] }}</span>
                            <span class="text-secondary text-sm font-medium">Klik untuk lihat</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Lightbox --}}
        <template x-if="show">
            <div
                class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 p-4"
                @click.self="close()"
                x-transition:enter="transition-opacity duration-300"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition-opacity duration-300"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
            >
                <button
                    @click="close()"
                    class="absolute top-4 right-4 text-white/80 hover:text-white transition z-10"
                >
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>

                <button
                    @click="prev()"
                    class="absolute left-2 sm:left-4 top-1/2 -translate-y-1/2 text-white/80 hover:text-white transition z-10 bg-white/10 rounded-full p-2 hover:bg-white/20"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </button>

                <button
                    @click="next()"
                    class="absolute right-2 sm:right-4 top-1/2 -translate-y-1/2 text-white/80 hover:text-white transition z-10 bg-white/10 rounded-full p-2 hover:bg-white/20"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </button>

                {{-- Image counter --}}
                <div class="absolute bottom-4 left-1/2 -translate-x-1/2 text-white/60 text-sm font-medium z-10">
                    <span x-text="current + 1"></span> / <span x-text="items.length"></span>
                </div>

                {{-- Image container with slide --}}
                <div class="max-w-2xl w-full relative overflow-hidden rounded-lg" style="max-height: 65vh;">
                    <img
                        :key="current"
                        :src="items[current].src"
                        :alt="items[current].label"
                        class="w-full max-h-[65vh] object-contain rounded-lg"
                        :class="slideClass"
                        style="animation-duration: 0.3s;"
                    >
                    <p class="text-center text-white/80 mt-2 text-sm font-medium" x-text="items[current].label"></p>
                </div>
            </div>
        </template>
    </div>

    <style>
        @keyframes slideInRight {
            from { transform: translateX(40px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        @keyframes slideInLeft {
            from { transform: translateX(-40px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        .slide-right {
            animation: slideInRight 0.3s ease-out;
        }
        .slide-left {
            animation: slideInLeft 0.3s ease-out;
        }
    </style>

    <script>
        function galleryLightbox() {
            return {
                show: false,
                current: 0,
                slideClass: '',
                items: [
                    @foreach($galleryItems as $item)
                        { src: '{{ $item['src'] }}', label: '{{ $item['label'] }}' }{{ $loop->last ? '' : ',' }}
                    @endforeach
                ],
                open(index) {
                    this.current = index;
                    this.slideClass = '';
                    this.show = true;
                    document.body.style.overflow = 'hidden';
                },
                close() {
                    this.show = false;
                    document.body.style.overflow = '';
                },
                next() {
                    this.slideClass = '';
                    requestAnimationFrame(() => {
                        this.current = (this.current + 1) % this.items.length;
                        this.slideClass = 'slide-right';
                    });
                },
                prev() {
                    this.slideClass = '';
                    requestAnimationFrame(() => {
                        this.current = (this.current - 1 + this.items.length) % this.items.length;
                        this.slideClass = 'slide-left';
                    });
                }
            }
        }
    </script>
</section>
