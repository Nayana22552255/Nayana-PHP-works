<?php

namespace App\Filament\Resources\BookCopies\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Actions\EditAction;

class BookCopiesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('copy_id')
                    ->label('Copy ID')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('book.title')
                    ->label('Book')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Available' => 'success',
                        'Borrowed' => 'warning',
                        'Lost' => 'danger',
                        default => 'gray',
                    }),

                TextColumn::make('inventory_date')
                    ->label('Inventory Date')
                    ->date('d-m-Y')
                    ->sortable(),

            ])

            ->filters([

                SelectFilter::make('status')
                    ->options([
                        'Available' => 'Available',
                        'Borrowed' => 'Borrowed',
                        'Lost' => 'Lost',
                    ]),

                SelectFilter::make('book_id')
                    ->label('Book')
                    ->relationship('book', 'title')
                    ->searchable()
                    ->preload(),

            ])

            ->recordActions([
                EditAction::make(),
            ])

            ->defaultSort('copy_id', 'desc');
    }
}
