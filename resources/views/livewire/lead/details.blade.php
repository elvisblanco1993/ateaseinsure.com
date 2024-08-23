@php
    $created = $lead->created_at->format('M d Y, H:i a');
    $days_ago = $lead->created_at->diffForHumans();
@endphp
<div>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-2">
                <a href="{{ route('lead.index') }}" class="-my-1.5 p-1.5 bg-slate-100 border border-slate-200 rounded-lg hover:bg-indigo-100 hover:text-indigo-600 hover:border-indigo-200">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="size-4">
                        <path fill-rule="evenodd" d="M12.5 9.75A2.75 2.75 0 0 0 9.75 7H4.56l2.22 2.22a.75.75 0 1 1-1.06 1.06l-3.5-3.5a.75.75 0 0 1 0-1.06l3.5-3.5a.75.75 0 0 1 1.06 1.06L4.56 5.5h5.19a4.25 4.25 0 0 1 0 8.5h-1a.75.75 0 0 1 0-1.5h1a2.75 2.75 0 0 0 2.75-2.75Z" clip-rule="evenodd" />
                    </svg>
                </a>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    {{ $lead->name }}
                </h2>
            </div>

            <div class="flex items-center space-x-2">
                @if ($previousLead)
                    <a href="{{ route('lead.details', ['lead' => $previousLead]) }}" title="{{ __("Navigate to the previous lead.") }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 flex-none">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 9-3 3m0 0 3 3m-3-3h7.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </a>
                @endif
                @if ($nextLead)
                    <a href="{{ route('lead.details', ['lead' => $nextLead]) }}" title="{{ __("Navigate to the next lead.") }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 flex-none">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m12.75 15 3-3m0 0-3-3m3 3h-7.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </a>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="my-12 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-md shadow p-6 space-y-2">
            <div class="grid grid-cols-6">
                <div class="font-bold">Inquiry Date</div>
                <div class="col-span-6 sm:col-span-5">{{ $created }} <span class="text-indigo-600 font-medium">[{{$days_ago}}]</span></div>
            </div>
            <div class="grid grid-cols-6">
                <div class="font-bold">Full Name</div>
                <div class="col-span-6 sm:col-span-5">{{ $lead->name }}</div>
            </div>
            <div class="grid grid-cols-6">
                <div class="font-bold">Phone Number</div>
                <div class="col-span-6 sm:col-span-5">{{ $lead->phone }}</div>
            </div>
            <div class="grid grid-cols-6">
                <div class="font-bold">Email Address</div>
                <div class="col-span-6 sm:col-span-5">{{ $lead->email }}</div>
            </div>
            <div class="grid grid-cols-6">
                <div class="font-bold">Postal Address</div>
                <div class="col-span-6 sm:col-span-5">{{ $lead->address ?? '-' }}</div>
            </div>
            <div class="grid grid-cols-6">
                <div class="font-bold">Request Type</div>
                <div class="col-span-6 sm:col-span-5">{{ $lead->request_type }}</div>
            </div>
            <div class="grid grid-cols-6">
                <div class="font-bold">Policy Type</div>
                <div class="col-span-6 sm:col-span-5">{{ $lead->insurance_type }}</div>
            </div>
            <div class="grid grid-cols-6">
                <div class="font-bold">Preferred Contact Time</div>
                <div class="col-span-6 sm:col-span-5">{{ $lead->availability }}</div>
            </div>
            <div class="grid grid-cols-6">
                <div class="font-bold">Inquiry Details</div>
                <div class="col-span-6 sm:col-span-5">{{ $lead->details }}</div>
            </div>
        </div>
    </div>
</div>
