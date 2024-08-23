<div>
    @if ($complete)
        <div class="bg-green-100 rounded-lg px-6 py-9">
            <p class="text-lg font-medium text-green-900">{!! __("Thank you for reaching out to us. <br>We will be in touch shortly to follow up with your inquiry. <br>In the meantime, if you have any additional questions or need further assistance, please don't hesitate to let us know. Your satisfaction is our priority, and we look forward to assisting you soon.") !!}</p>
        </div>
    @else
        <form wire:submit.prevent="save" wire:recaptcha>
            @csrf
            <div class="">
                <x-label for="name">{{ __("Name") }} <span class="text-red-500">*</span></x-label>
                <x-input id="name" type="text" wire:model="name" class="mt-1 w-full py-3" placeholder="John Smith" autofocus />
                <x-input-error for="name" />
            </div>
            <div class="mt-4">
                <x-label for="phone">{{ __("Contact Phone") }} <span class="text-red-500">*</span></x-label>
                <x-input id="phone" type="tel" x-mask="(999) 999-9999" placeholder="(999) 999-9999" wire:model="phone" class="mt-1 w-full py-3"/>
                <x-input-error for="phone" />
            </div>
            <div class="mt-4">
                <x-label for="email">{{ __("Email Address") }} <span class="text-red-500">*</span></x-label>
                <x-input id="email" type="email" wire:model="email" class="mt-1 w-full py-3" placeholder="john@example.com" />
                <x-input-error for="email" />
            </div>
            <div class="mt-4">
                <x-label for="address">{{ __("Address") }}</x-label>
                <x-input id="address" type="text" wire:model="address" class="mt-1 w-full py-3" placeholder="123 Main St, Anytown, USA" />
                <x-input-error for="address" />
            </div>
            <div class="mt-4">
                <x-label for="request_type">{{ __("Type of Request") }} <span class="text-red-500">*</span></x-label>
                <x-select id="request_type" wire:model="request_type" class="mt-1 w-full py-3">
                    <option value="">{{ __("Select an option") }}</option>
                    <option value="general_inquiry">{{ __("General Inquiry") }}</option>
                    <option value="policy_info">{{ __("Policy Information Request") }}</option>
                    <option value="insurance_claim">{{ __("Insurance Claim") }}</option>
                    <option value="policy_modification">{{ __("Policy Modification") }}</option>
                    <option value="other">{{ __("Other (please specify):") }}</option>
                </x-select>
                <x-input-error for="request_type" />
            </div>
            <div class="mt-4">
                <x-label for="insurance_type">{{ __("Type of Insurance") }} <span class="text-red-500">*</span></x-label>
                <x-select id="insurance_type" wire:model="insurance_type" class="mt-1 w-full py-3">
                    <option value="">{{ __("Select an option") }}</option>
                    <option value="auto">{{ __("Auto") }}</option>
                    <option value="home">{{ __("Home") }}</option>
                    <option value="health">{{ __("Health") }}</option>
                    <option value="life">{{ __("Life") }}</option>
                    <option value="commercial">{{ __("Commercial") }}</option>
                    <option value="other">{{ __("Other (please specify):") }}</option>
                </x-select>
                <x-input-error for="insurance_type" />
            </div>
            <div class="mt-4">
                <x-label for="availability">{{ __("Availability for Contact") }}</x-label>
                <x-input id="availability" type="text" wire:model="availability" class="mt-1 w-full py-3" placeholder="Preferred days and times for contact" />
                <x-input-error for="availability" />
            </div>
            <div class="mt-4">
                <x-label for="details">{{ __("Details") }}</x-label>
                <x-textarea id="details" rows="6" wire:model="details" class="mt-1 w-full" placeholder="Here you can write us a message with more details"></x-textarea>
                <x-input-error for="details" />
            </div>

            <small class="mt-4 block">{{ __("By submitting this form, you agree to receive communications from us regarding your inquiry. Your information may be shared with insurance companies to provide you with the best service and accurate quotes. Please do not include any sensitive personal information such as social security numbers, credit card details, or medical information. For more information, please review our Privacy Policy.") }}</small>

            @if($errors->has('gRecaptchaResponse'))
                <div class="text-red-600 mt-3">{{ $errors->first('gRecaptchaResponse') }}</div>
            @endif
            <button type="submit" class="mt-4 block w-full text-center px-5 py-4 bg-[#5c9c0d] text-white font-medium uppercase tracking-wide rounded-md">{{ __("Submit Inquiry") }}</button>
        </form>
    @endif
</div>
