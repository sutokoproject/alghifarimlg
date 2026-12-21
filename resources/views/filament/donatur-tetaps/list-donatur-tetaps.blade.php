<x-filament-panels::page>
    <form wire:submit="save" class="max-w-full">
        {{ $this->form }}

        <div
            style="margin-top: 28px;"
            class="flex flex-col sm:flex-row sm:justify-end gap-3"
        >
            <x-filament::button
                type="submit"
                class="w-full sm:w-auto justify-center"
            >
                Simpan perubahan
            </x-filament::button>
        </div>
    </form>
</x-filament-panels::page>