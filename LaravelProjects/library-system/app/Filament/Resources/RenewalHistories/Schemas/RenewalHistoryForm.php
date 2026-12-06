<?php

namespace App\Filament\Resources\RenewalHistories\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class RenewalHistoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('borrowing_id')
                    ->relationship('borrowing', 'borrowing_id')
                    ->required(),
                TextInput::make('renewal_no')
                    ->required()
                    ->numeric(),
                DatePicker::make('old_due_date')
                    ->required(),
                DatePicker::make('new_due_date')
                    ->required(),
                DatePicker::make('renewal_date')
                    ->required(),
            ]);
    }
}
