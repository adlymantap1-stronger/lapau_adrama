@extends('layouts.app')

@section('title', 'LAPAU ADRAMA | Rumah Makan Padang Autentik')
@section('meta_description', 'Nikmati cita rasa autentik masakan Minangkabau di Lapau ADRAMA. Rendang, Ayam Pop, Dendeng Balado, dan berbagai hidangan khas Padang lainnya.')

@section('content')
    {{-- 1. Hero Banner --}}
    <x-hero />

    {{-- 2. About Lapau ADRAMA --}}
    <x-about />

    {{-- 3. Why Choose Us --}}
    <x-why-choose-us />

    {{-- 4. Traditional Cooking Process --}}
    <x-cooking-process />

    {{-- 5. All Menus (Livewire) --}}
    <section id="menu" class="py-20 lg:py-32 bg-[#F8F5F0] relative overflow-hidden">
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <livewire:menu-explorer />
        </div>
    </section>

    {{-- 6. Gallery --}}
    <x-gallery />

    {{-- 7. Customer Reviews --}}
    <x-testimonials />

    {{-- 8. Reservation CTA --}}
    <x-reservation-cta />

    {{-- 9. Google Maps --}}
    <x-maps />
@endsection
