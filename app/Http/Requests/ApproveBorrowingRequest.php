<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ApproveBorrowingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_pustakawan' => ['required', 'exists:users,id'],
            'status' => ['required', 'in:dipinjam,ditolak'],
        ];
    }

    public function messages(): array
    {
        return [
            'id_pustakawan.required' => 'ID pustakawan wajib diisi',
            'status.required' => 'Status keputusan wajib diisi',
            'status.in' => 'Status harus dipinjam atau ditolak',
        ];
    }
}
