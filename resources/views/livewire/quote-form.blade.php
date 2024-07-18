<div>
@if ($complete)
    <div class="bg-green-100 rounded-lg px-6 py-9">
        <p>{{ __("Thank you for reaching out to us. We will be in touch shortly to follow up with your inquiry. In the meantime, if you have any additional questions or need further assistance, please don't hesitate to let us know. Your satisfaction is our priority, and we look forward to assisting you soon.") }}</p>
    </div>
@else
<form wire:submit.prevent="save">
    <div class="">
        <x-label for="name">{{ __("Full name") }}</x-label>
        <x-input id="name" type="text" wire:model="name" class="mt-1 w-full py-3" placeholder="John Smith" autofocus />
        <x-input-error for="name" />
    </div>
    <div class="mt-4">
        <x-label for="email">{{ __("Email address") }}</x-label>
        <x-input id="email" type="email" wire:model="email" class="mt-1 w-full py-3" placeholder="john@example.com" />
        <x-input-error for="email" />
    </div>
    <div class="mt-4">
        <x-label for="phone">{{ __("Phone number") }}</x-label>
        <x-input id="phone" type="tel" x-mask="(999) 999-9999" placeholder="(999) 999-9999" wire:model="phone" class="mt-1 w-full py-3"/>
        <x-input-error for="phone" />
    </div>
    <div class="mt-4">
        <x-label for="subject">{{ __("I need help with:") }}</x-label>
        <x-select id="subject" wire:model="subject" class="mt-1 w-full py-3">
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
        <x-input-error for="subject" />
    </div>

    <div class="mt-4">
        <x-label for="details">{{ __("Here you can write us a message with more details") }}</x-label>
        <x-textarea rows="6" wire:model="details" class="mt-1 w-full"/>
        <x-input-error for="details" />
    </div>

    <small class="mt-4 block">{{__("By submitting this form, you agree to receive communications from At Ease Insurance regarding your inquiry. Your information may be shared with insurance companies to provide you with the best service and accurate quotes. Please do not include any sensitive personal information such as social security numbers, credit card details, or medical information. For more information, please review our Privacy Policy.")}}</small>

    <button class="mt-4 block w-full text-center px-5 py-4 bg-[#5c9c0d] text-white font-medium uppercase tracking-wide rounded-md">{{ __("Submit inquiry") }}</button>
</form>
@endif
</div>
