<?php

namespace App\Filament\Resources\RenewalHistories;

use App\Filament\Resources\RenewalHistories\Pages\CreateRenewalHistory;
use App\Filament\Resources\RenewalHistories\Pages\EditRenewalHistory;
use App\Filament\Resources\RenewalHistories\Pages\ListRenewalHistories;
use App\Filament\Resources\RenewalHistories\Schemas\RenewalHistoryForm;
use App\Filament\Resources\RenewalHistories\Tables\RenewalHistoriesTable;
use App\Models\RenewalHistory;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class RenewalHistoryResource extends Resource
{
    protected static ?string $model = RenewalHistory::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'renewals';

    public static function form(Schema $schema): Schema
    {
        return RenewalHistoryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RenewalHistoriesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListRenewalHistories::route('/'),
            'create' => CreateRenewalHistory::route('/create'),
            //'edit' => EditRenewalHistory::route('/{record}/edit'),
        ];
    }
}
