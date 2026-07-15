<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'judul_buku' => ['sometimes', 'required', 'string', 'max:255'],
            'isbn' => ['sometimes', 'required', 'string', 'max:20', Rule::unique('books', 'isbn')->ignore($this->route('book'))],
            'penulis' => ['sometimes', 'required', 'string', 'max:255'],
            'penerbit' => ['sometimes', 'required', 'string', 'max:255'],
            'tahun_terbit' => ['sometimes', 'required', 'integer', 'digits:4', 'min:1000', 'max:' . (date('Y') + 5)],
            'stok_buku' => ['sometimes', 'required', 'integer', 'min:0'],
            'rak_lokasi' => ['sometimes', 'required', 'string', 'max:50'],
            'category_ids' => ['sometimes', 'nullable', 'array'],
            'category_ids.*' => ['exists:categories,id'],
        ];
    }
}
