<div>
    <x-button wire:click="$toggle('modal')">{{ __("Create") }}</x-button>

    <x-dialog-modal wire:model="modal">
        <x-slot name="title">{{ __("Add slide") }}</x-slot>
        <x-slot name="content">
            <div>
                <x-label for="background">{{ __("Background image") }}</x-label>
                <div class="mt-1">
                    <x-input-file
                        wire:model="background"
                        allowImagePreview
                        imagePreviewMaxHeight="200"
                        allowFileTypeValidation
                        acceptedFileTypes="['image/png', 'image/jpg', 'image/webp']"
                        allowFileSizeValidation
                        maxFileSize="20mb"
                    />
                </div>
                <x-input-error for="background" />
            </div>

            <div class="mt-4">
                <x-label for="title">{{ __("Title") }}</x-label>
                <x-input id="title" type="text" wire:model="title" class="mt-1 w-full" />
                <x-input-error for="title"/>
            </div>

            <div class="mt-4">
                <x-label for="subtitle">{{ __("Subtitle") }}</x-label>
                <x-input id="subtitle" type="text" wire:model="subtitle" class="mt-1 w-full" />
                <x-input-error for="subtitle"/>
            </div>

            <div class="mt-4">
                <x-label for="primary_btn_label">{{ __("Primary button label") }}</x-label>
                <x-input id="primary_btn_label" type="text" wire:model="primary_btn_label" class="mt-1 w-full" />
            </div>

            <div class="mt-4">
                <x-label for="primary_btn_link">{{ __("Primary button link") }}</x-label>
                <x-input id="primary_btn_link" type="text" wire:model="primary_btn_link" class="mt-1 w-full" />
            </div>

            <div class="mt-4">
                <x-label for="secondary_btn_label">{{ __("Secondary button label") }}</x-label>
                <x-input id="secondary_btn_label" type="text" wire:model="secondary_btn_label" class="mt-1 w-full" />
            </div>

            <div class="mt-4">
                <x-label for="secondary_btn_link">{{ __("Secondary button link") }}</x-label>
                <x-input id="secondary_btn_link" type="text" wire:model="secondary_btn_link" class="mt-1 w-full" />
            </div>
        </x-slot>
        <x-slot name="footer">
            <x-secondary-button wire:click="$toggle('modal')">{{ __("Cancel") }}</x-secondary-button>
            <x-button wire:click="save" class="ms-4">{{ __("Save slide") }}</x-button>
        </x-slot>
    </x-dialog-modal>
</div>
