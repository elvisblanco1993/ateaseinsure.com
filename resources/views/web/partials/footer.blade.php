<footer class="py-12 bg-slate-900 text-base text-slate-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8">
            <div class="col-span-1">
                <a href="{{ route('web.home') }}" wire:navigate>
                    <img class="h-16" src="{{ asset('logo.png') }}" alt="">
                </a>
            </div>
            <div class="col-span-1">
                <div class="text-white font-bold">{{__("Personal Insurance")}}</div>
                <ul class="mt-3 space-y-2">
                    <li><a wire:navigate class="hover:underline hover:text-white" href="{{ route('web.products') }}">{{ __("Home") }}</a></li>
                    <li><a wire:navigate class="hover:underline hover:text-white" href="{{ route('web.products') }}">{{ __("Auto") }}</a></li>
                    <li><a wire:navigate class="hover:underline hover:text-white" href="{{ route('web.products') }}">{{ __("Motorcycle") }}</a></li>
                    <li><a wire:navigate class="hover:underline hover:text-white" href="{{ route('web.products') }}">{{ __("Renters") }}</a></li>
                    <li><a wire:navigate class="hover:underline hover:text-white" href="{{ route('web.products') }}">{{ __("Condo") }}</a></li>
                </ul>
            </div>

            <div class="col-span-1">
                <div class="text-white font-bold">{{ __("Commercial Insurance") }}</div>
                <ul class="mt-3 space-y-2">
                    <li><a wire:navigate class="hover:underline hover:text-white" href="{{ route('web.products') }}">{{ __("Small General Liability") }}</a></li>
                    <li><a wire:navigate class="hover:underline hover:text-white" href="{{ route('web.products') }}">{{ __("Commercial Auto/Trucking") }}</a></li>
                    <li><a wire:navigate class="hover:underline hover:text-white" href="{{ route('web.products') }}">{{ __("Commercial Property") }}</a></li>
                    <li><a wire:navigate class="hover:underline hover:text-white" href="{{ route('web.products') }}">{{ __("Professional Liability") }}</a></li>
                </ul>
            </div>

            <div class="col-span-1">
                <div class="text-white font-bold">{{ __("Contact Us") }}</div>
                <ul class="mt-3 space-y-2">
                    <li>
                        <a class="inline-flex space-x-1" href="">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                <path fill-rule="evenodd" d="M2 3.5A1.5 1.5 0 0 1 3.5 2h1.148a1.5 1.5 0 0 1 1.465 1.175l.716 3.223a1.5 1.5 0 0 1-1.052 1.767l-.933.267c-.41.117-.643.555-.48.95a11.542 11.542 0 0 0 6.254 6.254c.395.163.833-.07.95-.48l.267-.933a1.5 1.5 0 0 1 1.767-1.052l3.223.716A1.5 1.5 0 0 1 18 15.352V16.5a1.5 1.5 0 0 1-1.5 1.5H15c-1.149 0-2.263-.15-3.326-.43A13.022 13.022 0 0 1 2.43 8.326 13.019 13.019 0 0 1 2 5V3.5Z" clip-rule="evenodd" />
                            </svg>
                            <span>{{ __("(999) 999-9999") }}</span>
                        </a>
                    </li>
                    <li>
                        <a class="inline-flex space-x-1" href="">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                <path fill-rule="evenodd" d="M5 2.75C5 1.784 5.784 1 6.75 1h6.5c.966 0 1.75.784 1.75 1.75v3.552c.377.046.752.097 1.126.153A2.212 2.212 0 0 1 18 8.653v4.097A2.25 2.25 0 0 1 15.75 15h-.241l.305 1.984A1.75 1.75 0 0 1 14.084 19H5.915a1.75 1.75 0 0 1-1.73-2.016L4.492 15H4.25A2.25 2.25 0 0 1 2 12.75V8.653c0-1.082.775-2.034 1.874-2.198.374-.056.75-.107 1.127-.153L5 6.25v-3.5Zm8.5 3.397a41.533 41.533 0 0 0-7 0V2.75a.25.25 0 0 1 .25-.25h6.5a.25.25 0 0 1 .25.25v3.397ZM6.608 12.5a.25.25 0 0 0-.247.212l-.693 4.5a.25.25 0 0 0 .247.288h8.17a.25.25 0 0 0 .246-.288l-.692-4.5a.25.25 0 0 0-.247-.212H6.608Z" clip-rule="evenodd" />
                            </svg>
                            <span>{{ __("(999) 999-9999") }}</span>
                        </a>
                    </li>
                    <li>
                        <a class="inline-flex space-x-1" href="">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                <path d="M3 4a2 2 0 0 0-2 2v1.161l8.441 4.221a1.25 1.25 0 0 0 1.118 0L19 7.162V6a2 2 0 0 0-2-2H3Z" />
                                <path d="m19 8.839-7.77 3.885a2.75 2.75 0 0 1-2.46 0L1 8.839V14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V8.839Z" />
                            </svg>
                            <span>{{ __("info@ateaseinsure.com") }}</span>
                        </a>
                    </li>
                    <li>
                        <a class="inline-flex space-x-1" href="https://goo.gl/maps/PWcFENJo9gy3Rx146" target="_google_maps">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5 flex-none">
                                <path fill-rule="evenodd" d="m9.69 18.933.003.001C9.89 19.02 10 19 10 19s.11.02.308-.066l.002-.001.006-.003.018-.008a5.741 5.741 0 0 0 .281-.14c.186-.096.446-.24.757-.433.62-.384 1.445-.966 2.274-1.765C15.302 14.988 17 12.493 17 9A7 7 0 1 0 3 9c0 3.492 1.698 5.988 3.355 7.584a13.731 13.731 0 0 0 2.273 1.765 11.842 11.842 0 0 0 .976.544l.062.029.018.008.006.003ZM10 11.25a2.25 2.25 0 1 0 0-4.5 2.25 2.25 0 0 0 0 4.5Z" clip-rule="evenodd" />
                            </svg>
                            <span>{{ __("9050 Pines Blvd, Suite 450-00 Pembroke Pines Fl, 33024") }}</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</footer>
