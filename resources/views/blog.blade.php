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
                    @include('partials.blog-card', ['blog' => $blog])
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
