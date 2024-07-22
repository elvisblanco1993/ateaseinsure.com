@extends('layouts.web')
{{-- SEO --}}
@section('title', 'What we offer - Commercial Auto & Truck Insurance')
@section('meta-description', '')

{{-- Page Content --}}
@section('content')
    <header class="w-full bg-cover bg-center" style="background-image: url('{{ asset('static/pexels-quintingellar-truck.webp') }}')">
        <div class="w-full bg-stone-900/80 text-white py-12 md:py-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h1 class="text-4xl font-bold">{{ __("Commercial Auto & Truck Insurance") }}</h1>
                <p>{{ __("Explore our insurance options and get coverage today!") }}</p>
                <div class="mt-3 flex items-center space-x-2 text-xs font-medium text-stone-300">
                    <a wire:navigate href="{{ route('web.home') }}">{{__("HOME")}}</a>
                    <span>&middot;</span>
                    <a wire:navigate href="{{ route('web.commercial-insurance') }}">{{ __("COMMERCIAL") }}</a>
                    <span>&middot;</span>
                    <a wire:navigate href="{{ route('web.truck-insurance') }}" class="text-[#91d043]">{{ __("AUTO & TRUCK INSURANCE") }}</a>
                </div>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <section class="py-12 text-justify">
            <p>{{ __("Commercial Auto/Trucking Insurance (Commercial Vehicle and Truck Insurance) provides comprehensive coverage for vehicles used in business activities. This type of insurance is essential for companies that rely on transportation for their daily operations, ensuring their vehicles and drivers are protected against various road risks.") }}</p>

            <div class="block mt-12">
                <div class="border-l-4 pl-2 font-bold text-lg border-[#5d9d0e]">{{__("Basic coverage")}}</div>
                <ul class="ml-3 mt-3 space-y-2 list-disc">
                    <li><strong>{{__("Liability Coverage")}}:</strong> {{__("Covers damages to third parties and their property in case of an accident caused by one of your commercial vehicles.")}}</li>
                    <li><strong>{{__("Physical Damage")}}:</strong> {{__("Provides protection against damage to your vehicles due to collisions, vandalism, theft, fires, and other events.")}}</li>
                    <li><strong>{{__("Accident Charges")}}:</strong> {{__("Covers medical costs and legal expenses associated with accidents involving your vehicles.")}}</li>
                    <li><strong>{{__("Driver Coverage")}}:</strong> {{__("Includes protection for the drivers of your commercial vehicles, covering injuries and medical expenses.")}}</li>
                </ul>
            </div>

            <div class="block mt-12">
                <div class="border-l-4 pl-2 font-bold text-lg border-[#5d9d0e]">{{__("Benefits")}}</div>
                <ul class="ml-3 mt-3 space-y-2 list-disc">
                    <li><strong>{{__("Comprehensive Protection")}}:</strong> {{__("Ensures both vehicles and drivers are fully covered in case of accidents or damages.")}}</li>
                    <li><strong>{{__("Operational Continuity")}}:</strong> {{__("Minimizes business interruptions caused by commercial vehicle accidents.")}}</li>
                    <li><strong>{{__("Regulatory Compliance")}}:</strong> {{__("Meets the legal and regulatory requirements for operating commercial vehicles in your service area.")}}</li>
                </ul>
            </div>
        </section>
    </main>

    @include('web.partials.cta')
@endsection
