<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreReturnRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_pustakawan' => ['required', 'exists:users,id'],
            'id_peminjaman' => ['required', 'exists:borrowings,id'],
            'book_ids' => ['required', 'array', 'min:1', 'max:2'],
            'book_ids.*' => ['required', 'exists:books,id', 'distinct:strict'],
        ];
    }

    public function messages(): array
    {
        return [
            'id_pustakawan.required' => 'ID pustakawan wajib diisi',
            'id_peminjaman.required' => 'ID peminjaman wajib diisi',
            'book_ids.max' => 'Maksimal 2 buku per pengembalian',
            'book_ids.min' => 'Minimal 1 buku dikembalikan',
        ];
    }
}
