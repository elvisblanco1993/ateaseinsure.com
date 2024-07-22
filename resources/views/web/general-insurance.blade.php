@extends('layouts.web')
{{-- SEO --}}
@section('title', 'What we offer - Commercial Insurance')
@section('meta-description', 'Learn more about our company and our mission.')

{{-- Page Content --}}
@section('content')
    <header class="w-full bg-cover bg-center"
        style="background-image: url('{{ asset('static/pexels-pixabay-business.webp') }}')">
        <div class="w-full bg-stone-900/80 text-white py-12 md:py-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h1 class="text-4xl font-bold">{{ __('General Liability Insurance') }}</h1>
                <p>{{ __('Explore our insurance options and get coverage today!') }}</p>
                <div class="mt-3 flex items-center space-x-2 text-xs font-medium text-stone-300">
                    <a wire:navigate href="{{ route('web.home') }}">{{ __('HOME') }}</a>
                    <span>&middot;</span>
                    <a wire:navigate href="{{ route('web.commercial-insurance') }}">{{ __('COMMERCIAL') }}</a>
                    <span>&middot;</span>
                    <a wire:navigate href="{{ route('web.general-liability-insurance') }}"
                        class="text-[#91d043]">{{ __('GENERAL LIABILITY INSURANCE') }}</a>
                </div>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <section class="py-12 text-justify">
            <p>{{ __("Commercial Property Insurance is designed to protect your business's physical assets, including the building, equipment, and inventory. This type of insurance is essential for any business that owns or leases properties, as it provides financial protection against a variety of risks that can cause significant losses.") }}
            </p>

            <div class="block mt-12">
                <div class="border-l-4 pl-2 font-bold text-lg border-[#5d9d0e]">{{ __('Coverage') }}</div>
                <ul class="ml-3 mt-3 space-y-2 list-decimal">
                    <li><strong>{{__("Damage to Buildings and Structures")}}</strong>
                        <ul class="ml-3 space-y-2 list-inside list-disc">
                            <li><strong>{{__("Building")}}:</strong> {{__("Coverage for the commercial building in case of physical damage
                                due to covered events such as fires, storms, vandalism, and other natural disasters.")}}</li>
                            <li><strong>{{__("Improvements and Alterations")}}:</strong> {{__("Coverage for improvements and alterations
                                made by the tenant in a leased building")}}.</li>
                        </ul>
                    </li>
                    <li><strong>{{__("Damage to Contents and Personal Property")}}</strong>
                        <ul class="ml-3 space-y-2 list-inside list-disc">
                            <li><strong>{{__("Inventory")}}:</strong> {{__("Protection for inventory against damage or loss due to covered
                                events.")}}</li>
                            <li><strong>{{__("Equipment and Machinery")}}:</strong> {{__("Coverage for equipment and machinery used in
                                business operations, including computers, furniture, and other assets.")}}</li>
                            <li><strong>{{__("Employee Personal Property")}}:</strong> {{__("Coverage for employees' personal belongings
                                while on commercial premises.")}}</li>
                        </ul>
                    </li>
                    <li><strong>{{__("Business Interruption Losses")}}</strong>
                        <ul class="ml-3 space-y-2 list-inside list-disc">
                            <li><strong>{{__("Loss of Income")}}:</strong> {{__("Coverage for lost income if the business is forced to close
                                temporarily due to a covered event")}}.</li>
                            <li><strong>{{__("Extra Expenses")}}:</strong> {{__("Coverage for additional costs necessary to keep the
                                business running after a covered event")}}.</li>
                        </ul>
                    </li>
                    <li><strong>{{__("Natural Disaster Damage")}}</strong>
                        <ul class="ml-3 space-y-2 list-inside list-disc">
                            <li><strong>{{__("Fires and Explosions")}}:</strong> {{__("Coverage for damage caused by fires and explosions.")}}
                            </li>
                            <li><strong>{{__("Floods and Earthquakes")}}:</strong> {{__("Optional additional coverage for damage caused by
                                floods and earthquakes, not included in all standard policies.")}}</li>
                        </ul>
                    </li>
                    <li><strong>{{__("Theft and Vandalism")}}</strong>
                        <ul class="ml-3 space-y-2 list-inside list-disc">
                            <li><strong>{{__("Theft")}}:</strong> {{__("Coverage for losses due to theft or attempted theft.")}}</li>
                            <li><strong>{{__("Vandalism")}}:</strong> {{__("Protection against damage caused by acts of vandalism.")}}</li>
                        </ul>
                    </li>
                </ul>
            </div>

            <div class="block mt-12">
                <div class="border-l-4 pl-2 font-bold text-lg border-[#5d9d0e]">{{ __('Benefits') }}</div>
                <ul class="ml-3 mt-3 space-y-2 list-disc">
                    <li><strong>{{__("Financial Protection")}}:</strong> {{__("Ensures your business can quickly recover from unexpected events without significant financial losses.")}}</li>
                    <li><strong>{{__("Business Continuity")}}:</strong> {{__("Minimizes disruptions to business operations, helping to maintain revenue flow.")}}</li>
                    <li><strong>{{__("Regulatory Compliance")}}:</strong> {{__("Many laws and regulations require businesses to have this type of insurance to operate legally.")}}</li>
                    <li><strong>{{__("Peace of Mind")}}:</strong> {{__("Provides peace of mind, knowing your assets are protected against a wide range of risks.")}}</li>
                </ul>
            </div>
        </section>
    </main>

    @include('web.partials.cta')
@endsection
