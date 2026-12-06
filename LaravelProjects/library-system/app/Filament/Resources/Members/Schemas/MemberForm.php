<?php

namespace App\Filament\Resources\Members\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class MemberForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Member Name')
                    ->required()
                    ->maxlength(20)
                    ->required(),

                TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->required()
                    ->maxlength(20)
                    ->unique(ignoreRecord: true),

                TextInput::make('phone')
                    ->label('Phone')
                    ->tel()
                    ->maxlength(20)
                    ->nullable(),

                Toggle::make('active')
                    ->label('Status')
                    ->default(true),

            ]);
    }
}
