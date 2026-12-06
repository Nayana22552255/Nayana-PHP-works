<?php

namespace App\Filament\Resources\Borrowings\Schemas;

use App\Models\BookCopy;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class BorrowingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Select::make('member_id')
                    ->label('Member Name')
                    ->relationship(
                        name: 'member',
                        titleAttribute: 'name',
                        modifyQueryUsing: fn (Builder $query) =>
                            $query->where('active', 1)
                    )
                    ->searchable()
                    ->preload()
                    ->required(),

                Select::make('book_id')
                    ->label('Book Name (Available Copies)')
                    ->options(function () {

                        return BookCopy::query()
                            ->where('status', 'Available')
                            ->with('book')
                            ->get()
                            ->filter(fn ($copy) => $copy->book !== null)
                            ->unique('book_id')
                            ->mapWithKeys(fn ($copy) => [
                                $copy->book_id => $copy->book->title,
                            ])
                            ->toArray();

                    })
                    ->searchable()
                    ->preload()
                    ->required()
                    ->live()
                    ->afterStateUpdated(function ($state, callable $set) {
                        $set('copy_id', null);
                    }),

                Select::make('copy_id')
                    ->label('Available Copy ID')
                    ->options(function (callable $get) {

                        $bookId = $get('book_id');

                        if (! $bookId) {
                            return [];
                        }

                        return BookCopy::query()
                            ->where('book_id', $bookId)
                            ->where('status', 'Available')
                            ->pluck('copy_id', 'copy_id')
                            ->toArray();

                    })
                    ->required()
                    ->searchable()
                    ->visible(fn (callable $get) => filled($get('book_id'))),

            ]);
    }
}
