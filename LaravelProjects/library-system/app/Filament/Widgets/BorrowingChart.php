<?php

namespace App\Filament\Widgets;

use App\Models\Borrowing;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class BorrowingChart extends ChartWidget
{
    protected ?string $heading = 'Monthly Borrowing & Return Statistics';

    protected ?string $maxHeight = '300px';

    protected static ?int $sort = 2;

    //protected int|string|array $columnSpan = 'full';

    protected function getData(): array
    {
        $months = collect(range(1, 12));

        $labels = $months->map(function ($month) {
            return Carbon::create()
                ->month($month)
                ->format('M');
        })->toArray();

        $borrowed = $months->map(function ($month) {
            return Borrowing::whereYear('borrow_date', now()->year)
                ->whereMonth('borrow_date', $month)
                ->count();
        })->toArray();

        $returned = $months->map(function ($month) {
            return Borrowing::whereYear('return_date', now()->year)
                ->whereMonth('return_date', $month)
                ->whereNotNull('return_date')
                ->count();
        })->toArray();

        return [
            'datasets' => [
                [
                    'label' => 'Borrowed Books',
                    'data' => $borrowed,
                    'borderColor' => '#3b82f6',
                    'backgroundColor' => 'rgba(59, 130, 246, 0.1)',
                ],
                [
                    'label' => 'Returned Books',
                    'data' => $returned,
                    'borderColor' => '#16a34a',
                    'backgroundColor' => 'rgba(22, 163, 74, 0.1)',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
