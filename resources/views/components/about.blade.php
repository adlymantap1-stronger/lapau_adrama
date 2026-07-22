@props([
    'image' => '',
    'title' => 'Warisan Rasa Minangkabau',
    'subtitle' => 'Menghadirkan Keaslian Masakan Padang sejak 1998',
])

<section id="about" class="py-20 lg:py-32 bg-white relative overflow-hidden">
    <div class="absolute inset-0 minang-pattern"></div>

    <div class="absolute top-0 left-0 right-0 h-1 songket-border"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12 lg:gap-20 items-center">
            <div class="relative order-2 lg:order-1" x-data="{ loaded: false }" x-init="loaded = true">
                <div
                    class="relative overflow-hidden rounded-2xl shadow-2xl"
                    :class="loaded ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'"
                    x-transition:enter="transition-all duration-700"
                >
                    <img
                        src="{{ $image ?: asset('image/About.jpg') }}"
                        alt="Suasana LAPAU ADRAMA"
                        class="w-full h-[400px] lg:h-[600px] object-cover"
                        loading="lazy"
                    >
                    <div class="absolute inset-0 bg-gradient-to-t from-dark-brown/30 to-transparent"></div>
                </div>

                <div class="absolute -bottom-4 -right-4 w-40 h-40 border-2 border-secondary/30 rounded-2xl -z-10 hidden lg:block"></div>
                <div class="absolute -top-4 -left-4 w-28 h-28 bg-primary/5 rounded-2xl -z-10 hidden lg:block"></div>
            </div>

            <div class="space-y-6 lg:space-y-8 order-1 lg:order-2" x-data="{ loaded: false }" x-init="setTimeout(() => loaded = true, 200)">
                <div :class="loaded ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" x-transition:enter="transition-all duration-700">
                    <span class="inline-flex items-center gap-2 px-4 py-1.5 text-xs font-semibold tracking-widest uppercase text-primary bg-primary/5 rounded-full">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                        </svg>
                    Tentang LAPAU ADRAMA
                    </span>
                </div>

                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-dark-brown leading-tight" :class="loaded ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" x-transition:enter="transition-all duration-700 delay-100">
                    {{ $title }}
                </h2>

                <p class="text-secondary font-semibold text-lg" :class="loaded ? 'opacity-100' : 'opacity-0'" x-transition:enter="transition-all duration-700 delay-150">
                    {{ $subtitle }}
                </p>

                <div class="space-y-4 text-text-light leading-relaxed" :class="loaded ? 'opacity-100' : 'opacity-0'" x-transition:enter="transition-all duration-700 delay-200">
                    <p>
                        <strong class="text-dark-brown">LAPAU ADRAMA</strong> berdiri sejak 1998, menghadirkan cita rasa autentik masakan Minangkabau yang diwariskan turun-temurun. Setiap hidangan adalah cerminan filosofi <em class="text-primary">"Alam Takambang Jadi Guru"</em> — alam semesta adalah guru kami.
                    </p>
                    <p>
                        Dari dapur tradisional kami, para chef berpengalaman meracik bumbu-bumbu pilihan dengan teknik memasak khas Minang yang telah disempurnakan selama puluhan tahun. Rendang yang dimasak perlahan, gulai yang kaya rempah, dan sambal ijo yang segar — semua disajikan dengan penuh kehangatan.
                    </p>
                    <p>
                        Di LAPAU ADRAMA, kami percaya bahwa setiap suapan membawa cerita. Suasana makan bersama keluarga, canda tawa di meja makan, dan kenangan yang tercipta — itulah yang membuat masakan Minang terasa begitu istimewa.
                    </p>
                </div>

                <div class="flex flex-wrap gap-8 pt-4" :class="loaded ? 'opacity-100' : 'opacity-0'" x-transition:enter="transition-all duration-700 delay-300">
                    <div class="text-center">
                        <div class="text-3xl lg:text-4xl font-bold text-primary">25+</div>
                        <div class="text-sm text-text-light mt-1">Tahun Berdiri</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl lg:text-4xl font-bold text-primary">150+</div>
                        <div class="text-sm text-text-light mt-1">Menu Autentik</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl lg:text-4xl font-bold text-primary">50K+</div>
                        <div class="text-sm text-text-light mt-1">Pelanggan Puas</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
