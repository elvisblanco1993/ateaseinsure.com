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
                    <a wire:navigate href="{{ route('web.commercial-insurance') }}" class="text-[#91d043]">{{ __("COMMERCIAL INSURANCE") }}</a>
                </div>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <section class="py-12">
            <div class="grid md:grid-cols-2 items-center gap-8">
                {{-- Small General Liability --}}
                <div id="auto" class="py-6 text-justify">
                    <h2 class="text-2xl font-bold">{{ __("Small General Liability Insurance") }}</h2>
                    <p class="mt-3">{{ __("") }}</p>
                    <div x-data="{ open: false }" class="mt-6" x-transition>
                        <button @click="open = !open" class="border-l-4 pl-2 font-medium border-black">{{__("Basic Coverage")}}</button>
                        <ul x-show="open" x-transition x-cloak class="mt-3 space-y-2">
                            <li><span class="font-semibold"></span>: </li>
                            <li><span class="font-semibold"></span>: </li>
                            <li><span class="font-semibold"></span>: </li>
                            <li><span class="font-semibold"></span>: </li>
                            <li><span class="font-semibold"></span>: </li>
                            <li><span class="font-semibold"></span>: </li>
                        </ul>
                    </div>
                </div>
                <div class="">
                    <img src="https://images.pexels.com/photos/787472/pexels-photo-787472.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1"
                        alt=""
                        class="h-full w-full object-cover aspect-[9/10]">
                </div>
            </div>
        </section>
    </main>

    @include('web.partials.cta')
@endsection
