@extends('layouts.web')
{{-- SEO --}}
@section('title', 'Personal, Business, and Home Insurance broker in Pembroke Pines, Florida')
@section('meta-description', 'Learn more about our company and our mission.')

{{-- Page Content --}}
@section('content')
    {{-- Hero Section --}}
    <header class="bg-green-400 md:h-[calc(100vh-7rem)] mx-4 rounded-xl">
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
                    <a href="{{ route('web.products') }}" class="cta-secondary-link">{{ __('Learn more') }}</a>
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
        <div class="bg-slate-50">
            <section class="rounded-lg py-12">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center">
                        <h2 class="text-base font-semibold text-[#5d9d0f] uppercase tracking-wide">{{__("Partners")}}</h2>
                        <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                            {{__("Our Trusted Network")}}
                        </p>
                        <p class="mt-4 max-w-2xl text-slate-700 mx-auto">
                            {{__("We maintain partnerships with a network of reliable and high-quality service providers, such as
                            vehicle repair shops, medical services, and home assistance companies, to ensure efficient and
                            satisfactory solutions for our clients.")}}
                        </p>
                    </div>
                    <div class="mt-10">
                        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
                            <!-- Logo 1 -->
                            <div class="flex justify-center">
                                <img class="h-12" src="{{ asset('logos/logo-bristol-west-new.svg') }}" alt="Bristol West">
                            </div>
                            <!-- Logo 2 -->
                            <div class="flex justify-center">
                                <img class="h-12" src="{{ asset('logos/NatGen_all_vert_rgb_pos.png') }}" alt="National General">
                            </div>
                            <!-- Logo 3 -->
                            <div class="flex justify-center">
                                <img class="h-14 bg-[#01224f] p-1 rounded" src="{{ asset('logos/United_transparent_white.png') }}" alt="United">
                            </div>
                            <!-- Logo 4 -->
                            <div class="flex justify-center">
                                <img class="h-12" src="{{ asset('logos/pearl-holding-logo.png') }}" alt="Pearl Holding">
                            </div>
                            <!-- Logo 5 -->
                            <div class="flex justify-center">
                                <img class="h-12" src="{{ asset('logos/kemper.svg') }}" alt="Kemper/Infinity">
                            </div>
                            <!-- Logo 6 -->
                            <div class="flex justify-center">
                                <img class="h-12" src="{{ asset('logos/citizens_logo_color.png') }}" alt="Citizens">
                            </div>
                            <!-- Logo 7 -->
                            <div class="flex justify-center">
                                <img class="h-14" src="{{ asset('logos/logo_universal_group.png') }}" alt="Universal">
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        {{-- Call to Action --}}
        <section class="py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h2 class="text-3xl leading-9 font-extrabold tracking-tight sm:text-4xl">
                    {{ __("Get Your Free Insurance Quote Today!") }}
                </h2>
                <p class="mt-4 max-w-2xl mx-auto">
                    {{ __("Discover tailored insurance solutions that meet your needs. Request a free quote now and ensure peace of mind with our reliable coverage.") }}
                </p>
                <div class="mt-8">
                    <a href="{{ route('web.quote') }}" wire:navigate
                        class="inline-flex items-center space-x-3 bg-[#5e9d10] text-white font-semibold py-3 px-6 rounded-md shadow hover:bg-[#5e9d10]/90"
                    >
                        <span>{{__("Request Your Free Quote")}}</span>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6 animate-pulse flex-none">
                            <path fill-rule="evenodd" d="M12 1.5a.75.75 0 0 1 .75.75V4.5a.75.75 0 0 1-1.5 0V2.25A.75.75 0 0 1 12 1.5ZM5.636 4.136a.75.75 0 0 1 1.06 0l1.592 1.591a.75.75 0 0 1-1.061 1.06l-1.591-1.59a.75.75 0 0 1 0-1.061Zm12.728 0a.75.75 0 0 1 0 1.06l-1.591 1.592a.75.75 0 0 1-1.06-1.061l1.59-1.591a.75.75 0 0 1 1.061 0Zm-6.816 4.496a.75.75 0 0 1 .82.311l5.228 7.917a.75.75 0 0 1-.777 1.148l-2.097-.43 1.045 3.9a.75.75 0 0 1-1.45.388l-1.044-3.899-1.601 1.42a.75.75 0 0 1-1.247-.606l.569-9.47a.75.75 0 0 1 .554-.68ZM3 10.5a.75.75 0 0 1 .75-.75H6a.75.75 0 0 1 0 1.5H3.75A.75.75 0 0 1 3 10.5Zm14.25 0a.75.75 0 0 1 .75-.75h2.25a.75.75 0 0 1 0 1.5H18a.75.75 0 0 1-.75-.75Zm-8.962 3.712a.75.75 0 0 1 0 1.061l-1.591 1.591a.75.75 0 1 1-1.061-1.06l1.591-1.592a.75.75 0 0 1 1.06 0Z" clip-rule="evenodd" />
                        </svg>
                    </a>
                </div>
            </div>
        </section>
    </main>

    <script>
        document.querySelector('video').play();
    </script>
@endsection
