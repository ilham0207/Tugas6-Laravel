<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    // ✅ GET /api/books → ambil semua data
    public function index()
    {
        return response()->json(
            Book::with(['author', 'genre'])->get(), 
            200
        );
    }

    // ✅ POST /api/books → tambah data
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author_id' => 'required|exists:authors,id',
            'genre_id' => 'required|exists:genres,id',
            'description' => 'nullable|string',
        ]);

        $book = Book::create($validated);

        return response()->json($book, 201);
    }

    // ✅ GET /api/books/{id} → tampilkan 1 data
    public function show(string $id)
    {
        $book = Book::with(['author', 'genre'])->find($id);

        if (!$book) {
            return response()->json(['message' => 'Book not found'], 404);
        }

        return response()->json($book, 200);
    }

    // ✅ PUT /api/books/{id} → update data
    public function update(Request $request, string $id)
    {
        $book = Book::find($id);
        if (!$book) {
            return response()->json(['message' => 'Book not found'], 404);
        }

        $validated = $request->validate([
            'title' => 'string|max:255',
            'author_id' => 'exists:authors,id',
            'genre_id' => 'exists:genres,id',
            'description' => 'nullable|string',
        ]);

        $book->update($validated);
        return response()->json($book, 200);
    }

    // ✅ DELETE /api/books/{id} → hapus data
    public function destroy(string $id)
    {
        $book = Book::find($id);
        if (!$book) {
            return response()->json(['message' => 'Book not found'], 404);
        }

        $book->delete();
        return response()->json(['message' => 'Book deleted successfully'], 200);
    }
}
