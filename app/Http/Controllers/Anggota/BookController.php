<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller
{
    public function show(Book $book)
    {
        $book->load('category');

        return view('anggota.books.show', compact('book'));
    }
}