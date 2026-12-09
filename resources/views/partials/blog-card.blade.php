@php
    $blogSlug = is_object($blog) ? ($blog->slug ?: $blog->id) : ($blog['slug'] ?? $blog['id'] ?? '');
    $blogTitle = is_object($blog) ? $blog->title : ($blog['title'] ?? '');
    $blogImageUrl = is_object($blog) && method_exists($blog, 'getImageUrlAttribute') 
        ? $blog->image_url 
        : (is_object($blog) && !empty($blog->main_image) ? asset($blog->main_image) : asset('images/web-dev-blog.webp'));
    $blogExcerpt = is_object($blog) ? $blog->excerpt : ($blog['excerpt'] ?? '');
    $blogAuthor = is_object($blog) ? ($blog->author ?: 'Netcoder Team') : ($blog['author'] ?? 'Netcoder Team');
    $blogDate = is_object($blog) ? $blog->formatted_date : (isset($blog['date_posted']) ? \Carbon\Carbon::parse($blog['date_posted'])->format('M d, Y') : now()->format('M d, Y'));
    $blogReadTime = is_object($blog) ? ($blog->reading_time ?? 4) : ($blog['reading_time'] ?? 4);
    $blogCategory = is_object($blog) ? ($blog->category ?: 'Technology') : ($blog['category'] ?? 'Technology');
@endphp

<article class="blog-card">
    <div class="blog-card-thumb">
        <a href="{{ url('/blog/' . $blogSlug) }}" title="{{ $blogTitle }}">
            <img height="1141" width="2000" src="{{ $blogImageUrl }}" alt="{{ $blogTitle }}" loading="lazy" onerror="this.onerror=null; this.src='{{ asset('images/web-dev-blog.webp') }}';" decoding="async">
        </a>
        @if(!empty($blogCategory))
            <span class="blog-card-badge">{{ $blogCategory }}</span>
        @endif
    </div>
    
    <div class="blog-card-content">
        <div class="blog-card-meta">
            @if(!empty($blogAuthor))
                <span><i class="fa-regular fa-user"></i> {{ $blogAuthor }}</span>
            @endif
            @if(!empty($blogDate))
                <span><i class="fa-regular fa-calendar-days"></i> {{ $blogDate }}</span>
            @endif
            <span><i class="fa-regular fa-clock"></i> {{ $blogReadTime }} min read</span>
        </div>

        <h3 class="blog-card-title">
            <a href="{{ url('/blog/' . $blogSlug) }}" title="{{ $blogTitle }}">
                {{ $blogTitle }}
            </a>
        </h3>
        
        @if (!empty($blogExcerpt))
            <p class="blog-card-excerpt">
                {{ \Illuminate\Support\Str::limit(strip_tags($blogExcerpt), 140) }}
            </p>
        @endif
        
        <div class="blog-card-footer">
            <a href="{{ url('/blog/' . $blogSlug) }}" class="blog-card-read" title="Read more: {{ $blogTitle }}">
                <span>Read Article</span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                    <polyline points="12 5 19 12 12 19"></polyline>
                </svg>
            </a>
        </div>
    </div>
</article>