<?php

namespace App\Filament\Resources\Fees\Schemas;

use App\Models\Borrowing;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class FeeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('borrowing_id')
                    ->label('Borrowing')
                    ->options(fn () => Borrowing::with(['member', 'book'])
                        ->get()
                        ->mapWithKeys(fn ($borrowing) => [
                            $borrowing->borrowing_id =>
                                '#' . $borrowing->borrowing_id .
                                ' - ' . ($borrowing->member?->name ?? 'Unknown member') .
                                ' - ' . ($borrowing->book?->title ?? 'Unknown book'),
                        ])
                        ->all())
                    ->searchable()
                    ->required(),

                Select::make('fee_type')
                    ->label('Fine Type')
                    ->options([
                        'Late fee' => 'Late Fee',
                        'Lost Fee' => 'Lost Fee',
                    ])
                    ->required(),

                TextInput::make('amount')
                    ->label('Fine Amount')
                    ->numeric()
                    ->prefix('₹')
                    ->minValue(0)
                    ->required(),

                DatePicker::make('fee_date')
                    ->label('Fine Date')
                    ->default(now())
                    ->required(),

                Select::make('payment_status')
                    ->label('Payment Status')
                    ->options([
                        'pending' => 'Pending',
                        'paid' => 'Paid',
                        'waived' => 'Waived',
                    ])
                    ->default('pending')
                    ->required(),

                DatePicker::make('payment_date')
                    ->label('Payment Date')
                    ->nullable(),
            ]);
    }
}