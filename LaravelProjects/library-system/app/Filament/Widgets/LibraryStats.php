<?php

namespace App\Filament\Widgets;

use App\Models\Book;
use App\Models\BookCopy;
use App\Models\Member;
use App\Models\Author;
use App\Models\Borrowing;
use App\Models\Fee;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class LibraryStats extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $totalBooks = Book::count();

        $totalCopies = BookCopy::count();

        $availableCopies = BookCopy::where('status', 'Available')->count();

        $borrowedCopies = BookCopy::where('status', 'Borrowed')->count();

        $totalMembers = Member::count();

        $totalAuthors = Author::count();

        $activeBorrowings = Borrowing::whereNull('return_date')
            ->whereDate('due_date', '>=', today())
            ->count();

        $overdueBorrowings = Borrowing::whereNull('return_date')
            ->whereDate('due_date', '<', today())
            ->count();

        $returnedBooks = Borrowing::whereNotNull('return_date')->count();

        $lostCopies = BookCopy::where('status', 'Lost')->count();

        $totalRevenue = Fee::where('payment_status', 'paid')
            ->sum('amount');

        $pendingFees = Fee::where('payment_status', 'pending')
            ->sum('amount');

        return [

            Stat::make('Total Books', $totalBooks)
                ->description('Registered book records')
                ->descriptionIcon('heroicon-o-book-open')
                ->color('primary'),

            Stat::make('Total Copies', $totalCopies)
                ->description('Physical book copies')
                ->descriptionIcon('heroicon-o-rectangle-stack')
                ->color('info'),

            Stat::make('Total Members', $totalMembers)
                ->description('Registered library members')
                ->descriptionIcon('heroicon-o-users')
                ->color('success'),

            Stat::make('Available Copies', $availableCopies)
                ->description('Ready for borrowing')
                ->descriptionIcon('heroicon-o-check-circle')
                ->color('success'),

            Stat::make('Borrowed Copies', $borrowedCopies)
                ->description('Currently borrowed')
                ->descriptionIcon('heroicon-o-book-open')
                ->color('warning'),

            Stat::make('Overdue Borrowings', $overdueBorrowings)
                ->description('Past their due date')
                ->descriptionIcon('heroicon-o-exclamation-circle')
                ->color('danger'),

            Stat::make('Active Borrowings', $activeBorrowings)
                ->description('Not yet returned and not overdue')
                ->color('info'),

            Stat::make('Returned Books', $returnedBooks)
                ->description('Completed borrowings')
                ->color('success'),

            Stat::make('Lost Copies', $lostCopies)
                ->description('Marked as lost')
                ->color('danger'),

            Stat::make('Total Authors', $totalAuthors)
                ->description('Registered authors')
                ->color('primary'),

            Stat::make('Revenue Collected', '₹' . number_format($totalRevenue, 2))
                ->description('Paid fees')
                ->color('success'),

            Stat::make('Pending Fees', '₹' . number_format($pendingFees, 2))
                ->description('Outstanding fees')
                ->color('warning'),
        ];
    }
}
