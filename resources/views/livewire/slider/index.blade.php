<div>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Slides') }}
            </h2>

            @livewire('slider.create')
        </div>
    </x-slot>

    <div class="my-12 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">


        <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
            <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                    <tr>
                        <th scope="col" class="px-6 py-3">
                            {{ __('Title') }}
                        </th>
                        <th scope="col" class="px-6 py-3">
                            <span class="sr-only">Options</span>
                        </th>
                    </tr>
                </thead>
                <tbody wire:sortable="updateSlidesOrder" wire:sortable.options="{ animation: 100 }">
                    @forelse ($slides as $slide)
                        <tr @class(["w-full bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-600", "border-b dark:border-gray-700" => !$loop->last])
                            wire:sortable.item="{{ $slide->id }}" wire:key="slide-{{ $slide->id }}">
                            <th scope="row" class="font-medium text-gray-900 dark:text-white flex items-center py-4 px-6">
                                <button wire:sortable.handle>
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                        <path fill-rule="evenodd" d="M10.53 3.47a.75.75 0 0 0-1.06 0L6.22 6.72a.75.75 0 0 0 1.06 1.06L10 5.06l2.72 2.72a.75.75 0 1 0 1.06-1.06l-3.25-3.25Zm-4.31 9.81 3.25 3.25a.75.75 0 0 0 1.06 0l3.25-3.25a.75.75 0 1 0-1.06-1.06L10 14.94l-2.72-2.72a.75.75 0 0 0-1.06 1.06Z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                                <img src="{{ asset($slide->bg_url) }}" alt="{{ $slide->title }}" class="ms-3 h-8 rounded">
                                <span class="whitespace-nowrap ms-3">
                                    {{$slide->title}}
                                </span>
                            </th>
                            <td class="px-6 py-4 text-right">
                                <a href="#"
                                    class="font-medium text-blue-600 dark:text-blue-500 hover:underline"
                                >{{__("Edit")}}</a>
                            </td>
                        </tr>
                    @empty
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-6">
            {{ $slides->links() }}
        </div>
    </div>
</div>
