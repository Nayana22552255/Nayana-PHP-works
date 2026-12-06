<?php

namespace App\Filament\Resources\Books\Pages;

use App\Filament\Resources\Books\BookResource;
use Filament\Resources\Pages\CreateRecord;
use App\Models\BookCopy;

class CreateBook extends CreateRecord
{
    protected static string $resource = BookResource::class;

    protected static bool $canCreateAnother = false;

    protected int $numberofCopies = 1;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $this->numberOfCopies =(int) ($data['number_of_copies'] ?? 1);
        unset($data['number_of_copies']);
        return $data;
    }

    protected function afterCreate(): void
    {
        for($i=0; $i < $this->numberOfCopies; $i++)
            {
                BookCopy::create([
                    'book_id'=> $this->record->book_id,
                    'status'=>'Available',
                    'inventory_date'=>now()->toDateString(),
                ]);
            }
    }
}
