<?php

namespace App\Filament\Resources\RenewalHistories\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use App\Models\RenewalHistory;

class RenewalHistoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('renewal_id')
                    ->label('Renewal ID')
                    ->sortable(),

                TextColumn::make('borrowing.member.name')
                    ->label('Member Name')
                    ->searchable(),

                TextColumn::make('borrowing.book.title')
                    ->label('Book Title')
                    ->searchable(),

                TextColumn::make('borrowing_id')
                    ->label('Borrowing ID')
                    ->sortable(),

                TextColumn::make('renewal_no')
                    ->label('Renewal Number')
                    ->sortable(),

                TextColumn::make('old_due_date')
                    ->label('Previous Due Date')
                    ->date('d-m-Y')
                    ->sortable(),

                TextColumn::make('new_due_date')
                    ->label('New Due Date')
                    ->date('d-m-Y')
                    ->sortable(),

                TextColumn::make('renewal_date')
                    ->label('Renewal Date')
                    ->date('d-m-Y')
                    ->sortable(),

                TextColumn::make('renewal_status')
                    ->label('Status')
                    ->badge()
                    ->state(function (RenewalHistory  $record){
                        $borrowing= $record->borrowing;

                        if($borrowing->return_date !== null){
                            return 'Returned';
                        }
                        if($borrowing->due_date->isBefore(today())){
                            return 'Overdue';
                        }
                        return 'Active';
                    })
                    ->color(fn( string $state) => match($state){
                        'Active'=>'success',
                        'Overdue'=>'danger',
                        'Returned'=>'gray',
                    }),
            ])
            ->defaultSort('renewal_date', 'desc');
    }
}