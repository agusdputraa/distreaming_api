<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use App\Http\Requests\StoreMovieRequest;
use App\Http\Requests\UpdateMovieRequest;
use App\Helpers\ApiResponse;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    /**
     * Display a listing of the resource.
     * 
     * Query params:
     * - search: search by movie title
     * - category_id: filter by category
     * - release_year: filter by release year
     * - min_rating: minimum rating
     * - max_rating: maximum rating
     * - sort_by: sort field (rating, title, release_year)
     * - sort_order: asc or desc
     * - per_page: items per page
     */
    public function index(Request $request)
    {
        try {
            $query = Movie::with('category');

            // Search by title
            if ($request->has('search')) {
                $query->where('movie_title', 'like', '%' . $request->search . '%');
            }

            // Filter by category
            if ($request->has('category_id')) {
                $query->where('category_id', $request->category_id);
            }

            // Filter by release year
            if ($request->has('release_year')) {
                $query->where('movie_release_year', $request->release_year);
            }

            // Filter by rating range
            if ($request->has('min_rating')) {
                $query->where('movie_rating', '>=', $request->min_rating);
            }

            if ($request->has('max_rating')) {
                $query->where('movie_rating', '<=', $request->max_rating);
            }

            // Sorting
            $sortBy = $request->input('sort_by', 'movie_id');
            $sortOrder = $request->input('sort_order', 'desc');

            // Map sort_by aliases
            $sortByMap = [
                'rating' => 'movie_rating',
                'title' => 'movie_title',
                'release_year' => 'movie_release_year',
            ];

            $sortColumn = $sortByMap[$sortBy] ?? $sortBy;
            $query->orderBy($sortColumn, $sortOrder);

            // Pagination
            $perPage = $request->input('per_page', 15);
            $movies = $query->paginate($perPage);

            return ApiResponse::success($movies, 'Data film berhasil diambil');
        } catch (\Exception $e) {
            return ApiResponse::error('Gagal mengambil data film', $e->getMessage(), 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMovieRequest $request)
    {
        try {
            $movie = Movie::create($request->validated());
            $movie->load('category');

            return ApiResponse::success($movie, 'Film berhasil ditambahkan', 201);
        } catch (\Exception $e) {
            return ApiResponse::error('Gagal menambahkan film', $e->getMessage(), 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $movie = Movie::with('category')->find($id);

            if (!$movie) {
                return ApiResponse::notFound('Film tidak ditemukan');
            }

            return ApiResponse::success($movie, 'Data film berhasil diambil');
        } catch (\Exception $e) {
            return ApiResponse::error('Gagal mengambil data film', $e->getMessage(), 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMovieRequest $request, string $id)
    {
        try {
            $movie = Movie::find($id);

            if (!$movie) {
                return ApiResponse::notFound('Film tidak ditemukan');
            }

            $movie->update($request->validated());
            $movie->load('category');

            return ApiResponse::success($movie, 'Film berhasil diperbarui');
        } catch (\Exception $e) {
            return ApiResponse::error('Gagal memperbarui film', $e->getMessage(), 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $movie = Movie::find($id);

            if (!$movie) {
                return ApiResponse::notFound('Film tidak ditemukan');
            }

            $movie->delete();

            return ApiResponse::success(null, 'Film berhasil dihapus');
        } catch (\Exception $e) {
            return ApiResponse::error('Gagal menghapus film', $e->getMessage(), 500);
        }
    }
}
