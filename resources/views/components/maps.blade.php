@props([
    'title' => 'Temukan Kami',
    'address' => 'Jl. Sudirman No. 123, Padang, West Sumatra',
])

<section class="py-20 lg:py-32 bg-cream relative overflow-hidden">
    <div class="absolute inset-0 minang-pattern"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 text-xs font-semibold tracking-widest uppercase text-primary bg-primary/5 rounded-full mb-4">
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                Lokasi
            </span>
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-dark-brown mb-4">
                {{ $title }}
            </h2>
            <p class="text-text-light text-lg leading-relaxed">
                Kunjungi restoran kami untuk pengalaman bersantap yang tak terlupakan.
            </p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="rounded-2xl overflow-hidden shadow-xl border border-gray-200">
            <div class="relative w-full h-[400px] lg:h-[500px] bg-gray-200">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.314304396982!2d100.354295!3d-0.951523!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2fd4b8e2b5e5e5e5%3A0x5e5e5e5e5e5e5e5e!2sPadang%2C%20West%20Sumatra!5e0!3m2!1sen!2sid!4v1"
                    width="100%"
                    height="100%"
                    style="border:0; position: absolute; inset: 0;"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    title="LAPAU ADRAMA Location"
                ></iframe>
            </div>
        </div>

        <div class="grid sm:grid-cols-3 gap-6 mt-10">
            <div class="flex items-start gap-4 p-6 bg-white rounded-2xl shadow-md border border-gray-100">
                <div class="w-12 h-12 bg-primary/10 rounded-xl flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
                <div>
                    <h4 class="font-bold text-dark-brown mb-1">Alamat</h4>
                    <p class="text-sm text-text-light">{{ $address }}</p>
                </div>
            </div>

            <div class="flex items-start gap-4 p-6 bg-white rounded-2xl shadow-md border border-gray-100">
                <div class="w-12 h-12 bg-primary/10 rounded-xl flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <h4 class="font-bold text-dark-brown mb-1">Jam Buka</h4>
                    <p class="text-sm text-text-light">Senin - Minggu: 10:00 - 22:00</p>
                </div>
            </div>

            <div class="flex items-start gap-4 p-6 bg-white rounded-2xl shadow-md border border-gray-100">
                <div class="w-12 h-12 bg-primary/10 rounded-xl flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                    </svg>
                </div>
                <div>
                    <h4 class="font-bold text-dark-brown mb-1">Telepon</h4>
                    <p class="text-sm text-text-light">+62 812 3456 7890</p>
                </div>
            </div>
        </div>
    </div>
</section>
