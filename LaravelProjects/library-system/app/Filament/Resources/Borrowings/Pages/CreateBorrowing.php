<?php

namespace App\Filament\Resources\Borrowings\Pages;

use App\Filament\Resources\Borrowings\BorrowingResource;
use App\Models\BookCopy;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Validation\ValidationException;

class CreateBorrowing extends CreateRecord
{
    protected static string $resource = BorrowingResource::class;

    protected static bool $canCreateAnother = false;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
    
    // Automatically assign borrowing dates and fees
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Check whether the selected physical copy is still available
        $copy = BookCopy::where('copy_id', $data['copy_id'])
            ->where('book_id', $data['book_id'])
            ->where('status', 'Available')
            ->first();

        if (! $copy) {
            throw ValidationException::withMessages([
                'data.copy_id' => 'This book copy is no longer available.',
            ]);
        }

        // Automatically assign borrowing details
        $data['borrow_date'] = now()->toDateString();

        // Default borrowing period: 14 days
        $data['due_date'] = now()->addDays(14)->toDateString();

        $data['return_date'] = null;

        $data['late_fee'] = 0;

        $data['lost_fee'] = 0;

        return $data;
    }

    // Update the physical book copy after borrowing
    protected function afterCreate(): void
    {
        $this->record->bookCopy()->update([
            'status' => 'Borrowed',
        ]);
    }
}
