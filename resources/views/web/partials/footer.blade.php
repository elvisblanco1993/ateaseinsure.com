<footer class="bg-stone-100 text-stone-700 text-base">
    <div class="py-12 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 uppercase">
            <div class="col-span-1">
                <a href="{{ route('web.home') }}" wire:navigate>
                    <img class="w-2/3" src="{{ asset('logo.png') }}" alt="">
                </a>
            </div>
            <div class="col-span-1">
                <div class="font-bold">{{__("Personal Insurance")}}</div>
                <ul class="mt-3 space-y-2 text-sm">
                    <li><a wire:navigate class="hover:underline hover:text-stone-900 transition-all" href="{{ route('web.personal-insurance') }}?#auto">{{ __("Auto") }}</a></li>
                    <li><a wire:navigate class="hover:underline hover:text-stone-900 transition-all" href="{{ route('web.personal-insurance') }}?#motorcycle">{{ __("Motorcycle") }}</a></li>
                    <li><a wire:navigate class="hover:underline hover:text-stone-900 transition-all" href="{{ route('web.personal-insurance') }}?#condo">{{ __("Condo") }}</a></li>
                    <li><a wire:navigate class="hover:underline hover:text-stone-900 transition-all" href="{{ route('web.personal-insurance') }}?#renters">{{ __("Renters") }}</a></li>
                </ul>
            </div>

            <div class="col-span-1">
                <div class="font-bold">{{ __("Commercial Insurance") }}</div>
                <ul class="mt-3 space-y-2 text-sm">
                    <li><a wire:navigate class="hover:underline hover:text-stone-900 transition-all" href="{{ route('web.truck-insurance') }}">{{ __("Commercial Auto/Trucking") }}</a></li>
                    <li><a wire:navigate class="hover:underline hover:text-stone-900 transition-all" href="{{ route('web.general-liability-insurance') }}">{{ __("General Liability") }}</a></li>
                    <li><a wire:navigate class="hover:underline hover:text-stone-900 transition-all" href="{{ route('web.professional-liability-insurance') }}">{{ __("Professional Liability") }}</a></li>
                </ul>
            </div>
        </div>
    </div>
    <div class="py-12 bg-[#0069ad] text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 gap-8">
                <div class="col-span-2 md:col-span-1">
                    <ul class="space-y-3">
                        <li>
                            <a class="inline-flex items-center space-x-3 hover:underline" href="tel:+19549898552">
                                <div class="size-8 aspect-square rounded-full border flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                        <path fill-rule="evenodd" d="M2 3.5A1.5 1.5 0 0 1 3.5 2h1.148a1.5 1.5 0 0 1 1.465 1.175l.716 3.223a1.5 1.5 0 0 1-1.052 1.767l-.933.267c-.41.117-.643.555-.48.95a11.542 11.542 0 0 0 6.254 6.254c.395.163.833-.07.95-.48l.267-.933a1.5 1.5 0 0 1 1.767-1.052l3.223.716A1.5 1.5 0 0 1 18 15.352V16.5a1.5 1.5 0 0 1-1.5 1.5H15c-1.149 0-2.263-.15-3.326-.43A13.022 13.022 0 0 1 2.43 8.326 13.019 13.019 0 0 1 2 5V3.5Z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <span class="font-medium">{{ __("(954) 989-8552") }}</span>
                            </a>
                        </li>
                        <li>
                            <a class="inline-flex items-center space-x-3 hover:underline" href="sms:+19549898553">
                                <div class="size-8 aspect-square rounded-full border flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                        <path d="M3.505 2.365A41.369 41.369 0 0 1 9 2c1.863 0 3.697.124 5.495.365 1.247.167 2.18 1.108 2.435 2.268a4.45 4.45 0 0 0-.577-.069 43.141 43.141 0 0 0-4.706 0C9.229 4.696 7.5 6.727 7.5 8.998v2.24c0 1.413.67 2.735 1.76 3.562l-2.98 2.98A.75.75 0 0 1 5 17.25v-3.443c-.501-.048-1-.106-1.495-.172C2.033 13.438 1 12.162 1 10.72V5.28c0-1.441 1.033-2.717 2.505-2.914Z" />
                                        <path d="M14 6c-.762 0-1.52.02-2.271.062C10.157 6.148 9 7.472 9 8.998v2.24c0 1.519 1.147 2.839 2.71 2.935.214.013.428.024.642.034.2.009.385.09.518.224l2.35 2.35a.75.75 0 0 0 1.28-.531v-2.07c1.453-.195 2.5-1.463 2.5-2.915V8.998c0-1.526-1.157-2.85-2.729-2.936A41.645 41.645 0 0 0 14 6Z" />
                                    </svg>
                                </div>
                                <span class="font-medium">{{ __("(954) 989-8553") }}</span>
                            </a>
                        </li>
                        <li>
                            <a class="inline-flex items-center space-x-3 hover:underline" href="#">
                                <div class="size-8 aspect-square rounded-full border flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                        <path fill-rule="evenodd" d="M5 2.75C5 1.784 5.784 1 6.75 1h6.5c.966 0 1.75.784 1.75 1.75v3.552c.377.046.752.097 1.126.153A2.212 2.212 0 0 1 18 8.653v4.097A2.25 2.25 0 0 1 15.75 15h-.241l.305 1.984A1.75 1.75 0 0 1 14.084 19H5.915a1.75 1.75 0 0 1-1.73-2.016L4.492 15H4.25A2.25 2.25 0 0 1 2 12.75V8.653c0-1.082.775-2.034 1.874-2.198.374-.056.75-.107 1.127-.153L5 6.25v-3.5Zm8.5 3.397a41.533 41.533 0 0 0-7 0V2.75a.25.25 0 0 1 .25-.25h6.5a.25.25 0 0 1 .25.25v3.397ZM6.608 12.5a.25.25 0 0 0-.247.212l-.693 4.5a.25.25 0 0 0 .247.288h8.17a.25.25 0 0 0 .246-.288l-.692-4.5a.25.25 0 0 0-.247-.212H6.608Z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <span class="font-medium">{{ __("(954) 537-1480") }}</span>
                            </a>
                        </li>
                        <li>
                            <a class="inline-flex items-center space-x-3 hover:underline" href="mailto:info@ateaseinsure.com?subject=Insurance%20Inquiry&body=Dear%20At%20Ease%20Insurance%20Team%2C%0D%0A%0D%0AI%20am%20interested%20in%20learning%20more%20about%20your%20insurance%20services.%20Please%20provide%20me%20with%20more%20information%20at%20your%20earliest%20convenience.%0D%0A%0D%0AThank%20you.%0D%0A%0D%0ARegards%2C%0D%0A%5BYour%20Name%5D">
                                <div class="size-8 aspect-square rounded-full border flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                        <path d="M3 4a2 2 0 0 0-2 2v1.161l8.441 4.221a1.25 1.25 0 0 0 1.118 0L19 7.162V6a2 2 0 0 0-2-2H3Z" />
                                        <path d="m19 8.839-7.77 3.885a2.75 2.75 0 0 1-2.46 0L1 8.839V14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V8.839Z" />
                                    </svg>
                                </div>
                                <span class="font-medium">{{ __("info@ateaseinsure.com") }}</span>
                            </a>
                        </li>
                        <li class="inline-flex items-center space-x-3">
                            <div class="size-8 aspect-square rounded-full border flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm.75-13a.75.75 0 0 0-1.5 0v5c0 .414.336.75.75.75h4a.75.75 0 0 0 0-1.5h-3.25V5Z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="font-medium">
                                <div class="">{{__("Monday to Friday")}}: 9:00 AM - 5:00 PM</div>
                                {{-- <div class="">{{__("Saturday")}}: 9:00 AM - 1:00 PM</div> --}}
                            </div>
                        </li>
                    </ul>
                </div>
                <div class="col-span-2 md:col-span-1">
                    <iframe
                        class="rounded-lg w-full md:w-[82%] h-[100px] md:h-[160px]"
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3585.7952421040955!2d-80.26749298401803!3d26.00752400472703!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x88d9a8b0014147e3%3A0x6eea31d5ec4b2895!2s9050%20Pines%20Blvd%20suite%20450-00%2C%20Pembroke%20Pines%2C%20FL%2033024!5e0!3m2!1sen!2sus!4v1659580002387!5m2!1sen!2sus"
                        class="aspect-square"
                        allowfullscreen=""
                        frameborder="0"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>


                    <div class="block mt-3">
                        <a class="inline-flex items-center space-x-3 hover:underline" href="https://goo.gl/maps/PWcFENJo9gy3Rx146" target="_google_maps">
                            <div class="size-8 aspect-square rounded-full border flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5 flex-none">
                                    <path fill-rule="evenodd" d="M8.157 2.176a1.5 1.5 0 0 0-1.147 0l-4.084 1.69A1.5 1.5 0 0 0 2 5.25v10.877a1.5 1.5 0 0 0 2.074 1.386l3.51-1.452 4.26 1.762a1.5 1.5 0 0 0 1.146 0l4.083-1.69A1.5 1.5 0 0 0 18 14.75V3.872a1.5 1.5 0 0 0-2.073-1.386l-3.51 1.452-4.26-1.762ZM7.58 5a.75.75 0 0 1 .75.75v6.5a.75.75 0 0 1-1.5 0v-6.5A.75.75 0 0 1 7.58 5Zm5.59 2.75a.75.75 0 0 0-1.5 0v6.5a.75.75 0 0 0 1.5 0v-6.5Z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <span class="font-medium">{{ __("9050 Pines Blvd, Suite 450-00 Pembroke Pines Fl, 33024") }}</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="bg-black text-gray-200 py-2 text-sm text-center space-x-1">
        <a href="{{ route('policy.show') }}" class="hover:underline">Privacy Policy</a>
        <span class="font-bold">&middot;</span>
        <a href="{{ route('terms.show') }}" class="hover:underline">Terms & Conditions</a>
        <span class="font-bold">&middot;</span>
        <span>At Ease Insurance &copy; {{ today()->format('Y') }}</span>
        <span class="font-bold">&middot;</span>
        <a target="elvisbg.dev" href="https://elvisbg.dev/?utm_source=atease&utm_medium=organic&utm_campaign=customer+website&utm_content=footer_link" class="underline">Website designed by elvisbg.dev</a>
    </div>
</footer>
