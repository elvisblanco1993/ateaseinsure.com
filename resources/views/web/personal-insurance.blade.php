@extends('layouts.web')
{{-- SEO --}}
@section('title', 'What we offer - Personal Insurance')
@section('meta-description', 'Learn more about our company and our mission.')

{{-- Page Content --}}
@section('content')
    <header class="w-full bg-cover bg-center" style="background-image: url('{{ asset('backgrounds/scott-graham-OQMZwNd3ThU-unsplash.webp') }}')">
        <div class="w-full bg-stone-900/80 text-white py-12 md:py-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h1 class="text-4xl font-bold">{{ __("Personal Insurance") }}</h1>
                <p>{{ __("Explore our insurance options and get coverage today!") }}</p>
                <div class="mt-3 flex items-center space-x-2 text-xs font-medium text-stone-300">
                    <a wire:navigate href="{{ route('web.home') }}">{{__("HOME")}}</a>
                    <span>&middot;</span>
                    <a wire:navigate href="{{ route('web.personal-insurance') }}" class="text-[#91d043]">{{ __("PERSONAL INSURANCE") }}</a>
                </div>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <section class="py-12">
            <div class="grid md:grid-cols-2 items-center gap-8">
                {{-- Auto Insurance --}}
                <div x-data="{ open: false }" id="auto" class="py-6 text-justify" x-transition>
                    <h2 class="text-3xl font-bold">{{ __("Auto Insurance") }}</h2>
                    <p class="mt-3">{{ __("Comprehensive protection designed to cover a wide range of risks and situations related to driving your vehicles. Our primary goal is to provide peace of mind and financial security to car owners in case of accidents, theft, or other unforeseen events.") }}</p>
                    <div class="mt-6">
                        <button @click="open = !open" class="border-l-4 pl-2 font-medium border-black">{{__("Basic Coverage")}}</button>
                        <ul x-show="open" x-transition x-cloak class="mt-3 space-y-2">
                            <li><span class="font-semibold">Liability Coverage</span>: Covers damages caused to third parties in the event of an accident where the insured is at fault, including bodily injuries and property damage.</li>
                            <li><span class="font-semibold">Vehicle Damage</span>: Protects the insured vehicle against damages from collisions, rollovers, vandalism, natural phenomena (such as hail or floods), and other risks specified in the policy.</li>
                            <li><span class="font-semibold">Roadside Assistance</span>: Offers services such as towing, tire changes, fuel delivery, and assistance in case of breakdowns.</li>
                            <li><span class="font-semibold">Driver and Passenger Coverage</span>: Provides protection for personal injuries to the driver and vehicle occupants, even in accidents where there is no third-party liability.</li>
                            <li><span class="font-semibold">Accessory Coverage</span>: Covers accessories and modifications installed in the vehicle (such as audio equipment, special tires, etc.).</li>
                            <li><span class="font-semibold">Replacement Vehicle</span>: In case of repairs due to an accident, theft, or other covered events, a replacement vehicle is provided for the necessary duration.</li>
                        </ul>
                    </div>
                </div>
                <div class="">
                    <img src="https://images.pexels.com/photos/787472/pexels-photo-787472.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1"
                        alt=""
                        class="h-full w-full object-cover aspect-[9/10]">
                </div>

                {{-- Motorcycle Insurance --}}
                <div class="">
                    <img src="https://images.pexels.com/photos/20637886/pexels-photo-20637886/free-photo-of-motorcycle-gauges-and-mirror.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1"
                        alt=""
                        class="h-full w-full object-cover aspect-[9/10]">
                </div>

                <div id="auto" class="py-6 text-justify">
                    <h2 class="text-3xl font-bold">{{ __("Motorcycle Insurance") }}</h2>
                    <p class="mt-3">{{ __("Specifically designed protection for motorcycle owners, offering coverage against a variety of risks and situations that may arise while riding these vehicles.") }}</p>
                    <div x-data="{ open: false }" class="mt-6" x-transition>
                        <button @click="open = !open" class="border-l-4 pl-2 font-medium border-black">{{__("Basic Coverage")}}</button>
                        <ul x-show="open" x-transition x-cloak class="mt-3 space-y-2">
                            <li><span class="font-semibold">Liability Coverage</span>: Covers damages caused to third parties in the event of an accident where the insured is at fault, including bodily injuries and property damage.</li>
                            <li><span class="font-semibold">Vehicle Damage</span>: Protects the insured motorcycle against damages from collisions, rollovers, vandalism, natural phenomena (such as hail or floods), and other risks specified in the policy.</li>
                            <li><span class="font-semibold">Roadside Assistance</span>: Provides services such as towing, tire changes, fuel delivery, and assistance in case of breakdowns, specifically tailored for motorcycles.</li>
                            <li><span class="font-semibold">Personal Injury Coverage</span>: Offers protection for personal injuries to the driver and passengers in case of accidents, including medical expenses, loss of income, and rehabilitation services.</li>
                            <li><span class="font-semibold">Accessory Coverage</span>: Covers accessories and modifications installed on the motorcycle, such as helmets, safety equipment, communication systems, and more.</li>
                            <li><span class="font-semibold">Replacement Motorcycle</span>: In case the motorcycle suffers damage from an accident, theft, or other covered events, a replacement motorcycle is provided for the necessary duration.</li>
                        </ul>
                    </div>
                </div>

                {{-- Condo Insurance --}}
                <div id="auto" class="py-6 text-justify">
                    <h2 class="text-3xl font-bold">{{ __("Condo Insurance") }}</h2>
                    <p class="mt-3">{{ __("Protection designed for condominium unit owners. Unlike traditional home insurance, which covers the entire structure of a house, condo insurance focuses on protecting the individual unit and the personal assets of the owner within the condo.") }}</p>
                    <div x-data="{ open: false }" class="mt-6" x-transition>
                        <button @click="open = !open" class="border-l-4 pl-2 font-medium border-black">{{__("Basic Coverage")}}</button>
                        <ul x-show="open" x-transition x-cloak class="mt-3 space-y-2">
                            <li><span class="font-semibold">Condo Structure</span>: Covers the part of the condo structure that the owner is responsible for maintaining and repairing, such as interior walls, ceilings, floors, and other permanent improvements within the unit.</li>
                            <li><span class="font-semibold">Liability Coverage</span>: Protects the owner in case of injuries or property damage to third parties within the condo unit.</li>
                            <li><span class="font-semibold">Personal Property</span>: Covers the owner's personal assets within the unit, such as furniture, appliances, clothing, electronics, and other valuables.</li>
                            <li><span class="font-semibold">Upgrades and Improvements</span>: Covers upgrades and modifications made by the owner within the condo unit, such as kitchen or bathroom renovations.</li>
                            <li><span class="font-semibold">Temporary Housing Expenses</span>: Provides funds for temporary housing if the unit becomes uninhabitable due to a covered event, such as a fire or flood.</li>
                            <li><span class="font-semibold">Loss of Use</span>: Covers additional expenses incurred by the owner if the unit is uninhabitable due to a covered event, such as temporary rental housing or transportation costs.</li>
                        </ul>
                    </div>
                </div>
                <div class="">
                    <img src="https://images.pexels.com/photos/323780/pexels-photo-323780.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1"
                        alt=""
                        class="h-full w-full object-cover aspect-[9/12]">
                </div>

                {{-- Renters Insurance --}}
                <div class="">
                    <img src="https://images.pexels.com/photos/4246197/pexels-photo-4246197.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1"
                        alt=""
                        class="h-full w-full object-cover aspect-[9/10]">
                </div>

                <div id="auto" class="py-6 text-justify">
                    <h2 class="text-3xl font-bold">{{ __("Renters Insurance") }}</h2>
                    <p class="mt-3">{{ __("Protection designed for tenants living in rented properties, whether apartments, houses, or any other type of rental housing. This type of insurance provides coverage for the tenant's personal belongings and offers protection against various risks and unforeseen events.") }}</p>
                    <div x-data="{ open: false }" class="mt-6" x-transition>
                        <button @click="open = !open" class="border-l-4 pl-2 font-medium border-black">{{__("Basic Coverage")}}</button>
                        <ul x-show="open" x-transition x-cloak class="mt-3 space-y-2">
                            <li><span class="font-semibold">Personal Property</span>: Covers the tenant's personal belongings within the rented home, such as furniture, appliances, clothing, electronics, and other valuables in case of damage from fire, theft, vandalism, flood, or other covered events.</li>
                            <li><span class="font-semibold">Liability Coverage</span>: Protects the tenant in case of bodily injury or property damage to third parties within the rented home for which the tenant may be held responsible.</li>
                            <li><span class="font-semibold">Temporary Housing Expenses</span>: Provides funds for temporary housing if the rented home becomes uninhabitable due to a covered event, such as a fire or flood, covering the costs of renting a new place during repairs.</li>
                            <li><span class="font-semibold">Loss of Use</span>: Covers additional expenses incurred by the tenant if the rented home is uninhabitable due to a covered event, such as temporary rental housing or transportation costs.</li>
                            <li><span class="font-semibold">Additional Liability</span>: May include extra liability coverage beyond the rented home, such as injuries or damages occurring outside the rented property for which the tenant may be held responsible.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>
    </main>

    @include('web.partials.cta')
@endsection
