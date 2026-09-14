@extends('layouts.app')

@section('title', 'Student Portal - Netcoder Learning Platform')

@section('content')
<style>
    .student-dashboard {
        padding: 50px 20px 80px;
        background: #f8fafc;
        min-height: 80vh;
    }
    .dash-header {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        color: #ffffff;
        padding: 35px 30px;
        border-radius: 20px;
        margin-bottom: 35px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 20px;
    }
    .dash-user-info {
        display: flex;
        align-items: center;
        gap: 20px;
    }
    .dash-avatar {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        border: 3px solid #ff5532;
        object-fit: cover;
    }
    .dash-card {
        background: #ffffff;
        border-radius: 18px;
        padding: 28px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 20px rgba(0,0,0,0.03);
        margin-bottom: 30px;
    }
    .dash-card-title {
        font-size: 1.3rem;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .dash-card-title i {
        color: #ff5532;
    }
    .prog-bar-wrap {
        height: 10px;
        background: #f1f5f9;
        border-radius: 100px;
        overflow: hidden;
        margin: 12px 0;
    }
    .prog-bar-fill {
        height: 100%;
        background: linear-gradient(90deg, #ff5532, #ff8c69);
        border-radius: 100px;
    }
    .grid-dashboard {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 30px;
    }
    @media (max-width: 980px) {
        .grid-dashboard { grid-template-columns: 1fr; }
    }
    .course-portal-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
        gap: 20px;
        margin-top: 15px;
    }
    .portal-course-card {
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        overflow: hidden;
        background: #fff;
        transition: 0.3s ease;
    }
    .portal-course-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        border-color: #ff5532;
    }
    .portal-course-thumb {
        width: 100%;
        height: 140px;
        object-fit: cover;
    }
</style>

<div class="student-dashboard container">
    <!-- Header Banner -->
    <div class="dash-header">
        <div class="dash-user-info">
            <img src="{{ asset($user->avatar ?? 'images/abhishek.png') }}" class="dash-avatar" alt="User Avatar" loading="lazy" decoding="async">
            <div>
                <h1 style="font-size:1.8rem; font-weight:800; margin:0;">Welcome, {{ $user->name ?? 'Student' }}! 👋</h1>
                <p style="color:#cbd5e1; margin:4px 0 0; font-size:0.95rem;">
                    Mobile: <strong>{{ $user->phone ?? 'Registered' }}</strong> | Email: <strong>{{ $user->email ?? 'student@example.com' }}</strong>
                </p>
            </div>
        </div>
        <div>
            <a href="{{ url('/auth/logout') }}" class="btn-demo-course" style="text-decoration:none !important; background:rgba(255,255,255,0.15); color:#fff; padding:10px 20px; border-radius:12px; border:1px solid rgba(255,255,255,0.2);"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </div>
    </div>

    <!-- Alert Notifications -->
    @if (session('success'))
        <div style="background:#dcfce7; color:#166534; padding:14px 20px; border-radius:14px; margin-bottom:25px; border:1px solid #bbf7d0; font-weight:600;">
            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div style="background:#fee2e2; color:#991b1b; padding:14px 20px; border-radius:14px; margin-bottom:25px; border:1px solid #fecaca; font-weight:600;">
            <i class="fa-solid fa-circle-xmark"></i> {{ session('error') }}
        </div>
    @endif

    <div class="grid-dashboard">
        <!-- Main Column: Enrolled Courses & Portal Courses Added by Admin -->
        <div>
            <div class="dash-card">
                <h2 class="dash-card-title"><i class="fa-solid fa-book-open-reader"></i> My Enrolled Courses</h2>
                
                @if(count($enrollments) > 0)
                    @foreach($enrollments as $item)
                    <div style="padding:18px; border:1px solid #f1f5f9; border-radius:14px; margin-bottom:16px; background:#fff;">
                        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
                            <div>
                                <h3 style="font-size:1.15rem; font-weight:700; color:#0f172a; margin:0;">{{ $item->course->title ?? 'Course' }}</h3>
                                <span style="font-size:0.8rem; color:#64748b;">Enrolled: {{ $item->enrolled_at ? $item->enrolled_at->format('M d, Y') : 'Active' }}</span>
                            </div>
                            <a href="{{ url('/fullstack-web-development') }}" class="btn-view-course" style="padding:8px 18px; font-size:0.85rem;">Access Course Lessons <i class="fa-solid fa-play"></i></a>
                        </div>
                        <div class="prog-bar-wrap">
                            <div class="prog-bar-fill" style="width: 60%;"></div>
                        </div>
                        <div style="font-size:0.82rem; color:#64748b; font-weight:600;">60% Progress (Completed)</div>
                    </div>
                    @endforeach
                @else
                    <div style="padding:20px; background:#f8fafc; border-radius:14px; border:1px dashed #cbd5e1; text-align:center;">
                        <h4 style="font-size:1.05rem; font-weight:700; color:#0f172a; margin:0;">No Active Enrollment Yet</h4>
                        <p style="color:#64748b; font-size:0.85rem; margin-top:4px;">Click "Enroll Now" on any available course below to start learning immediately.</p>
                    </div>
                @endif
            </div>

            <!-- Portal Online Courses Added by Admin for Sale/Enrollment -->
            <div class="dash-card">
                <h2 class="dash-card-title"><i class="fa-solid fa-laptop-code"></i> Platform Online Portal Courses (Added by Admin)</h2>
                
                @if(isset($allCourses) && count($allCourses) > 0)
                <div class="course-portal-grid">
                    @foreach($allCourses as $c)
                    <div class="portal-course-card">
                        <img src="{{ asset($c->thumbnail ?: 'images/full-stact-development.png') }}" class="portal-course-thumb" alt="{{ $c->title }}" loading="lazy" decoding="async">
                        <div style="padding:15px;">
                            <h4 style="font-size:0.95rem; font-weight:700; margin-bottom:6px; color:#0f172a;">{{ $c->title }}</h4>
                            <div style="display:flex; justify-content:space-between; align-items:center; margin-top:10px;">
                                <div>
                                    <span style="font-weight:800; color:#ff5532; font-size:1rem;">₹{{ number_format($c->sale_price ?: $c->price) }}</span>
                                    @if($c->sale_price && $c->sale_price < $c->price)
                                        <small style="text-decoration:line-through; color:#94a3b8; margin-left:4px;">₹{{ number_format($c->price) }}</small>
                                    @endif
                                </div>
                                <a href="{{ url('/student/enroll/' . $c->id) }}" class="btn-view-course" style="padding:6px 14px; font-size:0.8rem; background:linear-gradient(135deg, #ff5532 0%, #e04423 100%); color:#fff; border-radius:8px;">Enroll Now <i class="fa-solid fa-cart-shopping"></i></a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <p style="color:#64748b; font-size:0.9rem;">No extra courses published by admin yet.</p>
                @endif
            </div>

            <!-- Quiz Attempts -->
            <div class="dash-card">
                <h2 class="dash-card-title"><i class="fa-solid fa-clipboard-check"></i> Recent Quiz Results</h2>
                <div style="padding:16px; background:#f8fafc; border-radius:12px; border:1px solid #e2e8f0; display:flex; justify-content:space-between; align-items:center;">
                    <div>
                        <h4 style="font-size:1rem; font-weight:700; margin:0; color:#0f172a;">JavaScript ES6 Assessment Quiz</h4>
                        <span style="font-size:0.8rem; color:#16a34a; font-weight:700;">Score: 8/10 (80%) • PASSED</span>
                    </div>
                    <span class="duration-badge" style="background:#dcfce7; color:#15803d; padding:4px 10px; border-radius:12px; font-size:12px;">Passed</span>
                </div>
            </div>
        </div>

        <!-- Sidebar Column: User Profile Editor & Live Classes -->
        <div>
            <!-- Profile Info & Edit Card -->
            <div class="dash-card">
                <h2 class="dash-card-title"><i class="fa-solid fa-id-card"></i> My Student Profile</h2>
                <form action="{{ url('/student/profile/update') }}" method="POST">
                    @csrf
                    <div style="margin-bottom:12px;">
                        <label style="font-size:11px; font-weight:700; color:#64748b; display:block; margin-bottom:4px;">FULL NAME</label>
                        <input type="text" name="name" value="{{ $user->name ?? 'Student' }}" style="width:100%; padding:10px; border-radius:8px; border:1px solid #cbd5e1; font-size:0.9rem;">
                    </div>
                    <div style="margin-bottom:12px;">
                        <label style="font-size:11px; font-weight:700; color:#64748b; display:block; margin-bottom:4px;">QUALIFICATION</label>
                        <input type="text" name="qualification" value="{{ $profile->qualification ?? 'IT Student' }}" placeholder="e.g. BCA / B.Tech" style="width:100%; padding:10px; border-radius:8px; border:1px solid #cbd5e1; font-size:0.9rem;">
                    </div>
                    <div style="margin-bottom:12px;">
                        <label style="font-size:11px; font-weight:700; color:#64748b; display:block; margin-bottom:4px;">CITY / LOCATION</label>
                        <input type="text" name="city" value="{{ $profile->city ?? 'Dharamshala' }}" placeholder="e.g. Dharamshala" style="width:100%; padding:10px; border-radius:8px; border:1px solid #cbd5e1; font-size:0.9rem;">
                    </div>
                    <button type="submit" style="width:100%; padding:10px; background:#0f172a; color:#fff; border:none; border-radius:8px; font-weight:700; cursor:pointer;">Update Profile</button>
                </form>
            </div>

            <div class="dash-card">
                <h2 class="dash-card-title"><i class="fa-solid fa-video"></i> Upcoming Live Classes</h2>
                <div style="padding:16px; background:#fff9f5; border:1px solid rgba(255,85,50,0.2); border-radius:12px; margin-bottom:15px;">
                    <span style="font-size:0.75rem; font-weight:700; color:#ff5532; text-transform:uppercase;">TODAY • 7:00 PM</span>
                    <h4 style="font-size:0.95rem; font-weight:700; margin:4px 0; color:#0f172a;">React.js Live Code Review</h4>
                    <p style="font-size:0.82rem; color:#64748b; margin-bottom:10px;">Interactive doubt clearing session.</p>
                    <a href="https://meet.google.com" target="_blank" class="btn-view-course" style="display:block; text-align:center; font-size:0.85rem; padding:8px;">Join Live Class <i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                </div>
            </div>

            <div class="dash-card">
                <h2 class="dash-card-title"><i class="fa-solid fa-certificate"></i> Training Certificates</h2>
                <div style="padding:16px; background:#f8fafc; border-radius:12px; border:1px solid #e2e8f0; text-align:center;">
                    <i class="fa-solid fa-award" style="font-size:2rem; color:#eab308; margin-bottom:8px;"></i>
                    <h4 style="font-size:0.92rem; font-weight:700; margin:0; color:#0f172a;">Official Certificate</h4>
                    <p style="font-size:0.78rem; color:#64748b; margin-top:4px;">Unlocked upon 100% course syllabus completion.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
