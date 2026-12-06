
<x-filament-panels::page>

    <div class="space-y-6">

        {{-- Member Selection --}}
        <x-filament::section
            heading="Select Member"
            description="Choose a member to view their complete fee history."
            icon="heroicon-o-user"
        >

            <div class="space-y-4">

                {{ $this->form }}

                <div class="flex justify-end mt-10">

                    <x-filament::button
                        wire:click="showAmounts"
                        icon="heroicon-o-calculator"
                        color="primary"
                    >
                        Total Amounts
                    </x-filament::button>

                </div>

            </div>

        </x-filament::section>


        {{-- Member Fee History --}}
        @if ($showHistory)

            <x-filament::section
                heading="Member Fee History"
                description="Complete fee records for all books borrowed by this member."
                icon="heroicon-o-receipt-percent"
            >

                {{ $this->table }}

            </x-filament::section>

        @endif

    </div>

</x-filament-panels::page>
