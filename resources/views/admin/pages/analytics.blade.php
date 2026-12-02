{{-- ============================================================
     ANALYTICS PAGE
     ============================================================ --}}
<div class="panel">
    <div class="panel-header">
        <h2><i class="fa-solid fa-chart-line" style="color: var(--indigo);"></i> Database Analytics & Views</h2>
    </div>
    
    <div class="stats-grid" style="margin-bottom: 30px;">
        <div class="stat-card">
            <div class="stat-icon stat-indigo"><i class="fa-solid fa-square-rss"></i></div>
            <div class="stat-details">
                <h3>{{ $totalBlogs }}</h3>
                <p>Published Articles</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon stat-purple"><i class="fa-solid fa-eye"></i></div>
            <div class="stat-details">
                <h3>{{ number_format($totalViews) }}</h3>
                <p>Total Views</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon stat-orange"><i class="fa-solid fa-user"></i></div>
            <div class="stat-details">
                <h3>{{ $uniqueAuthors }}</h3>
                <p>Unique Authors</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon stat-teal"><i class="fa-solid fa-tags"></i></div>
            <div class="stat-details">
                <h3>{{ $totalTags }}</h3>
                <p>Unique Tags</p>
            </div>
        </div>
    </div>
    
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
        {{-- Top Articles --}}
        <div class="panel">
            <div class="panel-header">
                <h2><i class="fa-solid fa-trophy" style="color: #f59e0b;"></i> Top Articles by Views</h2>
            </div>
            <div class="blogs-table-card">
                @forelse($topBlogs as $index => $blog)
                    <div class="blog-row-item" style="padding: 14px 20px;">
                        <div style="display: flex; align-items: center; gap: 12px; flex: 1;">
                            <span style="width: 32px; height: 32px; border-radius: 50%; background: {{ $index < 3 ? 'linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%)' : 'var(--border-color)' }}; display: flex; align-items: center; justify-content: center; font-weight: 700; color: {{ $index < 3 ? 'white' : 'var(--text-muted)' }}; font-size: 0.85rem;">{{ $index + 1 }}</span>
                            <div>
                                <div style="font-weight: 600; font-size: 0.9rem;">{{ $blog->title }}</div>
                                <div style="font-size: 0.78rem; color: var(--text-muted);">{{ $blog->category }} • {{ $blog->author }}</div>
                            </div>
                        </div>
                        <span class="badge-views"><i class="fa-solid fa-eye"></i> {{ number_format($blog->views) }}</span>
                        <span class="status-badge {{ $blog->status === 'published' ? 'status-published' : 'status-draft' }}">{{ ucfirst($blog->status) }}</span>
                    </div>
                @empty
                    <div style="padding: 40px 20px; text-align: center; color: var(--text-muted);">No published articles yet</div>
                @endforelse
            </div>
        </div>
        
        {{-- Category Distribution --}}
        <div class="panel">
            <div class="panel-header">
                <h2><i class="fa-solid fa-chart-pie" style="color: var(--purple);"></i> Articles by Category</h2>
            </div>
            <div class="blogs-table-card">
                @php
                    $categories = $blogs->groupBy('category')->map->count()->sortDesc();
                @endphp
                @foreach($categories as $category => $count)
                    <div class="blog-row-item" style="padding: 14px 20px; justify-content: flex-start;">
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div style="width: 12px; height: 12px; border-radius: 3px; background: var(--primary-gradient);"></div>
                            <span style="font-weight: 500;">{{ $category }}</span>
                        </div>
                        <div style="margin-left: auto; display: flex; align-items: center; gap: 12px;">
                            <span class="badge-views">{{ $count }} articles</span>
                            <div style="width: 100px; height: 8px; background: var(--border-color); border-radius: 4px; overflow: hidden;">
                                <div style="width: {{ $totalBlogs > 0 ? (($count / $totalBlogs) * 100) : 0 }}%; height: 100%; background: var(--primary-gradient); border-radius: 4px; transition: width 0.5s ease;"></div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    
    {{-- LMS Stats --}}
    <div class="panel" style="margin-top: 24px;">
        <div class="panel-header">
            <h2><i class="fa-solid fa-database" style="color: var(--teal);"></i> Database Statistics</h2>
        </div>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px;">
            @php
                $iconMap = [
                    'users' => 'users',
                    'courses' => 'graduation-cap',
                    'enrollments' => 'user-graduate',
                    'scholarship_test_attempts' => 'clipboard-check',
                    'scholarship_questions' => 'circle-question',
                    'training_applications' => 'user-plus',
                    'orders' => 'shopping-cart',
                    'payments' => 'credit-card',
                    'certificates' => 'certificate',
                ];
                $colorMap = [
                    'users' => 'indigo',
                    'courses' => 'indigo',
                    'enrollments' => 'orange',
                    'scholarship_test_attempts' => 'teal',
                    'scholarship_questions' => 'indigo',
                    'training_applications' => 'orange',
                    'orders' => 'teal',
                    'payments' => 'teal',
                    'certificates' => 'teal',
                ];
                $labelMap = [
                    'scholarship_test_attempts' => 'Scholarship Test Table',
                    'scholarship_questions' => 'Question Bank',
                    'training_applications' => 'Training Leads',
                ];
            @endphp
            @foreach($dbStats as $key => $value)
                @if(in_array($key, ['php_version', 'db_name'], true))
                    @continue
                @endif
                <div class="stat-card" style="padding: 16px 20px;">
                    <div class="stat-icon stat-{{ $colorMap[$key] ?? 'teal' }}">
                        <i class="fa-solid fa-{{ $iconMap[$key] ?? 'database' }}"></i>
                    </div>
                    <div class="stat-details">
                        <h3>{{ is_numeric($value) ? number_format($value) : $value }}</h3>
                        <p>{{ $labelMap[$key] ?? ucfirst(str_replace('_', ' ', $key)) }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>