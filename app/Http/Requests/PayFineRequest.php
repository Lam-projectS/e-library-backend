<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PayFineRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_pustakawan' => ['required', 'exists:users,id'],
        ];
    }
}
