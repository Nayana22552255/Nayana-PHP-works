<?php

namespace App\Filament\Widgets;

use App\Models\Borrowing;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class RecentBorrowings extends TableWidget
{
    protected static ?string $heading = 'Recent Borrowings';

    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Borrowing::query()
                    ->with(['book', 'member', 'bookCopy'])
                    ->latest('borrowing_id')
            )
            ->defaultPaginationPageOption(5)
            ->columns([
                Tables\Columns\TextColumn::make('book.title')
                    ->label('Book Title')
                    ->searchable(),

                Tables\Columns\TextColumn::make('member.name')
                    ->label('Member Name')
                    ->searchable(),

                Tables\Columns\TextColumn::make('borrow_date')
                    ->label('Borrow Date')
                    ->date('d M Y'),

                Tables\Columns\TextColumn::make('due_date')
                    ->label('Due Date')
                    ->date('d M Y'),

                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->state(function (Borrowing $record): string {
                        if ($record->bookCopy?->status === 'Lost') {
                            return 'Lost';
                        }

                        if ($record->return_date !== null) {
                            return 'Returned';
                        }

                        if ($record->due_date < today()) {
                            return 'Overdue';
                        }

                        return 'Active';
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'Active' => 'success',
                        'Returned' => 'gray',
                        'Overdue' => 'danger',
                        'Lost' => 'warning',
                        default => 'gray',
                    }),
            ]);
    }
}