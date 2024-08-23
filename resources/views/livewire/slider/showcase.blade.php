<div  class="size-full">
    <section class="splide size-full" aria-label="Splide Basic HTML Example">
        <div class="splide__track size-full">
              <ul class="splide__list size-full">
                @forelse ($slides as $slide)
                    <li class="splide__slide size-full bg-cover bg-center" style="background-image: url('{{ asset($slide->bg_url) }}')">
                        <div class="size-full flex items-center bg-black/20 text-white">
                            <div class="size-full max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
                                <div class="size-full flex items-center justify-center md:justify-start">
                                    <div class="block text-center md:text-left">
                                        <h1 class="text-4xl md:text-6xl font-bold">{{ $slide->title }}</h1>
                                        <p class="mt-3 text-lg md:text-xl">{{ $slide->subtitle }}</p>
                                        <div class="mt-4 flex items-center justify-center md:justify-start space-x-4">
                                            @if (isset(json_decode($slide->first_btn, true)['label']))
                                                <a href="{{ json_decode($slide->first_btn, true)['link'] }}" class="cta-secondary-link text-black">{{ json_decode($slide->first_btn, true)['label'] }}</a>
                                            @endif
                                            @if (isset(json_decode($slide->second_btn, true)['label']))
                                                <a href="{{ json_decode($slide->second_btn, true)['link'] }}" class="cta-link">{{ json_decode($slide->second_btn, true)['label'] }}</a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                @empty
                @endforelse
              </ul>
        </div>
      </section>
</div>

@assets
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/css/splide.min.css">
<script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/js/splide.min.js"></script>
@endassets

@script
    <script>
        new Splide( '.splide',{
            type : 'loop',
            autoplay: "play",
        }).mount();
    </script>
@endscript
