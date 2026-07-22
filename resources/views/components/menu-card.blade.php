@props([
    'image',
    'name',
    'description',
    'price',
    'rating' => '5.0',
    'category' => 'Signature',
    'delay' => '0',
])

<div
    class="group relative bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 border border-gray-100"
    x-data="{ loaded: false }"
    x-init="setTimeout(() => loaded = true, {{ $delay }})"
    :class="loaded ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'"
    x-transition:enter="transition-all duration-700"
>
    <div class="relative h-56 lg:h-64 overflow-hidden">
        <img
            src="{{ $image }}"
            alt="{{ $name }}"
            class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
            loading="lazy"
        >
        <div class="absolute inset-0 bg-gradient-to-t from-dark-brown/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>

        <span class="absolute top-4 left-4 px-3.5 py-1.5 bg-dark-brown text-secondary text-xs font-bold rounded-full shadow-lg border border-secondary/30">
            {{ $category }}
        </span>

        <div class="absolute top-4 right-4 flex items-center gap-1 px-2.5 py-1.5 bg-white/90 backdrop-blur-sm rounded-full text-sm font-semibold text-dark-brown shadow-lg">
            <svg class="w-4 h-4 text-secondary" fill="currentColor" viewBox="0 0 20 20">
                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
            </svg>
            {{ $rating }}
        </div>
    </div>

    <div class="p-6">
        <h3 class="text-lg font-bold text-dark-brown mb-2 group-hover:text-primary transition-colors duration-300">
            {{ $name }}
        </h3>
        <p class="text-sm text-text-light mb-4 line-clamp-2 leading-relaxed">
            {{ $description }}
        </p>
        <div class="flex items-center justify-between pt-2 border-t border-gray-100">
            <span class="text-2xl font-bold text-primary">Rp {{ number_format($price, 0, ',', '.') }}</span>
            <a href="#reservation" class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary text-white rounded-full text-sm font-semibold transition-all duration-300 hover:bg-primary-dark hover:shadow-lg hover:scale-105">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z" />
                </svg>
                Pesan
            </a>
        </div>
    </div>
</div>
