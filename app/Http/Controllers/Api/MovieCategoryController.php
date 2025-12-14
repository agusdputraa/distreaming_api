<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MovieCategory;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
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

            // Pagination
            $perPage = $request->input('per_page', 15);
            $categories = $query->paginate($perPage);

            return ApiResponse::success($categories, 'Data kategori berhasil diambil');
        } catch (\Exception $e) {
            return ApiResponse::error('Gagal mengambil data kategori', $e->getMessage(), 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCategoryRequest $request)
    {
        try {
            $category = MovieCategory::create($request->validated());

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
    public function update(UpdateCategoryRequest $request, string $id)
    {
        try {
            $category = MovieCategory::find($id);

            if (!$category) {
                return ApiResponse::notFound('Kategori tidak ditemukan');
            }

            $category->update($request->validated());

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
