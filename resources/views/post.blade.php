@extends('layouts.app')

@section('title', '<?php echo htmlspecialchars($blog[\'title\']); ?> | Netcoder Technology')
@section('meta_description', '<?php echo htmlspecialchars($blog[\'excerpt\']); ?>')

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
                        <h1><?php echo htmlspecialchars($blog['title']); ?></h1>
                        
                        <div class="article-meta">
                            <span>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                                <?php echo htmlspecialchars($blog['author']); ?>
                            </span>
                            <span>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                                <?php echo date('F d, Y', strtotime($blog['date_posted'])); ?>
                            </span>
                            <?php if(!empty($blog['tags'])): ?>
                            <span>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path><line x1="7" y1="7" x2="7.01" y2="7"></line></svg>
                                <?php echo htmlspecialchars($blog['tags']); ?>
                            </span>
                            <?php endif; ?>
                        </div>
                    </header>

                    <?php if (!empty($blog['main_image'])): ?>
                        <img src="<?php echo htmlspecialchars($blog['main_image']); ?>" alt="<?php echo htmlspecialchars($blog['title']); ?>" class="main-featured-image">
                    <?php endif; ?>

                    <div class="article-body">
                        <?php echo nl2br($blog['main_content']); ?>
                    </div>

                    <?php while($sec = $sections->fetch_assoc()): ?>
                        <div class="content-block">
                            <?php if (!empty($sec['section_title'])): ?>
                                <h2><?php echo htmlspecialchars($sec['section_title']); ?></h2>
                            <?php endif; ?>

                            <?php if (!empty($sec['section_content'])): ?>
                                <div class="article-body">
                                    <?php echo nl2br($sec['section_content']); ?>
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($sec['section_image'])): ?>
                                <img src="<?php echo htmlspecialchars($sec['section_image']); ?>" alt="Section visual" class="section-image">
                            <?php endif; ?>
                        </div>
                    <?php endwhile; ?>

                </article>
            </div>
        </div>
    </div>
@endsection
