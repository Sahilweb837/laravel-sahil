@extends('layouts.app')

@section('title', ($blog->title ?? 'Blog Post') . ' | Netcoder Technology')
@section('meta_description', Str::limit(strip_tags($blog->excerpt ?: $blog->main_content), 160))

@section('canonical')
    <link rel="canonical" href="{{ url()->current() }}">
@endsection

@section('head')
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="article">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ $blog->title }} | Netcoder Technology">
    <meta property="og:description" content="{{ Str::limit(strip_tags($blog->excerpt ?: $blog->main_content), 160) }}">
    @if(!empty($blog->main_image))
        <meta property="og:image" content="{{ asset($blog->main_image) }}">
    @endif

    <style>
        .blog-detail-page { padding: 40px 0 80px; background: #f8fafc; }
        .blog-content-wrapper { max-width: 860px; margin: 0 auto; background: #fff; border-radius: 20px; padding: 40px; border: 1px solid #e2e8f0; box-shadow: 0 10px 30px rgba(0,0,0,0.04); }
        .article-header h1 { font-family: 'Outfit', sans-serif; font-size: clamp(1.8rem, 3.5vw, 2.5rem); font-weight: 800; color: #0f172a; line-height: 1.25; margin-bottom: 16px; }
        .article-body { font-size: 1.05rem; line-height: 1.8; color: #334155; margin-bottom: 25px; }
        .article-body h1, .article-body h2, .article-body h3 { font-family: 'Outfit', sans-serif; color: #0f172a; margin: 25px 0 12px; font-weight: 700; }
        .article-body h1 { font-size: 1.8rem; }
        .article-body h2 { font-size: 1.5rem; }
        .article-body h3 { font-size: 1.25rem; }
        .article-body p { margin-bottom: 16px; }
        .video-embed { position: relative; width: 100%; aspect-ratio: 16/9; margin: 25px 0; border-radius: 16px; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        .video-embed iframe, .video-embed video { width: 100%; height: 100%; border: none; }
        .section-image, .main-featured-image { width: 100%; max-height: 480px; object-fit: cover; border-radius: 16px; margin: 20px 0; border: 1px solid #e2e8f0; }
    </style>
@endsection

@section('content')
<div class="blog-detail-page">
    <div class="container">
        <div class="blog-content-wrapper">
            
            <a href="{{ url('/blog') }}" class="back-btn" style="text-decoration:none; color:var(--primary-color); font-weight:700; display:inline-flex; align-items:center; gap:8px; margin-bottom:20px;">
                <i class="fa-solid fa-arrow-left-long"></i>
                Back to All Blogs
            </a>

            <article>
                <header class="article-header">
                    <h1>{{ $blog->title }}</h1>
                    
                    <div class="article-meta" style="display:flex; gap:16px; flex-wrap:wrap; font-size:0.88rem; color:#64748b; margin-bottom:24px;">
                        @if(!empty($blog->author))
                        <span><i class="fa-regular fa-user" style="color: #ff5532; margin-right: 4px;"></i> {{ $blog->author }}</span>
                        @endif
                        @if(!empty($blog->date_posted))
                        <span><i class="fa-regular fa-calendar-days" style="color: #ff5532; margin-right: 4px;"></i> {{ \Carbon\Carbon::parse($blog->date_posted)->format('F d, Y') }}</span>
                        @endif
                        <span><i class="fa-regular fa-eye" style="color: #ff5532; margin-right: 4px;"></i> {{ $blog->views ?? 0 }} views</span>
                    </div>
                </header>

                @if(!empty($blog->main_image))
                    <img src="{{ asset($blog->main_image) }}" alt="{{ $blog->title }}" class="main-featured-image" loading="lazy">
                @endif

                <div class="article-body">
                    {!! $blog->main_content !!}
                </div>

                @if($blog->sections && $blog->sections->count() > 0)
                    @foreach($blog->sections as $sec)
                        <div class="content-block" style="margin-top:30px;">
                            @if(!empty($sec->section_title))
                                <div class="article-body">
                                    {!! $sec->section_title !!}
                                </div>
                            @endif

                            @if(!empty($sec->section_content))
                                <div class="article-body">
                                    {!! $sec->section_content !!}
                                </div>
                            @endif

                            @if(!empty($sec->section_image))
                                <img src="{{ asset($sec->section_image) }}" alt="Section visual" class="section-image" loading="lazy">
                            @endif
                        </div>
                    @endforeach
                @endif

            </article>
        </div>
    </div>
</div>
@endsection
