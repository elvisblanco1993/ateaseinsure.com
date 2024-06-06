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

<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    {{-- About --}}
    <section class="grid grid-cols-2 items-center gap-4 md:gap-8 py-12">
        <div class="col-span-2 md:col-span-1">
            <img src="https://images.pexels.com/photos/774909/pexels-photo-774909.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1"
                alt="{{ __("Owner photo") }}"
                class="w-full md:w-2/3 h-auto mx-auto rounded-xl hover:shadow-xl hover:shadow-green-100"
            >
        </div>
        <div class="col-span-2 md:col-span-1 prose-lg max-w-full">
            <p>{{ __("Welcome to AT EASE, your trusted partner in home and business insurance in Pembroke Pines, Florida since 2021. Our mission is to provide our clients with the protection and security they deserve. We have a team of insurance experts committed to providing you with exceptional and personalized service, advising you every step of the way to ensure you get the best coverage possible.") }}</p>
            <div class="mt-6 flex items-center space-x-4">
                <a href="">Learn more</a>
                <a href="">Get a quote</a>
            </div>
        </div>
    </section>

    {{-- Products --}}
</main>
@endsection
