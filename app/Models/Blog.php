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

    /**
     * Smart image resolver that safely finds the featured image in all potential upload directories
     * or returns an elegant fallback illustration banner if not found.
     */
    public function getImageUrlAttribute(): string
    {
        $img = trim($this->main_image ?? '');

        // 1. Direct external or absolute URL
        if (preg_match('/^(https?:\/\/|\/\/)/i', $img)) {
            return $img;
        }

        // 2. Check if specific file exists in public/
        if (!empty($img)) {
            $cleaned = ltrim($img, '/\\');

            // Exact path in public
            if (file_exists(public_path($cleaned))) {
                return asset($cleaned);
            }

            $basename = basename($cleaned);

            // Check uploads/blogs/
            if (file_exists(public_path('uploads/blogs/' . $basename))) {
                return asset('uploads/blogs/' . $basename);
            }

            // Check uploads/blog_images/
            if (file_exists(public_path('uploads/blog_images/' . $basename))) {
                return asset('uploads/blog_images/' . $basename);
            }

            // Check uploads/blog_gallery/
            if (file_exists(public_path('uploads/blog_gallery/' . $basename))) {
                return asset('uploads/blog_gallery/' . $basename);
            }

            // Check images/
            if (file_exists(public_path('images/' . $basename))) {
                return asset('images/' . $basename);
            }
        }

        // 3. Category-based smart default fallback
        $cat = strtolower($this->category ?? '');
        if (str_contains($cat, 'cyber') || str_contains($cat, 'hack') || str_contains($cat, 'security')) {
            if (file_exists(public_path('images/cyber-security.png'))) {
                return asset('images/cyber-security.png');
            }
        } elseif (str_contains($cat, 'data') || str_contains($cat, 'ai') || str_contains($cat, 'python')) {
            if (file_exists(public_path('images/data-science.png'))) {
                return asset('images/data-science.png');
            }
        } elseif (str_contains($cat, 'design') || str_contains($cat, 'ui') || str_contains($cat, 'graphic')) {
            if (file_exists(public_path('images/ui-designing.png'))) {
                return asset('images/ui-designing.png');
            }
        }

        // 4. Default high-resolution tech banner
        if (file_exists(public_path('images/web-dev-blog.jpg'))) {
            return asset('images/web-dev-blog.jpg');
        }
        if (file_exists(public_path('images/full-stact-development.png'))) {
            return asset('images/full-stact-development.png');
        }

        return asset('images/logo.png');
    }

    /**
     * Get formatted publish date
     */
    public function getFormattedDateAttribute(): string
    {
        if (!empty($this->date_posted)) {
            try {
                return \Carbon\Carbon::parse($this->date_posted)->format('M d, Y');
            } catch (\Throwable $e) {}
        }
        if (!empty($this->created_at)) {
            return $this->created_at->format('M d, Y');
        }
        return now()->format('M d, Y');
    }
}

