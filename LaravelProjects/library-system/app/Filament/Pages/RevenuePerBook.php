<?php

namespace App\Filament\Pages;

use App\Filament\Clusters\FeeManagement\FeeManagementCluster;
use App\Models\Book;
use Filament\Pages\Page;
use Filament\Tables\Table;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Support\Facades\DB;

class RevenuePerBook extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?string $cluster = FeeManagementCluster::class;

    protected static ?string $navigationLabel = 'Revenue Per Book';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-chart-bar';

    protected static ?string $title = 'Revenue Per Book';

    protected string $view = 'filament.pages.revenue-per-book';

    public function table(Table $table): Table
    {
        $query = Book::query()
            ->select('books.*')

            // Total paid late fees for each book
            ->selectSub(
                DB::table('fees')
                    ->join(
                        'borrowings',
                        'fees.borrowing_id',
                        '=',
                        'borrowings.borrowing_id'
                    )
                    ->whereColumn(
                        'borrowings.book_id',
                        'books.book_id'
                    )
                    ->where('fees.fee_type', 'Late fee')
                    ->where('fees.payment_status', 'paid')
                    ->selectRaw('COALESCE(SUM(fees.amount), 0)'),
                'late_fee_revenue'
            )

            // Total paid lost-book fees for each book
            ->selectSub(
                DB::table('fees')
                    ->join(
                        'borrowings',
                        'fees.borrowing_id',
                        '=',
                        'borrowings.borrowing_id'
                    )
                    ->whereColumn(
                        'borrowings.book_id',
                        'books.book_id'
                    )
                    ->where('fees.fee_type', 'Lost Fee')
                    ->where('fees.payment_status', 'paid')
                    ->selectRaw('COALESCE(SUM(fees.amount), 0)'),
                'lost_fee_revenue'
            );

        return $table
            ->query($query)

            ->columns([

                TextColumn::make('book_id')
                    ->label('Book ID')
                    ->sortable(),

                TextColumn::make('title')
                    ->label('Book')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('late_fee_revenue')
                    ->label('Late Fee Revenue')
                    ->money('INR')
                    ->sortable(),

                TextColumn::make('lost_fee_revenue')
                    ->label('Lost Fee Revenue')
                    ->money('INR')
                    ->sortable(),

                TextColumn::make('total_revenue')
                    ->label('Total Revenue')
                    ->state(fn (Book $record) =>
                        (float) $record->late_fee_revenue
                        + (float) $record->lost_fee_revenue
                    )
                    ->money('INR'),

            ])

            ->defaultSort('book_id', 'desc')
            ->paginated([10, 25, 50, 100]);
    }
}
