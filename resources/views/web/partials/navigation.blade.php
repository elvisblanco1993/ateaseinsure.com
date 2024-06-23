<nav x-data="{ open: false }" class="bg-white text-stone-700 text-sm uppercase">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-[10vh] md:h-24">
            <a wire:navigate href="{{ route('web.home') }}">
                <x-application-logo/>
            </a>

            <div class="hidden md:flex items-center space-x-6 text-stone-600">
                <a wire:navigate href="{{ route('web.personal-insurance') }}" @class(['font-semibold hover:text-[#5c9c0d] transition-all', 'text-[#5c9c0d]' => request()->routeIs('web.personal-insurance')])>
                    {{ __("Personal Insurance") }}
                </a>
                <a wire:navigate href="{{ route('web.commercial-insurance') }}" @class(['font-semibold hover:text-[#5c9c0d] transition-all', 'text-[#5c9c0d]' => request()->routeIs('web.commercial-insurance')])>
                    {{ __("Commercial Insurance") }}
                </a>
                <a wire:navigate href="{{ route('web.about') }}" @class(['font-semibold hover:text-[#5c9c0d] transition-all', 'text-[#5c9c0d]' => request()->routeIs('web.about')])>
                    {{ __("About Us") }}
                </a>
                <a wire:navigate href="{{ route('web.quote') }}" @class(['font-semibold hover:text-[#5c9c0d] transition-all', 'text-[#5c9c0d]' => request()->routeIs('web.quote')])>
                    {{ __("Get a Quote") }}
                </a>
            </div>

            <div class="hidden md:block font-semibold text-right">
                <small class="text-stone-600">{{ __("Speak with an agent") }}</small>
                <a wire:navigate href="tel:+19999999999" class="block text-lg font-semibold text-[#5c9c0d]">(999) 999-9999</a>
            </div>

            {{-- Mobile menu --}}
            <div class="md:hidden">
                <div class="flex items-center space-x-4">
                    <a wire:navigate href="" class="text-sm font-semibold text-stone-700 hover:text-[#5c9c0d] transition-all">
                        {{ __("Get a Quote") }}
                    </a>
                    <button x-on:click="open = ! open">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>
                </div>
                <div x-show="open" x-cloak class="absolute md:hidden z-50 inset-0 bg-white/80 backdrop-blur-sm">
                    <div class="h-16 flex items-center justify-between px-4 sm:px-6">
                        <a wire:navigate href="{{ route('web.home') }}">
                            <x-application-logo/>
                        </a>
                        <button x-on:click="open = false" class="text-right">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                                <path fill-rule="evenodd" d="M5.47 5.47a.75.75 0 0 1 1.06 0L12 10.94l5.47-5.47a.75.75 0 1 1 1.06 1.06L13.06 12l5.47 5.47a.75.75 0 1 1-1.06 1.06L12 13.06l-5.47 5.47a.75.75 0 0 1-1.06-1.06L10.94 12 5.47 6.53a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </div>

                    <div class="mt-6 px-4 sm:px-6 space-y-3">
                        {{-- Menu Links --}}
                        <a wire:navigate href="{{ route('web.personal-insurance') }}" class="block w-full text-base font-semibold text-stone-700 hover:text-[#5c9c0d] transition-all">
                            {{ __("Personal Insurance") }}
                        </a>
                        <a wire:navigate href="{{ route('web.commercial-insurance') }}" class="block w-full text-base font-semibold text-stone-700 hover:text-[#5c9c0d] transition-all">
                            {{ __("Commercial Insurance") }}
                        </a>
                        <a wire:navigate href="{{ route('web.about') }}" class="block w-full text-base font-semibold text-stone-700 hover:text-[#5c9c0d] transition-all">
                            {{ __("About Us") }}
                        </a>
                        <a wire:navigate href="{{ route('web.quote') }}" class="block w-full text-base font-semibold text-stone-700 hover:text-[#5c9c0d] transition-all">
                            {{ __("Get a Quote") }}
                        </a>
                    </div>
                </div>
            </div>
            {{-- Mobile menu | End --}}
        </div>
    </div>
</nav>
