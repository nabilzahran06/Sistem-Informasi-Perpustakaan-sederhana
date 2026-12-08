<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Borrowing;
use App\Models\Book;
use App\Models\Member;
use App\Models\BorrowingDetail;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;

class BorrowingController
{
    public function index()
    {
        $borrowings = Borrowing::with(['user', 'member'])
            ->latest()
            ->get();

        return view('borrowings.index', compact('borrowings'));
    }

    public function create()
    {
        $members = Member::orderBy('name')->get();

        $books = Book::where('stock', '>', 0)
            ->orderBy('title')
            ->get();

        return view('borrowings.create', compact('members', 'books'));
    }

    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'books' => 'required|array|min:1',
            'books.*.book_id' => 'required|distinct|exists:books,id',
            'books.*.quantity' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($validated) {
        $borrowingDate = now()->toDateString();

        $borrowing = Borrowing::create([
            'user_id' => Auth::id(),
            'member_id' => $validated['member_id'],
            'borrowing_date' => $borrowingDate,
            'due_date' => now()->addDays(7)->toDateString(),
            'status' => 'borrowed',
        ]);

        foreach ($validated['books'] as $item) {
            $book = Book::whereKey($item['book_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($book->stock < $item['quantity']) {
                throw ValidationException::withMessages([
                    'books' => "Stok buku {$book->title} tidak mencukupi.",
                ]);
            }

            BorrowingDetail::create([
                'borrowing_id' => $borrowing->id,
                'book_id' => $book->id,
                'quantity' => $item['quantity'],
            ]);

            $book->decrement('stock', $item['quantity']);
            }
        });

        return redirect()
            ->route('borrowings.index')
            ->with('success', 'Peminjaman berhasil dicatat.');
    }


    public function show(int $id)
    {
        $borrowing = Borrowing::with([
        'user',
        'member',
        'borrowingDetails.book',
        ])->findOrFail($id);

        return view('borrowings.show', compact('borrowing'));
    }


    public function returnBorrowing(int $id)
    {
        DB::transaction(function () use ($id) {
        $borrowing = Borrowing::whereKey($id)
        ->lockForUpdate()
        ->firstOrFail();

        if ($borrowing->status !== 'borrowed') {
            throw ValidationException::withMessages([
                'status' => 'Peminjaman ini sudah dikembalikan.',
            ]);
        }

        $details = BorrowingDetail::where(
            'borrowing_id',
            $borrowing->id
        )->get();

        foreach ($details as $detail) {
            $book = Book::whereKey($detail->book_id)
                ->lockForUpdate()
                ->firstOrFail();

            $book->increment('stock', $detail->quantity);
        }

        $borrowing->update([
            'return_date' => now()->toDateString(),
            'status' => 'returned',
        ]);
    });

    return redirect()
        ->route('borrowings.show', $id)
        ->with('success', 'Buku berhasil dikembalikan.');
    }
}
