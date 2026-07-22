@props([
    'title' => 'Siap Menikmati Hidangan Autentik Minangkabau?',
    'subtitle' => 'Pesan meja sekarang dan nikmati pengalaman bersantap yang tak terlupakan di LAPAU ADRAMA.',
    'buttonText' => 'Buat Reservasi',
])

<section id="reservation" class="relative py-20 lg:py-32 overflow-hidden">
    <div class="absolute inset-0">
        <img
            src="{{ asset('image/About.jpg') }}"
            alt="Suasana Makan Malam LAPAU ADRAMA"
            class="w-full h-full object-cover"
            loading="lazy"
        >
        <div class="absolute inset-0 bg-gradient-to-r from-dark-brown/95 via-dark-brown/90 to-dark-brown/85"></div>
    </div>

    <div class="absolute inset-0 opacity-[0.08]">
        <svg class="w-full h-full" viewBox="0 0 1440 900" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0,600 C240,500 480,700 720,550 C960,400 1200,600 1440,500 L1440,900 L0,900 Z" fill="#D4A017"/>
            <path d="M0,700 C240,600 480,800 720,650 C960,500 1200,700 1440,600 L1440,900 L0,900 Z" fill="#8B1E1E"/>
        </svg>
    </div>

    <div class="absolute top-0 left-0 right-0 h-1 songket-border-dark"></div>

    <div class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div x-data="{ loaded: false }" x-init="loaded = true" :class="loaded ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" x-transition:enter="transition-all duration-700">
                <span class="inline-flex items-center gap-2 px-4 py-1.5 text-xs font-semibold tracking-widest uppercase text-secondary bg-white/5 backdrop-blur-sm rounded-full border border-secondary/20 mb-6">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    Reservasi
                </span>

                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white mb-6 leading-tight">
                    {{ $title }}
                </h2>

                <p class="text-lg text-white/70 max-w-2xl mx-auto mb-10 leading-relaxed">
                    {{ $subtitle }}
                </p>

                <div class="flex flex-wrap items-center gap-8 text-white/60">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>Jl. Sudirman No. 123, Padang</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Buka Setiap Hari: 10:00 - 22:00</span>
                    </div>
                </div>
            </div>

            <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-8 border border-white/10" x-data="{ loaded: false }" x-init="setTimeout(() => loaded = true, 200)" :class="loaded ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" x-transition:enter="transition-all duration-700">
                <h3 class="text-xl font-bold text-white mb-6">Form Reservasi</h3>
                <livewire:reservation-form />
            </div>
        </div>
    </div>
</section>
