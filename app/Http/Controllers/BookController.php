<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::all();
        return view('books.index', compact('books'));
    }

    public function create()
    {
        return view('books.create');
    }
public function store(Request $request)
{
    // hadi dereteha tae errore validation
    $request->validate([
        'registration_number' => 'required',
        'title' => 'required',
    ], [
        'registration_number.required' => 'رقم التسجيل مطلوب',
        'title.required' => 'عنوان الكتاب مطلوب',
    ]);

    //  hena kanetakede wache kayenine leketabe li barin bi rakem deyal tasejile ou onewan
    $exists = Book::where('registration_number', $request->registration_number)
                  ->where('title', $request->title)
                  ->exists();

    if ($exists) {
        return redirect()->back()
            ->withInput()
            ->with('error', 'Ce livre existe déja avec le meme numéro dinventaire et le meme titre');
    }

    // hena fach kanebi nezide ketabe
    Book::create([
        'registration_number' => $request->registration_number,
        'title' => $request->title,
        'author' => $request->author,
        'material_type' => $request->material_type,
        'publication_place' => $request->publication_place,
        'publisher' => $request->publisher,
        'publication_date' => $request->publication_date,
        'parts' => $request->parts,
        'total_copies' => $request->total_copies,
    ]);

    // message deyal exececute 
    return redirect()->back()->with('success', ' le livre ete ajoute avec succes ');
}
    public function show(Book $book)
    {
        $history = $book->borrowings;
        return view('books.show', compact('book', 'history'));
    }

        // SEARCH PAGE
    public function searchPage()
    {
        return view('books.search');
    }

    // SEARCH LOGIC
    public function search(Request $request)
    {
        $query = $request->input('query');

        $books = Book::where('registration_number', 'like', "%$query%")
            ->orWhere('title', 'like', "%$query%")
            ->orWhere('author', 'like', "%$query%")
            ->get();

        return view('books.search-results', compact('books', 'query'));
    }
    // Show edit form
public function edit(Book $book)
{
    return view('books.edit', compact('book'));
}

// Update book
public function update(Request $request, Book $book)
{
    $book->update($request->all());

    return redirect()
        ->route('books.search.page')
        ->with('success', 'Book updated successfully');
}

// Delete book
public function destroy(Book $book)
{
    // Optional safety check
    if ($book->borrowedCopies() > 0) {
        return back()->with('error', 'Impossible de supprimer un livre en cours demprunt');//9ayeda lei3ara
    }

    $book->delete();

    return redirect()
        ->route('books.search.page')
        ->with('success', 'Book deleted successfully');
}


}
