@extends('layouts.web')
{{-- SEO --}}
@section('title', 'What we offer - Commercial Insurance')
@section('meta-description', '')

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

                {{-- Comercial Auto/Trucking --}}
                <div id="auto" class="py-6 text-justify">
                    <h2 class="text-3xl font-bold">{{ __("Commercial Auto/Trucking Insurance") }}</h2>
                    <p class="mt-3">{{ __("Commercial Auto/Trucking insurance (Commercial Vehicles and Trucks Insurance) offers comprehensive coverage for vehicles used in commercial activities. This type of insurance is crucial for businesses that rely on transportation for their daily operations, ensuring that their vehicles and drivers are protected against various risks on the road.") }}</p>
                    <a wire:navigate href="{{ route('web.auto-insurance') }}" class="inline-block mt-6 cta-link">{{ __("Learn more") }} &rightarrow;</a>
                </div>
                <div id="commercial-auto">
                    <img src="https://images.pexels.com/photos/787472/pexels-photo-787472.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1"
                        alt=""
                        class="h-full w-full object-cover aspect-[9/10]">
                </div>

                {{-- Small General Liability --}}
                <div id="small-general-liability">
                    <img src="https://images.pexels.com/photos/787472/pexels-photo-787472.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1"
                        alt=""
                        class="h-full w-full object-cover aspect-[9/10]">
                </div>
                <div id="auto" class="py-6 text-justify">
                    <h2 class="text-3xl font-bold">{{ __("General Liability Insurance") }}</h2>
                    <p class="mt-3">{{ __("Commercial Property Insurance is designed to protect your business's physical assets, including the building, equipment, and inventory. This type of insurance is essential for any business that owns or leases properties, as it provides financial protection against a variety of risks that can cause significant losses.") }}</p>
                    <a wire:navigate href="{{ route('web.general-liability-insurance') }}" class="inline-block mt-6 cta-link">{{ __("Learn more") }} &rightarrow;</a>
                </div>

                {{-- Professional Liability --}}
                <div id="auto" class="py-6 text-justify">
                    <h2 class="text-3xl font-bold">{{ __("Professional Liability Insurance") }}</h2>
                    <p class="mt-3">{{ __("Professional Liability Insurance, also known as Errors & Omissions Insurance (E&O), is designed to protect professionals and businesses against third-party claims alleging negligence, errors, or omissions in the provision of professional services. This insurance is essential for any business that offers services based on professional knowledge and expertise.") }}</p>
                    <a wire:navigate href="{{ route('web.professional-liability-insurance') }}" class="inline-block mt-6 cta-link">{{ __("Learn more") }} &rightarrow;</a>
                </div>
                <div id="commercial-auto">
                    <img src="https://images.pexels.com/photos/787472/pexels-photo-787472.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1"
                        alt=""
                        class="h-full w-full object-cover aspect-[9/10]">
                </div>
            </div>
        </section>
    </main>

    @include('web.partials.cta')
@endsection
