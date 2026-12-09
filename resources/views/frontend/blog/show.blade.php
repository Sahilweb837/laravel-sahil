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
<!-- Website tracking -->
<script>
window.AisensyConfig = { baseUrl: 'https://backend.aisensy.com' };
!function(a,i,s,e){a.Aisensy=a.Aisensy||{q:[],init:function(){this.q.push(['init'].concat([].slice.call(arguments)))},track:function(){this.q.push(['track'].concat([].slice.call(arguments)))}};
var d=i.createElement(s);d.async=1;d.src=e;var f=i.getElementsByTagName(s)[0];f.parentNode.insertBefore(d,f);
}(window,document,'script','https://d1fviw7lxswn81.cloudfront.net/system/aisensy.min.js');
Aisensy.init('SIG-Pfve4Ixf2Z');
</script>
    <style>
        :root {
            --blog-primary: #ff5532;
            --blog-primary-dark: #e04423;
            --blog-primary-light: #fff5f2;
            --blog-primary-border: #fed7aa;
            --blog-text-main: #0f172a;
            --blog-text-body: #334155;
            --blog-text-muted: #64748b;
            --blog-border: #e2e8f0;
            --blog-bg-page: #f8fafc;
            --blog-bg-card: #ffffff;
            --blog-radius-lg: 20px;
            --blog-radius-md: 14px;
            --blog-radius-sm: 8px;
            --blog-shadow-card: 0 10px 35px rgba(15, 23, 42, 0.04);
            --blog-shadow-hover: 0 14px 40px rgba(15, 23, 42, 0.08);
        }

        /* --- Page Wrapper --- */
        .blog-detail-wrapper-page {
            padding: 35px 0 85px;
            background: var(--blog-bg-page);
            min-height: 100vh;
        }

        /* --- Clean 2-Column Responsive Layout (No Ads) --- */
        .blog-inner-container {
            max-width: 1260px;
            margin: 0 auto;
            padding: 0 24px;
            display: grid;
            grid-template-columns: minmax(0, 2fr) minmax(280px, 1fr);
            gap: 36px;
            align-items: start;
        }

        /* --- Main Article Body Card --- */
        .blog-article-card {
            background: var(--blog-bg-card);
            border-radius: var(--blog-radius-lg);
            padding: 42px 46px;
            border: 1px solid var(--blog-border);
            box-shadow: var(--blog-shadow-card);
            min-width: 0; /* Prevents overflow in CSS Grid */
        }

        /* --- Breadcrumbs & Navigation Header --- */
        .blog-nav-header-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 28px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--blog-border);
        }

        .blog-breadcrumb-trail {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            font-size: 0.88rem;
            color: var(--blog-text-muted);
            margin: 0;
            padding: 0;
            list-style: none;
        }
        .blog-breadcrumb-trail li {
            display: inline-flex;
            align-items: center;
            gap: 8px;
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
            display: inline-flex;
            align-items: center;
        }
        .blog-breadcrumb-trail .crumb-active {
            color: var(--blog-primary);
            font-weight: 600;
            max-width: 320px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        /* --- Back to Blogs Button --- */
        .back-to-blogs-pill {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: var(--blog-primary-light);
            color: var(--blog-primary) !important;
            border: 1.5px solid var(--blog-primary-border);
            padding: 9px 20px;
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
            color: var(--blog-primary);
            box-shadow: 0 2px 5px rgba(255, 85, 50, 0.15);
            transition: transform 0.25s ease, background 0.25s ease, color 0.25s ease;
        }
        .back-to-blogs-pill:hover {
            background: linear-gradient(135deg, var(--blog-primary) 0%, var(--blog-primary-dark) 100%);
            color: #ffffff !important;
            border-color: var(--blog-primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 8px 22px rgba(255, 85, 50, 0.28);
        }
        .back-to-blogs-pill:hover .btn-arrow-icon {
            transform: translateX(-3px);
            background: rgba(255, 255, 255, 0.22);
            color: #ffffff;
        }

        /* --- Article Header Area --- */
        .article-header {
            margin-bottom: 28px;
            padding-bottom: 24px;
            border-bottom: 1px solid var(--blog-border);
        }
        .article-category-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255, 85, 50, 0.1);
            color: var(--blog-primary);
            font-size: 0.82rem;
            font-weight: 700;
            padding: 6px 16px;
            border-radius: 50px;
            margin-bottom: 16px;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .article-category-badge:hover {
            background: var(--blog-primary);
            color: #ffffff;
        }
        .article-header h1 {
            font-family: 'Outfit', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-size: clamp(1.9rem, 3.4vw, 2.7rem);
            font-weight: 800;
            color: var(--blog-text-main);
            line-height: 1.25;
            margin-bottom: 20px;
            letter-spacing: -0.5px;
        }
        .article-meta-info {
            display: flex;
            align-items: center;
            gap: 22px;
            flex-wrap: wrap;
            font-size: 0.92rem;
            color: var(--blog-text-muted);
        }
        .article-meta-info span {
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }
        .article-meta-info i {
            color: var(--blog-primary);
            font-size: 0.95rem;
        }
        .meta-author-avatar {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background: linear-gradient(135deg, #ff5532 0%, #ff8568 100%);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 700;
        }

        /* --- Featured Image --- */
        .blog-featured-image {
            display: block;
            width: 100%;
            aspect-ratio: 16 / 9;
            object-fit: cover;
            object-position: center;
            border-radius: var(--blog-radius-md);
            margin: 0 0 34px;
            background: #f1f5f9;
            border: 1px solid var(--blog-border);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05);
        }

        /* --- Article Body Typography --- */
        .article-body {
            font-size: 1.08rem;
            line-height: 1.88;
            color: var(--blog-text-body);
            word-wrap: break-word;
        }
        .article-body p {
            margin-bottom: 22px;
        }
        .article-body h1, .article-body h2, .article-body h3, .article-body h4 {
            font-family: 'Outfit', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            color: var(--blog-text-main);
            font-weight: 700;
            line-height: 1.35;
            margin-top: 36px;
            margin-bottom: 16px;
        }
        .article-body h1 { 
            font-size: clamp(1.6rem, 2.8vw, 2.1rem); 
        }
        .article-body h2 { 
            font-size: clamp(1.4rem, 2.4vw, 1.75rem); 
            border-left: 4px solid var(--blog-primary); 
            padding-left: 14px; 
            border-radius: 2px;
        }
        .article-body h3 { 
            font-size: clamp(1.2rem, 2vw, 1.45rem); 
        }
        .article-body h4 { 
            font-size: 1.2rem; 
        }
        .article-body ul, .article-body ol {
            margin: 18px 0 24px 24px;
            padding-left: 10px;
        }
        .article-body li {
            margin-bottom: 10px;
            line-height: 1.75;
        }
        .article-body blockquote {
            background: linear-gradient(135deg, #fff7f5 0%, #ffffff 100%);
            border-left: 4px solid var(--blog-primary);
            padding: 20px 26px;
            border-radius: 0 var(--blog-radius-md) var(--blog-radius-md) 0;
            margin: 30px 0;
            font-style: italic;
            color: #1e293b;
            font-size: 1.08rem;
            position: relative;
            box-shadow: 0 4px 16px rgba(255, 85, 50, 0.05);
        }
        .article-body pre {
            background: #0f172a;
            color: #f8fafc;
            padding: 22px 24px;
            border-radius: var(--blog-radius-md);
            overflow-x: auto;
            margin: 28px 0;
            font-family: 'Fira Code', Consolas, Monaco, 'Courier New', monospace;
            font-size: 0.94rem;
            line-height: 1.65;
            border: 1px solid #1e293b;
        }
        .article-body code {
            background: #f1f5f9;
            color: var(--blog-primary-dark);
            padding: 3px 8px;
            border-radius: 6px;
            font-family: 'Fira Code', Consolas, Monaco, monospace;
            font-size: 0.9em;
        }
        .article-body pre code {
            background: transparent;
            color: inherit;
            padding: 0;
            border-radius: 0;
        }
        .article-body img {
            max-width: 100%;
            width: auto;
            height: auto;
            border-radius: var(--blog-radius-md);
            margin: 28px 0;
            border: 1px solid var(--blog-border);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.06);
        }
        .article-body iframe {
            display: block;
            width: 100%;
            max-width: 100%;
            min-height: 340px;
            aspect-ratio: 16 / 9;
            border: 0;
            border-radius: var(--blog-radius-md);
            margin: 28px 0;
            background: #0f172a;
        }
        .article-body .blog-table-wrap {
            width: 100%;
            overflow-x: auto;
            margin: 28px 0;
            border-radius: 14px;
            border: 1.5px solid #94a3b8;
            background: #ffffff;
            box-shadow: 0 6px 22px rgba(15, 23, 42, 0.05);
            -webkit-overflow-scrolling: touch;
        }
        .article-body table {
            width: 100%;
            min-width: 480px;
            border-collapse: collapse;
            margin: 0;
            display: table;
            font-size: 0.96rem;
            line-height: 1.6;
        }
        .article-body .blog-table-wrap table {
            margin: 0;
        }
        .article-body table caption {
            caption-side: top;
            text-align: left;
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            font-size: 1rem;
            color: var(--blog-text-main);
            padding: 14px 18px 10px;
            background: #f8fafc;
            border-bottom: 1.5px solid #cbd5e1;
        }
        .article-body table th, .article-body table td {
            border: 1.5px solid #cbd5e1;
            padding: 13px 16px;
            text-align: left;
            vertical-align: top;
        }
        .article-body table th {
            background: #f1f5f9;
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            color: var(--blog-text-main);
        }
        .article-body table.blog-table-grid thead th {
            background: #f1f5f9;
            color: #0f172a;
            border: 1.5px solid #94a3b8;
        }
        .article-body table.blog-table-grid tbody td {
            border: 1.5px solid #cbd5e1;
        }
        .article-body table.blog-table-branded thead th {
            background: linear-gradient(135deg, var(--blog-primary) 0%, var(--blog-primary-dark) 100%);
            color: #ffffff;
            border: 1.5px solid rgba(255, 255, 255, 0.3);
        }
        .article-body table.blog-table-dark thead th {
            background: #0f172a;
            color: #ffffff;
            border: 1.5px solid #334155;
        }
        .article-body table.blog-table-striped tbody tr:nth-child(even) td {
            background: #f8fafc;
        }
        .article-body table tbody tr:hover td {
            background: #fffaf7;
        }

        /* Editorial Callouts & CTA Boxes from Blog Editor */
        .article-body blockquote.blog-callout {
            font-style: normal;
            margin: 26px 0;
            padding: 18px 22px;
            border-radius: 0 14px 14px 0;
        }
        .article-body blockquote.blog-callout-info {
            background: #eff6ff;
            border-left: 4px solid #3b82f6;
        }
        .article-body blockquote.blog-callout-tip {
            background: #f0fdf4;
            border-left: 4px solid #22c55e;
        }
        .article-body blockquote.blog-callout-warning {
            background: #fffbeb;
            border-left: 4px solid #f59e0b;
        }
        .article-body .blog-cta-box {
            background: linear-gradient(135deg, #fff7f5 0%, #ffedd5 100%);
            border: 1.5px solid #fed7aa;
            border-radius: 16px;
            padding: 26px 24px;
            text-align: center;
            margin: 30px 0;
        }
        .article-body .blog-cta-box h3 {
            margin: 0 0 8px;
            color: #0f172a;
        }
        .article-body .blog-cta-box p {
            margin: 0 0 16px;
            color: #475569;
            font-size: 0.96rem;
        }
        .article-body .blog-cta-box a {
            display: inline-block;
            background: var(--blog-primary);
            color: #ffffff !important;
            padding: 11px 26px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 700;
            box-shadow: 0 6px 18px rgba(255, 85, 50, 0.25);
        }

        /* Section blocks */
        .content-block {
            margin-top: 36px;
            padding-top: 10px;
        }
        .section-image {
            width: 100%;
            border-radius: var(--blog-radius-md);
            margin: 20px 0;
            border: 1px solid var(--blog-border);
        }

        /* --- Article Tags Section --- */
        .article-tags-wrapper {
            margin-top: 36px;
            padding-top: 24px;
            border-top: 1px solid var(--blog-border);
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .article-tags-label {
            font-size: 0.92rem;
            font-weight: 700;
            color: var(--blog-text-main);
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .tag-pill {
            display: inline-flex;
            align-items: center;
            background: #f1f5f9;
            color: #475569;
            padding: 5px 14px;
            border-radius: 50px;
            font-size: 0.84rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .tag-pill:hover {
            background: var(--blog-primary);
            color: #ffffff;
            transform: translateY(-1px);
        }

        /* --- Social Share & Author Card --- */
        .article-footer-section {
            margin-top: 36px;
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
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }
        .share-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #f1f5f9;
            color: #475569;
            text-decoration: none;
            transition: all 0.2s ease;
            font-size: 1rem;
            border: none;
            cursor: pointer;
        }
        .share-btn:hover {
            transform: translateY(-2px);
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
        }
        .share-whatsapp:hover { background: #25D366; }
        .share-facebook:hover { background: #1877F2; }
        .share-twitter:hover { background: #0f172a; }
        .share-linkedin:hover { background: #0A66C2; }
        .share-copy:hover { background: var(--blog-primary); }

        /* Author Profile Box */
        .author-box {
            background: linear-gradient(145deg, #ffffff 0%, #f8fafc 100%);
            border: 1px solid var(--blog-border);
            border-radius: var(--blog-radius-md);
            padding: 24px 28px;
            display: flex;
            align-items: center;
            gap: 20px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.02);
        }
        .author-avatar-lg {
            width: 62px;
            height: 62px;
            border-radius: 50%;
            background: linear-gradient(135deg, #ff5532 0%, #ff8568 100%);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            font-weight: 800;
            font-family: 'Outfit', sans-serif;
            flex-shrink: 0;
            box-shadow: 0 4px 14px rgba(255, 85, 50, 0.25);
        }
        .author-details h4 {
            font-family: 'Outfit', sans-serif;
            font-size: 1.15rem;
            font-weight: 700;
            margin: 0 0 5px;
            color: var(--blog-text-main);
        }
        .author-details p {
            font-size: 0.88rem;
            color: var(--blog-text-muted);
            margin: 0;
            line-height: 1.55;
        }

        /* --- Bottom Return Action Banner --- */
        .blog-bottom-return-box {
            background: linear-gradient(135deg, #fff7f5 0%, #fef2f2 100%);
            border: 1.5px dashed #fca5a5;
            border-radius: var(--blog-radius-md);
            padding: 26px 30px;
            margin: 36px 0 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
        }
        .blog-bottom-return-text h4 {
            font-family: 'Outfit', sans-serif;
            font-size: 1.18rem;
            font-weight: 700;
            color: var(--blog-text-main);
            margin: 0 0 5px;
        }
        .blog-bottom-return-text p {
            font-size: 0.9rem;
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
            background: linear-gradient(135deg, var(--blog-primary) 0%, var(--blog-primary-dark) 100%);
            color: #ffffff !important;
            padding: 12px 24px;
            border-radius: 50px;
            font-size: 0.94rem;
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
            padding: 11px 22px;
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

        /* --- Right Column Sidebar --- */
        .blog-sidebar-col {
            position: sticky;
            top: 95px;
            display: flex;
            flex-direction: column;
            gap: 26px;
        }

        .sidebar-box-widget {
            background: var(--blog-bg-card);
            border: 1px solid var(--blog-border);
            border-radius: var(--blog-radius-md);
            padding: 24px;
            box-shadow: var(--blog-shadow-card);
        }
        .sidebar-box-widget h4 {
            font-family: 'Outfit', sans-serif;
            font-size: 1.12rem;
            font-weight: 700;
            color: var(--blog-text-main);
            margin: 0 0 18px;
            padding-bottom: 12px;
            border-bottom: 2px solid rgba(255, 85, 50, 0.2);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .sidebar-box-widget h4 i {
            color: var(--blog-primary);
        }

        /* Sidebar Search Form */
        .sidebar-search-form {
            position: relative;
            display: flex;
            align-items: center;
        }
        .sidebar-search-input {
            width: 100%;
            padding: 12px 46px 12px 16px;
            border-radius: 50px;
            border: 1.5px solid var(--blog-border);
            font-size: 0.9rem;
            color: var(--blog-text-main);
            background: #f8fafc;
            outline: none;
            transition: all 0.2s ease;
        }
        .sidebar-search-input:focus {
            border-color: var(--blog-primary);
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(255, 85, 50, 0.12);
        }
        .sidebar-search-btn {
            position: absolute;
            right: 6px;
            top: 50%;
            transform: translateY(-50%);
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: var(--blog-primary);
            color: #ffffff;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .sidebar-search-btn:hover {
            background: var(--blog-primary-dark);
            transform: translateY(-50%) scale(1.05);
        }

        /* Recent Articles Widget */
        .rec-item {
            display: flex;
            gap: 14px;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid #f1f5f9;
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .rec-item:last-child { 
            border-bottom: none; 
            padding-bottom: 0;
        }
        .rec-item:first-child {
            padding-top: 0;
        }
        .rec-img {
            width: 68px;
            height: 60px;
            border-radius: 10px;
            object-fit: cover;
            flex-shrink: 0;
            border: 1px solid var(--blog-border);
            transition: transform 0.25s ease;
        }
        .rec-info {
            min-width: 0;
        }
        .rec-info h5 {
            font-size: 0.88rem;
            font-weight: 600;
            color: var(--blog-text-main);
            line-height: 1.38;
            margin: 0 0 4px;
            transition: color 0.2s;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .rec-item:hover .rec-info h5 { 
            color: var(--blog-primary); 
        }
        .rec-item:hover .rec-img {
            transform: scale(1.05);
        }
        .rec-date { 
            font-size: 0.76rem; 
            color: #94a3b8; 
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        /* Categories Widget List */
        .sidebar-category-list {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        .sidebar-category-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 9px 14px;
            border-radius: 8px;
            color: #475569;
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 500;
            background: #f8fafc;
            border: 1px solid transparent;
            transition: all 0.2s ease;
        }
        .sidebar-category-link:hover, .sidebar-category-link.active {
            background: var(--blog-primary-light);
            color: var(--blog-primary);
            border-color: var(--blog-primary-border);
            padding-left: 18px;
        }
        .sidebar-category-link i {
            font-size: 0.75rem;
            color: #94a3b8;
            transition: transform 0.2s ease;
        }
        .sidebar-category-link:hover i {
            color: var(--blog-primary);
            transform: translateX(3px);
        }

        /* Career & Training Call-To-Action Card (Legitimate Institute Widget) */
        .sidebar-cta-card {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            border-radius: var(--blog-radius-md);
            padding: 28px 24px;
            color: #ffffff;
            text-align: center;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.12);
        }
        .sidebar-cta-card::before {
            content: '';
            position: absolute;
            top: -40px;
            right: -40px;
            width: 130px;
            height: 130px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255, 85, 50, 0.35) 0%, transparent 70%);
            pointer-events: none;
        }
        .sidebar-cta-icon {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            background: rgba(255, 85, 50, 0.18);
            color: var(--blog-primary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            margin-bottom: 14px;
            border: 1px solid rgba(255, 85, 50, 0.3);
        }
        .sidebar-cta-card h4 {
            font-family: 'Outfit', sans-serif;
            font-size: 1.15rem;
            font-weight: 700;
            color: #ffffff;
            margin: 0 0 8px;
        }
        .sidebar-cta-card p {
            font-size: 0.84rem;
            color: #cbd5e1;
            line-height: 1.5;
            margin: 0 0 18px;
        }
        .sidebar-cta-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            background: var(--blog-primary);
            color: #ffffff !important;
            padding: 11px 18px;
            border-radius: 50px;
            font-size: 0.88rem;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.25s ease;
            box-shadow: 0 4px 14px rgba(255, 85, 50, 0.3);
        }
        .sidebar-cta-btn:hover {
            background: var(--blog-primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 85, 50, 0.4);
        }

        /* Toast feedback tooltip */
        .toast-copy-notify {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: #0f172a;
            color: #ffffff;
            padding: 12px 24px;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            transform: translateY(100px);
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 9999;
        }
        .toast-copy-notify.show {
            transform: translateY(0);
            opacity: 1;
            visibility: visible;
        }
        .toast-copy-notify i {
            color: #10b981;
        }

        /* --- Responsive Breakpoints (Clean, Proper & Fluid) --- */
        @media (max-width: 1080px) {
            .blog-inner-container {
                grid-template-columns: minmax(0, 2fr) minmax(260px, 1fr);
                gap: 26px;
                padding: 0 18px;
            }
            .blog-article-card {
                padding: 34px 28px;
            }
        }

        @media (max-width: 960px) {
            .blog-inner-container {
                grid-template-columns: 1fr;
                gap: 34px;
            }
            .blog-sidebar-col {
                position: static;
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
                gap: 24px;
            }
        }

        @media (max-width: 768px) {
            .blog-detail-wrapper-page {
                padding: 22px 0 60px;
            }
            .blog-inner-container {
                padding: 0 14px;
                gap: 24px;
            }
            .blog-article-card {
                padding: 24px 18px;
                border-radius: var(--blog-radius-md);
            }
            .blog-nav-header-bar {
                margin-bottom: 20px;
                padding-bottom: 16px;
            }
            .article-header h1 {
                font-size: clamp(1.6rem, 5vw, 2.1rem);
                margin-bottom: 16px;
            }
            .article-meta-info {
                gap: 14px;
                font-size: 0.85rem;
            }
            .blog-featured-image {
                margin: 0 0 24px;
                border-radius: 12px;
            }
            .article-body {
                font-size: 1.02rem;
                line-height: 1.78;
            }
            .blog-bottom-return-box {
                padding: 20px;
                flex-direction: column;
                align-items: flex-start;
            }
            .blog-bottom-return-actions {
                width: 100%;
            }
            .btn-return-primary, .btn-return-secondary {
                width: 100%;
                justify-content: center;
            }
            .blog-sidebar-col {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            .blog-inner-container {
                padding: 0 10px;
            }
            .blog-article-card {
                padding: 20px 14px;
            }
            .blog-breadcrumb-trail .crumb-active {
                max-width: 160px;
            }
            .author-box {
                flex-direction: column;
                text-align: center;
                padding: 20px 16px;
            }
            .share-bar {
                justify-content: flex-start;
            }
        }
    </style>
@endsection

@section('content')
<div class="blog-detail-wrapper-page">
    <div class="blog-inner-container">

        <!-- MAIN ARTICLE COLUMN -->
        <main class="blog-article-card" role="main">
            
            <!-- Top Navigation Bar & Breadcrumbs -->
            <nav class="blog-nav-header-bar" aria-label="Article navigation and breadcrumbs">
                <ul class="blog-breadcrumb-trail">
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
                        {{ \Illuminate\Support\Str::limit($blog->title, 40) }}
                    </li>
                </ul>

                <a href="{{ url('/blog') }}" class="back-to-blogs-pill" id="backToBlogsTopBtn" title="Back to All Articles">
                    <span class="btn-arrow-icon">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="19" y1="12" x2="5" y2="12"></line>
                            <polyline points="12 19 5 12 12 5"></polyline>
                        </svg>
                    </span>
                    <span>Back to Blogs</span>
                </a>
            </nav>

            <article>
                <!-- Article Header -->
                <header class="article-header">
                    @if(!empty($blog->category))
                        <a href="{{ url('/blog?category=' . urlencode($blog->category)) }}" class="article-category-badge">
                            <i class="fa-solid fa-folder-open"></i> {{ $blog->category }}
                        </a>
                    @endif

                    <h1>{{ $blog->title }}</h1>
                    
                    <div class="article-meta-info">
                        <span>
                            <span class="meta-author-avatar">
                                {{ strtoupper(substr($blog->author ?: 'N', 0, 1)) }}
                            </span>
                            <strong>{{ $blog->author ?: 'Netcoder Team' }}</strong>
                        </span>
                        <span>
                            <i class="fa-regular fa-calendar-days"></i> 
                            {{ $blog->formatted_date }}
                        </span>
                        <span>
                            <i class="fa-regular fa-clock"></i> 
                            {{ $blog->reading_time ?: 4 }} min read
                        </span>
                    </div>
                </header>

                <!-- Featured Image -->
                <img class="blog-featured-image"
                     src="{{ $blog->image_url }}"
                     alt="{{ $blog->title }}"
                     loading="eager"
                     decoding="async"
                     onerror="this.onerror=null; this.src='{{ asset('images/web-dev-blog.jpg') }}';">

                <!-- Article Body Content -->
                <div class="article-body">
                    @if(trim((string) $blog->main_content) !== '')
                        {!! $blog->main_content !!}
                    @elseif(trim((string) $blog->excerpt) !== '')
                        <p>{{ $blog->excerpt }}</p>
                    @endif
                </div>

                <!-- Dynamic Sub-Sections (Headings, Content, Video Embeds, Section Images) -->
                @if($blog->sections && $blog->sections->count() > 0)
                    @foreach($blog->sections as $sec)
                        <div class="content-block">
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

                <!-- Article Tags -->
                @if(!empty($blog->tags))
                    @php
                        $tagsArray = array_filter(array_map('trim', explode(',', $blog->tags)));
                    @endphp
                    @if(count($tagsArray) > 0)
                        <div class="article-tags-wrapper">
                            <span class="article-tags-label"><i class="fa-solid fa-tags" style="color:var(--blog-primary);"></i> Tags:</span>
                            @foreach($tagsArray as $tagItem)
                                <a href="{{ url('/blog?search=' . urlencode($tagItem)) }}" class="tag-pill">#{{ $tagItem }}</a>
                            @endforeach
                        </div>
                    @endif
                @endif

                <!-- Bottom Return Action Box -->
                <div class="blog-bottom-return-box">
                    <div class="blog-bottom-return-text">
                        <h4>Explore More Tech & Career Insights</h4>
                        <p>Browse tutorials, roadmap guides, and industry analyses in our comprehensive blog library.</p>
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
                        <a href="https://twitter.com/intent/tweet?text={{ urlencode($blog->title) }}&url={{ urlencode(url()->current()) }}" target="_blank" class="share-btn share-twitter" title="Share on X / Twitter"><i class="fa-brands fa-x-twitter"></i></a>
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" class="share-btn share-facebook" title="Share on Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                        <button type="button" class="share-btn share-copy" id="copyArticleLinkBtn" title="Copy Article URL" onclick="copyCurrentUrl()"><i class="fa-solid fa-link"></i></button>
                    </div>

                    <div class="author-box">
                        <div class="author-avatar-lg">
                            {{ strtoupper(substr($blog->author ?: 'N', 0, 1)) }}
                        </div>
                        <div class="author-details">
                            <h4>{{ $blog->author ?: 'Netcoder Tech Editorial' }}</h4>
                            <p>Empowering developers, students, and tech enthusiasts in Dharamshala with practical computer science training, real-world development skills, and placement assistance.</p>
                        </div>
                    </div>
                </div>

            </article>

            @if($relatedBlogs->isNotEmpty())
                <section class="related-articles" aria-labelledby="related-articles-title">
                    <h2 id="related-articles-title">Related Articles</h2>
                    <div class="related-articles-grid">
                        @foreach($relatedBlogs as $relatedBlog)
                            @include('partials.blog-card', ['blog' => $relatedBlog])
                        @endforeach
                    </div>
                </section>
            @endif
        </main>

        <!-- RIGHT SIDEBAR (CLEAN, NO ADS) -->
        <aside class="blog-sidebar-col" aria-label="Blog Sidebar">
            
            <!-- Widget 1: Search Articles -->
            <div class="sidebar-box-widget">
                <h4><i class="fa-solid fa-magnifying-glass"></i> Search Articles</h4>
                <form action="{{ url('/blog') }}" method="GET" class="sidebar-search-form">
                    <input type="text" name="search" placeholder="Type keywords..." class="sidebar-search-input" required>
                    <button type="submit" class="sidebar-search-btn" title="Search"><i class="fa-solid fa-arrow-right"></i></button>
                </form>
            </div>

            <!-- Widget 2: Recent Articles Widget -->
            @if(isset($recentBlogs) && count($recentBlogs) > 0)
            <div class="sidebar-box-widget">
                <h4><i class="fa-solid fa-fire"></i> Recent Articles</h4>
                <div>
                    @foreach($recentBlogs as $rec)
                        @php
                            $rSlug = is_object($rec) ? ($rec->slug ?: $rec->id) : ($rec['slug'] ?? $rec['id'] ?? '');
                            $rTitle = is_object($rec) ? $rec->title : ($rec['title'] ?? '');
                            $rImg = is_object($rec) ? $rec->image_url : ($rec['image_url'] ?? asset('images/default-blog.jpg'));
                            $rDate = is_object($rec) ? $rec->date_posted : ($rec['date_posted'] ?? '');
                        @endphp
                        <a href="{{ url('/blog/' . $rSlug) }}" class="rec-item">
                            <img src="{{ $rImg }}" alt="{{ $rTitle }}" class="rec-img" loading="lazy" decoding="async" onerror="this.onerror=null; this.src='{{ asset('images/web-dev-blog.jpg') }}';">
                            <div class="rec-info">
                                <h5>{{ $rTitle }}</h5>
                                <span class="rec-date"><i class="fa-regular fa-calendar"></i> {{ !empty($rDate) ? \Carbon\Carbon::parse($rDate)->format('M d, Y') : '' }}</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Widget 3: Categories Widget -->
            @if(isset($categories) && count($categories) > 0)
            <div class="sidebar-box-widget">
                <h4><i class="fa-solid fa-layer-group"></i> Explore Categories</h4>
                <ul class="sidebar-category-list">
                    <li>
                        <a href="{{ url('/blog') }}" class="sidebar-category-link {{ empty($blog->category) ? 'active' : '' }}">
                            <span>All Categories</span>
                            <i class="fa-solid fa-chevron-right"></i>
                        </a>
                    </li>
                    @foreach($categories as $cat)
                        @php
                            $cName = is_object($cat) ? ($cat->name ?? $cat->category) : ($cat['name'] ?? $cat['category'] ?? '');
                        @endphp
                        @if(!empty($cName))
                        <li>
                            <a href="{{ url('/blog?category=' . urlencode($cName)) }}" class="sidebar-category-link {{ (!empty($blog->category) && strtolower($blog->category) === strtolower($cName)) ? 'active' : '' }}">
                                <span>{{ $cName }}</span>
                                <i class="fa-solid fa-chevron-right"></i>
                            </a>
                        </li>
                        @endif
                    @endforeach
                </ul>
            </div>
            @endif

            <!-- Widget 4: Career & Training Guidance Card (Replaces intrusive ads with institute CTA) -->
            <div class="sidebar-cta-card">
                <div class="sidebar-cta-icon">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
                <h4>Accelerate Your IT Career</h4>
                <p>Learn Full Stack, Data Science, AI, and Cyber Security with 100% hands-on live project training in Dharamshala.</p>
                <a href="{{ url('/contact') }}" class="sidebar-cta-btn">
                    <span>Inquire Now</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

        </aside>

    </div>
</div>

<!-- Copy URL Toast Notification -->
<div id="copyToast" class="toast-copy-notify">
    <i class="fa-solid fa-circle-check"></i>
    <span>Article link copied to clipboard!</span>
</div>

<script>
function copyCurrentUrl() {
    var url = window.location.href;
    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(url).then(showToast);
    } else {
        var tempInput = document.createElement("input");
        tempInput.value = url;
        document.body.appendChild(tempInput);
        tempInput.select();
        document.execCommand("copy");
        document.body.removeChild(tempInput);
        showToast();
    }
}

function showToast() {
    var toast = document.getElementById("copyToast");
    if (toast) {
        toast.classList.add("show");
        setTimeout(function() {
            toast.classList.remove("show");
        }, 2800);
    }
}

document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll(".article-body table").forEach(function(tbl) {
        if (!tbl.closest(".blog-table-wrap")) {
            var wrap = document.createElement("div");
            wrap.className = "blog-table-wrap";
            tbl.parentNode.insertBefore(wrap, tbl);
            wrap.appendChild(tbl);
        }
    });
});
</script>
@endsection
