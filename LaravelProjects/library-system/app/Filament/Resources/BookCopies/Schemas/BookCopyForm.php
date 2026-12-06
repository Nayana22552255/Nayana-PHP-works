<?php

namespace App\Filament\Resources\BookCopies\Schemas;

use App\Models\Book;
use App\Models\BookCopy;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Placeholder;

class BookCopyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Select::make('book_id')
                ->label('Select Book')
                ->options(fn () => Book::query()
                    ->selectRaw('MIN(book_id) as book_id, title')
                    ->groupBy('title')
                    ->orderBy('title')
                    ->pluck('title', 'book_id')
                    ->all()
                )
                ->searchable()
                ->live()
                ->required(),

            Placeholder::make('existing_copies')
                ->label('Existing Copies')
                ->content(function (Get $get): string {

                    $book = Book::find($get('book_id'));

                    if (! $book) {
                        return '0';
                    }

                    $bookIds = Book::where('title', $book->title)
                        ->pluck('book_id');

                    return (string) BookCopy::whereIn('book_id', $bookIds)
                        ->count();
                }),

            Placeholder::make('available_copies')
                ->label('Available Copies')
                ->content(function (Get $get): string {

                    $book = Book::find($get('book_id'));

                    if (! $book) {
                        return '0';
                    }

                    $bookIds = Book::where('title', $book->title)
                        ->pluck('book_id');

                    return (string) BookCopy::whereIn('book_id', $bookIds)
                        ->where('status', 'Available')
                        ->count();
                }),

            Placeholder::make('borrowed_copies')
                ->label('Borrowed Copies')
                ->content(function (Get $get): string {

                    $book = Book::find($get('book_id'));

                    if (! $book) {
                        return '0';
                    }

                    $bookIds = Book::where('title', $book->title)
                        ->pluck('book_id');

                    return (string) BookCopy::whereIn('book_id', $bookIds)
                        ->where('status', 'Borrowed')
                        ->count();
                }),

            TextInput::make('number_of_copies')
                ->label('Add Copies')
                ->numeric()
                ->integer()
                ->minValue(1)
                ->default(1)
                ->required(),

            DatePicker::make('inventory_date')
                ->label('Inventory Date')
                ->default(today())
                ->required(),

        ]);
    }
}
