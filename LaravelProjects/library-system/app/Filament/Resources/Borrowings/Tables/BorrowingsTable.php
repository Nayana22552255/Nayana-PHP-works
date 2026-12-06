<?php

namespace App\Filament\Resources\Borrowings\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

use App\Models\Borrowing;
use Filament\Actions\Action;
use Filament\Forms\Components\Radio;
use Illuminate\Support\Facades\DB;

use Filament\Forms\Components\DatePicker;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;
use Filament\Tables\Columns\IconColumn;

class BorrowingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('borrowing_id')
                    ->label('Borrow ID')
                    ->searchable(),
                TextColumn::make('member.name')
                    ->label('Member Name')
                    ->searchable(),
                TextColumn::make('book.title')
                    ->label('Book Title')
                    ->searchable(),
                TextColumn::make('copy_id')
                    ->label('Book Id')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('borrow_date')
                    ->label('Borrow Date')
                    ->date('d-m-Y')
                    ->sortable(),
                TextColumn::make('due_date')
                    ->label('Due Date')
                    ->date('d-m-Y')
                    ->sortable(),
                TextColumn::make('return_date')
                    ->label('Return Date')
                    ->date()
                    ->sortable(),
                TextColumn::make('late_fee')
                    ->label('Late Fee')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('lost_fee')
                    ->label('Lost Fee')
                    ->numeric()
                    ->sortable(),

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

                        if ($record->due_date->isBefore(today())) {
                            return 'Overdue';
                        }

                        return 'Active';
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'Active' => 'success',
                        'Returned' => 'info',
                        'Overdue' => 'danger',
                        'Lost' => 'gray',
                        default => 'gray',
                    }),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                Action::make('returnBook')
                    ->label('Return Book')
                    ->icon('heroicon-o-arrow-uturn-left')
                    ->color('success')
                    ->visible(fn (Borrowing $record) =>
                        $record->return_date === null
                    )
                    ->schema([
                        Radio::make('is_lost')
                            ->label('Was the book lost?')
                            ->options([
                                'no' => 'No, the book was returned',
                                'yes' => 'Yes, the book was lost',
                            ])
                            ->required(),
                    ])
                    ->modalHeading('Return / Close Borrowing')
                    ->modalSubmitActionLabel('Confirm')
                    ->action(function (Borrowing $record, array $data) {

                        DB::transaction(function () use ($record, $data) {

                            $isLost = $data['is_lost'] === 'yes';

                            // Save the borrowing closure date.
                            $record->update([
                                'return_date' => now()->toDateString(),
                            ]);

                            // Update the physical book copy.
                            if ($record->bookCopy) {
                                $record->bookCopy->update([
                                    'status' => $isLost ? 'Lost' : 'Available',
                                ]);
                            }
                        });
                    }),
                Action::make('renew')
                    ->label('Renew Book')
                    ->icon('heroicon-o-arrow-path')
                    ->color('success')
                    ->modalHeading('Renew Borrowed Book')
                    ->modalSubmitActionLabel('Confirm Renewal')

                    // Show the action only for eligible borrowings
                    ->visible(function (Borrowing $record): bool {
                        return $record->return_date === null
                            && !$record->due_date->isBefore(today())
                            && $record->renewalHistory()->count() < 2;
                    })

                    // Automatically suggest a new due date
                    ->fillForm(function (Borrowing $record): array {
                        $loanDays = $record->member?->memberFee?->loan_days;

                        return [
                            'new_due_date' => $loanDays
                                ? $record->due_date->copy()->addDays($loanDays)->toDateString()
                                : null,
                        ];
                    })

                    ->schema([
                        DatePicker::make('new_due_date')
                            ->label('New Due Date')
                            ->required()
                            ->native(false)
                            ->helperText('Choose a date later than the current due date.'),
                    ])

                    ->action(function (Borrowing $record, array $data): void {

                        DB::transaction(function () use ($record, $data) {

                            $borrowing = Borrowing::query()
                                ->lockForUpdate()
                                ->findOrFail($record->borrowing_id);

                            // Check whether the book has already been returned
                            if ($borrowing->return_date !== null) {
                                throw ValidationException::withMessages([
                                    'new_due_date' => 'This book has already been returned.',
                                ]);
                            }

                            // Overdue books cannot be renewed
                            if ($borrowing->due_date->isBefore(today())) {
                                throw ValidationException::withMessages([
                                    'new_due_date' => 'Overdue books cannot be renewed.',
                                ]);
                            }

                            // Maximum two renewals
                            $renewalCount = $borrowing->renewalHistory()->count();

                            if ($renewalCount >= 2) {
                                throw ValidationException::withMessages([
                                    'new_due_date' => 'This book has already been renewed twice.',
                                ]);
                            }

                            $oldDueDate = $borrowing->due_date->copy();
                            $newDueDate = Carbon::parse($data['new_due_date']);

                            if (!$newDueDate->greaterThan($oldDueDate)) {
                                throw ValidationException::withMessages([
                                    'new_due_date' => 'The new due date must be later than the current due date.',
                                ]);
                            }

                            // Update the borrowing record
                            $borrowing->update([
                                'due_date' => $newDueDate->toDateString(),
                            ]);

                            // Save the renewal history
                            $borrowing->renewalHistory()->create([
                                'renewal_no' => $renewalCount + 1,
                                'old_due_date' => $oldDueDate->toDateString(),
                                'new_due_date' => $newDueDate->toDateString(),
                                'renewal_date' => today()->toDateString(),
                            ]);
                        });
                    })
                    ->successNotificationTitle('Book renewed successfully'),

            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
