<?php

namespace App\Filament\Resources\Books\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use App\Models\Genre;
use App\Models\Author;

class BookForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Title')
                    ->required()
                    ->maxLength(50),

                TextInput::make('publication_year')
                    ->label('Publication Year')
                    ->inputMode('numeric')
                    ->maxLength(4)
                    ->rule('digits:4'),

                TextInput::make('isbn')
                    ->label('ISBN')
                    ->maxLength(20),

                Select::make('physical_format')
                        ->label('Physical Format')
                        ->options([
                            'Book'=>'Book',
                            'Manga'=>'Manga',
                            'Magazine'=>'Magazine',
                            'Comic'=>'Comic',
                            'Graphic Novel'=>'Graphic Novel',
                            'Textbook'=>'Textbook',
                            'Reference Book'=>'Reference Book',
                            'Journal'=>'journal',
                        ])
                        ->searchable()
                        ->required(),
                Textarea::make('description')
                    ->label('Description')
                    ->rows(4),

                TextInput::make('price')
                    ->label('Price')
                    ->numeric()
                    ->default(0)
                    ->prefix('₹')
                    ->required(),

                Toggle::make('available')
                    ->label('Status')
                    ->default(true)
                    ->required(),

                Select::make('genre_id')
                    ->label('Genre')
                    ->options(
                        Genre::pluck('genre_name', 'genre_id')
                    )
                    ->searchable()
                    ->preload()
                    ->nullable(),

                Select::make('authors')
                        ->label('Authors')
                        ->multiple()
                        ->relationship(titleAttribute: 'author_name')
                        ->searchable()
                        ->preload()
                        ->createOptionForm([
                                TextInput::make('author_name')
                                ->label('Author Name')
                                ->required()
                                ->maxLength(20),

                                Textarea::make('biography')
                                        ->label('Biography')
                                        ->rows(4),
                        ])
                        ->createOptionUsing(function (array $data): int {
                            return (int) Author::create($data)->getKey();
                        }),

                    TextInput::make('number_of_copies')
                            ->label('Number of Copies')
                            ->numeric()
                            ->integer()
                            ->default(1)
                            ->minValue(1)
                            ->required()
                            ->visibleOn('create'),
            ]);
    }
}
