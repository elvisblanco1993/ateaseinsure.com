<div>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Leads') }}
            </h2>
        </div>
    </x-slot>

    <div class="my-12 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <x-input type="search" wire:model.live.debounce.250="query" placeholder="Search..." />
        <div class="mt-6 relative overflow-x-auto shadow-md sm:rounded-lg">
            <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                    <tr>
                        <th scope="col" class="px-6 py-3">
                            {{ __('Name') }}
                        </th>
                        <th scope="col" class="px-6 py-3">
                            {{ __('Email') }}
                        </th>
                        <th scope="col" class="px-6 py-3">
                            {{ __('Phone') }}
                        </th>
                        <th scope="col" class="px-6 py-3">
                            {{ __('Inquires about') }}
                        </th>
                        <th scope="col" class="px-6 py-3">
                            <span class="sr-only">Options</span>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($leads as $lead)
                        <tr @class(["bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-600", "border-b dark:border-gray-700" => !$loop->last])>
                            <th scope="row"
                                class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                {{$lead->name}}
                            </th>
                            <td class="px-6 py-4">
                                {{$lead->email}}
                            </td>
                            <td class="px-6 py-4">
                                {{$lead->phone}}
                            </td>
                            <td class="px-6 py-4 capitalize">
                                {{$lead->insurance_type . ', ' . $lead->request_type}}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('lead.details', ['lead' => $lead->id]) }}"
                                    class="font-medium text-blue-600 dark:text-blue-500 hover:underline"
                                >{{__("View details")}}</a>
                            </td>
                        </tr>
                    @empty
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-6">
            {{ $leads->links() }}
        </div>
    </div>
</div>
