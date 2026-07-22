@props([
    'title' => 'Proses Memasak Tradisional',
    'subtitle' => 'Dari Dapur Tradisional ke Meja Makan Anda',
])

<section class="py-20 lg:py-32 bg-dark-brown relative overflow-hidden">
    <div class="absolute inset-0 minang-pattern-dark"></div>

    <div class="absolute top-0 left-0 right-0 h-1 songket-border-dark"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 text-xs font-semibold tracking-widest uppercase text-secondary bg-white/5 rounded-full border border-secondary/20 mb-4">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z" />
                </svg>
                Tradisi Memasak
            </span>
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white mb-4">
                {{ $title }}
            </h2>
            <p class="text-white/60 text-lg leading-relaxed">
                {{ $subtitle }}
            </p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
            @php
                $steps = [
                    [
                        'number' => '01',
                        'title' => 'Pemilihan Bahan',
                        'desc' => 'Bahan segar dipilih langsung dari pasar tradisional setiap pagi. Daging, santan, dan rempah terbaik dipastikan kualitasnya.',
                        'icon' => 'M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3',
                        'delay' => '0',
                    ],
                    [
                        'number' => '02',
                        'title' => 'Peracikan Bumbu',
                        'desc' => 'Bumbu dasar Minang seperti kunyit, jahe, lengkuas, serai, dan cabai dihaluskan dengan cobek batu tradisional.',
                        'icon' => 'M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4',
                        'delay' => '150',
                    ],
                    [
                        'number' => '03',
                        'title' => 'Memasak Perlahan',
                        'desc' => 'Rendang dimasak berjam-jam dengan api kecil sambil diaduk perlahan. Proses ini menghasilkan daging empuk dan bumbu meresap.',
                        'icon' => 'M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z',
                        'delay' => '300',
                    ],
                    [
                        'number' => '04',
                        'title' => 'Penyajian Autentik',
                        'desc' => 'Hidangan disajikan dengan gaya hidang khas Padang — piring-piring berjejer di atas meja, siap dinikmati bersama keluarga.',
                        'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
                        'delay' => '450',
                    ],
                ];
            @endphp

            @foreach($steps as $step)
                <div
                    class="relative"
                    x-data="{ loaded: false }"
                    x-init="setTimeout(() => loaded = true, {{ $step['delay'] }})"
                    :class="loaded ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'"
                    x-transition:enter="transition-all duration-700"
                >
                    <div class="text-center">
                        <div class="relative inline-flex items-center justify-center w-24 h-24 mb-6">
                            <div class="absolute inset-0 bg-secondary/10 rounded-full border border-secondary/30"></div>
                            <span class="text-3xl font-bold text-secondary">{{ $step['number'] }}</span>
                        </div>

                        <div class="w-14 h-14 bg-white/5 rounded-2xl flex items-center justify-center mx-auto mb-5 border border-white/10">
                            <svg class="w-7 h-7 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $step['icon'] }}" />
                            </svg>
                        </div>

                        <h3 class="text-xl font-bold text-white mb-3">{{ $step['title'] }}</h3>
                        <p class="text-white/60 text-sm leading-relaxed">{{ $step['desc'] }}</p>
                    </div>

                    @if(!$loop->last)
                        <div class="hidden lg:block absolute top-12 left-[60%] w-full h-0.5 bg-gradient-to-r from-secondary/30 to-transparent"></div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>
