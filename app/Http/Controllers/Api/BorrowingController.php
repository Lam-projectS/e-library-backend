<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ApproveBorrowingRequest;
use App\Http\Requests\SelfBorrowingRequest;
use App\Http\Requests\StoreBorrowingRequest;
use App\Http\Resources\BorrowingResource;
use App\Models\Book;
use App\Http\Requests\PayFineRequest;
use App\Models\Borrowing;
use App\Models\BorrowingItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;

class BorrowingController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Borrowing::with(['user', 'pustakawan', 'items.book']);

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('dari')) {
            $query->whereDate('created_at', '>=', $request->dari);
        }

        if ($request->filled('sampai')) {
            $query->whereDate('created_at', '<=', $request->sampai);
        }

        if ($request->filled('terlambat')) {
            $query->where('status', 'dipinjam')
                ->where('jadwal_pengembalian', '<', now()->toDateString());
        }

        if ($request->user()->cannot('manage borrowings') && !$request->user()->hasRole('super_admin')) {
            $query->where('user_id', $request->user()->id);
        }

        return BorrowingResource::collection(
            $query->latest()->paginate($request->per_page ?? 10)
        );
    }

    public function store(StoreBorrowingRequest $request): JsonResponse
    {
        $data = $request->validated();

        foreach ($data['book_ids'] as $bookId) {
            $book = Book::findOrFail($bookId);
            if ($book->stok_buku < 1) {
                return response()->json([
                    'message' => "Book '{$book->judul_buku}' is out of stock",
                ], 422);
            }
        }

        $borrowing = DB::transaction(function () use ($data) {
            $borrowing = Borrowing::create([
                'user_id' => $data['user_id'],
                'pustakawan_id' => $data['id_pustakawan'],
                'jadwal_pengembalian' => $data['jadwal_pengembalian'],
                'status' => 'dipinjam',
            ]);

            foreach ($data['book_ids'] as $bookId) {
                BorrowingItem::create([
                    'borrowing_id' => $borrowing->id,
                    'book_id' => $bookId,
                ]);

                Book::where('id', $bookId)->decrement('stok_buku');
            }

            return $borrowing;
        });

        $borrowing->load(['user', 'pustakawan', 'items.book']);

        return response()->json([
            'message' => 'Peminjaman berhasil dibuat',
            'data' => new BorrowingResource($borrowing),
        ], 201);
    }

    public function mandiri(SelfBorrowingRequest $request): JsonResponse
    {
        $data = $request->validated();

        foreach ($data['book_ids'] as $bookId) {
            $book = Book::findOrFail($bookId);
            if ($book->stok_buku < 1) {
                return response()->json([
                    'message' => "Book '{$book->judul_buku}' is out of stock",
                ], 422);
            }
        }

        $borrowing = DB::transaction(function () use ($data, $request) {
            $borrowing = Borrowing::create([
                'user_id' => $request->user()->id,
                'jadwal_pengembalian' => $data['jadwal_pengembalian'],
                'status' => 'pending',
            ]);

            foreach ($data['book_ids'] as $bookId) {
                BorrowingItem::create([
                    'borrowing_id' => $borrowing->id,
                    'book_id' => $bookId,
                ]);
            }

            return $borrowing;
        });

        $borrowing->load(['user', 'items.book']);

        return response()->json([
            'message' => 'Permohonan peminjaman berhasil diajukan, menunggu persetujuan pustakawan',
            'data' => new BorrowingResource($borrowing),
        ], 201);
    }

    public function approve(ApproveBorrowingRequest $request, Borrowing $borrowing): JsonResponse
    {
        if ($borrowing->status !== 'pending') {
            return response()->json([
                'message' => 'Peminjaman ini tidak dalam status pending',
            ], 422);
        }

        $data = $request->validated();

        DB::transaction(function () use ($data, $borrowing) {
            if ($data['status'] === 'dipinjam') {
                foreach ($borrowing->items as $item) {
                    $book = $item->book;
                    if ($book->stok_buku < 1) {
                        abort(422, "Book '{$book->judul_buku}' is out of stock");
                    }
                }

                foreach ($borrowing->items as $item) {
                    Book::where('id', $item->book_id)->decrement('stok_buku');
                }
            }

            $borrowing->update([
                'pustakawan_id' => $data['id_pustakawan'],
                'status' => $data['status'],
            ]);
        });

        $borrowing->load(['user', 'pustakawan', 'items.book']);

        return response()->json([
            'message' => $data['status'] === 'dipinjam'
                ? 'Peminjaman disetujui'
                : 'Peminjaman ditolak',
            'data' => new BorrowingResource($borrowing),
        ]);
    }

    public function show(Borrowing $borrowing): BorrowingResource
    {
        $borrowing->load(['user', 'pustakawan', 'items.book']);

        return new BorrowingResource($borrowing);
    }

    public function payFine(PayFineRequest $request, Borrowing $borrowing): JsonResponse
    {
        if ($borrowing->denda <= 0) {
            return response()->json(['message' => 'Tidak ada denda yang perlu dibayar'], 422);
        }

        if ($borrowing->denda_lunas) {
            return response()->json(['message' => 'Denda sudah lunas'], 422);
        }

        $borrowing->update([
            'denda_lunas' => true,
            'tanggal_pelunasan' => now()->toDateString(),
            'pustakawan_id' => $request->id_pustakawan,
        ]);

        $borrowing->load(['user', 'pustakawan', 'items.book']);

        return response()->json([
            'message' => 'Pembayaran denda berhasil',
            'data' => new BorrowingResource($borrowing),
        ]);
    }
}
