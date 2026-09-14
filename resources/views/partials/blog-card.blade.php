@php
    $blogSlug = is_object($blog) ? ($blog->slug ?: $blog->id) : ($blog['slug'] ?? $blog['id'] ?? '');
    $blogTitle = is_object($blog) ? $blog->title : ($blog['title'] ?? '');
    $blogImageUrl = is_object($blog) && method_exists($blog, 'getImageUrlAttribute') 
        ? $blog->image_url 
        : (is_object($blog) && !empty($blog->main_image) ? asset($blog->main_image) : asset('images/web-dev-blog.jpg'));
    $blogExcerpt = is_object($blog) ? $blog->excerpt : ($blog['excerpt'] ?? '');
    $blogAuthor = is_object($blog) ? ($blog->author ?: 'Netcoder Team') : ($blog['author'] ?? 'Netcoder Team');
    $blogDate = is_object($blog) ? $blog->formatted_date : (isset($blog['date_posted']) ? \Carbon\Carbon::parse($blog['date_posted'])->format('M d, Y') : now()->format('M d, Y'));
    $blogReadTime = is_object($blog) ? ($blog->reading_time ?? 4) : ($blog['reading_time'] ?? 4);
    $blogCategory = is_object($blog) ? ($blog->category ?: 'Technology') : ($blog['category'] ?? 'Technology');
@endphp
<div class="blog-card">
    <div class="blog-image-wrapper">
        <a href="{{ url('/blog/' . $blogSlug) }}" title="{{ $blogTitle }}">
            <img src="{{ $blogImageUrl }}" alt="{{ $blogTitle }}" loading="lazy" onerror="this.onerror=null; this.src='{{ asset('images/web-dev-blog.jpg') }}';" decoding="async">
        </a>
    </div>
    
    <div class="blog-card-content">
        <div class="blog-card-header">
            @if(!empty($blogCategory))
                <span class="category-badge">{{ $blogCategory }}</span>
            @endif
            <span class="read-time" style="margin-left: auto;">
                <i class="fa-regular fa-clock"></i> {{ $blogReadTime }} min read
            </span>
        </div>

        <h5>
            <a href="{{ url('/blog/' . $blogSlug) }}" title="{{ $blogTitle }}">
                {{ $blogTitle }}
            </a>
        </h5>
        
        @if (!empty($blogExcerpt))
            <p class="blog-excerpt">
                {{ \Illuminate\Support\Str::limit(strip_tags($blogExcerpt), 130) }}
            </p>
        @endif
        
        <div class="blog-meta-footer">
            <div class="author-info">
                <div class="author-avatar">
                    {{ strtoupper(substr($blogAuthor, 0, 1)) }}
                </div>
                <span class="author-name" title="{{ $blogAuthor }}">{{ $blogAuthor }}</span>
            </div>
            <span class="post-date">
                <i class="fa-regular fa-calendar-days"></i> {{ $blogDate }}
            </span>
        </div>
    </div>
</div>
