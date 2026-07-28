<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Blog extends Model
{
    protected static function booted()
    {
        static::saving(function ($blog) {
            if (empty($blog->slug) && !empty($blog->title)) {
                $originalSlug = \Illuminate\Support\Str::slug($blog->title);
                if (empty($originalSlug)) {
                    $originalSlug = 'post-' . time();
                }
                $slug = $originalSlug;
                $count = 1;
                while (static::where('slug', $slug)->where('id', '!=', $blog->id)->exists()) {
                    $slug = $originalSlug . '-' . $count;
                    $count++;
                }
                $blog->slug = $slug;
            }
        });
    }

    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'main_content',
        'main_image',
        'author',
        'category_id',
        'category',
        'tags',
        'status',
        'views',
        'reading_time',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'canonical_url',
        'og_image',
        'date_posted',
        'published_at',
    ];

    public function sections(): HasMany
    {
        return $this->hasMany(BlogSection::class);
    }

    public function categoryRelation(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function tagRelations(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'blog_tag');
    }

    public function incrementViews()
    {
        $this->timestamps = false;
        $this->increment('views');
        $this->timestamps = true;
    }

    /**
     * Get the SEO-friendly URL for the blog post.
     * Uses slug if available, falls back to ID.
     */
    public function getUrlAttribute(): string
    {
        return url('/blog/' . ($this->slug ?: $this->id));
    }
}
