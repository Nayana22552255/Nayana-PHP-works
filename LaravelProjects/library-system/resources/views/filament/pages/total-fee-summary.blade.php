
<x-filament-panels::page>

    <x-filament::section
        heading="Fee Summary"
        description="Overview of library fee collections and outstanding payments."
        icon="heroicon-o-calculator"
    >

        {{ $this->table }}

    </x-filament::section>

</x-filament-panels::page>
