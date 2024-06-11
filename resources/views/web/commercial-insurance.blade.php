@extends('layouts.web')
{{-- SEO --}}
@section('title', 'What we offer - Commercial Insurance')
@section('meta-description', 'Learn more about our company and our mission.')

{{-- Page Content --}}
@section('content')
    <header class="w-full bg-cover bg-center" style="background-image: url('{{ asset('backgrounds/scott-graham-OQMZwNd3ThU-unsplash.webp') }}')">
        <div class="w-full bg-stone-900/80 text-white py-12 md:py-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h1 class="text-4xl font-bold">{{ __("Commercial Insurance") }}</h1>
                <p>{{ __("Explore our insurance options and get coverage today!") }}</p>
                <div class="mt-3 flex items-center space-x-2 text-xs font-medium text-stone-300">
                    <a wire:navigate href="{{ route('web.home') }}">{{__("HOME")}}</a>
                    <span>&middot;</span>
                    <a wire:navigate href="{{ route('web.personal-insurance') }}" class="text-[#91d043]">{{ __("COMMERCIAL INSURANCE") }}</a>
                </div>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <section id="personal-insurance" class="py-12">
            <h2 class="text-3xl font-bold">{{ __("Personal Insurance") }}</h2>

            <div class="divide-y">
                <div id="auto" class="py-6 prose max-w-full text-justify">
                    {!! str(File::get(resource_path('markdown/web/products/auto-insurance.md')))->markdown() !!}
                </div>
                <div id="motorcycle" class="py-6 prose max-w-full text-justify">
                    {!! str(File::get(resource_path('markdown/web/products/motorcycle-insurance.md')))->markdown() !!}
                </div>
                <div id="condo" class="py-6 prose max-w-full text-justify">
                    {!! str(File::get(resource_path('markdown/web/products/condo-insurance.md')))->markdown() !!}
                </div>
                <div id="renters" class="py-6 prose max-w-full text-justify">
                    {!! str(File::get(resource_path('markdown/web/products/renters-insurance.md')))->markdown() !!}
                </div>
            </div>
        </section>
    </main>
@endsection
