@extends('layouts.web')
{{-- SEO --}}
@section('title', 'Get a free quote')
@section('meta-description', 'Learn more about our company and our mission.')

{{-- Page Content --}}
@section('content')
    <header class="w-full bg-cover bg-center" style="background-image: url('{{ asset('backgrounds/scott-graham-OQMZwNd3ThU-unsplash.webp') }}')">
        <div class="w-full bg-stone-900/80 text-white py-12 md:py-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h1 class="text-4xl font-bold">{{ __("Get a Free Quote") }}</h1>
                <p>{{ __("Fill out the form below or contact us to get your best insurance rate!") }}</p>
                <div class="mt-3 flex items-center space-x-2 text-xs font-medium text-stone-300">
                    <a wire:navigate href="{{ route('web.home') }}">{{__("HOME")}}</a>
                    <span>&middot;</span>
                    <a wire:navigate href="{{ route('web.quote') }}" class="text-[#91d043]">{{ __("GET QUOTE") }}</a>
                </div>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <section class="grid grid-cols-2 gap-8">
            <div class="">
                {{-- Quote Form --}}
                @livewire('quote-form')
            </div>
            <div class="">
                {{-- Contact Information --}}
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3585.7952421040955!2d-80.26749298401803!3d26.00752400472703!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x88d9a8b0014147e3%3A0x6eea31d5ec4b2895!2s9050%20Pines%20Blvd%20suite%20450-00%2C%20Pembroke%20Pines%2C%20FL%2033024!5e0!3m2!1sen!2sus!4v1659580002387!5m2!1sen!2sus"
                    width="100%"
                    height=""
                    class="aspect-square"
                    allowfullscreen=""
                    frameborder="0"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </section>
    </main>
@endsection
