<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMovieRequest extends FormRequest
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
        $currentYear = date('Y');

        return [
            'movie_title' => 'sometimes|required|string|max:150',
            'movie_rating' => 'sometimes|required|numeric|between:0,10',
            'movie_release_year' => 'sometimes|required|integer|min:1900|max:' . $currentYear,
            'category_id' => 'sometimes|required|exists:movie_categories,category_id',
        ];
    }

    /**
     * Get custom error messages
     */
    public function messages(): array
    {
        return [
            'movie_title.required' => 'Judul film harus diisi',
            'movie_title.string' => 'Judul film harus berupa teks',
            'movie_title.max' => 'Judul film maksimal 150 karakter',

            'movie_rating.required' => 'Rating film harus diisi',
            'movie_rating.numeric' => 'Rating film harus berupa angka',
            'movie_rating.between' => 'Rating film harus antara 0 sampai 10',

            'movie_release_year.required' => 'Tahun rilis harus diisi',
            'movie_release_year.integer' => 'Tahun rilis harus berupa angka',
            'movie_release_year.min' => 'Tahun rilis minimal 1900',
            'movie_release_year.max' => 'Tahun rilis maksimal tahun ini',

            'category_id.required' => 'Kategori film harus dipilih',
            'category_id.exists' => 'Kategori film tidak valid',
        ];
    }
}
