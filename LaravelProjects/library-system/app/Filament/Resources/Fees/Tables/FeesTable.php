<?php

namespace App\Filament\Resources\Fees\Tables;

use App\Models\Fee;
use Filament\Actions\Action;
//use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class FeesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('fee_id')
                    ->label('Fine ID')
                    ->sortable(),

                TextColumn::make('borrowing.member.name')
                    ->label('Member')
                    ->searchable(),

                TextColumn::make('borrowing.book.title')
                    ->label('Book')
                    ->searchable(),

                TextColumn::make('fee_type')
                    ->label('Fine Type')
                    ->badge(),

                TextColumn::make('amount')
                    ->label('Fine Amount')
                    ->money('INR'),

                TextColumn::make('fee_date')
                    ->label('Fine Date')
                    ->date('d-m-Y')
                    ->sortable(),

                TextColumn::make('payment_status')
                    ->label('Payment Status')
                    ->badge()
                    ->color(fn (string $state) => match ($state) {
                        'paid' => 'success',
                        'pending' => 'warning',
                        'waived' => 'gray',
                        default => 'gray',
                    }),

                TextColumn::make('payment_date')
                    ->label('Payment Date')
                    ->date('d-m-Y')
                    ->placeholder('Not paid'),
            ])
            ->filters([
                SelectFilter::make('fee_type')
                    ->label('Fine Type')
                    ->options([
                        'Late fee' => 'Late Fee',
                        'Lost Fee' => 'Lost Fee',
                    ]),

                SelectFilter::make('payment_status')
                    ->label('Payment Status')
                    ->options([
                        'pending' => 'Pending',
                        'paid' => 'Paid',
                    ]),
            ])
            ->recordActions([
                //EditAction::make(),

                Action::make('markPaid')
                    ->label('Mark as Paid')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (Fee $record) =>
                        $record->payment_status === 'pending'
                    )
                    ->action(fn (Fee $record) => $record->update([
                        'payment_status' => 'paid',
                        'payment_date' => now()->toDateString(),
                    ])),
            ]);
    }
}