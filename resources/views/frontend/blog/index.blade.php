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
        <div>BLOGS & ARTICLES</div>
        <p><a href="{{ url('/') }}" style="color:#fff; text-decoration:none;">HOME</a> / <b>BLOGS</b></p>
    </div>
</section>

<section class="blogs-section">
    <div class="container">
        <div class="blog-grid-layout">
            <!-- MAIN BLOG CARDS COLUMN -->
            <div class="blog-main-content">
                @if(!empty($search) || !empty($categorySlug))
                    <div style="margin-bottom: 24px; background: #ffffff; padding: 16px 20px; border-radius: 12px; display: flex; align-items: center; justify-content: space-between; border: 1px solid #e2e8f0; box-shadow: 0 2px 8px rgba(0,0,0,0.03);">
                        <span style="color: #64748b; font-size: 0.95rem;">
                            Showing results for: 
                            <strong style="color: #0f172a;">
                                {{ !empty($search) ? '"' . $search . '"' : '' }}
                                {{ !empty($categorySlug) ? 'Category: ' . $categorySlug : '' }}
                            </strong>
                        </span>
                        <a href="{{ url('/blog') }}" style="color: var(--first-color); font-weight: 600; font-size: 0.85rem; text-decoration: none;">Clear Filter ✕</a>
                    </div>
                @endif

                @if (isset($blogs) && count($blogs) > 0)
                    <div class="blog-col">
                        @foreach ($blogs as $blog)
                            @include('partials.blog-card', ['blog' => $blog])
                        @endforeach
                    </div>
                    
                    @if (method_exists($blogs, 'hasPages') && $blogs->hasPages())
                        <div class="pagination" style="margin-top: 40px; display: flex; justify-content: center;">
                            {{ $blogs->links() }}
                        </div>
                    @endif
                @else
                    <div style="text-align: center; padding: 4rem; background: #ffffff; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); border: 1px solid #e2e8f0;">
                        <i class="fa-regular fa-newspaper" style="font-size: 3rem; color: #cbd5e1; margin-bottom: 16px;"></i>
                        <h3 style="color: #0f172a; font-weight: 700;">No blog posts found</h3>
                        <p style="color: #64748b; margin-top: 8px;">Try adjusting your search query or filter criteria.</p>
                        <a href="{{ url('/blog') }}" class="color-btn" style="display: inline-block; margin-top: 20px; text-decoration: none;">View All Blogs</a>
                    </div>
                @endif
            </div>

            <!-- RIGHT SIDEBAR -->
            <div class="blog-sidebar">
                <!-- Search Widget -->
                <div class="sidebar-widget">
                    <h4>Search Articles</h4>
                    <form action="{{ url('/blog/search') }}" method="GET" class="search-widget-form">
                        <input type="text" name="search" placeholder="Type keywords..." value="{{ $search ?? '' }}">
                        <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
                    </form>
                </div>

                <!-- Categories Widget -->
                @if(isset($categories) && count($categories) > 0)
                <div class="sidebar-widget">
                    <h4>Categories</h4>
                    <ul class="category-list">
                        <li>
                            <a href="{{ url('/blog') }}" class="{{ empty($categorySlug) ? 'active' : '' }}">
                                <span>All Categories</span>
                            </a>
                        </li>
                        @foreach($categories as $cat)
                            @php 
                                $catName = is_object($cat) ? ($cat->name ?? $cat->category) : ($cat['name'] ?? $cat['category'] ?? '');
                                $catSlug = is_object($cat) ? ($cat->slug ?? \Illuminate\Support\Str::slug($catName)) : \Illuminate\Support\Str::slug($catName);
                            @endphp
                            <li>
                                <a href="{{ url('/blog/category/' . $catSlug) }}" class="{{ (isset($categorySlug) && ($categorySlug === $catSlug || $categorySlug === $catName)) ? 'active' : '' }}">
                                    <span>{{ $catName }}</span>
                                    <i class="fa-solid fa-chevron-right" style="font-size: 0.75rem;"></i>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <!-- Recent Posts Widget -->
                @if(isset($recentBlogs) && count($recentBlogs) > 0)
                <div class="sidebar-widget">
                    <h4>Recent Articles</h4>
                    <div class="recent-posts-list">
                        @foreach($recentBlogs as $rec)
                            @php
                                $recSlug = is_object($rec) ? ($rec->slug ?: $rec->id) : ($rec['slug'] ?? $rec['id'] ?? '');
                                $recTitle = is_object($rec) ? $rec->title : ($rec['title'] ?? '');
                                $recImg = is_object($rec) ? $rec->main_image : ($rec['main_image'] ?? '');
                                $recDate = is_object($rec) ? $rec->date_posted : ($rec['date_posted'] ?? '');
                            @endphp
                            <div class="recent-post-item">
                                <div class="recent-post-thumb">
                                    <a href="{{ url('/blog/' . $recSlug) }}">
                                        @if(!empty($recImg))
                                            <img src="{{ asset($recImg) }}" alt="{{ $recTitle }}">
                                        @else
                                            <img src="{{ asset('images/default-blog.jpg') }}" alt="{{ $recTitle }}">
                                        @endif
                                    </a>
                                </div>
                                <div>
                                    <h5 class="recent-post-title">
                                        <a href="{{ url('/blog/' . $recSlug) }}">{{ \Illuminate\Support\Str::limit($recTitle, 50) }}</a>
                                    </h5>
                                    <span class="recent-post-date">
                                        <i class="fa-regular fa-calendar-days"></i> {{ !empty($recDate) ? \Carbon\Carbon::parse($recDate)->format('M d, Y') : '' }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- CTA Banner Widget -->
                <div class="sidebar-widget" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); color: #fff; text-align: center;">
                    <h4 style="color: #fff; ::after{background:#ff5532;}">Need Career Guidance?</h4>
                    <p style="font-size: 0.88rem; color: #cbd5e1; line-height: 1.6; margin-bottom: 20px;">
                        Talk with our tech advisors to select the right IT course for your career growth.
                    </p>
                    <a href="{{ url('/contact') }}" class="color-btn" style="display: block; width: 100%; text-decoration: none; border-radius: 8px; text-align: center;">Contact Advisor</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
