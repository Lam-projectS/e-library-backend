<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SelfBorrowingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'jadwal_pengembalian' => ['required', 'date', 'after:today'],
            'book_ids' => ['required', 'array', 'min:1', 'max:2'],
            'book_ids.*' => ['required', 'exists:books,id', 'distinct:strict'],
        ];
    }

    public function messages(): array
    {
        return [
            'book_ids.max' => 'Maksimal 2 buku per peminjaman',
            'book_ids.min' => 'Minimal 1 buku harus dipinjam',
            'jadwal_pengembalian.after' => 'Jadwal pengembalian harus setelah hari ini',
        ];
    }
}
