@props([
    'title' => 'Menu Signature Kami',
    'subtitle' => 'Hidangan autentik Minangkabau pilihan para pecinta kuliner',
])

<section id="menu" class="py-20 lg:py-32 bg-cream relative overflow-hidden">
    <div class="absolute inset-0 minang-pattern"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 text-xs font-semibold tracking-widest uppercase text-primary bg-primary/5 rounded-full mb-4">
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                </svg>
                Menu Pilihan
            </span>
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-dark-brown mb-4">
                {{ $title }}
            </h2>
            <p class="text-text-light text-lg leading-relaxed">
                {{ $subtitle }}
            </p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
            <x-menu-card
                image="{{ asset('image/rendang.webp') }}"
                name="Rendang Daging"
                description="Daging sapi dimasak perlahan dengan santan kental dan 15+ rempah pilihan selama 6 jam hingga empuk dan penuh cita rasa."
                price="55000"
                category="Signature"
                rating="5.0"
                delay="0"
            />

            <x-menu-card
                image="{{ asset('image/ayampop.png') }}"
                name="Ayam Pop"
                description="Ayam kampung rebus dengan bumbu khas Minang, digoreng sebentar dengan minyak panas. Tekstur renyah di luar, lembut di dalam."
                price="40000"
                category="Main Course"
                rating="4.9"
                delay="100"
            />

            <x-menu-card
                image="{{ asset('image/dendengbalado.jpg') }}"
                name="Dendeng Balado"
                description="Irisan daging sapi tipis yang digoreng kering lalu ditumis dengan sambal balado cabai merah keriting. Pedas dan gurih."
                price="45000"
                category="Signature"
                rating="4.9"
                delay="200"
            />

            <x-menu-card
                image="{{ asset('image/gulaitunjang.webp') }}"
                name="Gulai Tunjang"
                description="Kikil sapi dimasak dalam kuah gulai kuning kental dengan bumbu kunyit, serai, dan daun jeruk. Tekstur kenyal yang nikmat."
                price="42000"
                category="Gulai"
                rating="4.8"
                delay="300"
            />

            <x-menu-card
                image="{{ asset('image/sambalijo.avif') }}"
                name="Sambal Ijo"
                description="Sambal khas Minang berbahan cabai hijau besar, bawang merah, dan tomat hijau. Segar, pedas, dan sangat aromatik."
                price="15000"
                category="Sambal"
                rating="4.7"
                delay="400"
            />

            <x-menu-card
                image="{{ asset('image/gulaikepalaikan.jpg') }}"
                name="Gulai Kepala Ikan"
                description="Kepala ikan kakap segar dimasak dalam kuah gulai kuning yang kaya rempah. Hidangan favorit para pecinta ikan."
                price="65000"
                category="Seafood"
                rating="4.9"
                delay="500"
            />
        </div>

        <div class="text-center mt-12">
            <a
                href="#reservation"
                class="inline-flex items-center gap-2 px-8 py-4 bg-primary text-white rounded-full text-sm font-bold tracking-wide uppercase transition-all duration-300 hover:bg-primary-dark hover:shadow-xl hover:shadow-primary/20 hover:scale-105"
            >
                Lihat Menu Lengkap
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                </svg>
            </a>
        </div>
    </div>
</section>
