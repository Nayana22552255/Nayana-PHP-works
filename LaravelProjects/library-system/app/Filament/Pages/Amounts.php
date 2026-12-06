<?php

namespace App\Filament\Pages;

use App\Filament\Clusters\FeeManagement\FeeManagementCluster;
use App\Models\Fee;
use App\Models\Member;

use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Concerns\InteractsWithForms;

use Filament\Tables\Table;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Columns\TextColumn;

use Illuminate\Database\Eloquent\Builder;

class Amounts extends Page implements HasForms, HasTable
{
    use InteractsWithForms;
    use InteractsWithTable;

    protected static ?string $cluster = FeeManagementCluster::class;

    //protected static bool $shouldRegisterNavigation = false;

    protected static ?string $navigationLabel = 'Amounts';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-calculator';
    
    protected static ?string $title = 'Member Fee Amounts';

    protected string $view = 'filament.pages.amounts';

    public ?array $data = [];

    public ?int $selectedMemberId = null;

    public bool $showHistory = false;
    

    public function mount():void 
    {
        $this->form->fill();
    }

   public function form(Schema $schema): Schema
    {
    return $schema
        ->components([
            Select::make('member_id')
                ->label('Select Member')
                ->options(fn () => Member::query()
                    ->whereHas('borrowings.fees')
                    ->orderBy('name')
                    ->pluck('name', 'member_id')
                    ->toArray()
                )
                ->searchable()
                ->preload()
                ->live()
                ->required()
                ->placeholder('Choose a member'),
        ])
        ->statePath('data');
    }

    public function showAmounts(): void
    {
    $memberId = $this->data['member_id'] ?? null;

    if (empty($memberId)) {
        \Filament\Notifications\Notification::make()
            ->title('Please select a member')
            ->warning()
            ->send();

        return;
    }

    $this->selectedMemberId = (int) $memberId;

    $this->showHistory = true;

    $this->resetTable();
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Fee::query()
                    ->with(['borrowing.book', 'borrowing.member'])
                    ->whereHas(
                        'borrowing',
                        fn (Builder $query) => $query->where(
                            'member_id',
                            $this->selectedMemberId ?? 0
                        )
                    )
            )
            ->columns([
                TextColumn::make('borrowing.book.title')
                    ->label('Book')
                    ->searchable(),

                TextColumn::make('borrowing.borrow_date')
                    ->label('Borrow Date')
                    ->date('d-m-Y'),

                TextColumn::make('fee_type')
                    ->label('Fee Type')
                    ->badge()
                    ->color(fn (string $state) =>
                        $state === 'Late fee' ? 'warning' : 'danger'
                    ),

                TextColumn::make('amount')
                    ->label('Fee Amount')
                    ->money('INR'),

                TextColumn::make('fee_date')
                    ->label('Fee Date')
                    ->date('d-m-Y'),

                TextColumn::make('payment_status')
                    ->label('Payment Status')
                    ->badge()
                    ->color(fn (?string $state) => match ($state) {
                        'paid' => 'success',
                        'pending' => 'warning',
                        'waived' => 'gray',
                        default => 'gray',
                    }),

                TextColumn::make('payment_date')
                    ->label('Payment Date')
                    ->date('d-m-Y')
                    ->placeholder('Not paid'),
            ])
            ->defaultSort('fee_date', 'desc')
            ->paginated([10, 25, 50]);
    }
}