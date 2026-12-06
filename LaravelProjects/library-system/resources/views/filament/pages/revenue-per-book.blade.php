<x-filament-panels::page>

    <x-filament::section
        heading="Revenue Per Book"
        description="View late fee revenue, lost-book fee revenue and total collected revenue for every book."
        icon="heroicon-o-chart-bar"
    >

        {{ $this->table }}

    </x-filament::section>

</x-filament-panels::page>