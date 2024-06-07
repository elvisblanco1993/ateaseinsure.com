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
        <div class="col-span-2 md:col-span-1 max-w-full">
            <p>{{ __("Welcome to AT EASE, your trusted partner in home and business insurance in Pembroke Pines, Florida since 2021. Our mission is to provide our clients with the protection and security they deserve. We have a team of insurance experts committed to providing you with exceptional and personalized service, advising you every step of the way to ensure you get the best coverage possible.") }}</p>
            <div class="mt-6 flex items-center space-x-4">
                <a href="{{ route('web.products') }}" class="px-5 py-3 rounded-md bg-slate-100 hover:bg-slate-100/60">{{__("Learn more")}}</a>
                <a href="{{ route('web.quote') }}" class="px-5 py-3 rounded-md bg-[#5e9d10] hover:bg-[#5e9d10]/90 text-white">{{__("Get a quote")}}</a>
            </div>
        </div>
    </section>

    {{-- Products --}}

    <section class="grid grid-cols-2 items-center gap-4 md:gap-8 py-12">
        <div class="col-span-2 md:col-span-1">
            <h2 class="text-4xl font-black">{{ __("Our benefits") }}</h2>
            <ul class="mt-6 list-inside list-disc space-y-2">
                <li>{{ __("We offer flexible plans tailored to the specific needs of each client, providing customizable and adjustable coverage options.") }}</li>
                <li>{{ __("Our team of expert advisors guides clients in selecting the best coverage, offering personalized recommendations and advice.") }}</li>
                <li>{{ __("We streamline your application processes, policy issuance, and claims handling with advanced technological tools.") }}</li>
                <li>{{ __("We guarantee high-quality customer service, with fast response times, personalized attention, and effective solutions to any queries or issues that may arise.") }}</li>
                <li>{{ __("We promote transparency in all interactions, from communicating policy terms to handling claims, thus building a lasting, trustworthy relationship with our clients.") }}</li>
            </ul>
        </div>
        <div class="col-span-2 md:col-span-1 aspect-video md:aspect-square">
            <video loop muted autoplay class="rounded-lg h-full w-full object-cover">
                <source src="https://videos.pexels.com/video-files/2519660/2519660-hd_1280_720_24fps.mp4" type="video/mp4" >
           </video>
        </div>
    </section>

</main>

<script>
     document.querySelector('video').play();
</script>
@endsection
