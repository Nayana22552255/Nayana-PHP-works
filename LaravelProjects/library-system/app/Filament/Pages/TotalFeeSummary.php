<?php

namespace App\Filament\Pages;

use App\Filament\Clusters\FeeManagement\FeeManagementCluster;
use App\Models\Fee;
use Filament\Pages\Page;
use Filament\Tables\Table;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Support\Collection;

class TotalFeeSummary extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?string $cluster = FeeManagementCluster::class;

    protected static ?string $navigationLabel = 'Total Fee Summary';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-calculator';

    protected static ?string $title = 'Total Fee Summary';

    protected string $view = 'filament.pages.total-fee-summary';

    public float $totalFees = 0;

    public float $totalLateFees = 0;

    public float $totalLostFees = 0;

    public float $totalRevenueCollected = 0;

    public float $totalPendingFees = 0;

    public function mount(): void
    {
        // Include paid and pending fees. Exclude waived fees.

        $eligibleFees = Fee::query()
            ->whereIn('payment_status', ['paid', 'pending']);

        $this->totalLateFees = (float) (clone $eligibleFees)
            ->where('fee_type', 'Late fee')
            ->sum('amount');

        $this->totalLostFees = (float) (clone $eligibleFees)
            ->where('fee_type', 'Lost Fee')
            ->sum('amount');

        $this->totalFees =
            $this->totalLateFees + $this->totalLostFees;

        $this->totalRevenueCollected = (float) Fee::query()
            ->where('payment_status', 'paid')
            ->sum('amount');

        $this->totalPendingFees = (float) Fee::query()
            ->where('payment_status', 'pending')
            ->sum('amount');
    }

    public function table(Table $table): Table
    {
        return $table
            ->records(fn (): Collection => collect([
                [
                    'id' => 1,
                    'summary' => 'Total Fees (Late + Lost)',
                    'amount' => $this->totalFees,
                ],
                [
                    'id' => 2,
                    'summary' => 'Total Late Fees',
                    'amount' => $this->totalLateFees,
                ],
                [
                    'id' => 3,
                    'summary' => 'Total Lost Fees',
                    'amount' => $this->totalLostFees,
                ],
                [
                    'id' => 4,
                    'summary' => 'Total Revenue Collected',
                    'amount' => $this->totalRevenueCollected,
                ],
                [
                    'id' => 5,
                    'summary' => 'Total Pending Fees',
                    'amount' => $this->totalPendingFees,
                ],
            ]))
            ->columns([
                TextColumn::make('summary')
                    ->label('Fee Summary')
                    ->weight('semibold'),

                TextColumn::make('amount')
                    ->label('Amount')
                    ->formatStateUsing(
                        fn ($state): string =>
                            'Rs. ' . number_format((float) $state, 2)
                    )
                    ->weight('semibold')
                    ->alignEnd(),
            ])
            ->paginated(false)
            ->striped(false);
    }
}
