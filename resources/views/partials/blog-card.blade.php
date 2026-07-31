@php
    $blogSlug = is_object($blog) ? ($blog->slug ?: $blog->id) : ($blog['slug'] ?? $blog['id'] ?? '');
    $blogTitle = is_object($blog) ? $blog->title : ($blog['title'] ?? '');
    $blogImage = is_object($blog) ? $blog->main_image : ($blog['main_image'] ?? '');
    $blogExcerpt = is_object($blog) ? $blog->excerpt : ($blog['excerpt'] ?? '');
    $blogAuthor = is_object($blog) ? $blog->author : ($blog['author'] ?? 'Admin');
    $blogDate = is_object($blog) ? $blog->date_posted : ($blog['date_posted'] ?? '');
    $blogReadTime = is_object($blog) ? ($blog->reading_time ?? 3) : 3;
    $blogViews = is_object($blog) ? ($blog->views ?? 0) : 0;
    $blogCategory = is_object($blog) ? ($blog->category ?: 'General') : ($blog['category'] ?? 'General');
@endphp
<div class="blog-card">
    <div class="blog-image-wrapper">
        <a href="{{ url('/blog/' . $blogSlug) }}">
            @if (!empty($blogImage))
                <img src="{{ asset($blogImage) }}" alt="{{ $blogTitle }}" loading="lazy">
            @else
                <img src="{{ asset('images/default-blog.jpg') }}" alt="{{ $blogTitle }}" loading="lazy">
            @endif
        </a>
    </div>
    
    <div class="blog-card-content">
        <div class="blog-card-header">
            @if(!empty($blogCategory))
                <span class="category-badge">{{ $blogCategory }}</span>
            @endif
            <span class="read-time">
                <i class="fa-regular fa-clock"></i> {{ $blogReadTime }} min read
            </span>
            <span class="read-time" style="margin-left: auto;">
                <i class="fa-regular fa-eye"></i> {{ $blogViews }}
            </span>
        </div>

        <h5>
            <a href="{{ url('/blog/' . $blogSlug) }}">
                {{ $blogTitle }}
            </a>
        </h5>
        
        @if (!empty($blogExcerpt))
            <p class="blog-excerpt">
                {{ \Illuminate\Support\Str::limit($blogExcerpt, 120) }}
            </p>
        @endif
        
        <div class="blog-meta-footer">
            <div class="author-info">
                <div class="author-avatar">
                    {{ strtoupper(substr($blogAuthor, 0, 1)) }}
                </div>
                <span class="author-name">{{ $blogAuthor }}</span>
            </div>
            <span class="post-date">
                <i class="fa-regular fa-calendar-days"></i> {{ !empty($blogDate) ? \Carbon\Carbon::parse($blogDate)->format('M d, Y') : '' }}
            </span>
        </div>
    </div>
</div>
