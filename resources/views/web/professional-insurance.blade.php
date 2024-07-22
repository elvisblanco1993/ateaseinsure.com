@extends('layouts.web')
{{-- SEO --}}
@section('title', 'What we offer - Commercial Insurance')
@section('meta-description', 'Learn more about our company and our mission.')

{{-- Page Content --}}
@section('content')
    <header class="w-full bg-cover bg-center"
        style="background-image: url('{{ asset('static/pexels-thirdman-professional.webp') }}')">
        <div class="w-full bg-stone-900/80 text-white py-12 md:py-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h1 class="text-4xl font-bold">{{ __('Professional Liability Insurance') }}</h1>
                <p>{{ __('Explore our insurance options and get coverage today!') }}</p>
                <div class="mt-3 flex items-center space-x-2 text-xs font-medium text-stone-300">
                    <a wire:navigate href="{{ route('web.home') }}">{{ __('HOME') }}</a>
                    <span>&middot;</span>
                    <a wire:navigate href="{{ route('web.commercial-insurance') }}">{{ __('COMMERCIAL') }}</a>
                    <span>&middot;</span>
                    <a wire:navigate href="{{ route('web.professional-liability-insurance') }}"
                        class="text-[#91d043]">{{ __('PROFESSIONAL LIABILITY INSURANCE') }}</a>
                </div>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <section class="py-12">
            <p>{{ __('Professional Liability Insurance, also known as Errors & Omissions Insurance (E&O), is designed to protect professionals and businesses against third-party claims alleging negligence, errors, or omissions in the provision of professional services. This insurance is essential for any business that offers services based on professional knowledge and expertise.') }}
            </p>

            <div class="block mt-12">
                <div class="border-l-4 pl-2 font-bold text-lg border-[#5d9d0e]">{{ __('Basic coverage') }}</div>
                <ul class="ml-3 mt-3 space-y-2 list-decimal">
                    <li><strong>{{__("Errors and Omissions")}}</strong>
                        <ul class="ml-3 mt-3 space-y-2 list-disc">
                            <li><strong>{{__("Professional Negligence")}}:</strong> {{__("Covers claims for damages suffered by clients due
                                to negligent acts, errors, or omissions committed in the provision of professional services.")}}
                            </li>
                            <li><strong>{{__("Service Failures")}}:</strong> {{__("Protection against lawsuits related to the inability to
                                provide the promised or expected service.")}}</li>
                        </ul>
                    </li>
                    <li><strong>{{__("Legal Defense Costs")}}</strong>
                        <ul class="ml-3 mt-3 space-y-2 list-disc">
                            <li><strong>{{__("Legal Expenses")}}:</strong> {{__("Covers the costs of legal defense in case of a covered
                                claim, including attorney fees, trial costs, and other legal expenses.")}}</li>
                            <li><strong>{{__("Indemnities")}}:</strong> {{__("Payment of indemnities or settlements resulting from covered
                                claims, up to the policy limit.")}}</li>
                        </ul>
                    </li>
                    <li><strong>{{__("Defamation and Slander")}}</strong>
                        <ul class="ml-3 mt-3 space-y-2 list-disc">
                            <li><strong>{{__("Defamation Protection")}}:</strong> {{__("Covers claims for defamation, slander, or false
                                advertising resulting from professional activities.")}}</li>
                        </ul>
                    </li>
                    <li><strong>{{__("Data Confidentiality")}}</strong>
                        <ul class="ml-3 mt-3 space-y-2 list-disc">
                            <li><strong>{{__("Privacy Breach")}}:</strong> {{__("Coverage for claims related to the violation of client data
                                confidentiality and the protection of sensitive information.")}}</li>
                        </ul>
                    </li>
                    <li><strong>{{__("Worldwide Coverage")}}</strong>
                        <ul class="ml-3 mt-3 space-y-2 list-disc">
                            <li><strong>{{__("International Claims")}}:</strong> {{__("Protects against claims filed anywhere in the world,
                                as long as the lawsuit is filed in a court within the covered jurisdiction.")}}</li>
                        </ul>
                    </li>
                </ul>
            </div>

            <div class="block mt-12">
                <div class="border-l-4 pl-2 font-bold text-lg border-[#5d9d0e]">{{ __('Benefits') }}</div>
                <ul class="ml-3 mt-3 space-y-2 list-disc">
                    <li><strong>{{__("Peace of Mind")}}:</strong> {{__("Protects your reputation and business against the inherent uncertainties of providing professional services.")}}</li>
                    <li><strong>{{__("Compliance")}}:</strong> {{__("Many contracts and service agreements require providers to have professional liability insurance.")}}</li>
                    <li><strong>{{__("Customer Trust")}}:</strong> {{__("Provides your clients with additional assurance that your company is committed to quality and responsibility.")}}</li>
                    <li><strong>{{__("Financial Protection")}}:</strong> {{__("Covers defense costs and indemnities, preventing your business from bearing high legal expenses.")}}</li>
                </ul>
            </div>
        </section>
    </main>

    @include('web.partials.cta')
@endsection
