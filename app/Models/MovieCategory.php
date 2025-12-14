<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MovieCategory extends Model
{
    protected $table = 'movie_categories';
    protected $primaryKey = 'category_id';

    protected $fillable = [
        'category_name',
    ];

    /**
     * Get all movies in this category
     */
    public function movies()
    {
        return $this->hasMany(Movie::class, 'category_id', 'category_id');
    }
}
