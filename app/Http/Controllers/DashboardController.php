<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Member;
use App\Models\BorrowingDetail;

class DashboardController
{
    public function index()
    {
        $totalBooks = Book::count();

        $totalStock = Book::sum('stock');

        $totalMembers = Member::count();

        $totalBorrowed = BorrowingDetail::whereHas('borrowing', function ($query) {
            $query->where('status', 'borrowed');
        })->sum('quantity');

        return view('dashboard.index', compact(
            'totalBooks',
            'totalStock',
            'totalMembers',
            'totalBorrowed'
        ));
    }
}
