@extends('layouts.app')

@section('title', ($blog->title ?? 'Blog Post') . ' | Netcoder Technology')
@section('meta_description', $blog->excerpt ?? '')

@section('content')
<div class="blog-detail-page">
    <div class="container">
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
                    
                    <div class="article-meta">
                        @if(!empty($blog->author))
                        <span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                            {{ $blog->author }}
                        </span>
                        @endif
                        @if(!empty($blog->date_posted))
                        <span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                            {{ \Carbon\Carbon::parse($blog->date_posted)->format('F d, Y') }}
                        </span>
                        @endif
                        @if(!empty($blog->tags))
                        <span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path><line x1="7" y1="7" x2="7.01" y2="7"></line></svg>
                            {{ $blog->tags }}
                        </span>
                        @endif
                    </div>
                </header>

                @if(!empty($blog->main_image))
                    <img src="{{ asset($blog->main_image) }}" alt="{{ $blog->title }}" class="main-featured-image">
                @endif

                <div class="article-body">
                    {!! nl2br(e($blog->main_content)) !!}
                </div>

                @if($blog->sections && $blog->sections->count() > 0)
                    @foreach($blog->sections as $sec)
                        <div class="content-block">
                            @if(!empty($sec->section_title))
                                <h2>{{ $sec->section_title }}</h2>
                            @endif

                            @if(!empty($sec->section_content))
                                <div class="article-body">
                                    {!! nl2br(e($sec->section_content)) !!}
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
