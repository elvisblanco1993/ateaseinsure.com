<div>
    <form wire:submit.prevent="save">
        <div class="">
            <x-label for="name">{{ __("Full name") }}</x-label>
            <x-input id="name" type="text" wire:model="name" class="mt-1 w-full py-3" autofocus />
            <x-input-error for="name" />
        </div>
        <div class="mt-4">
            <x-label for="email">{{ __("Email address") }}</x-label>
            <x-input id="email" type="email" wire:model="email" class="mt-1 w-full py-3"/>
            <x-input-error for="email" />
        </div>
        <div class="mt-4">
            <x-label for="phone">{{ __("Phone number") }}</x-label>
            <x-input id="phone" type="tel" x-mask="(999) 999-9999" placeholder="(999) 999-9999" wire:model="phone" class="mt-1 w-full py-3"/>
            <x-input-error for="phone" />
        </div>
        <div class="mt-4">
            <x-label for="insurance_type">{{ __("I need help with:") }}</x-label>
            <x-select id="insurance_type" wire:model="insurance_type" class="mt-1 w-full py-3">
                <optgroup label="Personal Insurance">
                    @foreach(config('internal.insurance.personal_insurance') as $type)
                        <option value="{{ $type }}">{{ $type }}</option>
                    @endforeach
                </optgroup>
                <optgroup label="Commercial Insurance">
                    @foreach(config('internal.insurance.commercial_insurance') as $type)
                        <option value="{{ $type }}">{{ $type }}</option>
                    @endforeach
                </optgroup>
            </x-select>
            <x-input-error for="insurance_type" />
        </div>

        <div class="mt-4">
            <x-label for="details">{{ __("Here you can write us a message with more details") }}</x-label>
            <x-textarea rows="6" class="mt-1 w-full"/>
            <x-input-error for="details" />
        </div>

        <small class="mt-4 block">{{__("By submitting this form, you agree to receive communications from At Ease Insurance regarding your inquiry. Your information may be shared with insurance companies to provide you with the best service and accurate quotes. Please do not include any sensitive personal information such as social security numbers, credit card details, or medical information. For more information, please review our Privacy Policy.")}}</small>

        <button class="mt-4 block w-full text-center px-5 py-4 bg-[#5c9c0d] text-white font-medium uppercase tracking-wide rounded-md">{{ __("Submit inquiry") }}</button>
    </form>
</div>
