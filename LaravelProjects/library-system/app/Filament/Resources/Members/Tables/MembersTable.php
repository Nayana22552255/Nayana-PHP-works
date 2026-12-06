<?php

namespace App\Filament\Resources\Members\Tables;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\RepeatableEntry\TableColumn;
use Filament\Infolists\Components\TextEntry;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use App\Filament\Pages\MemberBorrowingHistory;


class MembersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('member_id')
                    ->label('ID')
                    ->sortable(),

                TextColumn::make('name')
                    ->label('Member Name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('email')
                    ->label('Email')
                    ->searchable(),

                TextColumn::make('phone')
                    ->label('Phone'),

                TextColumn::make('memberFee.member_category')
                    ->label('Category')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('active')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(
                        fn ($state) => $state ? 'Active' : 'Inactive'
                    )
                    ->color(
                        fn ($state) => $state ? 'success' : 'danger'
                    ),

                TextColumn::make('currently_borrowed_count')
                    ->label('Currently Borrowed')
                    ->sortable(),

            ])

            ->filters([
                SelectFilter::make('category_id')
                    ->label('Category')
                    ->relationship('memberFee', 'member_category')
                    ->searchable()
                    ->preload(),
            ])

            ->recordActions([

                        EditAction::make(),

                        Action::make('toggleStatus')
                            ->label(fn ($record) => $record->active ? 'Deactivate' : 'Activate')

                            ->icon(fn ($record) => $record->active
                                ? 'heroicon-o-x-circle'
                                : 'heroicon-o-check-circle'
                            )

                            ->color(fn ($record) => $record->active
                                ? 'danger'
                                : 'success'
                            )

                            ->requiresConfirmation()

                            ->modalHeading(fn ($record) => $record->active
                                ? 'Deactivate Member'
                                : 'Activate Member'
                            )

                            ->modalDescription(fn ($record) => $record->active
                                ? 'Are you sure you want to deactivate this member?'
                                : 'Are you sure you want to activate this member?'
                            )

                            ->action(function ($record) {
                                $record->active = ! $record->active;
                                $record->save();
                            })

                            ->successNotificationTitle(fn ($record) => $record->active
                                ? 'Member activated successfully'
                                : 'Member deactivated successfully'
                            ),

                        // Keep your existing Borrowing History action here.

                    ])

            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
