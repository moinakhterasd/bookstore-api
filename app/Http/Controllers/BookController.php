<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BookController extends Controller
{
    public function list()
    {
        $books = Book::with('user:id,name,email')->latest()->get();

        return response()->json([
            'success' => true,
            'data'    => $books
        ], 200);
    }

    public function show($id)
    {
        $book = Book::with('user:id,name,email')->find($id);

        if (!$book) {
            return response()->json(['message' => 'Book not found'], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $book
        ], 200);
    }

    public function addBook(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title'         => 'required|string|max:255',
            'author'        => 'required|string|max:255',
            'price'         => 'required|numeric',
            'isbn'          => 'required|string|unique:books,isbn',
            'publishedDate' => 'required|date'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $book = Book::create([
            'title'         => $request->title,
            'author'        => $request->author,
            'price'         => $request->price,
            'isbn'          => $request->isbn,
            'publishedDate' => $request->publishedDate,
            'user_id'       => auth()->id() ?? \App\Models\User::first()?->id
        ]);

        return response()->json([
            'message' => 'Book created successfully',
            'data'    => $book->load('user:id,name,email')
        ], 210);
    }

    public function updateBook(Request $request, $id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json(['message' => 'Book not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'title'         => 'required|string|max:255',
            'author'        => 'required|string|max:255',
            'price'         => 'required|numeric',
            'isbn'          => 'required|string|unique:books,isbn,' . $id,
            'publishedDate' => 'required|date'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $book->update($request->only(['title', 'author', 'price', 'isbn', 'publishedDate']));

        return response()->json([
            'message' => 'Book updated successfully',
            'data'    => $book->load('user:id,name,email')
        ], 200);
    }

    public function deleteBook($id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json(['message' => 'Book not found'], 404);
        }

        $book->delete();

        return response()->json(['message' => 'Book deleted successfully'], 200);
    }

    public function searchBook($title)
    {
        $books = Book::with('user:id,name,email')
            ->where('title', 'like', "%$title%")
            ->get();

        return response()->json([
            'success' => true,
            'data'    => $books
        ], 200);
    }
}