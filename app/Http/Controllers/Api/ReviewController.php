<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReviewRequest;
use App\Http\Resources\ReviewResource;
use App\Models\Book;
use App\Models\Review;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ReviewController extends Controller
{
    public function index(Book $book): AnonymousResourceCollection
    {
        return ReviewResource::collection(
            $book->reviews()->with('user')->latest()->get()
        );
    }

    public function store(StoreReviewRequest $request, Book $book): JsonResponse
    {
        $existing = Review::where('user_id', $request->user()->id)
            ->where('book_id', $book->id)
            ->first();

        if ($existing) {
            return response()->json([
                'message' => 'Anda sudah memberikan ulasan untuk buku ini. Silakan gunakan endpoint update.',
            ], 422);
        }

        $review = Review::create([
            'user_id' => $request->user()->id,
            'book_id' => $book->id,
            'rating' => $request->rating,
            'ulasan' => $request->ulasan,
        ]);

        $review->load('user');

        return response()->json([
            'message' => 'Ulasan berhasil ditambahkan',
            'data' => new ReviewResource($review),
        ], 201);
    }

    public function update(StoreReviewRequest $request, Review $review): JsonResponse
    {
        if ($review->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $review->update($request->validated());
        $review->load('user');

        return response()->json([
            'message' => 'Ulasan berhasil diperbarui',
            'data' => new ReviewResource($review),
        ]);
    }

    public function destroy(Request $request, Review $review): JsonResponse
    {
        if ($review->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $review->delete();

        return response()->json([
            'message' => 'Ulasan berhasil dihapus',
        ]);
    }
}
