@extends('layouts.app')

@section('title', 'Netcoder Technology Blog | Insights on IT Training, Trends, and Tips')
@section('meta_description', 'Explore the Netcoder Technology blog for expert insights on IT training, industry trends, programming, ethical hacking, digital marketing, and more.')
@section('canonical')
    <link rel="canonical" href="{{ url('/blog') }}">
@endsection

@section('content')<!-- Website tracking -->
<script>
window.AisensyConfig = { baseUrl: 'https://backend.aisensy.com' };
!function(a,i,s,e){a.Aisensy=a.Aisensy||{q:[],init:function(){this.q.push(['init'].concat([].slice.call(arguments)))},track:function(){this.q.push(['track'].concat([].slice.call(arguments)))}};
var d=i.createElement(s);d.async=1;d.src=e;var f=i.getElementsByTagName(s)[0];f.parentNode.insertBefore(d,f);
}(window,document,'script','https://d1fviw7lxswn81.cloudfront.net/system/aisensy.min.js');
Aisensy.init('SIG-Pfve4Ixf2Z');
</script>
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
                    <div style="margin-bottom: 24px; background: #ffffff; padding: 16px 20px; border-radius: 12px; display: flex; align-items: center; justify-content: space-between; border: 1px solid #e2e8f0; box-shadow: 0 2px 8px rgba(0,0,0,0.03); flex-wrap: wrap; gap: 10px;">
                        <span style="color: #64748b; font-size: 0.95rem;">
                            Showing results for: 
                            <strong style="color: #0f172a;">
                                {{ !empty($search) ? '"' . $search . '"' : '' }}
                                {{ !empty($categorySlug) ? 'Category: ' . $categorySlug : '' }}
                            </strong>
                        </span>
                        <a href="{{ url('/blog') }}" style="color: #ff5532; font-weight: 700; font-size: 0.85rem; text-decoration: none;">Clear Filter ✕</a>
                    </div>
                @endif

                @if (isset($blogs) && count($blogs) > 0)
                    <div class="blog-col">
                        @foreach ($blogs as $blog)
                            @include('partials.blog-card', ['blog' => $blog])
                        @endforeach
                    </div>
                    
                    @if (method_exists($blogs, 'hasPages') && $blogs->hasPages())
                        <div class="pagination">
                            {{ $blogs->links() }}
                        </div>
                    @endif
                @else
                    <div style="text-align: center; padding: 4.5rem 2rem; background: #ffffff; border-radius: 20px; box-shadow: 0 4px 25px rgba(0,0,0,0.04); border: 1px solid #e2e8f0;">
                        <div style="width: 70px; height: 70px; background: #fff5f2; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; color: #ff5532; font-size: 2rem;">
                            <i class="fa-regular fa-newspaper"></i>
                        </div>
                        <h3 style="color: #0f172a; font-weight: 700; font-family: 'Outfit', sans-serif; font-size: 1.5rem; margin-bottom: 8px;">No Blog Posts Found</h3>
                        <p style="color: #64748b; font-size: 0.95rem; max-width: 420px; margin: 0 auto 24px;">
                            @if(!empty($search) || !empty($categorySlug))
                                No articles matched your current filter criteria. Try searching with different keywords or reset your filter.
                            @else
                                There are no published blog posts right now. Please check back soon for latest IT trends and tutorials!
                            @endif
                        </p>
                        <a href="{{ url('/blog') }}" class="color-btn" style="display: inline-flex; align-items: center; gap: 8px; text-decoration: none; border-radius: 50px; padding: 12px 28px;">
                            <i class="fa-solid fa-rotate-left"></i> View All Articles
                        </a>
                    </div>
                @endif
            </div>

            <!-- RIGHT SIDEBAR -->
            <div class="blog-sidebar">
                <!-- Search Widget -->
                <div class="sidebar-widget">
                    <h4><i class="fa-solid fa-magnifying-glass" style="color: #ff5532;"></i> Search Articles</h4>
                    <form action="{{ url('/blog') }}" method="GET" class="search-widget-form">
                        <input type="text" name="search" placeholder="Type keywords..." value="{{ $search ?? '' }}">
                        <button type="submit" title="Search"><i class="fa-solid fa-magnifying-glass"></i></button>
                    </form>
                </div>

                <!-- Categories Widget -->
                @if(isset($categories) && count($categories) > 0)
                <div class="sidebar-widget">
                    <h4><i class="fa-solid fa-folder-open" style="color: #ff5532;"></i> Categories</h4>
                    <ul class="category-list">
                        <li>
                            <a href="{{ url('/blog') }}" class="{{ empty($categorySlug) ? 'active' : '' }}">
                                <span>All Categories</span>
                                <i class="fa-solid fa-chevron-right" style="font-size: 0.75rem;"></i>
                            </a>
                        </li>
                        @foreach($categories as $cat)
                            @php 
                                $catName = is_object($cat) ? ($cat->name ?? $cat->category) : ($cat['name'] ?? $cat['category'] ?? '');
                                $catSlug = is_object($cat) ? ($cat->slug ?? \Illuminate\Support\Str::slug($catName)) : \Illuminate\Support\Str::slug($catName);
                            @endphp
                            @if(!empty($catName))
                            <li>
                                <a href="{{ url('/blog?category=' . urlencode($catName)) }}" class="{{ (isset($categorySlug) && ($categorySlug === $catSlug || $categorySlug === $catName)) ? 'active' : '' }}">
                                    <span>{{ $catName }}</span>
                                    <i class="fa-solid fa-chevron-right" style="font-size: 0.75rem;"></i>
                                </a>
                            </li>
                            @endif
                        @endforeach
                    </ul>
                </div>
                @endif

                <!-- Recent Posts Widget -->
                @if(isset($recentBlogs) && count($recentBlogs) > 0)
                <div class="sidebar-widget">
                    <h4><i class="fa-solid fa-fire" style="color: #ff5532;"></i> Recent Articles</h4>
                    <div class="recent-posts-list">
                        @foreach($recentBlogs as $rec)
                            @php
                                $recSlug = is_object($rec) ? ($rec->slug ?: $rec->id) : ($rec['slug'] ?? $rec['id'] ?? '');
                                $recTitle = is_object($rec) ? $rec->title : ($rec['title'] ?? '');
                                $recImgUrl = is_object($rec) && method_exists($rec, 'getImageUrlAttribute') 
                                    ? $rec->image_url 
                                    : (is_object($rec) && !empty($rec->main_image) ? asset($rec->main_image) : asset('images/web-dev-blog.jpg'));
                                $recDate = is_object($rec) ? $rec->formatted_date : (isset($rec['date_posted']) ? \Carbon\Carbon::parse($rec['date_posted'])->format('M d, Y') : '');
                            @endphp
                            <div class="recent-post-item">
                                <div class="recent-post-thumb">
                                    <a href="{{ url('/blog/' . $recSlug) }}">
                                        <img src="{{ $recImgUrl }}" alt="{{ $recTitle }}" loading="lazy" onerror="this.onerror=null; this.src='{{ asset('images/web-dev-blog.jpg') }}';" decoding="async">
                                    </a>
                                </div>
                                <div>
                                    <h5 class="recent-post-title">
                                        <a href="{{ url('/blog/' . $recSlug) }}">{{ \Illuminate\Support\Str::limit($recTitle, 48) }}</a>
                                    </h5>
                                    @if(!empty($recDate))
                                        <span class="recent-post-date">
                                            <i class="fa-regular fa-calendar-days"></i> {{ $recDate }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- CTA Banner Widget -->
                <div class="sidebar-widget" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); color: #fff; text-align: center; border-color: #334155;">
                    <div style="width: 50px; height: 50px; background: rgba(255, 85, 50, 0.15); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px; color: #ff5532; font-size: 1.3rem;">
                        <i class="fa-solid fa-headset"></i>
                    </div>
                    <h4 style="color: #fff; border-bottom: none; padding-bottom: 0; justify-content: center; margin-bottom: 8px;">Need Career Guidance?</h4>
                    <p style="font-size: 0.88rem; color: #cbd5e1; line-height: 1.6; margin-bottom: 20px;">
                        Talk with our expert mentors to choose the right IT course for your career growth.
                    </p>
                    <a href="{{ url('/contact') }}" class="color-btn" style="display: block; width: 100%; text-decoration: none; border-radius: 10px; text-align: center; padding: 12px;">Contact Tech Advisor</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
