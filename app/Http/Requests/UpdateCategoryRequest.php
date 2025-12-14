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
        $categoryId = $this->route('category');

        return [
            'category_name' => 'sometimes|required|string|max:100|unique:movie_categories,category_name,' . $categoryId . ',category_id',
        ];
    }

    /**
     * Get custom error messages
     */
    public function messages(): array
    {
        return [
            'category_name.required' => 'Nama kategori harus diisi',
            'category_name.string' => 'Nama kategori harus berupa teks',
            'category_name.max' => 'Nama kategori maksimal 100 karakter',
            'category_name.unique' => 'Nama kategori sudah ada',
        ];
    }
}
