<?php

namespace App\Filament\Resources\BookCopies\Pages;

use App\Filament\Resources\BookCopies\BookCopyResource;
use App\Models\BookCopy;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Filament\Actions\Action;

class CreateBookCopy extends CreateRecord
{
    protected static string $resource = BookCopyResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        return DB::transaction(function () use ($data) {

            $quantity = (int) $data['number_of_copies'];

            unset($data['number_of_copies']);

            $firstCopy = null;

            for ($i = 0; $i < $quantity; $i++) {

                $copy = BookCopy::create([
                    'book_id' => $data['book_id'],
                    'status' => 'Available',
                    'inventory_date' => $data['inventory_date'],
                ]);

                if ($firstCopy === null) {
                    $firstCopy = $copy;
                }
            }

            return $firstCopy;
        });
    }

    protected function getCreateAnotherFormAction(): Action
    {
        return Action::make('createAnother')
            ->hidden();
    }

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }
}
