<?php

namespace App\Filament\Pages;

use App\Models\Borrowing;
use Filament\Pages\Page;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;

class BookHistory extends Page implements HasTable
{
    use InteractsWithTable;

    protected static bool $shouldRegisterNavigation = false;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-clock';

    protected static ?string $navigationLabel = 'Book History';

    protected static ?string $title = 'Book Borrowing History';

    protected string $view = 'filament.pages.book-history';

    public ?int $book_id = null;

    public function mount(): void
    {
        $this->book_id = request()->integer('book_id') ?: null;
    }

    public function table(Table $table): Table
    {
        return $table
           ->query(
                Borrowing::query()
                    ->with(['book', 'member', 'bookCopy', 'fees'])
                    ->when(
                        $this->book_id,
                        fn (Builder $query) =>
                            $query->where('book_id', $this->book_id)
                    )
            )
            ->columns([
                TextColumn::make('borrowing_id')
                    ->label('Borrowing ID')
                    ->sortable(),

                TextColumn::make('book.title')
                    ->label('Book')
                    ->searchable(),

                TextColumn::make('copy_id')
                    ->label('Copy ID'),

                TextColumn::make('member.name')
                    ->label('Member')
                    ->searchable(),

                TextColumn::make('borrow_date')
                    ->date('d-m-Y')
                    ->sortable(),

                TextColumn::make('due_date')
                    ->date('d-m-Y')
                    ->sortable(),

                TextColumn::make('return_date')
                    ->date('d-m-Y')
                    ->placeholder('Not returned'),

                TextColumn::make('return_date')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn ($state) =>
                        $state ? 'Returned' : 'Borrowed'
                    )
                    ->color(fn ($state) =>
                        $state ? 'success' : 'warning'
                    ),

                TextColumn::make('fees_sum_amount')
                    ->label('Fine Amount')
                    ->money('INR')
                    ->state(fn (Borrowing $record) =>
                        $record->fees->sum('amount')
                    ),
            ])
            ->filters([
                SelectFilter::make('book_id')
                    ->label('Book')
                    ->relationship('book', 'title')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('member_id')
                    ->label('Member')
                    ->relationship('member', 'name')
                    ->searchable()
                    ->preload(),
            ])
            ->defaultSort('borrow_date', 'desc')
            ->paginated([10, 25, 50]);
    }


    public function getHeading(): string
{
    if (!$this->book_id) {
        return 'Book Borrowing History';
    }

    $book = \App\Models\Book::find($this->book_id);

    return 'Borrowing History - ' . ($book?->title ?? 'Book');
}
}