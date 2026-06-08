<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\Request;

class BorrowingController extends Controller
{

        // hena khedawe leketab ou ba9ib mareje3oh
    public function notReturned()
    {
        //hena kijibo leketouba li baki marej3o 
        $borrowedBooks = Borrowing::whereNull('returned_at')->with('book')->get();

        return view('borrowed-not-returned', compact('borrowedBooks'));
    }

    // hena fache kirejeo leketabe
    public function returnBook2(Borrowing $borrowing)
    {
        $borrowing->returned_at = now();
        $borrowing->save();

        return redirect()->route('borrowed.notReturned')->with('success', 'Le livre a été emprunté avec succès!'); //rejae leketab
    }
    public function store(Request $request)
    {
        $book = Book::findOrFail($request->book_id);

        if ($book->availableCopies() <= 0) {
            return back()->with('error', 'No copies available');
        }

        Borrowing::create([
            'book_id' => $book->id,
            'borrower_name' => $request->borrower_name,
            'borrowed_at' => $request->borrowed_at,
        ]);

        return back();
    }

    public function returnBook(Borrowing $borrowing)
    {
        $borrowing->update([
            'returned_at' => now()
        ]);

        return back();
    }



}
