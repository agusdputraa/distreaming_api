<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MovieCategory;
use Illuminate\Support\Facades\Validator;
use App\Helpers\ApiResponse;
use Illuminate\Http\Request;

class MovieCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     * Query params: ?search=keyword&sort_by=category_name&sort_order=asc&per_page=15
     */
    public function index(Request $request)
    {
        try {
            $query = MovieCategory::query();

            // Search
            if ($request->has('search')) {
                $query->where('category_name', 'like', '%' . $request->search . '%');
            }

            // Sorting
            $sortBy = $request->input('sort_by', 'category_id');
            $sortOrder = $request->input('sort_order', 'asc');
            $query->orderBy($sortBy, $sortOrder);

            $categories = $query->get();

            return ApiResponse::success($categories, 'Data kategori berhasil diambil');
        } catch (\Exception $e) {
            return ApiResponse::error('Gagal mengambil data kategori', $e->getMessage(), 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'category_name' => 'required|string|max:100|unique:movie_categories,category_name',
            ], [
                'category_name.required' => 'Nama kategori harus diisi',
                'category_name.string' => 'Nama kategori harus berupa teks',
                'category_name.max' => 'Nama kategori maksimal 100 karakter',
                'category_name.unique' => 'Nama kategori sudah ada',
            ]);

            if ($validator->fails()) {
                return ApiResponse::error('Validasi Gagal', $validator->errors(), 422);
            }

            $category = MovieCategory::create($validator->validated());

            return ApiResponse::success($category, 'Kategori berhasil ditambahkan', 201);
        } catch (\Exception $e) {
            return ApiResponse::error('Gagal menambahkan kategori', $e->getMessage(), 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $category = MovieCategory::with('movies')->find($id);

            if (!$category) {
                return ApiResponse::notFound('Kategori tidak ditemukan');
            }

            return ApiResponse::success($category, 'Data kategori berhasil diambil');
        } catch (\Exception $e) {
            return ApiResponse::error('Gagal mengambil data kategori', $e->getMessage(), 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            $category = MovieCategory::find($id);

            if (!$category) {
                return ApiResponse::notFound('Kategori tidak ditemukan');
            }

            $validator = Validator::make($request->all(), [
                'category_name' => 'sometimes|required|string|max:100|unique:movie_categories,category_name,' . $id . ',category_id',
            ], [
                'category_name.required' => 'Nama kategori harus diisi',
                'category_name.string' => 'Nama kategori harus berupa teks',
                'category_name.max' => 'Nama kategori maksimal 100 karakter',
                'category_name.unique' => 'Nama kategori sudah ada',
            ]);

            if ($validator->fails()) {
                return ApiResponse::error('Validasi Gagal', $validator->errors(), 422);
            }

            $category->update($validator->validated());

            return ApiResponse::success($category, 'Kategori berhasil diperbarui');
        } catch (\Exception $e) {
            return ApiResponse::error('Gagal memperbarui kategori', $e->getMessage(), 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $category = MovieCategory::find($id);

            if (!$category) {
                return ApiResponse::notFound('Kategori tidak ditemukan');
            }

            // Check if category has movies
            if ($category->movies()->count() > 0) {
                return ApiResponse::error('Kategori tidak dapat dihapus karena masih memiliki film', null, 400);
            }

            $category->delete();

            return ApiResponse::success(null, 'Kategori berhasil dihapus');
        } catch (\Exception $e) {
            return ApiResponse::error('Gagal menghapus kategori', $e->getMessage(), 500);
        }
    }
}
