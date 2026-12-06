<?php

namespace App\Filament\Pages;

use App\Models\Member;
use App\Models\Borrowing;
use Filament\Pages\Page;
use Filament\Tables\Table;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Url;

class MemberBorrowingHistory extends Page implements HasTable
{
    use InteractsWithTable;

    protected static bool $shouldRegisterNavigation = false;

    protected string $view = 'filament.pages.member-borrowing-history';

    #[Url]
    public ?int $memberId = null;

    public function getTitle(): string
    {
        $member = Member::find($this->memberId);

        return 'Borrowing History - ' . ($member?->name ?? 'Member');
    }

    protected function getTableQuery(): Builder
    {
        return Borrowing::query()
            ->with(['book', 'bookCopy'])
            ->where('member_id', $this->memberId)
            ->latest('borrow_date');
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('borrowing_id')
                    ->label('Borrowing ID')
                    ->sortable(),

                TextColumn::make('book.title')
                    ->label('Book Title')
                    ->searchable(),

                TextColumn::make('borrow_date')
                    ->label('Borrow Date')
                    ->date('d M Y'),

                TextColumn::make('due_date')
                    ->label('Due Date')
                    ->date('d M Y'),

                TextColumn::make('return_date')
                    ->label('Return Date')
                    ->date('d M Y')
                    ->placeholder('Not Returned'),

                TextColumn::make('held_days')
                    ->label('Days Held')
                    ->state(function (Borrowing $record): string {

                        if (! $record->borrow_date) {
                            return '-';
                        }

                        $endDate = $record->return_date ?? today();

                        $days = $record->borrow_date
                            ->diffInDays($endDate);

                        return $days . ' days';
                    }),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->state(function (Borrowing $record): string {

                        if ($record->bookCopy?->status === 'Lost') {
                            return 'Lost';
                        }

                        if ($record->return_date !== null) {
                            return 'Returned';
                        }

                        if ($record->due_date < today()) {
                            return 'Overdue';
                        }

                        return 'Active';
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'Active' => 'success',
                        'Returned' => 'gray',
                        'Overdue' => 'danger',
                        'Lost' => 'warning',
                        default => 'gray',
                    }),

            ])
            ->defaultSort('borrow_date', 'desc')
            ->defaultPaginationPageOption(10);
    }
}
