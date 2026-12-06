<?php

namespace App\Http\Controllers;
use App\Models\Book;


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
}