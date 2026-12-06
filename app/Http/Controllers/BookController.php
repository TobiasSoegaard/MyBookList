<?php

namespace App\Http\Controllers;
use App\Models\Book;
use Illuminate\Http\Request;


class BookController extends Controller
{
    public function index()
    {
        $books = Book::all();
        
        return view('index', compact('books'));
    }

    public function create()
    {
        return view('create');
    }

    public function read($id)
    {
        $book = Book::findOrFail($id);

        return view('read', compact('book'));
    }

    public function update()
    {
        return view('update');
    }

    //Book creation method
    public function store(Request $request)
    {
        // Validate the incoming request data
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'genre' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'cover' => 'nullable|string|max:255',
            'status' => 'nullable|string|max:255',
            'score' => 'nullable|numeric|min:0|max:10',
            'review' => 'nullable|string',
        ]);

        // Handle the cover image upload if provided
        if ($request->hasFile('cover')) {
            $coverPath = $request->file('cover')->store('covers', 'public');
            $validatedData['cover'] = $coverPath;
        }

        // Create a new book record in the database
        Book::create($validatedData);

        return redirect('/');
    }

        //delete book function
        public function destroy($id)
        {
            $book = Book::findOrFail($id);
            $book->delete();

            return redirect('/')->with('success', 'Book deleted successfully.');
        }
}