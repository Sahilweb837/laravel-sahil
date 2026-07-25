<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Blog extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'main_content',
        'main_image',
        'author',
        'tags',
        'category',
        'status',
        'date_posted',
    ];

    /**
     * Get the sections for the blog post.
     */
    public function sections(): HasMany
    {
        return $this->hasMany(BlogSection::class);
    }
}
