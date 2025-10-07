<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use App\Http\Requests\StoreBookRequest;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::all();
        return response()->json([
            'success' => true,
            'data' => $books
        ], 200);
    }

    public function store(StoreBookRequest $request)
    {
        $book = Book::create($request->validated());
        return response()->json([
            'success' => true,
            'message' => 'Libro creado exitosamente',
            'data' => $book
        ], 201);
    }

    public function show(string $id)
    {
        $book = Book::with('category')->find($id);
        
        if (!$book) {
            return response()->json([
                'success' => false,
                'message' => 'Libro no encontrado'
            ], 404);
        }
        
        return response()->json([
            'success' => true,
            'data' => $book
        ], 200);
    }

    public function update(StoreBookRequest $request, string $id)
    {
        $book = Book::find($id);
        if (!$book) {
            return response()->json([
                'success' => false,
                'message' => 'Libro no encontrado'
            ], 404);
        }
        $book->update($request->validated());
        return response()->json([
            'success' => true,
            'message' => 'Libro actualizado exitosamente',
            'data' => $book
        ], 200);
    }

    public function destroy(string $id)
    {
        $book = Book::find($id);
        if (!$book) {
            return response()->json([
                'success' => false,
                'message' => 'Libro no encontrado'
            ], 404);
        }
        $book->delete();
        return response()->json([
            'success' => true,
            'message' => 'Libro eliminado exitosamente'
        ], 200);
    }
}