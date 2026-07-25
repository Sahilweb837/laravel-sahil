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
        
        <form action="blog.php" method="GET" class="blog-filters">
            <div class="filter-group">
                <input type="text" name="search" placeholder="Search blogs by title, keywords..." value="<?php echo htmlspecialchars($search); ?>">
                <input type="hidden" name="category" value="<?php echo htmlspecialchars($category); ?>">
                <button type="submit">Search</button>
            </div>
            <?php if(count($categories) > 0): ?>
            <div class="category-badges">
                <a href="{{ url('/blog') }}" class="cat-badge <?php echo empty($category) ? 'active' : ''; ?>">All</a>
                <?php foreach($categories as $cat): ?>
                    <a href="blog.php?category=<?php echo urlencode($cat['category']); ?>" class="cat-badge <?php echo ($category === $cat['category']) ? 'active' : ''; ?>">
                        <?php echo htmlspecialchars($cat['category']); ?>
                    </a>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </form>

        <?php if (count($blogs) > 0): ?>
            <div class="blog-col">
                <?php foreach ($blogs as $blog): ?>
                <div class="blog-card">
                    <a href="post.php?id=<?php echo $blog['id']; ?>">
                        <?php if (!empty($blog['main_image'])): ?>
                            <img src="<?php echo htmlspecialchars($blog['main_image']); ?>" alt="<?php echo htmlspecialchars($blog['title']); ?>">
                        <?php else: ?>
                            <div style="height:220px; background:#f0f0f0; display:flex; align-items:center; justify-content:center; color:#999;">
                                <img src="{{ asset('images/') }}/default-blog.jpg" alt="Default Blog" style="object-fit:cover; height:100%;">
                            </div>
                        <?php endif; ?>
                    </a>
                    
                    <div class="blog-card-content">
                        <div style="margin-bottom: 10px;">
                            <?php 
                            if(!empty($blog['tags'])) {
                                $tags = explode(',', $blog['tags']);
                                foreach ($tags as $tag):
                                    if (trim($tag)):
                            ?>
                                    <small>#<?php echo trim($tag); ?></small>
                            <?php 
                                    endif;
                                endforeach; 
                            }
                            ?>
                        </div>

                        <h5>
                            <a href="post.php?id=<?php echo $blog['id']; ?>">
                                <?php echo htmlspecialchars($blog['title']); ?>
                            </a>
                        </h5>
                        
                        <?php if (!empty($blog['excerpt'])): ?>
                            <p class="blog-excerpt">
                                <?php echo htmlspecialchars(substr($blog['excerpt'], 0, 120)); ?>...
                            </p>
                        <?php endif; ?>
                        
                        <div class="blog-meta">
                            By <?php echo htmlspecialchars($blog['author']); ?> | 
                            <?php echo date('M d, Y', strtotime($blog['date_posted'])); ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div style="text-align: center; padding: 4rem; color: #888;">
                <h3>No blog posts found.</h3>
                <p>Check back later for updates!</p>
            </div>
        <?php endif; ?>
        
        <?php if ($total_pages > 1): ?>
        <div class="pagination">
            <?php if ($page > 1): ?>
                <a href="blog.php?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>&category=<?php echo urlencode($category); ?>">Previous</a>
            <?php endif; ?>
            
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <a href="blog.php?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&category=<?php echo urlencode($category); ?>" class="<?php echo ($i === $page) ? 'active' : ''; ?>"><?php echo $i; ?></a>
            <?php endfor; ?>
            
            <?php if ($page < $total_pages): ?>
                <a href="blog.php?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>&category=<?php echo urlencode($category); ?>">Next</a>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
@endsection
