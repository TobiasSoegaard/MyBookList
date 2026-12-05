<?php

namespace App\Http\Controllers;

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

    public function read()
    {
        return view('read');
    }

    public function update()
    {
        return view('update');
    }
}