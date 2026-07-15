<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BookResource;
use App\Models\Book;
use App\Models\Favorite;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $bookIds = Favorite::where('user_id', $request->user()->id)
            ->pluck('book_id');

        return BookResource::collection(
            Book::whereIn('id', $bookIds)
                ->with('categories')
                ->latest()
                ->paginate(10)
        );
    }

    public function toggle(Request $request, Book $book): JsonResponse
    {
        $favorite = Favorite::where('user_id', $request->user()->id)
            ->where('book_id', $book->id)
            ->first();

        if ($favorite) {
            $favorite->delete();
            $message = 'Buku dihapus dari favorit';
            $isFavorited = false;
        } else {
            Favorite::create([
                'user_id' => $request->user()->id,
                'book_id' => $book->id,
            ]);
            $message = 'Buku ditambahkan ke favorit';
            $isFavorited = true;
        }

        return response()->json([
            'message' => $message,
            'data' => ['is_favorited' => $isFavorited],
        ]);
    }
}
