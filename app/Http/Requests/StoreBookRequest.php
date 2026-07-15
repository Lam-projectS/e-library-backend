<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'judul_buku' => ['required', 'string', 'max:255'],
            'isbn' => ['required', 'string', 'max:20', 'unique:books,isbn'],
            'penulis' => ['required', 'string', 'max:255'],
            'penerbit' => ['required', 'string', 'max:255'],
            'tahun_terbit' => ['required', 'integer', 'digits:4', 'min:1000', 'max:' . (date('Y') + 5)],
            'stok_buku' => ['required', 'integer', 'min:0'],
            'rak_lokasi' => ['required', 'string', 'max:50'],
            'category_ids' => ['sometimes', 'array'],
            'category_ids.*' => ['exists:categories,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'judul_buku.required' => 'Judul buku wajib diisi',
            'isbn.required' => 'ISBN wajib diisi',
            'isbn.unique' => 'ISBN sudah terdaftar',
            'penulis.required' => 'Penulis wajib diisi',
            'penerbit.required' => 'Penerbit wajib diisi',
            'tahun_terbit.required' => 'Tahun terbit wajib diisi',
            'tahun_terbit.digits' => 'Tahun terbit harus 4 digit',
            'stok_buku.required' => 'Stok buku wajib diisi',
            'stok_buku.min' => 'Stok buku tidak boleh negatif',
            'rak_lokasi.required' => 'Rak lokasi wajib diisi',
        ];
    }
}
