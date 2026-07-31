@extends('layouts.app')

@section('title', 'Netcoder Technology Blog | Insights on IT Training, Trends, and Tips')
@section('meta_description', 'Explore the Netcoder Technology blog for expert insights on IT training, industry trends, and helpful tips. Discover resources on programming, ethical hacking, digital marketing, and more to enhance your tech skills and career.')
@section('canonical')
    <link rel="canonical" href="https://www.netcoder.in/blog/">
@endsection

@section('content')
<section class="page-hero">
        <ul class="circles">
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
        </ul>
        <div class="page-title">
            <div>BLOGS</div>
            <p>HOME / <b>BLOGS</b></p>
        </div>
    </section>

    <div class="blogs container">
        
        <form action="{{ url('/blog') }}" method="GET" class="blog-filters">
            <div class="filter-group">
                <input type="text" name="search" placeholder="Search blogs by title, keywords..." value="{{ $search ?? '' }}">
                <input type="hidden" name="category" value="{{ $category ?? '' }}">
                <button type="submit">Search</button>
            </div>
            @if(isset($categories) && count($categories) > 0)
            <div class="category-badges">
                <a href="{{ url('/blog') }}" class="cat-badge {{ empty($category) ? 'active' : '' }}">All</a>
                @foreach($categories as $cat)
                    @php $catName = is_object($cat) ? $cat->category : ($cat['category'] ?? ''); @endphp
                    <a href="{{ url('/blog?category=' . urlencode($catName)) }}" class="cat-badge {{ ($category === $catName) ? 'active' : '' }}">
                        {{ $catName }}
                    </a>
                @endforeach
            </div>
            @endif
        </form>

        @if (isset($blogs) && count($blogs) > 0)
            <div class="blog-col">
                @foreach ($blogs as $blog)
                @php
                    $blogId = is_object($blog) ? $blog->id : ($blog['id'] ?? '');
                    $blogSlug = is_object($blog) ? ($blog->slug ?: $blog->id) : ($blog['slug'] ?? $blog['id'] ?? '');
                    $blogTitle = is_object($blog) ? $blog->title : ($blog['title'] ?? '');
                    $blogImage = is_object($blog) ? $blog->main_image : ($blog['main_image'] ?? '');
                    $blogTags = is_object($blog) ? $blog->tags : ($blog['tags'] ?? '');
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
                @endforeach
            </div>
        @else
            <div style="text-align: center; padding: 4rem; color: #888;">
                <h3>No blog posts found.</h3>
                <p>Check back later for updates!</p>
            </div>
        @endif
        
        @if (isset($blogs) && method_exists($blogs, 'hasPages') && $blogs->hasPages())
        <div class="pagination">
            {{ $blogs->links() }}
        </div>
        @endif
    </div>
@endsection
