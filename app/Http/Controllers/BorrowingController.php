<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BorrowingController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        if ($user->isAdmin() && $request->query('all') === 'true') {
            // Admin can see all borrowings
            $borrowings = Borrowing::with(['user', 'book'])->latest()->paginate(15);
        } else {
            // User sees their own borrowings
            $borrowings = $user->borrowings()->with('book')->latest()->paginate(15);
        }

        return response()->json($borrowings);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'book_id' => ['required', 'exists:books,id'],
        ]);

        $book = Book::findOrFail($request->book_id);
        $user = $request->user();

        // Check stock
        if ($book->stock <= 0) {
            return response()->json(['message' => 'Book is out of stock'], 400);
        }

        // Check if user already borrowed this exact book and hasn't returned it
        $existingBorrow = Borrowing::where('user_id', $user->id)
            ->where('book_id', $book->id)
            ->where('status', 'borrowed')
            ->first();

        if ($existingBorrow) {
            return response()->json(['message' => 'You have already borrowed this book and not returned it yet'], 400);
        }

        // Create borrowing
        $borrowing = Borrowing::create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'borrowed_at' => now(),
            'status' => 'borrowed',
        ]);

        // Decrement stock
        $book->decrement('stock');

        return response()->json([
            'message' => 'Book borrowed successfully',
            'borrowing' => $borrowing->load('book'),
        ], 201);
    }

    public function confirmReturn(Request $request, Borrowing $borrowing): JsonResponse
    {
        if ($borrowing->status === 'returned') {
            return response()->json(['message' => 'Book is already returned'], 400);
        }

        $borrowing->update([
            'status' => 'returned',
            'returned_at' => now(),
        ]);

        // Increment stock
        $borrowing->book()->increment('stock');

        return response()->json([
            'message' => 'Book return confirmed successfully',
            'borrowing' => $borrowing->load(['user', 'book']),
        ]);
    }
}
