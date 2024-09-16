@extends('layouts.web')
{{-- SEO --}}
@section('title', 'Personal, Business, and Home Insurance broker in Pembroke Pines, Florida')
@section('meta-description', 'Learn more about our company and our mission.')

{{-- Page Content --}}
@section('content')
    {{-- Hero Section --}}
    <header class="h-[90vh]">
        @livewire('slider.showcase')
    </header>
    {{-- End | Hero Section --}}

    <main>
        {{-- About --}}
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-2 items-center gap-4 md:gap-8 py-12">
            <div class="col-span-2 md:col-span-1">
                <img src="{{ asset('static/melba-full.webp') }}"
                    alt="{{ __('Owner photo') }}"
                    class="w-full aspect-[9/10] object-cover mx-auto rounded-xl hover:shadow-xl hover:shadow-green-100">
            </div>
            <div class="col-span-2 md:col-span-1 max-w-full text-center">
                <p class="mt-3">Welcome to <span class="font-bold uppercase text-[#5e9d10]">AT EASE INSURANCE</span>.</p>
                <p class="mt-3">{{ __("Your trusted partner in home and business insurance") }}</p>
                <p class="mt-3">{{ __("Located In Pembroke Pines, Florida since 2021.") }}</p>
                <p class="mt-3">{{ __("Our mission is to provide our clients with the protection and security they deserve.") }}</p>
                <p class="mt-3">{{ __("We have a team of insurance experts committed to providing you with exceptional and personalized service, advising you every step of the way to ensure you get the best coverage possible.") }}</p>
                <div class="mt-6 flex items-center justify-center space-x-4">
                    <a href="{{ route('web.personal-insurance') }}" class="cta-secondary-link">{{ __('Learn more') }}</a>
                    <a href="{{ route('web.contact') }}" class="cta-link">{{ __('Get a quote') }}</a>
                </div>
            </div>
        </section>

        {{-- Products --}}

        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-2 items-center gap-4 md:gap-8 py-12">
            <div class="col-span-2 md:col-span-1">
                <h2 class="text-3xl font-black">{{ __('Discover the Benefits of Our Service') }}</h2>

                <div class="mt-6 space-y-2">
                    <ul class="list list-disc space-y-2">
                        <li>
                            <strong>Flexible Plans</strong>
                            <p>We offer flexible plans tailored to the specific needs of each client, providing customizable and adjustable coverage options.</p>
                        </li>
                        <li>
                            <strong>Expert Advisors</strong>
                            <p>Our team of expert advisors guides clients in selecting the best coverage, offering personalized recommendations and advice.</p>
                        </li>
                        <li>
                            <strong>Streamlined Processes</strong>
                            <p>We streamline your application processes, policy issuance, and claims handling with advanced technological tools.</p>
                        </li>
                        <li>
                            <strong>High-Quality Customer Service</strong>
                            <p>We guarantee high-quality customer service with fast response times, personalized attention, and effective solutions to any queries or issues that may arise.</p>
                        </li>
                        <li>
                            <strong>Transparent Interactions</strong>
                            <p>We promote transparency in all interactions, from communicating policy terms to handling claims, building a lasting, trustworthy relationship with our clients.</p>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-span-2 md:col-span-1 aspect-video md:aspect-[9/10]">
                <video loop muted autoplay class="rounded-lg h-full w-full object-cover">
                    <source src="https://videos.pexels.com/video-files/14190071/14190071-uhd_2560_1440_24fps.mp4"
                        type="video/mp4">
                </video>
            </div>
        </section>

        {{-- Partners/Providers --}}
        <div class="bg-stone-100">
            <section class="rounded-lg py-12">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center">
                        <h2 class="text-base font-semibold text-[#5d9d0f] uppercase tracking-wide">{{ __('Partners') }}</h2>
                        <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-stone-900 sm:text-4xl">
                            {{ __('Our Trusted Network') }}
                        </p>
                        <p class="mt-4 max-w-2xl text-stone-700 mx-auto">
                            {{ __("We maintain partnerships with a network of reliable and high-quality service providers, such as
                                                        vehicle repair shops, medical services, and home assistance companies, to ensure efficient and
                                                        satisfactory solutions for our clients.") }}
                        </p>
                    </div>
                    <div class="mt-10">
                        <div class="justify grid grid-cols-2 items-center gap-8 md:grid-cols-3 lg:grid-cols-4">
                            <!-- Logo 1 -->
                            <div class="flex justify-center">
                                <img class="h-14" src="{{ asset('logos/bristol-west.png') }}"
                                    alt="Bristol West" />
                            </div>
                            <!-- Logo 2 -->
                            <div class="flex justify-center">
                                <img class="h-14" src="{{ asset('logos/NatGen_all_vert_rgb_pos.png') }}"
                                    alt="National General" />
                            </div>
                            <!-- Logo 3 -->
                            <div class="flex justify-center">
                                <img class="h-14 rounded bg-[#01224f] p-1"
                                    src="{{ asset('logos/United_transparent_white.png') }}" alt="United" />
                            </div>
                            <!-- Logo 4 -->
                            <div class="flex justify-center">
                                <img class="h-14" src="{{ asset('logos/pearl-holding-logo.png') }}"
                                    alt="Pearl Holding" />
                            </div>
                        </div>

                        <div class="mt-8 justify grid grid-cols-2 items-center gap-8 md:grid-cols-4">
                            <!-- Logo 5 -->
                            <div class="flex justify-center">
                                <img class="h-8" src="{{ asset('logos/kemper.svg') }}" alt="Kemper/Infinity" />
                            </div>
                            <!-- Logo 6 -->
                            <div class="flex justify-center">
                                <img class="h-14" src="{{ asset('logos/citizens_logo_color.png') }}" alt="Citizens" />
                            </div>
                            <!-- Logo 7 -->
                            <div class="last-logos flex justify-center">
                                <img class="h-14 bg-[#005188] p-1" src="{{ asset('logos/logo_universal_group.png') }}" alt="Universal" />
                            </div>
                            <!-- Logo 8 -->
                            <div class="last-logos flex justify-center">
                                <img class="h-14 sm:h-14 p-1" src="{{ asset('logos/logo-progressive.svg') }}" alt="Progressive" />
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        {{-- Call to Action --}}
        @include('web.partials.cta')
    </main>

    <script>
        document.querySelector('video').play();
    </script>
@endsection
