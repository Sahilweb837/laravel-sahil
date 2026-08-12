@extends('layouts.app')

@section('title', $course->title . ' - Learning Portal | Netcoder')

@section('content')
<style>
    .learn-container { padding: 40px 20px 80px; background: #f8fafc; min-height: 85vh; }
    .learn-grid { display: grid; grid-template-columns: 2.2fr 1fr; gap: 30px; }
    @media (max-width: 990px) { .learn-grid { grid-template-columns: 1fr; } }
    
    .video-card { background: #0f172a; border-radius: 20px; overflow: hidden; box-shadow: 0 15px 35px rgba(0,0,0,0.15); margin-bottom: 25px; }
    .video-wrapper { position: relative; width: 100%; aspect-ratio: 16/9; background: #000; }
    .video-wrapper iframe, .video-wrapper video { width: 100%; height: 100%; border: none; }
    
    .lesson-info { background: #fff; padding: 25px; border-radius: 20px; border: 1px solid #e2e8f0; margin-bottom: 25px; }
    .lesson-title { font-size: 1.5rem; font-weight: 800; color: #0f172a; margin-bottom: 10px; }
    
    .module-card { background: #fff; border-radius: 18px; border: 1px solid #e2e8f0; overflow: hidden; margin-bottom: 20px; }
    .module-header { padding: 18px 22px; background: #f1f5f9; font-weight: 700; font-size: 1.05rem; color: #0f172a; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; }
    .lesson-item { padding: 14px 22px; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center; text-decoration: none; color: #334155; transition: 0.2s ease; }
    .lesson-item:hover { background: #fff9f5; color: #ff5532; }
    .lesson-item.active { background: rgba(255, 85, 50, 0.1); color: #ff5532; font-weight: 700; }
    
    .btn-action-learn { display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; border-radius: 12px; font-weight: 700; text-decoration: none !important; font-size: 0.9rem; }
    .btn-complete { background: #16a34a; color: #fff; }
    .btn-cert { background: linear-gradient(135deg, #ff5532 0%, #e04423 100%); color: #fff; }
</style>

<div class="learn-container container">
    <div style="margin-bottom:25px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:15px;">
        <div>
            <a href="{{ url('/student/dashboard') }}" style="text-decoration:none; color:#ff5532; font-weight:700; font-size:0.9rem;">
                <i class="fa-solid fa-arrow-left"></i> Back to Dashboard
            </a>
            <h1 style="font-size:1.8rem; font-weight:800; color:#0f172a; margin-top:6px;">{{ $course->title }}</h1>
        </div>
        <div>
            <a href="{{ url('/student/certificate/' . $course->id) }}" class="btn-action-learn btn-cert" target="_blank">
                <i class="fa-solid fa-award"></i> View Course Certificate
            </a>
        </div>
    </div>

    @if (session('success'))
        <div style="background:#dcfce7; color:#166534; padding:14px 20px; border-radius:14px; margin-bottom:25px; border:1px solid #bbf7d0; font-weight:600;">
            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
        </div>
    @endif

    <div class="learn-grid">
        <!-- Main Column: Video Player & Lesson Notes -->
        <div>
            <div class="video-card">
                <div class="video-wrapper">
                    <iframe src="{{ $course->preview_video_url ?: 'https://www.youtube.com/embed/pxlXyaw5Hag' }}" allowfullscreen></iframe>
                </div>
            </div>

            <div class="lesson-info">
                <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:15px; margin-bottom:15px;">
                    <h2 class="lesson-title">Lesson 1: Core Fundamentals & Overview</h2>
                    <a href="{{ url('/student/lesson/complete/' . $course->id . '/1') }}" class="btn-action-learn btn-complete">
                        <i class="fa-solid fa-circle-check"></i> Mark Lesson Completed
                    </a>
                </div>
                <p style="color:#64748b; line-height:1.7; font-size:0.95rem;">
                    In this lesson, you learn step-by-step practical implementation for {{ $course->title }}. Follow along with live code examples and complete the assessment quiz below.
                </p>

                <div style="margin-top:20px; padding-top:20px; border-top:1px solid #e2e8f0; display:flex; gap:15px; flex-wrap:wrap;">
                    <a href="{{ url('/student/quiz/1') }}" class="btn-action-learn" style="background:#e0f2fe; color:#0284c7;">
                        <i class="fa-solid fa-clipboard-question"></i> Take Lesson Quiz (10 Qs)
                    </a>
                    <a href="#" onclick="alert('Downloading syllabus PDF notes...')" class="btn-action-learn" style="background:#f1f5f9; color:#334155;">
                        <i class="fa-solid fa-file-pdf"></i> Download PDF Notes
                    </a>
                </div>
            </div>
        </div>

        <!-- Sidebar Column: Syllabus Modules & Lessons List -->
        <div>
            <div class="module-card">
                <div class="module-header">
                    <span><i class="fa-solid fa-bars-staggered"></i> Course Syllabus</span>
                    <span style="font-size:0.8rem; color:#ff5532;">100% Access</span>
                </div>

                @if($course->modules->count() > 0)
                    @foreach($course->modules as $mod)
                    <div style="background:#fafafa; border-bottom:1px solid #e2e8f0; padding:12px 18px; font-weight:700; font-size:0.92rem; color:#0f172a;">
                        {{ $mod->title }}
                    </div>
                        @foreach($mod->lessons as $les)
                        <a href="#" class="lesson-item {{ $loop->first ? 'active' : '' }}">
                            <div>
                                <i class="fa-regular fa-circle-play" style="margin-right:8px;"></i>
                                {{ $les->title }}
                            </div>
                            <span style="font-size:0.75rem; color:#16a34a; font-weight:700;">Ready</span>
                        </a>
                        @endforeach
                    @endforeach
                @else
                    <div class="lesson-item active">
                        <div><i class="fa-regular fa-circle-play" style="margin-right:8px;"></i> Lesson 1: Course Overview</div>
                        <span style="font-size:0.75rem; color:#16a34a;">Unlocked</span>
                    </div>
                    <div class="lesson-item">
                        <div><i class="fa-regular fa-circle-play" style="margin-right:8px;"></i> Lesson 2: Practical Architecture</div>
                        <span style="font-size:0.75rem; color:#16a34a;">Unlocked</span>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
