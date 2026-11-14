@extends('admin.layout')

@section('page_title', 'Online Video Courses & Video Uploads')
@section('page_subtitle', 'Upload, manage, and publish online video courses with programming language tags and video streaming')

@section('top_actions')
    <button type="button" class="btn-primary" onclick="openModal('addOnlineCourseModal')">
        <i class="fa-solid fa-cloud-arrow-up"></i>
        <span>Upload Online Video Course</span>
    </button>
@endsection

@section('content')
    <!-- KPI Metrics -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 16px; margin-bottom: 24px;">
        <div class="glass-card" style="padding: 1.25rem; display: flex; align-items: center; gap: 16px;">
            <div style="width: 48px; height: 48px; border-radius: 12px; background: rgba(255, 85, 50, 0.12); color: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 1.35rem;">
                <i class="fa-solid fa-play"></i>
            </div>
            <div>
                <div style="font-size: 1.55rem; font-weight: 800; color: var(--text-main); line-height: 1.2;">{{ $stats['total'] }}</div>
                <div style="font-size: 0.8rem; color: var(--text-dim); font-weight: 600;">Total Online Courses</div>
            </div>
        </div>

        <div class="glass-card" style="padding: 1.25rem; display: flex; align-items: center; gap: 16px;">
            <div style="width: 48px; height: 48px; border-radius: 12px; background: rgba(16, 185, 129, 0.12); color: #10b981; display: flex; align-items: center; justify-content: center; font-size: 1.35rem;">
                <i class="fa-solid fa-gift"></i>
            </div>
            <div>
                <div style="font-size: 1.55rem; font-weight: 800; color: #10b981; line-height: 1.2;">{{ $stats['free'] }}</div>
                <div style="font-size: 0.8rem; color: var(--text-dim); font-weight: 600;">100% Free Video Courses</div>
            </div>
        </div>

        <div class="glass-card" style="padding: 1.25rem; display: flex; align-items: center; gap: 16px;">
            <div style="width: 48px; height: 48px; border-radius: 12px; background: rgba(56, 189, 248, 0.12); color: #0284c7; display: flex; align-items: center; justify-content: center; font-size: 1.35rem;">
                <i class="fa-solid fa-code"></i>
            </div>
            <div>
                <div style="font-size: 1.55rem; font-weight: 800; color: var(--text-main); line-height: 1.2;">{{ $stats['languages'] }}</div>
                <div style="font-size: 0.8rem; color: var(--text-dim); font-weight: 600;">Programming Languages</div>
            </div>
        </div>

        <div class="glass-card" style="padding: 1.25rem; display: flex; align-items: center; gap: 16px;">
            <div style="width: 48px; height: 48px; border-radius: 12px; background: rgba(245, 158, 11, 0.12); color: #f59e0b; display: flex; align-items: center; justify-content: center; font-size: 1.35rem;">
                <i class="fa-solid fa-cart-shopping"></i>
            </div>
            <div>
                <div style="font-size: 1.55rem; font-weight: 800; color: var(--text-main); line-height: 1.2;">{{ $stats['paid'] }}</div>
                <div style="font-size: 0.8rem; color: var(--text-dim); font-weight: 600;">Premium Career Courses</div>
            </div>
        </div>
    </div>

    <!-- Filter Toolbar -->
    <div class="glass-card" style="margin-bottom: 24px; padding: 1.2rem;">
        <form method="GET" action="{{ route('admin.online-courses') }}" style="display: flex; gap: 14px; flex-wrap: wrap; align-items: center; justify-content: space-between;">
            <div style="display: flex; gap: 12px; flex-wrap: wrap; align-items: center; flex: 1;">
                <div style="position: relative; min-width: 260px; flex: 1;">
                    <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--text-dim); font-size: 0.9rem;"></i>
                    <input type="text" name="search" class="form-control" style="padding-left: 38px;" placeholder="Search online course title, language, or topic..." value="{{ request('search') }}">
                </div>

                <div style="min-width: 190px;">
                    <select name="language" class="form-control" onchange="this.form.submit()">
                        <option value="all">All Programming Languages</option>
                        @foreach(['Python', 'JavaScript', 'Java', 'C++', 'PHP', 'Go', 'Rust'] as $l)
                            <option value="{{ $l }}" {{ request('language') == $l ? 'selected' : '' }}>{{ $l }}</option>
                        @endforeach
                    </select>
                </div>

                <div style="min-width: 150px;">
                    <select name="pricing" class="form-control" onchange="this.form.submit()">
                        <option value="">All Pricing</option>
                        <option value="free" {{ request('pricing') == 'free' ? 'selected' : '' }}>Free Only</option>
                        <option value="paid" {{ request('pricing') == 'paid' ? 'selected' : '' }}>Paid Only</option>
                    </select>
                </div>
            </div>

            <div style="display: flex; gap: 8px;">
                <button type="submit" class="btn-secondary">
                    <i class="fa-solid fa-filter"></i>
                    <span>Filter</span>
                </button>
                @if(request('search') || request('language') || request('pricing'))
                    <a href="{{ route('admin.online-courses') }}" class="btn-secondary" style="color: var(--accent-rose);">
                        <i class="fa-solid fa-xmark"></i> Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Courses Grid & Table -->
    <div class="glass-card">
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Online Video Course</th>
                        <th>Language</th>
                        <th>Video Source</th>
                        <th>Lessons & Duration</th>
                        <th>Pricing</th>
                        <th>Live Batch Support</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($onlineCourses as $course)
                        <tr>
                            <td>
                                <div style="display: flex; align-items: center; gap: 14px;">
                                    <div style="position: relative; width: 56px; height: 56px; border-radius: 12px; overflow: hidden; flex-shrink: 0; border: 1px solid var(--card-border); background: #0f172a;">
                                        <img src="{{ $course->thumbnail ?: 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=800' }}" alt="" style="width: 100%; height: 100%; object-fit: cover;">
                                        <button type="button" onclick="previewVideo('{{ $course->video_playback_url }}', '{{ addslashes($course->title) }}')" style="position: absolute; inset: 0; background: rgba(0,0,0,0.4); border: none; color: #ffffff; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; transition: background 0.2s;">
                                            <i class="fa-solid fa-circle-play"></i>
                                        </button>
                                    </div>
                                    <div>
                                        <div style="font-weight: 750; color: var(--text-main); font-size: 0.94rem; max-width: 320px; line-height: 1.3;">
                                            {{ $course->title }}
                                        </div>
                                        <div style="font-size: 0.75rem; color: var(--text-dim); margin-top: 2px;">
                                            Instructor: <strong style="color: var(--text-main);">{{ $course->instructor_name }}</strong> &bull; Level: {{ $course->level }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @php
                                    $langColors = [
                                        'Python' => ['bg' => 'rgba(56, 189, 248, 0.15)', 'color' => '#0284c7'],
                                        'JavaScript' => ['bg' => 'rgba(234, 179, 8, 0.15)', 'color' => '#ca8a04'],
                                        'Java' => ['bg' => 'rgba(239, 68, 68, 0.15)', 'color' => '#dc2626'],
                                        'C++' => ['bg' => 'rgba(99, 102, 241, 0.15)', 'color' => '#4f46e5'],
                                        'PHP' => ['bg' => 'rgba(168, 85, 247, 0.15)', 'color' => '#9333ea'],
                                        'Go' => ['bg' => 'rgba(20, 184, 166, 0.15)', 'color' => '#0d9488'],
                                    ];
                                    $cStyle = $langColors[$course->programming_language] ?? ['bg' => 'rgba(255, 85, 50, 0.12)', 'color' => 'var(--primary)'];
                                @endphp
                                <span class="badge" style="background: {{ $cStyle['bg'] }}; color: {{ $cStyle['color'] }}; font-weight: 750; font-size: 0.8rem; padding: 4px 10px;">
                                    <i class="fa-solid fa-code" style="font-size: 0.7rem; margin-right: 4px;"></i>{{ $course->programming_language }}
                                </span>
                            </td>
                            <td>
                                @if($course->video_file)
                                    <span style="display: inline-flex; align-items: center; gap: 6px; font-size: 0.82rem; color: #10b981; font-weight: 600;">
                                        <i class="fa-solid fa-file-video"></i> Uploaded MP4
                                    </span>
                                @else
                                    <a href="{{ $course->video_url }}" target="_blank" style="text-decoration: none; display: inline-flex; align-items: center; gap: 6px; font-size: 0.82rem; color: #38bdf8; font-weight: 600;">
                                        <i class="fa-solid fa-link"></i> External Video Stream
                                    </a>
                                @endif
                            </td>
                            <td style="font-size: 0.82rem;">
                                <div><i class="fa-regular fa-clock" style="color: var(--text-dim);"></i> {{ $course->duration_hours }}</div>
                                <div style="color: var(--text-dim); margin-top: 2px;">{{ $course->total_lessons }} video lectures</div>
                            </td>
                            <td>
                                @if($course->is_free)
                                    <span class="badge badge-status" style="background: rgba(16, 185, 129, 0.15); color: #10b981; font-weight: 800;">
                                        FREE ACCESS
                                    </span>
                                @else
                                    <div style="font-weight: 800; color: var(--primary); font-size: 0.95rem;">
                                        ₹{{ number_format($course->price) }}
                                    </div>
                                    @if($course->original_price > $course->price)
                                        <div style="font-size: 0.72rem; color: var(--text-dim); text-decoration: line-through;">
                                            ₹{{ number_format($course->original_price) }}
                                        </div>
                                    @endif
                                @endif
                            </td>
                            <td>
                                @if($course->has_live_option)
                                    <span style="display: inline-flex; align-items: center; gap: 5px; font-size: 0.78rem; font-weight: 750; color: #10b981;">
                                        <i class="fa-solid fa-circle-check"></i> Live Batch Eligible
                                    </span>
                                @else
                                    <span style="font-size: 0.78rem; color: var(--text-dim);">Self-Paced Only</span>
                                @endif
                            </td>
                            <td style="text-align: right;">
                                <div style="display: flex; gap: 6px; justify-content: flex-end;">
                                    <button type="button" class="btn-secondary" style="padding: 6px 10px;" onclick="previewVideo('{{ $course->video_playback_url }}', '{{ addslashes($course->title) }}')" title="Watch Video">
                                        <i class="fa-solid fa-play"></i>
                                    </button>
                                    <button type="button" class="btn-secondary" style="padding: 6px 10px;" onclick="openEditModal({{ $course->id }})" title="Edit Online Course">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </button>
                                    <form action="{{ route('admin.online-courses.delete', $course->id) }}" method="POST" onsubmit="return confirm('Delete this online course permanently?');" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn-secondary" style="padding: 6px 10px; color: var(--accent-rose);" title="Delete Course">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 48px; color: var(--text-dim);">
                                <i class="fa-solid fa-circle-play" style="font-size: 2.5rem; margin-bottom: 12px; opacity: 0.4;"></i>
                                <div style="font-weight: 700; font-size: 1rem; color: var(--text-main);">No Online Courses Found</div>
                                <p style="font-size: 0.85rem; margin-top: 4px;">Click the button below to upload your first online video course.</p>
                                <button type="button" class="btn-primary" onclick="openModal('addOnlineCourseModal')" style="margin-top: 14px;">
                                    <i class="fa-solid fa-cloud-arrow-up"></i> Upload Online Course
                                </button>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($onlineCourses->hasPages())
            <div style="padding: 1.2rem; border-top: 1px solid var(--card-border);">
                {{ $onlineCourses->links() }}
            </div>
        @endif
    </div>

    <!-- ═══════════════════════════════════════════════════════
         MODAL 1: ADD ONLINE COURSE (UPLOAD VIDEO & DETAILS)
    ════════════════════════════════════════════════════════════ -->
    <div class="modal" id="addOnlineCourseModal">
        <div class="modal-dialog" style="max-width: 680px;">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title">Upload Online Video Course</h3>
                    <button type="button" class="modal-close" onclick="closeModal('addOnlineCourseModal')">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
                <form action="{{ route('admin.online-courses.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body" style="display: flex; flex-direction: column; gap: 16px;">
                        
                        <div class="form-group">
                            <label class="form-label">Course Title <span style="color:var(--primary)">*</span></label>
                            <input type="text" name="title" class="form-control" placeholder="e.g. Complete Python for Data Science & AI" required>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                            <div class="form-group">
                                <label class="form-label">Programming Language <span style="color:var(--primary)">*</span></label>
                                <select name="programming_language" class="form-control" required>
                                    <option value="Python">Python</option>
                                    <option value="JavaScript">JavaScript / TypeScript</option>
                                    <option value="Java">Java</option>
                                    <option value="C++">C++ / Systems</option>
                                    <option value="PHP">PHP / Laravel</option>
                                    <option value="Go">Go / Golang</option>
                                    <option value="Rust">Rust</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Category / Domain</label>
                                <input type="text" name="category" class="form-control" placeholder="e.g. Web Development, AI & ML">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Subtitle / Key Highlight</label>
                            <input type="text" name="subtitle" class="form-control" placeholder="Short 1-liner summary of what students will master">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Course Description</label>
                            <textarea name="description" class="form-control" rows="3" placeholder="Full syllabus overview and project details..."></textarea>
                        </div>

                        <!-- Video Upload & Video URL Options -->
                        <div style="background: var(--surface); border: 1.5px dashed var(--card-border); border-radius: 12px; padding: 16px;">
                            <label class="form-label" style="font-weight: 750; color: var(--text-main); display: flex; align-items: center; gap: 8px;">
                                <i class="fa-solid fa-video" style="color: var(--primary);"></i> Course Video (Upload File or Enter URL)
                            </label>

                            <div style="margin-bottom: 12px;">
                                <label style="font-size: 0.8rem; color: var(--text-dim); display: block; margin-bottom: 4px;">Option A: Upload Video File (.mp4, .webm, up to 100MB)</label>
                                <input type="file" name="video_file" class="form-control" accept="video/mp4,video/webm,video/ogg">
                            </div>

                            <div style="text-align: center; font-size: 0.75rem; color: var(--text-dim); margin: 6px 0;">— OR —</div>

                            <div>
                                <label style="font-size: 0.8rem; color: var(--text-dim); display: block; margin-bottom: 4px;">Option B: Video Stream URL (YouTube, Vimeo, Cloud MP4)</label>
                                <input type="url" name="video_url" class="form-control" placeholder="https://www.youtube.com/watch?v=... or https://cdn.example.com/lecture.mp4">
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                            <div class="form-group">
                                <label class="form-label">Course Price (INR)</label>
                                <input type="number" name="price" id="newCoursePrice_sahil" class="form-control" placeholder="0 for Free" min="0" value="0">
                            </div>

                            <div class="form-group">
                                <label class="form-label">Original Price (INR)</label>
                                <input type="number" name="original_price" class="form-control" placeholder="Original price before discount" min="0" value="2999">
                            </div>
                        </div>

                        <div style="display: flex; gap: 20px; align-items: center; padding: 8px 4px;">
                            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 0.88rem; font-weight: 600;">
                                <input type="checkbox" name="is_free" value="1" onchange="togglePrice(this, 'newCoursePrice_sahil')" checked>
                                <span>Mark as 100% Free Online Course</span>
                            </label>

                            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 0.88rem; font-weight: 600;">
                                <input type="checkbox" name="has_live_option" value="1" checked>
                                <span>Enable Live Class Batch Option</span>
                            </label>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 12px;">
                            <div class="form-group">
                                <label class="form-label">Duration</label>
                                <input type="text" name="duration_hours" class="form-control" placeholder="e.g. 18 Hours" value="18 Hours">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Total Lessons</label>
                                <input type="number" name="total_lessons" class="form-control" placeholder="e.g. 24" value="24" min="1">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Level</label>
                                <select name="level" class="form-control">
                                    <option value="Beginner to Advanced">Beginner to Advanced</option>
                                    <option value="Beginner">Beginner</option>
                                    <option value="Intermediate">Intermediate</option>
                                    <option value="Advanced">Advanced</option>
                                </select>
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                            <div class="form-group">
                                <label class="form-label">Instructor Name</label>
                                <input type="text" name="instructor_name" class="form-control" placeholder="e.g. Vivek Rana" value="Netcoder Senior Faculty">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Custom Thumbnail URL (Optional)</label>
                                <input type="url" name="thumbnail" class="form-control" placeholder="Leave empty for auto-generated">
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn-secondary" onclick="closeModal('addOnlineCourseModal')">Cancel</button>
                        <button type="submit" class="btn-primary">
                            <i class="fa-solid fa-cloud-arrow-up"></i> Upload & Publish Course
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════════════
         MODAL 2: EDIT ONLINE COURSE MODAL (DYNAMIC)
    ════════════════════════════════════════════════════════════ -->
    @foreach($onlineCourses as $course)
        <div class="modal" id="editOnlineCourseModal_{{ $course->id }}">
            <div class="modal-dialog" style="max-width: 680px;">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3 class="modal-title">Edit Online Course: {{ $course->title }}</h3>
                        <button type="button" class="modal-close" onclick="closeModal('editOnlineCourseModal_{{ $course->id }}')">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                    <form action="{{ route('admin.online-courses.update', $course->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-body" style="display: flex; flex-direction: column; gap: 16px;">
                            <div class="form-group">
                                <label class="form-label">Course Title</label>
                                <input type="text" name="title" class="form-control" value="{{ $course->title }}" required>
                            </div>

                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                                <div class="form-group">
                                    <label class="form-label">Programming Language</label>
                                    <select name="programming_language" class="form-control" required>
                                        @foreach(['Python', 'JavaScript', 'Java', 'C++', 'PHP', 'Go', 'Rust'] as $l)
                                            <option value="{{ $l }}" {{ $course->programming_language == $l ? 'selected' : '' }}>{{ $l }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Category</label>
                                    <input type="text" name="category" class="form-control" value="{{ $course->category }}">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Subtitle</label>
                                <input type="text" name="subtitle" class="form-control" value="{{ $course->subtitle }}">
                            </div>

                            <div class="form-group">
                                <label class="form-label">Course Description</label>
                                <textarea name="description" class="form-control" rows="3">{{ $course->description }}</textarea>
                            </div>

                            <div style="background: var(--surface); border: 1.5px dashed var(--card-border); border-radius: 12px; padding: 16px;">
                                <label class="form-label" style="font-weight: 750;">Update Video Source</label>
                                <div style="margin-bottom: 10px;">
                                    <label style="font-size: 0.8rem; color: var(--text-dim); display: block; margin-bottom: 4px;">Upload New Video File (.mp4, .webm)</label>
                                    <input type="file" name="video_file" class="form-control" accept="video/mp4,video/webm">
                                </div>
                                <div>
                                    <label style="font-size: 0.8rem; color: var(--text-dim); display: block; margin-bottom: 4px;">Or Video Streaming URL</label>
                                    <input type="url" name="video_url" class="form-control" value="{{ $course->video_url }}">
                                </div>
                            </div>

                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                                <div class="form-group">
                                    <label class="form-label">Course Price (INR)</label>
                                    <input type="number" name="price" class="form-control" value="{{ (int)$course->price }}" min="0">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Original Price (INR)</label>
                                    <input type="number" name="original_price" class="form-control" value="{{ (int)$course->original_price }}" min="0">
                                </div>
                            </div>

                            <div style="display: flex; gap: 20px; align-items: center;">
                                <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 0.88rem; font-weight: 600;">
                                    <input type="checkbox" name="is_free" value="1" {{ $course->is_free ? 'checked' : '' }}>
                                    <span>Free Course</span>
                                </label>
                                <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 0.88rem; font-weight: 600;">
                                    <input type="checkbox" name="has_live_option" value="1" {{ $course->has_live_option ? 'checked' : '' }}>
                                    <span>Live Batch Option</span>
                                </label>
                            </div>

                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                                <div class="form-group">
                                    <label class="form-label">Instructor</label>
                                    <input type="text" name="instructor_name" class="form-control" value="{{ $course->instructor_name }}">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Duration</label>
                                    <input type="text" name="duration_hours" class="form-control" value="{{ $course->duration_hours }}">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn-secondary" onclick="closeModal('editOnlineCourseModal_{{ $course->id }}')">Cancel</button>
                            <button type="submit" class="btn-primary">Update Course</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach

    <!-- ═══════════════════════════════════════════════════════
         MODAL 3: VIDEO PLAYBACK PREVIEW MODAL
    ════════════════════════════════════════════════════════════ -->
    <div class="modal" id="videoPreviewModal">
        <div class="modal-dialog" style="max-width: 800px;">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title" id="videoPreviewTitle">Video Lecture Player</h3>
                    <button type="button" class="modal-close" onclick="closeVideoModal()">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
                <div class="modal-body" style="padding: 0; background: #000; overflow: hidden; border-radius: 0 0 16px 16px;">
                    <div id="videoContainer" style="position: relative; width: 100%; padding-top: 56.25%;">
                        <!-- Video or Iframe injected via JS -->
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    function togglePrice(cb, targetId) {
        const inp = document.getElementById(targetId);
        if (inp) {
            if (cb.checked) {
                inp.value = 0;
                inp.disabled = true;
            } else {
                inp.disabled = false;
                if (inp.value == 0) inp.value = 1999;
            }
        }
    }

    function openEditModal(id) {
        openModal('editOnlineCourseModal_' + id);
    }

    function previewVideo(url, title) {
        document.getElementById('videoPreviewTitle').innerText = title || 'Course Video Stream';
        const container = document.getElementById('videoContainer');
        container.innerHTML = '';

        if (!url) {
            container.innerHTML = '<div style="position:absolute; inset:0; display:flex; align-items:center; justify-content:center; color:#fff;">No video source available</div>';
        } else if (url.includes('youtube.com') || url.includes('youtu.be')) {
            let videoId = '';
            if (url.includes('v=')) {
                videoId = url.split('v=')[1].split('&')[0];
            } else if (url.includes('youtu.be/')) {
                videoId = url.split('youtu.be/')[1].split('?')[0];
            }
            container.innerHTML = `<iframe src="https://www.youtube.com/embed/${videoId}?autoplay=1" style="position:absolute; top:0; left:0; width:100%; height:100%; border:none;" allow="autoplay; encrypted-media; fullscreen" allowfullscreen></iframe>`;
        } else {
            container.innerHTML = `<video src="${url}" controls autoplay style="position:absolute; top:0; left:0; width:100%; height:100%; object-fit:contain;"></video>`;
        }

        openModal('videoPreviewModal');
    }

    function closeVideoModal() {
        const container = document.getElementById('videoContainer');
        container.innerHTML = '';
        closeModal('videoPreviewModal');
    }
</script>
@endpush
