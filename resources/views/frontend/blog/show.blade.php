@extends('layouts.app')

@section('title', ($blog->meta_title ?: $blog->title) . ' | Netcoder Technology')
@section('meta_description', Str::limit(strip_tags($blog->meta_description ?: $blog->excerpt ?: $blog->main_content), 160))

@section('canonical')
    <link rel="canonical" href="{{ $blog->canonical_url ?: url()->current() }}">
@endsection

@section('head')
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="article">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ $blog->meta_title ?: $blog->title }}">
    <meta property="og:description" content="{{ Str::limit(strip_tags($blog->meta_description ?: $blog->excerpt ?: $blog->main_content), 160) }}">
    <meta property="og:image" content="{{ asset($blog->og_image ?: $blog->main_image ?: 'images/default-blog.jpg') }}">

    <!-- Twitter Cards -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ url()->current() }}">
    <meta name="twitter:title" content="{{ $blog->meta_title ?: $blog->title }}">
    <meta name="twitter:description" content="{{ Str::limit(strip_tags($blog->meta_description ?: $blog->excerpt ?: $blog->main_content), 160) }}">
    <meta name="twitter:image" content="{{ asset($blog->og_image ?: $blog->main_image ?: 'images/default-blog.jpg') }}">

    <!-- JSON-LD BlogPosting Schema -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "BlogPosting",
        "headline": "{{ addslashes($blog->title) }}",
        "image": "{{ asset($blog->main_image ?: 'images/default-blog.jpg') }}",
        "author": {
            "@type": "Person",
            "name": "{{ addslashes($blog->author ?: 'Admin') }}"
        },
        "publisher": {
            "@type": "Organization",
            "name": "Netcoder Technology",
            "logo": {
                "@type": "ImageObject",
                "url": "{{ asset('images/logo.png') }}"
            }
        },
        "datePublished": "{{ !empty($blog->date_posted) ? \Carbon\Carbon::parse($blog->date_posted)->toIso8601String() : date('c') }}",
        "dateModified": "{{ $blog->updated_at ? $blog->updated_at->toIso8601String() : date('c') }}",
        "description": "{{ addslashes(Str::limit(strip_tags($blog->meta_description ?: $blog->excerpt ?: $blog->main_content), 160)) }}"
    }
    </script>
@endsection

@section('content')
<div class="blog-detail-page">
    <div class="container">
        <!-- Breadcrumbs -->
        <nav style="margin: 20px 0; font-size: 0.9rem; color: #666;">
            <a href="{{ url('/') }}">Home</a> &gt; 
            <a href="{{ url('/blog') }}">Blogs</a> &gt; 
            @if(!empty($blog->category))
                <a href="{{ url('/blog/category/' . \Illuminate\Support\Str::slug($blog->category)) }}">{{ $blog->category }}</a> &gt; 
            @endif
            <span>{{ $blog->title }}</span>
        </nav>

        <div class="blog-content-wrapper">
            <a href="{{ url('/blog') }}" class="back-btn">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="19" y1="12" x2="5" y2="12"></line>
                    <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
                Back to All Blogs
            </a>

            <article>
                <header class="article-header">
                    <h1>{{ $blog->title }}</h1>
                    
                    <div class="article-meta" style="display: flex; gap: 15px; flex-wrap: wrap; margin-top: 10px; color: #666;">
                        @if(!empty($blog->author))
                        <span>👤 {{ $blog->author }}</span>
                        @endif
                        @if(!empty($blog->date_posted))
                        <span>📅 {{ \Carbon\Carbon::parse($blog->date_posted)->format('F d, Y') }}</span>
                        @endif
                        <span>⏱️ {{ $blog->reading_time ?? 3 }} min read</span>
                        <span>👁️ {{ $blog->views ?? 0 }} views</span>
                    </div>
                </header>

                @if(!empty($blog->main_image))
                    <img src="{{ asset($blog->main_image) }}" alt="{{ $blog->title }}" class="main-featured-image" style="width: 100%; border-radius: 8px; margin: 20px 0;">
                @endif

                <div class="article-body" style="font-size: 1.05rem; line-height: 1.7; color: #333;">
                    {!! $blog->main_content !!}
                </div>

                @if($blog->sections && $blog->sections->count() > 0)
                    @foreach($blog->sections as $sec)
                        <div class="content-block" style="margin-top: 25px;">
                            @if(!empty($sec->section_title))
                                <h2>{{ $sec->section_title }}</h2>
                            @endif

                            @if(!empty($sec->section_content))
                                <div class="article-body">
                                    {!! $sec->section_content !!}
                                </div>
                            @endif

                            @if(!empty($sec->section_image))
                                <img src="{{ asset($sec->section_image) }}" alt="Section visual" class="section-image" style="max-width:100%; border-radius:6px; margin-top:15px;">
                            @endif
                        </div>
                    @endforeach
                @endif

            </article>

            @if(isset($recentBlogs) && count($recentBlogs) > 0)
            <aside style="margin-top: 50px; padding-top: 30px; border-top: 1px solid #eee;">
                <h3>Related / Recent Posts</h3>
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 15px; margin-top: 15px;">
                    @foreach($recentBlogs as $rBlog)
                        <div style="background: #f9f9f9; padding: 15px; border-radius: 6px;">
                            <a href="{{ url('/blog/' . ($rBlog->slug ?: $rBlog->id)) }}" style="font-weight: bold; color: #222; text-decoration: none;">
                                {{ $rBlog->title }}
                            </a>
                        </div>
                    @endforeach
                </div>
            </aside>
            @endif
        </div>
    </div>
</div>
@endsection
