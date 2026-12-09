<?php

namespace App\Http\Controllers;
use App\Models\Book;
use Illuminate\Http\Request;


class BookController extends Controller
{
    public function index()
    {
        return view('index');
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
            'cover' => 'nullable|image|max:2048', // Max size 2MB
            'status' => 'nullable|string|max:255',
            'score' => 'nullable|numeric|min:0|max:10',
            'review' => 'nullable|string',
        ]);

        // Handle the cover image upload if provided
        if ($request->hasFile('cover')) {
            $validatedData['cover'] = $request->file('cover')->store('covers', 'public');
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

        public function list()
        {
            $books = Book::all();
            return view('list', compact('books'));
        }

        public function getBooks()
        {
            $books = Book::all();
            return response()->json($books);
        }
}