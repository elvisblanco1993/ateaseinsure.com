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
                    <img class="sm:w-64 h-full object-cover flex-none rounded-lg sm:rounded-none sm:rounded-l-lg" src="{{asset('static/melba.webp')}}" alt="Bonnie Avatar">
                </a>
                <div class="p-5">
                    <h3 class="text-xl font-bold tracking-tight text-gray-900">
                        <a href="#">Melba Solano</a>
                    </h3>
                    <span class="text-gray-500">Founder & Owner / Licensed Insurance Agent</span>
                    <p class="mt-3 mb-4 font-light text-gray-500">Melba Solano is a licensed insurance professional with a strong background in accounting, business operations, and risk management. She is dedicated to helping clients protect their homes, businesses, and financial wellbeing with clear, customized insurance solutions. Known for her integrity, transparency, and client-first approach, Melba ensures every client receives reliable guidance and coverage tailored to their needs.</p>
                </div>
            </div>
            <div class="items-center bg-gray-50 rounded-lg shadow sm:flex">
                <a href="#" class="flex-none h-full">
                    <img class="sm:w-64 h-full object-cover flex-none rounded-lg sm:rounded-none sm:rounded-l-lg" src="{{asset('static/renato.jpeg')}}" alt="Bonnie Avatar">
                </a>
                <div class="p-5">
                    <h3 class="text-xl font-bold tracking-tight text-gray-900">
                        <a href="#">Renato Cortez</a>
                    </h3>
                    <span class="text-gray-500">Licensed Insurance Agent</span>
                    <p class="mt-3 mb-4 font-light text-gray-500 text-justify">Renato Cortez is a licensed insurance professional (220) dedicated to helping individuals and families protect what matters most. With a strong commitment to education, integrity, and personalized service, Renato guides clients through the complexities of insurance with clarity and care. He focuses on building long-term relationships, providing tailored coverage solutions, and ensuring every client feels confident in their financial protection for the future.</p>
                </div>
            </div>
        </div>
    </main>
    @include('web.partials.cta')
@endsection
