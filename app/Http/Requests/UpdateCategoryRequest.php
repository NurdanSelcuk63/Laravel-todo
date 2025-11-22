<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCategoryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
         return [
              'name' => [
        'required',   // zorunlu alan
        'string',     // metin olmalı
        'max:255'     // maksimum 255 karakter
    ],
    'color' => [
        'required',               // zorunlu alan
        'string',                 // metin olmalı
        'regex:/^.{1,7}$/'        // 1 ila 7 karakter
    ],
    'description' => [
        'nullable',   // boş bırakılabilir
        'string'      // boş değilse metin olmalı
    ],
        ];
    }
}
