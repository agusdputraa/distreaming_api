<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    protected $table = 'movies';
    protected $primaryKey = 'movie_id';

    protected $fillable = [
        'movie_title',
        'movie_rating',
        'movie_release_year',
        'category_id',
    ];

    protected $casts = [
        'movie_rating' => 'decimal:1',
        'movie_release_year' => 'integer',
    ];

    protected $appends = ['rating_classification'];

    /**
     * Get the category that owns the movie
     */
    public function category()
    {
        return $this->belongsTo(MovieCategory::class, 'category_id', 'category_id');
    }

    /**
     * Get rating classification based on movie rating
     */
    public function getRatingClassificationAttribute()
    {
        if ($this->movie_rating >= 8.5) {
            return 'Top Rated';
        } elseif ($this->movie_rating >= 7.0) {
            return 'Popular';
        } else {
            return 'Regular';
        }
    }
}
