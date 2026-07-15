<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BookResource;
use App\Http\Resources\BorrowingResource;
use App\Models\Book;
use App\Models\Borrowing;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(): JsonResponse
    {
        $totalBuku = Book::count();
        $totalUser = User::count();
        $totalDipinjam = Borrowing::where('status', 'dipinjam')->count();
        $totalTertunda = Borrowing::where('status', 'pending')->count();
        $totalDikembalikan = Borrowing::where('status', 'dikembalikan')->count();
        $totalTerlambat = Borrowing::where('status', 'dipinjam')
            ->where('jadwal_pengembalian', '<', Carbon::today())
            ->count();

        $totalDendaBelumLunas = Borrowing::where('denda', '>', 0)
            ->where('denda_lunas', false)
            ->sum('denda');

        $totalDendaLunas = Borrowing::where('denda_lunas', true)->sum('denda');

        $bukuTerpopuler = Book::withCount(['borrowingItems as borrowed_count' => fn ($q) => $q->whereHas('borrowing', fn ($qq) => $qq->whereIn('status', ['dipinjam', 'dikembalikan']))])
            ->orderByDesc('borrowed_count')
            ->take(5)
            ->get();

        $peminjamanTerbaru = Borrowing::with(['user', 'items.book'])
            ->latest()
            ->take(5)
            ->get();

        $peminjamanPerBulan = Borrowing::selectRaw("DATE_FORMAT(created_at, '%Y-%m') as bulan, COUNT(*) as total")
            ->where('created_at', '>=', Carbon::now()->subMonths(6))
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        return response()->json([
            'data' => [
                'statistik_utama' => [
                    'total_buku' => $totalBuku,
                    'total_user' => $totalUser,
                    'peminjaman_aktif' => $totalDipinjam,
                    'peminjaman_tertunda' => $totalTertunda,
                    'pengembalian_selesai' => $totalDikembalikan,
                    'peminjaman_terlambat' => $totalTerlambat,
                ],
                'denda' => [
                    'belum_lunas' => (int) $totalDendaBelumLunas,
                    'sudah_lunas' => (int) $totalDendaLunas,
                ],
                'buku_terpopuler' => BookResource::collection($bukuTerpopuler),
                'peminjaman_terbaru' => BorrowingResource::collection($peminjamanTerbaru),
                'peminjaman_per_bulan' => $peminjamanPerBulan,
            ],
        ]);
    }
}
