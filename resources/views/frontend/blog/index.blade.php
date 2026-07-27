@extends('layouts.app')

@section('title', 'Netcoder Technology Blog | Insights on IT Training, Trends, and Tips')
@section('meta_description', 'Explore the Netcoder Technology blog for expert insights on IT training, industry trends, programming, ethical hacking, digital marketing, and more.')
@section('canonical')
    <link rel="canonical" href="{{ url('/blog') }}">
@endsection

@section('content')
<section class="page-hero">
    <ul class="circles">
        <li></li><li></li><li></li><li></li><li></li>
        <li></li><li></li><li></li><li></li><li></li>
    </ul>
    <div class="page-title">
        <div>BLOGS</div>
        <p><a href="{{ url('/') }}" style="color:#fff;">HOME</a> / <b>BLOGS</b></p>
    </div>
</section>

<div class="blogs container">
    <form action="{{ url('/blog/search') }}" method="GET" class="blog-filters">
        <div class="filter-group">
            <input type="text" name="search" placeholder="Search blogs by title, keywords..." value="{{ $search ?? '' }}">
            <button type="submit">Search</button>
        </div>
        @if(isset($categories) && count($categories) > 0)
        <div class="category-badges" style="margin-top: 15px; display: flex; gap: 8px; flex-wrap: wrap;">
            <a href="{{ url('/blog') }}" class="cat-badge {{ empty($categorySlug) ? 'active' : '' }}">All Categories</a>
            @foreach($categories as $cat)
                @php 
                    $catName = is_object($cat) ? ($cat->name ?? $cat->category) : ($cat['name'] ?? $cat['category'] ?? '');
                    $catSlug = is_object($cat) ? ($cat->slug ?? \Illuminate\Support\Str::slug($catName)) : \Illuminate\Support\Str::slug($catName);
                @endphp
                <a href="{{ url('/blog/category/' . $catSlug) }}" class="cat-badge {{ (isset($categorySlug) && ($categorySlug === $catSlug || $categorySlug === $catName)) ? 'active' : '' }}">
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
                $blogSlug = is_object($blog) ? ($blog->slug ?? $blogId) : ($blog['slug'] ?? $blogId);
                $blogTitle = is_object($blog) ? $blog->title : ($blog['title'] ?? '');
                $blogImage = is_object($blog) ? $blog->main_image : ($blog['main_image'] ?? '');
                $blogTags = is_object($blog) ? $blog->tags : ($blog['tags'] ?? '');
                $blogExcerpt = is_object($blog) ? $blog->excerpt : ($blog['excerpt'] ?? '');
                $blogAuthor = is_object($blog) ? $blog->author : ($blog['author'] ?? 'Admin');
                $blogDate = is_object($blog) ? $blog->date_posted : ($blog['date_posted'] ?? '');
                $blogReadTime = is_object($blog) ? ($blog->reading_time ?? 3) : 3;
                $blogViews = is_object($blog) ? ($blog->views ?? 0) : 0;
            @endphp
            <div class="blog-card">
                <a href="{{ url('/blog/' . ($blogSlug ?: $blogId)) }}">
                    @if (!empty($blogImage))
                        <img src="{{ asset($blogImage) }}" alt="{{ $blogTitle }}" loading="lazy">
                    @else
                        <div style="height:220px; background:#f0f0f0; display:flex; align-items:center; justify-content:center; color:#999;">
                            <img src="{{ asset('images/default-blog.jpg') }}" alt="{{ $blogTitle }}" loading="lazy" style="object-fit:cover; height:100%;">
                        </div>
                    @endif
                </a>
                
                <div class="blog-card-content">
                    <div style="margin-bottom: 8px; font-size: 0.85rem; color: #666;">
                        @if(!empty($blog->category))
                            <span style="background: #eef2ff; color: #4f46e5; padding: 2px 8px; border-radius: 4px; font-weight: 600;">
                                {{ $blog->category }}
                            </span>
                        @endif
                        <span style="margin-left: 8px;">⏱️ {{ $blogReadTime }} min read</span>
                        <span style="margin-left: 8px;">👁️ {{ $blogViews }} views</span>
                    </div>

                    <h5>
                        <a href="{{ url('/blog/' . ($blogSlug ?: $blogId)) }}">
                            {{ $blogTitle }}
                        </a>
                    </h5>
                    
                    @if (!empty($blogExcerpt))
                        <p class="blog-excerpt">
                            {{ \Illuminate\Support\Str::limit($blogExcerpt, 120) }}
                        </p>
                    @endif
                    
                    <div class="blog-meta">
                        By {{ $blogAuthor }} | 
                        {{ !empty($blogDate) ? \Carbon\Carbon::parse($blogDate)->format('M d, Y') : '' }}
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <div style="text-align: center; padding: 4rem; color: #888;">
            <h3>No blog posts found.</h3>
            <p>Check back later or try a different search filter!</p>
        </div>
    @endif
    
    @if (isset($blogs) && method_exists($blogs, 'hasPages') && $blogs->hasPages())
    <div class="pagination" style="margin-top: 30px;">
        {{ $blogs->links() }}
    </div>
    @endif
</div>
@endsection
