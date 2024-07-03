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
                <img src="https://images.pexels.com/photos/774909/pexels-photo-774909.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1"
                    alt="{{ __('Owner photo') }}"
                    class="w-full md:w-2/3 h-auto mx-auto rounded-xl hover:shadow-xl hover:shadow-green-100">
            </div>
            <div class="col-span-2 md:col-span-1 max-w-full">
                <p>{{ __('Welcome to AT EASE, your trusted partner in home and business insurance in Pembroke Pines, Florida since 2021. Our mission is to provide our clients with the protection and security they deserve. We have a team of insurance experts committed to providing you with exceptional and personalized service, advising you every step of the way to ensure you get the best coverage possible.') }}
                </p>
                <div class="mt-6 flex items-center space-x-4">
                    <a href="{{ route('web.personal-insurance') }}" class="cta-secondary-link">{{ __('Learn more') }}</a>
                    <a href="{{ route('web.quote') }}" class="cta-link">{{ __('Get a quote') }}</a>
                </div>
            </div>
        </section>

        {{-- Products --}}

        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-2 items-center gap-4 md:gap-8 py-12">
            <div class="col-span-2 md:col-span-1">
                <h2 class="text-3xl font-black">{{ __('Discover the Benefits of Our Service') }}</h2>

                <div class="mt-6 space-y-2">
                    {!! str(File::get(resource_path('markdown/web/benefits.md')))->markdown() !!}
                </div>
            </div>
            <div class="col-span-2 md:col-span-1 aspect-video md:aspect-[9/10]">
                <video loop muted autoplay class="rounded-lg h-full w-full object-cover">
                    <source src="https://videos.pexels.com/video-files/2519660/2519660-hd_1280_720_24fps.mp4"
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
                                <img class="h-12" src="{{ asset('logos/logo-bristol-west-new.svg') }}"
                                    alt="Bristol West" />
                            </div>
                            <!-- Logo 2 -->
                            <div class="flex justify-center">
                                <img class="h-12" src="{{ asset('logos/NatGen_all_vert_rgb_pos.png') }}"
                                    alt="National General" />
                            </div>
                            <!-- Logo 3 -->
                            <div class="flex justify-center">
                                <img class="h-14 rounded bg-[#01224f] p-1"
                                    src="{{ asset('logos/United_transparent_white.png') }}" alt="United" />
                            </div>
                            <!-- Logo 4 -->
                            <div class="flex justify-center">
                                <img class="h-12" src="{{ asset('logos/pearl-holding-logo.png') }}"
                                    alt="Pearl Holding" />
                            </div>
                        </div>

                        <div class="mt-8 justify grid grid-cols-1 items-center gap-8 md:grid-cols-3">
                            <!-- Logo 5 -->
                            <div class="flex justify-center">
                                <img class="h-12" src="{{ asset('logos/kemper.svg') }}" alt="Kemper/Infinity" />
                            </div>
                            <!-- Logo 6 -->
                            <div class="flex justify-center">
                                <img class="h-12" src="{{ asset('logos/citizens_logo_color.png') }}" alt="Citizens" />
                            </div>
                            <!-- Logo 7 -->
                            <div class="last-logos flex justify-center">
                                <img class="h-14" src="{{ asset('logos/logo_universal_group.png') }}" alt="Universal" />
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
