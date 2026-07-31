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
                @include('partials.blog-card', ['blog' => $blog])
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
