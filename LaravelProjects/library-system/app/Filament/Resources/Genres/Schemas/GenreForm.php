<?php

namespace App\Filament\Resources\Genres\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;
use App\Models\Genre;

class GenreForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('genre_name')
                    ->label('Genre Name')
                    ->required()
                    ->maxLength(20),

                Select::make('parent_genre_id')
                    ->label('Parent Genre')
                    ->options(
                        Genre::whereNull('parent_genre_id')
                                ->pluck('genre_name','genre_id')
                    )
                    ->searchable()
                    ->preload()
                    ->nullable(),
            ]);
    }
}
