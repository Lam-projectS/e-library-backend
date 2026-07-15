<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReturnRequest;
use App\Http\Resources\BorrowingResource;
use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class ReturnController extends Controller
{
    public function store(StoreReturnRequest $request): JsonResponse
    {
        $data = $request->validated();

        $borrowing = Borrowing::with('items')->findOrFail($data['id_peminjaman']);

        if ($borrowing->status === 'dikembalikan') {
            return response()->json([
                'message' => 'Peminjaman ini sudah dikembalikan sebelumnya',
            ], 422);
        }

        DB::transaction(function () use ($data, $borrowing) {
            foreach ($data['book_ids'] as $bookId) {
                $item = $borrowing->items()
                    ->where('book_id', $bookId)
                    ->where('is_returned', false)
                    ->first();

                if (! $item) {
                    abort(422, "Buku ID {$bookId} tidak ada dalam peminjaman ini atau sudah dikembalikan");
                }

                $item->update(['is_returned' => true]);

                Book::where('id', $bookId)->increment('stok_buku');
            }

            $allReturned = $borrowing->items()->where('is_returned', false)->doesntExist();

            if ($allReturned) {
                $returnDate = now();
                $dueDate = $borrowing->jadwal_pengembalian;
                $denda = 0;

                if ($returnDate->gt($dueDate)) {
                    $daysOverdue = (int) $dueDate->diffInDays($returnDate);
                    $denda = $daysOverdue * 1000;
                }

                $borrowing->update([
                    'tanggal_pengembalian' => $returnDate->toDateString(),
                    'status' => 'dikembalikan',
                    'denda' => $denda,
                ]);
            }
        });

        $borrowing->load(['user', 'pustakawan', 'items.book']);

        return response()->json([
            'message' => 'Buku berhasil dikembalikan',
            'data' => new BorrowingResource($borrowing),
        ]);
    }
}
