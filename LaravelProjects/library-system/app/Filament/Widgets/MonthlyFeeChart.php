<?php

namespace App\Filament\Widgets;

use App\Models\Fee;
use Filament\Widgets\ChartWidget;

class MonthlyFeeChart extends ChartWidget
{
    protected ?string $heading = 'Monthly Revenue vs Pending Fees';

    protected static ?int $sort = 2;

    protected function getData(): array
    {
        // Get paid and pending fees for the current year.
        $fees = Fee::query()
            ->selectRaw('MONTH(fee_date) as month_number')
            ->selectRaw('payment_status')
            ->selectRaw('SUM(amount) as total')
            ->whereYear('fee_date', now()->year)
            ->whereIn('payment_status', ['paid', 'pending'])
            ->groupBy('month_number', 'payment_status')
            ->get();

        // Initialize all months with zero amounts.
        $collected = array_fill(1, 12, 0);
        $pending = array_fill(1, 12, 0);

        // Place database amounts into their respective months.
        foreach ($fees as $fee) {
            $month = (int) $fee->month_number;

            if ($fee->payment_status === 'paid') {
                $collected[$month] = (float) $fee->total;
            }

            if ($fee->payment_status === 'pending') {
                $pending[$month] = (float) $fee->total;
            }
        }

        // Generate month labels.
        $months = [];

        for ($i = 0; $i < 12; $i++) {
            $months[] = now()->startOfYear()->addMonths($i)->format('M');
        }

        return [
            'datasets' => [
                [
                    'label' => 'Revenue Collected',
                    'data' => array_values($collected),
                    'backgroundColor' => '#16a34a',
                ],
                [
                    'label' => 'Pending Fees',
                    'data' => array_values($pending),
                    'backgroundColor' => '#f59e0b',
                ],
            ],

            'labels' => $months,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}