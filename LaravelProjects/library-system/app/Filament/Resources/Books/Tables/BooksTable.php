<?php

namespace App\Filament\Resources\Books\Tables;

use App\Models\BookCopy;
use App\Filament\Resources\Books\BookResource;

use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\BulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Collection;

use App\Models\Genre;
use App\Models\Book;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Filters\SelectFilter;
use Filament\Actions\Action;

class BooksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('copy_id')
                    ->label('Book ID')
                    ->sortable(),

                TextColumn::make('book.title')
                    ->label('Title')
                    ->searchable(),

                TextColumn::make('book.publication_year')
                    ->label('Publication Year'),

                TextColumn::make('book.isbn')
                    ->label('ISBN')
                    ->searchable(),

                TextColumn::make('book.physical_format')
                    ->label('Physical Format'),

                TextColumn::make('book.price')
                    ->label('Price')
                    ->money('INR'),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge(),

                TextColumn::make('book.genre.genre_name')
                    ->label('Genre Name'),

                TextColumn::make('authors')
                    ->label('Authors')
                    ->state(fn (BookCopy $record) =>
                        $record->book?->authors
                            ->pluck('author_name')
                            ->all() ?? []
                    )
                    ->listWithLineBreaks(),

                TextColumn::make('inventory_date')
                    ->label('Inventory Date')
                    ->date('d-m-Y')
                    ->placeholder('Not set'),

            ])


                ->filters([
                SelectFilter::make('genre')
                    ->label('Genre')
                    ->options(
                        Genre::query()
                            ->orderBy('genre_name')
                            ->pluck('genre_name', 'genre_id')
                    )
                    ->searchable()
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when(
                            $data['value'] ?? null,
                            fn (Builder $query, $value) =>
                                $query->whereHas('book', function (Builder $bookQuery) use ($value) {
                                    $bookQuery->where('genre_id', $value);
                                })
                        );
                    }),

        
                SelectFilter::make('physical_format')
                    ->label('Physical Format')
                    ->options(
                        Book::query()
                            ->whereNotNull('physical_format')
                            ->where('physical_format', '!=', '')
                            ->distinct()
                            ->orderBy('physical_format')
                            ->pluck('physical_format', 'physical_format')
                    )
                    ->searchable()
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when(
                            $data['value'] ?? null,
                            fn (Builder $query, $value) =>
                                $query->whereHas('book', function (Builder $bookQuery) use ($value) {
                                    $bookQuery->where('physical_format', $value);
                                })
                        );
                    }),

            ])

           ->recordActions([
                    EditAction::make()
                        ->url(fn (BookCopy $record): string =>
                            BookResource::getUrl('edit', [
                                'record' => $record->book_id,
                            ])
                        ),

                    Action::make('history')
                            ->label('View History')
                            ->icon('heroicon-o-clock')
                            ->color('info')
                            ->url(fn (BookCopy $record): string =>
                                \App\Filament\Pages\BookHistory::getUrl([
                                    'book_id' => $record->book_id,
                                ])
                            ),

                ])

            ->toolbarActions([
                BulkActionGroup::make([

                    BulkAction::make('delete')
                        ->label('Delete selected copies')
                        ->icon('heroicon-o-trash')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->modalHeading('Delete selected book copies?')
                        ->modalDescription(
                            'Copies with borrowing history will not be deleted.'
                        )
                        ->action(function (Collection $records) {

                            $deleted = 0;
                            $skipped = 0;

                            foreach ($records as $record) {

                                if ($record->borrowings()->exists()) {
                                    $skipped++;
                                    continue;
                                }

                                $record->delete();
                                $deleted++;
                            }

                            Notification::make()
                                ->title('Bulk deletion completed')
                                ->body(
                                    "{$deleted} copies deleted. {$skipped} copies skipped because they have borrowing history."
                                )
                                ->success()
                                ->send();
                        }),

                ]),

            ]);
    }
}
