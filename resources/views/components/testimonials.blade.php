@props([
    'title' => 'Apa Kata Pelanggan Kami',
    'subtitle' => 'Pengalaman nyata dari pencinta kuliner Minang',
])

<section class="py-20 lg:py-32 bg-cream relative overflow-hidden">
    <div class="absolute inset-0 minang-pattern"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 text-xs font-semibold tracking-widest uppercase text-primary bg-primary/5 rounded-full mb-4">
                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                </svg>
                Testimonial
            </span>
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-dark-brown mb-4">
                {{ $title }}
            </h2>
            <p class="text-text-light text-lg leading-relaxed">
                {{ $subtitle }}
            </p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-3 gap-8">
            @php
                $testimonials = [
                    [
                        'name' => 'Ratna Dewi',
                        'role' => 'Food Blogger Padang',
                        'avatar' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?q=80&w=1974&auto=format&fit=crop',
                        'content' => 'Rendang di LAPAU ADRAMA adalah rendang terenak yang pernah saya coba di Jakarta! Empuk, bumbu meresap sempurna, dan rasanya persis seperti rendang buatan nenek di Padang.',
                        'rating' => 5,
                        'delay' => '0',
                    ],
                    [
                        'name' => 'Hendra Yasin',
                        'role' => 'Pelanggan Setia',
                        'avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=1974&auto=format&fit=crop',
                        'content' => 'Sudah 5 tahun jadi langganan. Ayam Pop dan Gulai Tunjang adalah favorit saya. Suasananya juga nyaman, bikin kangen kampung halaman. Recommended banget!',
                        'rating' => 5,
                        'delay' => '150',
                    ],
                    [
                        'name' => 'Sari Amelia',
                        'role' => 'Pencinta Kuliner',
                        'avatar' => 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?q=80&w=2070&auto=format&fit=crop',
                        'content' => 'Interior restorannya cantik dengan sentuhan Minang modern. Dendeng Baladonya juara! Sambal Ijo-nya juga segar dan pedas pas. Tempat wajib buat pecinta masakan Padang.',
                        'rating' => 5,
                        'delay' => '300',
                    ],
                ];
            @endphp

            @foreach($testimonials as $testimonial)
                <div
                    class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-500 hover:-translate-y-2 relative border border-gray-100"
                    x-data="{ loaded: false }"
                    x-init="setTimeout(() => loaded = true, {{ $testimonial['delay'] }})"
                    :class="loaded ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'"
                    x-transition:enter="transition-all duration-700"
                >
                    <svg class="absolute top-6 right-6 w-8 h-8 text-primary/10" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10H14.017zM0 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151C7.546 6.068 5.983 8.789 5.983 11H10v10H0z"/>
                    </svg>

                    <div class="flex items-center gap-1 mb-4">
                        @for($i = 0; $i < $testimonial['rating']; $i++)
                            <svg class="w-5 h-5 text-secondary" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>
                        @endfor
                    </div>

                    <p class="text-text-light leading-relaxed mb-6 italic relative z-10">
                        "{{ $testimonial['content'] }}"
                    </p>

                    <div class="flex items-center gap-4">
                        <img
                            src="{{ $testimonial['avatar'] }}"
                            alt="{{ $testimonial['name'] }}"
                            class="w-12 h-12 rounded-full object-cover ring-2 ring-secondary/20"
                            loading="lazy"
                        >
                        <div>
                            <div class="font-bold text-dark-brown">{{ $testimonial['name'] }}</div>
                            <div class="text-sm text-text-light">{{ $testimonial['role'] }}</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
