<?php

namespace App\Filament\Resources\RenewalHistories\Pages;

use App\Filament\Resources\RenewalHistories\RenewalHistoryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;


use App\Models\Borrowing;
use App\Models\RenewalHistory;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ListRenewalHistories extends ListRecords
{
    protected static string $resource = RenewalHistoryResource::class;

    
protected function getHeaderActions(): array
{
    return [
        Action::make('renewBook')
            ->label('Renew Book')
            ->icon('heroicon-o-arrow-path')
            ->color('success')
            ->modalHeading('Renew Borrowed Book')
            ->modalSubmitActionLabel('Confirm Renewal')
            ->schema([
                Select::make('borrowing_id')
                    ->label('Select Active Borrowing')
                    ->options(function () {
                        return Borrowing::query()
                            ->with(['member', 'book'])
                            ->withCount('renewalHistory')
                            ->whereNull('return_date')
                            ->whereDate('due_date', '>=', today())
                            ->get()
                            ->filter(fn ($borrowing) =>
                                $borrowing->renewal_history_count < 2
                            )
                            ->mapWithKeys(fn ($borrowing) => [
                                $borrowing->borrowing_id =>
                                    'Borrowing #' . $borrowing->borrowing_id .
                                    ' | ' . ($borrowing->member?->name ?? 'Unknown member') .
                                    ' | ' . ($borrowing->book?->title ?? 'Unknown book') .
                                    ' | Due: ' . $borrowing->due_date->format('d-m-Y'),
                            ])
                            ->all();
                    })
                    ->searchable()
                    ->required()
                    ->helperText('Only active, non-overdue borrowings with fewer than 2 renewals are shown.'),
            ])
            ->action(function (array $data) {

                DB::transaction(function () use ($data) {

                    $borrowing = Borrowing::with([
                        'member.memberFee',
                        'book',
                    ])
                        ->lockForUpdate()
                        ->findOrFail($data['borrowing_id']);

                    // Check whether the book is already returned.
                    if ($borrowing->return_date !== null) {
                        throw ValidationException::withMessages([
                            'data.borrowing_id' =>
                                'This book has already been returned.',
                        ]);
                    }

                    // Do not allow overdue books to be renewed.
                    if ($borrowing->due_date->isBefore(today())) {
                        throw ValidationException::withMessages([
                            'data.borrowing_id' =>
                                'Overdue books cannot be renewed.',
                        ]);
                    }

                    // Count previous renewals.
                    $renewalCount = $borrowing->renewalHistory()->count();

                    if ($renewalCount >= 2) {
                        throw ValidationException::withMessages([
                            'data.borrowing_id' =>
                                'This book has already been renewed 2 times.',
                        ]);
                    }

                    // Get the loan period from the member category.
                    $loanDays = $borrowing->member?->memberFee?->loan_days;

                    if (!$loanDays || $loanDays < 1) {
                        throw ValidationException::withMessages([
                            'data.borrowing_id' =>
                                'The member category does not have a valid loan period.',
                        ]);
                    }

                    // Calculate the new due date.
                    $oldDueDate = $borrowing->due_date->copy();

                    $newDueDate = $oldDueDate->copy()
                        ->addDays($loanDays);

                    // Update the borrowing record.
                    $borrowing->update([
                        'due_date' => $newDueDate,
                    ]);

                    // Save the renewal history.
                    $borrowing->renewalHistory()->create([
                        'renewal_no' => $renewalCount + 1,
                        'old_due_date' => $oldDueDate->toDateString(),
                        'new_due_date' => $newDueDate->toDateString(),
                        'renewal_date' => today()->toDateString(),
                    ]);
                });
            })
            ->successNotificationTitle('Book renewed successfully'),
    ];
}

}
