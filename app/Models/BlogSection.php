<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BlogSection extends Model
{
    protected $fillable = [
        'blog_id',
        'section_title',
        'section_content',
        'section_image',
    ];

    /**
     * Get the blog post that owns the section.
     */
    public function blog(): BelongsTo
    {
        return $this->belongsTo(Blog::class);
    }
}
