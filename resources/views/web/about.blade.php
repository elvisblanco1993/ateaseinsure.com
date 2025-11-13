@extends('layouts.web')
{{-- SEO --}}
@section('title', 'About Us')
@section('meta-description', 'Learn more about our company and our mission.')

{{-- Page Content --}}
@section('content')
    <header class="w-full bg-cover bg-center" style="background-image: url('{{ asset('backgrounds/scott-graham-OQMZwNd3ThU-unsplash.webp') }}')">
        <div class="w-full bg-stone-900/80 text-white py-12 md:py-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h1 class="text-4xl font-bold">{{ __("About Us") }}</h1>
                <p>{{ __("Know your team of insurance experts!") }}</p>
                <div class="mt-3 flex items-center space-x-2 text-xs font-medium text-stone-300">
                    <a wire:navigate href="{{ route('web.home') }}">{{__("HOME")}}</a>
                    <span>&middot;</span>
                    <a wire:navigate href="{{ route('web.about') }}" class="text-[#91d043]">{{ __("ABOUT US") }}</a>
                </div>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="prose max-w-full text-justify">
            {!! str(File::get(resource_path('markdown/web/about.md')))->markdown() !!}
        </div>

        <div class="mt-12 grid sm:grid-cols-2 gap-8">
            <div class="items-center bg-gray-50 rounded-lg shadow sm:flex">
                <a href="#" class="flex-none h-full">
                    <img class="sm:w-44 h-full object-cover flex-none rounded-lg sm:rounded-none sm:rounded-l-lg" src="{{asset('static/melba.webp')}}" alt="Bonnie Avatar">
                </a>
                <div class="p-5">
                    <h3 class="text-xl font-bold tracking-tight text-gray-900">
                        <a href="#">Melba Solano</a>
                    </h3>
                    <span class="text-gray-500">Founder & Owner / Licensed Insurance Agent</span>
                    <p class="mt-3 mb-4 font-light text-gray-500">Leading the company with her expertise in accounting and entrepreneurial spirit, she promotes financial innovation and ensures efficiency and transparency in its business operations.</p>
                </div>
            </div>
            <div class="items-center bg-gray-50 rounded-lg shadow sm:flex">
                <a href="#" class="flex-none h-full">
                    <img class="sm:w-44 h-full object-cover flex-none rounded-lg sm:rounded-none sm:rounded-l-lg" src="{{asset('static/renato.jpeg')}}" alt="Bonnie Avatar">
                </a>
                <div class="p-5">
                    <h3 class="text-xl font-bold tracking-tight text-gray-900">
                        <a href="#">Renato Cortez</a>
                    </h3>
                    <span class="text-gray-500">Licensed Insurance Agent</span>
                    <p class="mt-3 mb-4 font-light text-gray-500 text-justify">With over 16 years of experience, she helps protect families with personalized insurance advice. Reach out for guidance on the best coverage options for your budget and needs.</p>
                </div>
            </div>
        </div>
    </main>
    @include('web.partials.cta')
@endsection
