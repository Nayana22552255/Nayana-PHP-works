<?php

namespace App\Filament\Resources\RenewalHistories\Pages;

use App\Filament\Resources\RenewalHistories\RenewalHistoryResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditRenewalHistory extends EditRecord
{
    protected static string $resource = RenewalHistoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
