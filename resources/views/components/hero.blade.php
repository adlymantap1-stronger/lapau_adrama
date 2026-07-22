@props([
    'title' => 'LAPAU ADRAMA',
    'subtitle' => 'Raso Minang,<br>Serasa Pulang Kampuang.',
    'description' => 'Authentic Minang cuisine with rich traditional flavors served in a modern dining experience.',
])

<section id="home" class="relative min-h-screen flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0">
        <img
            src="{{ asset('image/Hero.webp') }}"
            alt="Rendang Daging - Authentic Padang Cuisine"
            class="w-full h-full object-cover"
            loading="eager"
        >
        <div class="absolute inset-0 bg-gradient-to-b from-dark-brown/80 via-dark-brown/60 to-dark-brown/90"></div>
    </div>

    <div class="absolute inset-0 opacity-[0.03]">
        <svg class="w-full h-full" viewBox="0 0 1440 900" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0,600 C240,500 480,700 720,550 C960,400 1200,600 1440,500 L1440,900 L0,900 Z" fill="#D4A017"/>
            <path d="M0,700 C240,600 480,800 720,650 C960,500 1200,700 1440,600 L1440,900 L0,900 Z" fill="#8B1E1E"/>
        </svg>
    </div>

    <div class="absolute bottom-0 left-0 right-0 h-32 bg-gradient-to-t from-cream to-transparent"></div>

    <div class="relative z-10 text-center px-4 sm:px-6 lg:px-8 max-w-5xl mx-auto pt-20">
        <div class="animate-fade-up">
            <div class="inline-flex items-center gap-3 px-6 py-2 mb-6 bg-white/10 backdrop-blur-sm rounded-full border border-secondary/30">
                <svg class="w-4 h-4 text-secondary" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                </svg>
                <span class="text-xs font-semibold tracking-[0.2em] uppercase text-secondary">
                    Rumah Makan Padang Authentic
                </span>
            </div>
        </div>

        <h1 class="text-5xl sm:text-6xl md:text-7xl lg:text-8xl xl:text-9xl font-extrabold text-white leading-none mb-4 animate-fade-up" style="animation-delay: 0.15s">
            {{ $title }}
        </h1>

        <p class="text-xl sm:text-2xl md:text-3xl lg:text-4xl font-light text-secondary leading-tight mb-8 animate-fade-up" style="animation-delay: 0.25s">
            {!! $subtitle !!}
        </p>

        <p class="text-base sm:text-lg text-white/70 max-w-2xl mx-auto mb-12 animate-fade-up leading-relaxed" style="animation-delay: 0.35s">
            {{ $description }}
        </p>

        <div class="flex flex-col sm:flex-row items-center justify-center gap-4 animate-fade-up" style="animation-delay: 0.45s">
            <a
                href="#menu"
                class="group relative inline-flex items-center gap-2 px-8 py-4 bg-secondary text-dark-brown rounded-full text-sm font-bold tracking-wide uppercase transition-all duration-300 hover:bg-secondary-light hover:shadow-2xl hover:shadow-secondary/30 hover:scale-105 overflow-hidden"
            >
                <span class="relative z-10">Lihat Menu</span>
                <svg class="relative z-10 w-5 h-5 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                </svg>
            </a>

            <a
                href="#about"
                class="inline-flex items-center gap-2 px-8 py-4 border-2 border-white/30 text-white rounded-full text-sm font-bold tracking-wide uppercase transition-all duration-300 hover:bg-white/10 hover:border-secondary/50"
            >
                Tentang Kami
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                </svg>
            </a>
        </div>
    </div>

    <div class="absolute bottom-12 left-1/2 -translate-x-1/2 animate-bounce">
        <a href="#about" class="text-white/40 hover:text-secondary transition-colors duration-300">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7" />
            </svg>
        </a>
    </div>
</section>
