@if(isset($blogs) && $blogs->isNotEmpty())
<section class="section blogs latest-blogs" aria-labelledby="latest-blogs-title">
    <div class="container">
        <div class="section-head section-head--compact">
            <div>
                <span class="eyebrow">From our blog</span>
                <h2 class="section-title" id="latest-blogs-title">Latest <b>Blogs</b></h2>
            </div>
            <p class="section-sub">Read the latest articles and insights from our team.</p>
        </div>
        <div class="blog-col">
            @foreach($blogs as $blog)
                @include('partials.blog-card', ['blog' => $blog])
            @endforeach
        </div>
        <div class="button">
            <a href="{{ url('/blog') }}" class="color-btn">Read All Blogs</a>
        </div>
    </div>
</section>
@endif
