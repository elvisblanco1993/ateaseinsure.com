@extends('layouts.web')
{{-- SEO --}}
@section('title', 'What we offer - Commercial Auto & Truck Insurance')
@section('meta-description', '')

{{-- Page Content --}}
@section('content')
    <header class="w-full bg-cover bg-center" style="background-image: url('{{ asset('backgrounds/scott-graham-OQMZwNd3ThU-unsplash.webp') }}')">
        <div class="w-full bg-stone-900/80 text-white py-12 md:py-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h1 class="text-4xl font-bold">{{ __("Commercial Auto & Truck Insurance") }}</h1>
                <p>{{ __("Explore our insurance options and get coverage today!") }}</p>
                <div class="mt-3 flex items-center space-x-2 text-xs font-medium text-stone-300">
                    <a wire:navigate href="{{ route('web.home') }}">{{__("HOME")}}</a>
                    <span>&middot;</span>
                    <a wire:navigate href="{{ route('web.commercial-insurance') }}">{{ __("COMMERCIAL") }}</a>
                    <span>&middot;</span>
                    <a wire:navigate href="{{ route('web.auto-insurance') }}" class="text-[#91d043]">{{ __("AUTO & TRUCK INSURANCE") }}</a>
                </div>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <section class="py-12">
            {{--  --}}
        </section>
    </main>

    @include('web.partials.cta')
@endsection
