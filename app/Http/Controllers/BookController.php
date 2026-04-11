<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Models\Book;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Book::with('tags');

        if ($request->has('search')) {
            $search = $request->search;
            $query->where('title', 'ilike', '%' . $search . '%')
                  ->orWhere('author', 'ilike', '%' . $search . '%');
        }

        if ($request->has('tag')) {
            $tag = $request->tag;
            $query->whereHas('tags', function ($q) use ($tag) {
                $q->where('slug', $tag)->orWhere('name', $tag);
            });
        }

        return response()->json($query->paginate(15));
    }

    public function store(StoreBookRequest $request): JsonResponse
    {
        $book = Book::create($request->validated());
        
        if ($request->has('tags')) {
            $book->tags()->sync($request->tags);
        }

        return response()->json([
            'message' => 'Book created successfully',
            'book' => $book->load('tags'),
        ], 201);
    }

    public function show(Book $book): JsonResponse
    {
        return response()->json($book->load('tags'));
    }

    public function update(Request $request, Book $book): JsonResponse
    {
        $book->update($request->all());

        if ($request->has('tags')) {
            $book->tags()->sync($request->tags);
        }

        return response()->json([
            'message' => 'Book updated successfully',
            'book' => $book->load('tags'),
        ]);
    }

    public function destroy(Book $book): JsonResponse
    {
        if ($book->cover_image_path && Storage::disk('public')->exists($book->cover_image_path)) {
            Storage::disk('public')->delete($book->cover_image_path);
        }
        
        $book->delete();

        return response()->json(['message' => 'Book deleted successfully']);
    }

    public function uploadCover(Request $request, Book $book): JsonResponse
    {
        $request->validate([
            'cover_image' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048']
        ]);

        if ($book->cover_image_path && Storage::disk('public')->exists($book->cover_image_path)) {
            Storage::disk('public')->delete($book->cover_image_path);
        }

        $path = $request->file('cover_image')->store('covers', 'public');
        $book->update(['cover_image_path' => $path]);

        return response()->json([
            'message' => 'Cover image updated successfully',
            'book' => $book,
        ]);
    }
}
