<div class="stats-grid" id="statsGrid">
    <!-- Blog Stats -->
    <div class="stat-card">
        <div class="stat-icon stat-orange"><i class="fa-solid fa-square-rss"></i></div>
        <div class="stat-details">
            <h3>{{ $totalBlogs }}</h3>
            <p>Published Articles</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon stat-purple"><i class="fa-solid fa-layer-group"></i></div>
        <div class="stat-details">
            <h3>{{ $totalSections }}</h3>
            <p>Content Sections</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon stat-indigo"><i class="fa-solid fa-eye"></i></div>
        <div class="stat-details">
            <h3>{{ number_format($totalViews) }}</h3>
            <p>Total Views</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon stat-teal"><i class="fa-solid fa-tags"></i></div>
        <div class="stat-details">
            <h3>{{ $totalTags }}</h3>
            <p>Unique Tags</p>
        </div>
    </div>

    <!-- LMS & DB Stats -->
    <div class="stat-card">
        <div class="stat-icon stat-orange"><i class="fa-solid fa-users"></i></div>
        <div class="stat-details">
            <h3>{{ $dbStats['users'] }}</h3>
            <p>Registered Users</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon stat-purple"><i class="fa-solid fa-graduation-cap"></i></div>
        <div class="stat-details">
            <h3>{{ $dbStats['courses'] }}</h3>
            <p>Total Courses</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon stat-indigo"><i class="fa-solid fa-user-graduate"></i></div>
        <div class="stat-details">
            <h3>{{ $dbStats['enrollments'] }}</h3>
            <p>Enrollments</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon stat-teal"><i class="fa-solid fa-certificate"></i></div>
        <div class="stat-details">
            <h3>{{ $dbStats['certificates'] }}</h3>
            <p>Certificates Issued</p>
        </div>
    </div>

    <!-- Feedback Stats -->
    <div class="stat-card">
        <div class="stat-icon stat-orange"><i class="fa-solid fa-comment-dots"></i></div>
        <div class="stat-details">
            <h3>{{ $totalFeedbacks }}</h3>
            <p>Feedback Submissions</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon stat-green"><i class="fa-solid fa-face-smile"></i></div>
        <div class="stat-details">
            <h3>{{ $satisfiedCount }}</h3>
            <p>Satisfied Responses</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon stat-red"><i class="fa-solid fa-face-frown"></i></div>
        <div class="stat-details">
            <h3>{{ $dissatisfiedCount }}</h3>
            <p>Dissatisfied Responses</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon stat-teal"><i class="fa-solid fa-database"></i></div>
        <div class="stat-details">
            <h3>{{ count($backups) }}</h3>
            <p>Available Backups</p>
        </div>
    </div>
</div>