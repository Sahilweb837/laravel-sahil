@extends('layouts.app')

@section('title', ($blog->title ?? 'Blog Post') . ' | Netcoder Technology')
@section('meta_description', Str::limit(strip_tags((string)($blog->meta_description ?: ($blog->excerpt ?: $blog->main_content))), 160))
@if(!empty($blog->meta_keywords))
@section('meta_keywords', $blog->meta_keywords)
@endif

@section('canonical')
    <link rel="canonical" href="{{ url('/blog/' . ($blog->slug ?: $blog->id)) }}">
@endsection

@section('head')
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="article">
    <meta property="og:url" content="{{ url('/blog/' . ($blog->slug ?: $blog->id)) }}">
    <meta property="og:title" content="{{ $blog->title }} | Netcoder Technology">
    <meta property="og:description" content="{{ Str::limit(strip_tags((string)($blog->excerpt ?: $blog->main_content)), 160) }}">
    @if(!empty($blog->main_image))
        <meta property="og:image" content="{{ asset($blog->main_image) }}">
    @endif

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ url('/blog/' . ($blog->slug ?: $blog->id)) }}">
    <meta name="twitter:title" content="{{ $blog->title }} | Netcoder Technology">
    <meta name="twitter:description" content="{{ Str::limit(strip_tags((string)($blog->excerpt ?: $blog->main_content)), 160) }}">
    @if(!empty($blog->main_image))
        <meta name="twitter:image" content="{{ asset($blog->main_image) }}">
    @endif

    <!-- Optional Google AdSense Auto Script (Loads when client ID configured) -->
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-XXXXXXXXXXXX" crossorigin="anonymous"></script>

    <style>
        :root {
            --blog-primary: #ff5532;
            --blog-primary-dark: #e04423;
            --blog-text-main: #0f172a;
            --blog-text-muted: #64748b;
            --blog-border: #e2e8f0;
            --blog-bg-card: #ffffff;
        }

        .blog-detail-wrapper-page {
            padding: 35px 0 80px;
            background: #f8fafc;
            min-height: 100vh;
        }

        /* --- 3-Column Responsive AdSense & Blog Container --- */
        .blog-inner-container {
            max-width: 1480px;
            margin: 0 auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: 200px 1fr 340px;
            gap: 28px;
            align-items: start;
        }

        /* --- Left Column: AdSense Skyscraper Display Rail --- */
        .blog-ad-rail-left {
            position: sticky;
            top: 90px;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        /* --- Center Column: Main Article Body --- */
        .blog-article-content-wrapper {
            background: var(--blog-bg-card);
            border-radius: 20px;
            padding: 40px;
            border: 1px solid var(--blog-border);
            box-shadow: 0 10px 35px rgba(15, 23, 42, 0.04);
            min-width: 0; /* Prevents overflow in grid */
        }

        /* --- Right Column: Sidebar with Ads & Widgets --- */
        .blog-ad-rail-right {
            position: sticky;
            top: 90px;
            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        /* --- Modern Breadcrumb & Back Navigation --- */
        .blog-nav-header-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 14px;
            margin-bottom: 24px;
            padding-bottom: 18px;
            border-bottom: 1px solid var(--blog-border);
        }

        .blog-breadcrumb-trail {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            font-size: 0.86rem;
            color: var(--blog-text-muted);
            margin: 0;
            padding: 0;
            list-style: none;
        }
        .blog-breadcrumb-trail a {
            color: #475569;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-weight: 500;
            transition: color 0.2s ease;
        }
        .blog-breadcrumb-trail a:hover {
            color: var(--blog-primary);
        }
        .blog-breadcrumb-trail .crumb-sep {
            color: #cbd5e1;
            font-size: 0.72rem;
        }
        .blog-breadcrumb-trail .crumb-active {
            color: var(--blog-primary);
            font-weight: 600;
            max-width: 260px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .back-to-blogs-pill {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: #fff5f2;
            color: #ff5532 !important;
            border: 1.5px solid #fed7aa;
            padding: 9px 18px;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 3px 12px rgba(255, 85, 50, 0.08);
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            line-height: 1;
        }
        .back-to-blogs-pill .btn-arrow-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: #ffffff;
            color: #ff5532;
            box-shadow: 0 2px 5px rgba(255, 85, 50, 0.15);
            transition: transform 0.25s ease, background 0.25s ease, color 0.25s ease;
        }
        .back-to-blogs-pill:hover {
            background: linear-gradient(135deg, #ff5532 0%, #e04423 100%);
            color: #ffffff !important;
            border-color: #e04423;
            transform: translateY(-2px);
            box-shadow: 0 8px 22px rgba(255, 85, 50, 0.28);
        }
        .back-to-blogs-pill:hover .btn-arrow-icon {
            transform: translateX(-3px);
            background: rgba(255, 255, 255, 0.22);
            color: #ffffff;
        }

        /* Bottom Return Action Box */
        .blog-bottom-return-box {
            background: linear-gradient(135deg, #fff7f5 0%, #fef2f2 100%);
            border: 1.5px dashed #fca5a5;
            border-radius: 18px;
            padding: 24px 28px;
            margin: 35px 0 25px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 18px;
        }
        .blog-bottom-return-text h4 {
            font-family: 'Outfit', sans-serif;
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--blog-text-main);
            margin: 0 0 4px;
        }
        .blog-bottom-return-text p {
            font-size: 0.88rem;
            color: var(--blog-text-muted);
            margin: 0;
        }
        .blog-bottom-return-actions {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }
        .btn-return-primary {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(135deg, #ff5532 0%, #e04423 100%);
            color: #ffffff !important;
            padding: 12px 24px;
            border-radius: 50px;
            font-size: 0.95rem;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 6px 20px rgba(255, 85, 50, 0.25);
            transition: all 0.25s ease;
        }
        .btn-return-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(255, 85, 50, 0.35);
        }
        .btn-return-primary svg {
            transition: transform 0.25s ease;
        }
        .btn-return-primary:hover svg {
            transform: translateX(-4px);
        }
        .btn-return-secondary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #ffffff;
            color: #334155 !important;
            border: 1px solid #e2e8f0;
            padding: 11px 20px;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .btn-return-secondary:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
            color: var(--blog-primary) !important;
            transform: translateY(-1px);
        }

        /* --- Article Header --- */
        .article-header {
            margin-bottom: 28px;
            padding-bottom: 24px;
            border-bottom: 1px solid var(--blog-border);
        }
        .article-category-badge {
            display: inline-block;
            background: rgba(255, 85, 50, 0.1);
            color: var(--blog-primary);
            font-size: 0.82rem;
            font-weight: 700;
            padding: 5px 14px;
            border-radius: 20px;
            margin-bottom: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .article-header h1 {
            font-family: 'Outfit', sans-serif;
            font-size: clamp(1.85rem, 3.2vw, 2.5rem);
            font-weight: 800;
            color: var(--blog-text-main);
            line-height: 1.25;
            margin-bottom: 18px;
            letter-spacing: -0.5px;
        }
        .article-meta-info {
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
            font-size: 0.9rem;
            color: var(--blog-text-muted);
        }
        .article-meta-info span {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .article-meta-info i {
            color: var(--blog-primary);
        }

        /* --- Article Body Styling --- */
        .article-body {
            font-size: 1.08rem;
            line-height: 1.85;
            color: #334155;
            word-wrap: break-word;
        }
        .article-body p {
            margin-bottom: 20px;
        }
        .article-body h1, .article-body h2, .article-body h3, .article-body h4 {
            font-family: 'Outfit', sans-serif;
            color: var(--blog-text-main);
            font-weight: 700;
            line-height: 1.35;
            margin-top: 32px;
            margin-bottom: 14px;
        }
        .article-body h1 { font-size: 1.95rem; }
        .article-body h2 { font-size: 1.6rem; border-left: 4px solid var(--blog-primary); padding-left: 12px; }
        .article-body h3 { font-size: 1.3rem; }
        .article-body h4 { font-size: 1.15rem; }
        .article-body ul, .article-body ol {
            margin: 18px 0 24px 24px;
            padding-left: 10px;
        }
        .article-body li {
            margin-bottom: 10px;
            line-height: 1.7;
        }
        .article-body blockquote {
            background: #fff7f5;
            border-left: 4px solid var(--blog-primary);
            padding: 18px 24px;
            border-radius: 0 12px 12px 0;
            margin: 28px 0;
            font-style: italic;
            color: #1e293b;
            font-size: 1.05rem;
        }
        .article-body pre {
            background: #0f172a;
            color: #f8fafc;
            padding: 20px;
            border-radius: 12px;
            overflow-x: auto;
            margin: 25px 0;
            font-family: 'Courier New', Courier, monospace;
            font-size: 0.95rem;
            line-height: 1.6;
        }
        .article-body code {
            background: #f1f5f9;
            color: var(--blog-primary);
            padding: 2px 6px;
            border-radius: 4px;
            font-family: monospace;
            font-size: 0.9em;
        }
        .article-body pre code {
            background: transparent;
            color: inherit;
            padding: 0;
        }
        .article-body img {
            max-width: 100%;
            width: auto;
            height: auto;
            border-radius: 14px;
            margin: 25px 0;
            border: 1px solid var(--blog-border);
            box-shadow: 0 6px 20px rgba(0,0,0,0.06);
        }
        .article-body iframe {
            display: block;
            width: 100%;
            max-width: 100%;
            min-height: 320px;
            aspect-ratio: 16 / 9;
            border: 0;
            border-radius: 14px;
            margin: 28px 0;
            background: #0f172a;
        }
        .article-body table {
            width: 100%;
            border-collapse: collapse;
            margin: 25px 0;
        }
        .article-body table th, .article-body table td {
            border: 1px solid var(--blog-border);
            padding: 12px 16px;
            text-align: left;
        }
        .article-body table th {
            background: #f8fafc;
            font-weight: 700;
            color: var(--blog-text-main);
        }

        .video-embed {
            position: relative;
            width: 100%;
            aspect-ratio: 16/9;
            margin: 28px 0;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        .video-embed iframe, .video-embed video {
            width: 100%;
            height: 100%;
            border: none;
        }

        /* --- Social Share & Author Card --- */
        .article-footer-section {
            margin-top: 40px;
            padding-top: 30px;
            border-top: 1px solid var(--blog-border);
        }
        .share-bar {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }
        .share-label {
            font-weight: 700;
            font-size: 0.92rem;
            color: var(--blog-text-main);
        }
        .share-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #f1f5f9;
            color: #475569;
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .share-btn:hover {
            transform: translateY(-2px);
            color: #fff;
        }
        .share-whatsapp:hover { background: #25D366; }
        .share-facebook:hover { background: #1877F2; }
        .share-twitter:hover { background: #1DA1F2; }
        .share-linkedin:hover { background: #0A66C2; }

        .author-box {
            background: #f8fafc;
            border: 1px solid var(--blog-border);
            border-radius: 16px;
            padding: 24px;
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .author-avatar-lg {
            width: 58px;
            height: 58px;
            border-radius: 50%;
            background: linear-gradient(135deg, #ff5532 0%, #ff8568 100%);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: 800;
            font-family: 'Outfit', sans-serif;
            flex-shrink: 0;
        }

        /* --- Google AdSense Display Unit Component --- */
        .adsense-display-slot {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 14px;
            text-align: center;
            position: relative;
            box-shadow: 0 4px 15px rgba(0,0,0,0.02);
            overflow: hidden;
        }
        .ad-badge {
            display: block;
            font-size: 0.68rem;
            font-weight: 700;
            color: #94a3b8;
            letter-spacing: 0.8px;
            margin-bottom: 10px;
            text-transform: uppercase;
        }
        .adsense-fallback {
            background: linear-gradient(145deg, #fffbfb 0%, #fef2f2 100%);
            border: 1px dashed #fca5a5;
            border-radius: 12px;
            padding: 20px 14px;
        }
        .ad-creative-inner h4 {
            font-family: 'Outfit', sans-serif;
            font-size: 1.05rem;
            font-weight: 700;
            color: #0f172a;
            margin: 8px 0 6px;
        }
        .ad-creative-inner p {
            font-size: 0.82rem;
            color: #64748b;
            line-height: 1.5;
            margin-bottom: 14px;
        }
        .ad-action-btn {
            display: inline-block;
            background: var(--blog-primary);
            color: #ffffff !important;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 0.82rem;
            font-weight: 700;
            text-decoration: none;
            transition: 0.2s ease;
        }
        .ad-action-btn:hover {
            background: var(--blog-primary-dark);
            transform: scale(1.03);
        }

        /* --- Right Sidebar Widgets --- */
        .sidebar-box-widget {
            background: #ffffff;
            border: 1px solid var(--blog-border);
            border-radius: 18px;
            padding: 22px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.02);
        }
        .sidebar-box-widget h4 {
            font-family: 'Outfit', sans-serif;
            font-size: 1.12rem;
            font-weight: 700;
            color: var(--blog-text-main);
            margin-bottom: 16px;
            padding-bottom: 10px;
            border-bottom: 2px solid rgba(255, 85, 50, 0.2);
        }
        .rec-item {
            display: flex;
            gap: 12px;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid #f1f5f9;
            text-decoration: none;
        }
        .rec-item:last-child { border-bottom: none; }
        .rec-img {
            width: 60px;
            height: 55px;
            border-radius: 8px;
            object-fit: cover;
            flex-shrink: 0;
        }
        .rec-info h5 {
            font-size: 0.88rem;
            font-weight: 600;
            color: var(--blog-text-main);
            line-height: 1.35;
            margin: 0 0 4px;
            transition: color 0.2s;
        }
        .rec-item:hover .rec-info h5 { color: var(--blog-primary); }
        .rec-date { font-size: 0.75rem; color: #94a3b8; }

        .blog-featured-image {
            display: block;
            width: 100%;
            aspect-ratio: 16 / 9;
            object-fit: cover;
            object-position: center;
            border-radius: 16px;
            margin: 0 0 30px;
            background: #f1f5f9;
        }

        /* --- Responsive Breakpoints --- */
        @media (max-width: 1280px) {
            .blog-inner-container {
                grid-template-columns: 1fr 320px;
            }
            .blog-ad-rail-left {
                display: none; /* Collapses to 2 columns gracefully */
            }
        }
        @media (max-width: 992px) {
            .blog-inner-container {
                grid-template-columns: 1fr;
                gap: 30px;
            }
            .blog-ad-rail-right {
                position: static;
            }
            .blog-article-content-wrapper {
                padding: 24px 18px;
            }
        }
    </style>
@endsection

@section('content')
<div class="blog-detail-wrapper-page">
    <div class="blog-inner-container">
        
        <!-- 1. LEFT COLUMN: Google AdSense Display Ads Slot (Skyscraper) -->
        <aside class="blog-ad-rail-left" aria-label="Sponsored Display Ads Left">
            <div class="adsense-display-slot adsense-skyscraper" style="min-height: 600px;">
                <span class="ad-badge">Sponsored Ad</span>
                <!-- Google AdSense Left Skyscraper (160x600 / Responsive) -->
                <ins class="adsbygoogle"
                     style="display:inline-block;width:160px;height:600px"
                     data-ad-client="ca-pub-XXXXXXXXXXXXXXXX"
                     data-ad-slot="XXXXXXXXXX"></ins>
                <script>
                     (adsbygoogle = window.adsbygoogle || []).push({});
                </script>
                
                <!-- Fallback Display Creative Banner (Guarantees elegant visual layout) -->
                <div class="adsense-fallback" style="margin-top: 10px;">
                    <div class="ad-creative-inner">
                        <i class="fa-solid fa-code" style="font-size: 2rem; color: var(--blog-primary); margin-bottom: 8px;"></i>
                        <h4>Master Coding in 2026</h4>
                        <p>Learn Full Stack, Python & AI with 1-on-1 mentorship.</p>
                        <a href="{{ url('/courses') }}" class="ad-action-btn">View Courses</a>
                    </div>
                </div>
            </div>
        </aside>

        <!-- 2. CENTER COLUMN: Main Blog Post Content -->
        <main class="blog-article-content-wrapper" role="main">
            
            <!-- Top Navigation & Breadcrumbs Bar -->
            <div class="blog-nav-header-bar">
                <ul class="blog-breadcrumb-trail" aria-label="Breadcrumb">
                    <li>
                        <a href="{{ url('/') }}" title="Home">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                                <polyline points="9 22 9 12 15 12 15 22"></polyline>
                            </svg>
                            <span>Home</span>
                        </a>
                    </li>
                    <li class="crumb-sep">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="9 18 15 12 9 6"></polyline>
                        </svg>
                    </li>
                    <li>
                        <a href="{{ url('/blog') }}">
                            <span>Blogs</span>
                        </a>
                    </li>
                    @if(!empty($blog->category))
                        <li class="crumb-sep">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="9 18 15 12 9 6"></polyline>
                            </svg>
                        </li>
                        <li>
                            <a href="{{ url('/blog?category=' . urlencode($blog->category)) }}">
                                <span>{{ $blog->category }}</span>
                            </a>
                        </li>
                    @endif
                    <li class="crumb-sep">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="9 18 15 12 9 6"></polyline>
                        </svg>
                    </li>
                    <li class="crumb-active" title="{{ $blog->title }}">
                        {{ \Illuminate\Support\Str::limit($blog->title, 35) }}
                    </li>
                </ul>

                <a href="{{ url('/blog') }}" class="back-to-blogs-pill" id="backToBlogsTopBtn" title="Return to Blogs list">
                    <span class="btn-arrow-icon">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="19" y1="12" x2="5" y2="12"></line>
                            <polyline points="12 19 5 12 12 5"></polyline>
                        </svg>
                    </span>
                    <span>Back to Blogs</span>
                </a>
            </div>

            <article>
                <header class="article-header">
                    @if(!empty($blog->category))
                        <span class="article-category-badge">{{ $blog->category }}</span>
                    @endif

                    <h1>{{ $blog->title }}</h1>
                    
                    <div class="article-meta-info">
                        <span><i class="fa-regular fa-user"></i> {{ $blog->author ?: 'Netcoder Team' }}</span>
                        <span><i class="fa-regular fa-calendar-days"></i> {{ $blog->formatted_date }}</span>
                        <span><i class="fa-regular fa-clock"></i> {{ $blog->reading_time ?: 3 }} min read</span>
                        <!-- Public view count is deliberately omitted per requirements (private to Admin only) -->
                    </div>
                </header>

                <!-- In-Post In-Feed Responsive Top Ad Slot -->
                <div class="adsense-display-slot" style="margin-bottom: 25px; padding: 10px;">
                    <span class="ad-badge">Advertisement</span>
                    <ins class="adsbygoogle"
                         style="display:block"
                         data-ad-client="ca-pub-XXXXXXXXXXXXXXXX"
                         data-ad-slot="XXXXXXXXXX"
                         data-ad-format="auto"
                         data-full-width-responsive="true"></ins>
                    <script>
                         (adsbygoogle = window.adsbygoogle || []).push({});
                    </script>
                </div>

                 <img class="blog-featured-image"
                     src="{{ $blog->image_url }}"
                     alt="{{ $blog->title }}"
                     loading="eager"
                     decoding="async"
                     onerror="this.onerror=null; this.src='{{ asset('images/web-dev-blog.jpg') }}';">

                <!-- Core Main Formatted Content Body -->
                <div class="article-body">
                    {!! $blog->main_content !!}
                </div>

                <!-- Dynamic Sub-Sections (Headings, Content, Video Embeds, Section Images) -->
                @if($blog->sections && $blog->sections->count() > 0)
                    @foreach($blog->sections as $sec)
                        <div class="content-block" style="margin-top: 35px;">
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
                                <img src="{{ asset($sec->section_image) }}" alt="Section visual" class="section-image" loading="lazy" decoding="async">
                            @endif
                        </div>
                    @endforeach
                @endif

                <!-- In-Post Bottom Responsive Ad Slot -->
                <div class="adsense-display-slot" style="margin-top: 35px; padding: 10px;">
                    <span class="ad-badge">Advertisement</span>
                    <ins class="adsbygoogle"
                         style="display:block"
                         data-ad-client="ca-pub-XXXXXXXXXXXXXXXX"
                         data-ad-slot="XXXXXXXXXX"
                         data-ad-format="auto"
                         data-full-width-responsive="true"></ins>
                    <script>
                         (adsbygoogle = window.adsbygoogle || []).push({});
                    </script>
                </div>

                <!-- Bottom Return Action Box -->
                <div class="blog-bottom-return-box">
                    <div class="blog-bottom-return-text">
                        <h4>Explore More Tech Insights</h4>
                        <p>Discover tutorials, industry guides, and career roadmaps in our blog library.</p>
                    </div>
                    <div class="blog-bottom-return-actions">
                        <a href="{{ url('/blog') }}" class="btn-return-primary" id="backToBlogsBottomBtn">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="19" y1="12" x2="5" y2="12"></line>
                                <polyline points="12 19 5 12 12 5"></polyline>
                            </svg>
                            <span>Back to All Blogs</span>
                        </a>
                        <a href="{{ url('/') }}" class="btn-return-secondary">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                                <polyline points="9 22 9 12 15 12 15 22"></polyline>
                            </svg>
                            <span>Home</span>
                        </a>
                    </div>
                </div>

                <!-- Footer: Share and Author Profile -->
                <div class="article-footer-section">
                    <div class="share-bar">
                        <span class="share-label"><i class="fa-solid fa-share-nodes" style="color:var(--blog-primary);"></i> Share this article:</span>
                        <a href="https://api.whatsapp.com/send?text={{ urlencode($blog->title . ' ' . url()->current()) }}" target="_blank" class="share-btn share-whatsapp" title="Share on WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
                        <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(url()->current()) }}" target="_blank" class="share-btn share-linkedin" title="Share on LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                        <a href="https://twitter.com/intent/tweet?text={{ urlencode($blog->title) }}&url={{ urlencode(url()->current()) }}" target="_blank" class="share-btn share-twitter" title="Share on Twitter"><i class="fa-brands fa-x-twitter"></i></a>
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" class="share-btn share-facebook" title="Share on Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                    </div>

                    <div class="author-box">
                        <div class="author-avatar-lg">
                            {{ strtoupper(substr($blog->author ?: 'N', 0, 1)) }}
                        </div>
                        <div>
                            <h4 style="font-family:'Outfit', sans-serif; font-size:1.1rem; font-weight:700; margin:0 0 4px; color:#0f172a;">{{ $blog->author ?: 'Netcoder Tech Editorial' }}</h4>
                            <p style="font-size:0.86rem; color:#64748b; margin:0; line-height:1.5;">Empowering developers and tech enthusiasts in Dharamshala with hands-on industrial skills and computer training.</p>
                        </div>
                    </div>
                </div>

            </article>
        </main>

        <!-- 3. RIGHT COLUMN: AdSense Display Ads & Recent Posts Sidebar -->
        <aside class="blog-ad-rail-right" aria-label="Sponsored Display Ads and Recent Articles Right">
            
            <!-- Right Display Ad Slot 1 (300x250 Medium Rectangle) -->
            <div class="adsense-display-slot adsense-rectangle">
                <span class="ad-badge">Sponsored Advertisement</span>
                <ins class="adsbygoogle"
                     style="display:inline-block;width:300px;height:250px"
                     data-ad-client="ca-pub-XXXXXXXXXXXXXXXX"
                     data-ad-slot="XXXXXXXXXX"></ins>
                <script>
                     (adsbygoogle = window.adsbygoogle || []).push({});
                </script>
                
                <!-- Fallback Banner -->
                <div class="adsense-fallback">
                    <div class="ad-creative-inner">
                        <i class="fa-solid fa-graduation-cap" style="font-size: 1.8rem; color: var(--blog-primary); margin-bottom: 6px;"></i>
                        <h4>Industrial IT Internships</h4>
                        <p>Live project training with 100% practical coding & certificates.</p>
                        <a href="{{ url('/contact') }}" class="ad-action-btn">Apply Now</a>
                    </div>
                </div>
            </div>

            <!-- Recent Articles Widget -->
            @if(isset($recentBlogs) && count($recentBlogs) > 0)
            <div class="sidebar-box-widget">
                <h4>Trending Articles</h4>
                <div>
                    @foreach($recentBlogs as $rec)
                        @php
                            $rSlug = is_object($rec) ? ($rec->slug ?: $rec->id) : ($rec['slug'] ?? $rec['id'] ?? '');
                            $rTitle = is_object($rec) ? $rec->title : ($rec['title'] ?? '');
                            $rImg = is_object($rec) ? $rec->main_image : ($rec['main_image'] ?? '');
                            $rDate = is_object($rec) ? $rec->date_posted : ($rec['date_posted'] ?? '');
                        @endphp
                        <a href="{{ url('/blog/' . $rSlug) }}" class="rec-item">
                            <img src="{{ !empty($rImg) ? asset($rImg) : asset('images/default-blog.jpg') }}" alt="{{ $rTitle }}" class="rec-img" loading="lazy" decoding="async">
                            <div class="rec-info">
                                <h5>{{ \Illuminate\Support\Str::limit($rTitle, 48) }}</h5>
                                <span class="rec-date"><i class="fa-regular fa-calendar"></i> {{ !empty($rDate) ? \Carbon\Carbon::parse($rDate)->format('M d, Y') : '' }}</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Right Display Ad Slot 2 (Sticky 300x600 Half-page AdSense Unit) -->
            <div class="adsense-display-slot adsense-halfpage" style="min-height: 400px;">
                <span class="ad-badge">Advertisement</span>
                <ins class="adsbygoogle"
                     style="display:inline-block;width:300px;height:400px"
                     data-ad-client="ca-pub-XXXXXXXXXXXXXXXX"
                     data-ad-slot="XXXXXXXXXX"></ins>
                <script>
                     (adsbygoogle = window.adsbygoogle || []).push({});
                </script>

                <!-- Fallback Banner -->
                <div class="adsense-fallback" style="margin-top: 8px;">
                    <div class="ad-creative-inner">
                        <i class="fa-solid fa-shield-halved" style="font-size: 1.8rem; color: var(--blog-primary); margin-bottom: 6px;"></i>
                        <h4>Ethical Hacking & Security</h4>
                        <p>Learn Cyber Defense, Penetration Testing & Networking.</p>
                        <a href="{{ url('/cyber-security') }}" class="ad-action-btn">Explore Course</a>
                    </div>
                </div>
            </div>

        </aside>

    </div>
</div>
@endsection
