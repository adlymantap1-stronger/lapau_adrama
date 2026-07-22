@props([
    'title' => 'Mengapa Memilih LAPAU ADRAMA',
    'subtitle' => 'Keistimewaan yang Membuat Kami Berbeda',
])

<section class="py-20 lg:py-32 bg-cream relative overflow-hidden">
    <div class="absolute inset-0 minang-pattern"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 text-xs font-semibold tracking-widest uppercase text-primary bg-primary/5 rounded-full mb-4">
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                </svg>
                Keunggulan Kami
            </span>
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-dark-brown mb-4">
                {{ $title }}
            </h2>
            <p class="text-text-light text-lg leading-relaxed">
                {{ $subtitle }}
            </p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @php
                $reasons = [
                    [
                        'icon' => 'M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4',
                        'title' => 'Resep Turun-Temurun',
                        'desc' => 'Setiap bumbu dan teknik memasak diwariskan dari generasi ke generasi, menjaga keaslian rasa Minangkabau yang autentik.',
                        'delay' => '0',
                    ],
                    [
                        'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z',
                        'title' => 'Bahan Alami Berkualitas',
                        'desc' => 'Kami hanya menggunakan bahan-bahan segar dan alami. Santan murni, rempah pilihan, dan daging berkualitas terbaik.',
                        'delay' => '100',
                    ],
                    [
                        'icon' => 'M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z',
                        'title' => 'Dimasak dengan Sepenuh Hati',
                        'desc' => 'Proses memasak rendang memakan waktu berjam-jam, diaduk perlahan dengan penuh kesabaran hingga bumbu meresap sempurna.',
                        'delay' => '200',
                    ],
                    [
                        'icon' => 'M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9',
                        'title' => 'Suasana Khas Minang',
                        'desc' => 'Dekorasi interior terinspirasi dari Rumah Gadang dengan sentuhan modern, menciptakan suasana hangat dan nyaman.',
                        'delay' => '300',
                    ],
                    [
                        'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z',
                        'title' => 'Ramah Keluarga',
                        'desc' => 'Tempat yang sempurna untuk berkumpul bersama keluarga besar, menikmati hidangan Nasi Padang dengan sistem hidang tradisional.',
                        'delay' => '400',
                    ],
                    [
                        'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
                        'title' => 'Penyajian Unik',
                        'desc' => 'Hidangan disajikan dengan gaya khas Padang — piring-piring kecil berjejer di atas meja, menciptakan pengalaman bersantap yang ikonik.',
                        'delay' => '500',
                    ],
                ];
            @endphp

            @foreach($reasons as $reason)
                <div
                    class="group relative p-8 bg-white rounded-2xl shadow-md hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 border border-transparent hover:border-primary/10"
                    x-data="{ loaded: false }"
                    x-init="setTimeout(() => loaded = true, {{ $reason['delay'] }})"
                    :class="loaded ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'"
                    x-transition:enter="transition-all duration-700"
                >
                    <div class="w-14 h-14 bg-gradient-to-br from-primary/10 to-secondary/10 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 group-hover:from-primary group-hover:to-primary-dark transition-all duration-500">
                        <svg class="w-7 h-7 text-primary group-hover:text-white transition-colors duration-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $reason['icon'] }}" />
                        </svg>
                    </div>

                    <h3 class="text-lg font-bold text-dark-brown group-hover:text-primary transition-colors duration-300 mb-3">
                        {{ $reason['title'] }}
                    </h3>

                    <p class="text-sm text-text-light leading-relaxed">
                        {{ $reason['desc'] }}
                    </p>
                </div>
            @endforeach
        </div>
    </div>
</section>
