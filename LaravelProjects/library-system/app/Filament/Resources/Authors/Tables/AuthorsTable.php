<?php

namespace App\Filament\Resources\Authors\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AuthorsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('author_id')
                    ->label('Author ID')
                    ->sortable(),

                TextColumn::make('author_name')
                    ->label('Author Name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('biography')
                    ->label('Biography')
                    ->limit(50),

                TextColumn::make('books_written')
                    ->label('Books Written')
                    ->state(fn ($record) => $record->books
                        ->unique('book_id')
                        ->pluck('title')
                        ->unique()
                        ->values()
                        ->all()
                    )
                    ->listWithLineBreaks()
                    ->limitList(3)
                    ->expandableLimitedList(),

                TextColumn::make('books_count')
                    ->label('Total Books')
                    ->counts('books')
                    ->sortable(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}