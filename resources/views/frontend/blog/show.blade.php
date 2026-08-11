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

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ url()->current() }}">
    <meta name="twitter:title" content="{{ $blog->title }} | Netcoder Technology">
    <meta name="twitter:description" content="{{ Str::limit(strip_tags($blog->excerpt ?: $blog->main_content), 160) }}">
    @if(!empty($blog->main_image))
        <meta name="twitter:image" content="{{ asset($blog->main_image) }}">
    @endif

    <!-- JSON-LD BlogPosting Schema -->
    <script type="application/ld+json">
@verbatim
{
        "@context": "https://schema.org",
        "@type": "BlogPosting",
        "headline": "{{ addslashes($blog->title) }}",
        "image": "{{ !empty($blog->main_image) ? asset($blog->main_image) : asset('images/default-blog.jpg') }}",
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
        "datePublished": "{{ !empty($blog->date_posted) ? \Carbon\Carbon::parse($blog->date_posted)->toIso8601String() : ($blog->created_at ? $blog->created_at->toIso8601String() : date('c')) }}",
        "dateModified": "{{ $blog->updated_at ? $blog->updated_at->toIso8601String() : date('c') }}",
        "description": "{{ addslashes(Str::limit(strip_tags($blog->excerpt ?: $blog->main_content), 160)) }}"
    }
@endverbatim
</script>
@endsection

@section('content')
<div class="blog-detail-page">
    <div class="container">
        <div class="blog-content-wrapper">
            
            <a href="{{ url('/blog') }}" class="back-btn">
                <i class="fa-solid fa-arrow-left-long"></i>
                Back to All Blogs
            </a>

            <article>
                <header class="article-header">
                    <h1>{{ $blog->title }}</h1>
                    
                    <div class="article-meta">
                        @if(!empty($blog->author))
                        <span>
                            <i class="fa-regular fa-user" style="color: var(--first-color); margin-right: 4px;"></i>
                            {{ $blog->author }}
                        </span>
                        @endif
                        @if(!empty($blog->date_posted))
                        <span>
                            <i class="fa-regular fa-calendar-days" style="color: var(--first-color); margin-right: 4px;"></i>
                            {{ \Carbon\Carbon::parse($blog->date_posted)->format('F d, Y') }}
                        </span>
                        @endif
                        @if(!empty($blog->category))
                        <span>
                            <i class="fa-regular fa-folder-open" style="color: var(--first-color); margin-right: 4px;"></i>
                            {{ $blog->category }}
                        </span>
                        @endif
                        <span>
                            <i class="fa-regular fa-eye" style="color: var(--first-color); margin-right: 4px;"></i>
                            {{ $blog->views ?? 0 }} views
                        </span>
                    </div>
                </header>

                @if(!empty($blog->main_image))
                    <img src="{{ asset($blog->main_image) }}" alt="{{ $blog->title }}" class="main-featured-image">
                @endif

                <div class="article-body">
                    {!! $blog->main_content !!}
                </div>

                @if($blog->sections && $blog->sections->count() > 0)
                    @foreach($blog->sections as $sec)
                        <div class="content-block">
                            @if(!empty($sec->section_title))
                                <h2>{{ $sec->section_title }}</h2>
                            @endif

                            @if(!empty($sec->section_content))
                                <div class="article-body">
                                    {!! $sec->section_content !!}
                                </div>
                            @endif

                            @if(!empty($sec->section_image))
                                <img src="{{ asset($sec->section_image) }}" alt="Section visual" class="section-image">
                            @endif
                        </div>
                    @endforeach
                @endif

            </article>
        </div>
    </div>
</div>
@endsection
