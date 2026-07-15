<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use App\Http\Resources\BookResource;
use App\Models\Book;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class BookController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $books = Book::with(['categories', 'reviews'])
            ->search($request->only(['judul', 'penulis', 'isbn', 'penerbit', 'tahun_terbit', 'rak_lokasi', 'category_id', 'tersedia']))
            ->latest()
            ->paginate($request->per_page ?? 10);

        return BookResource::collection($books);
    }

    public function store(StoreBookRequest $request): JsonResponse
    {
        $data = $request->validated();
        $categoryIds = $data['category_ids'] ?? [];
        unset($data['category_ids']);

        $book = Book::create($data);

        if ($categoryIds) {
            $book->categories()->sync($categoryIds);
        }

        $book->load('categories');

        return response()->json([
            'message' => 'Buku berhasil ditambahkan',
            'data' => new BookResource($book),
        ], 201);
    }

    public function show(Book $book): BookResource
    {
        $book->load(['categories', 'reviews.user']);

        return new BookResource($book);
    }

    public function update(UpdateBookRequest $request, Book $book): JsonResponse
    {
        $data = $request->validated();
        $categoryIds = $data['category_ids'] ?? null;
        unset($data['category_ids']);

        $book->update($data);

        if ($categoryIds !== null) {
            $book->categories()->sync($categoryIds);
        }

        $book->load('categories');

        return response()->json([
            'message' => 'Buku berhasil diperbarui',
            'data' => new BookResource($book),
        ]);
    }

    public function destroy(Book $book): JsonResponse
    {
        $book->delete();

        return response()->json([
            'message' => 'Buku berhasil dihapus',
        ]);
    }
}
